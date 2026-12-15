<?php

namespace App\Services;

use App\Imports\ImportRowLimitFilter;
use App\Models\Building;
use App\Models\Stall;
use Illuminate\Database\QueryException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Exception;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use ZipArchive;

class MarketImportService
{
    public const MAX_ROWS = 5000;

    public const MAX_FILE_KILOBYTES = 5120;

    private const MAX_PREVIEW_BYTES = 8 * 1024 * 1024;

    private const PREVIEW_MINUTES = 30;

    private const PREVIEW_ROW_LIMIT = 50;

    public function headings(string $type): array
    {
        return match ($type) {
            'buildings' => ['code', 'name', 'description', 'is_active'],
            'stalls' => [
                'building_code', 'stall_number', 'location', 'size_sqm', 'rental_rate',
                'payment_frequency', 'stall_type', 'shared_group', 'shared_capacity',
                'needs_verification', 'source_notes', 'display_order', 'description', 'status',
            ],
            default => throw new \InvalidArgumentException('Unsupported import type.'),
        };
    }

    public function template(string $type, string $format)
    {
        $headings = $this->headings($type);
        $format = strtolower($format);

        if (! in_array($format, ['xlsx', 'csv'], true)) {
            throw ValidationException::withMessages([
                'format' => 'Choose an XLSX or CSV template format.',
            ]);
        }

        $filename = Str::singular($type).'-import-template.'.$format;

        if ($format === 'csv') {
            return response()->streamDownload(function () use ($headings) {
                $output = fopen('php://output', 'wb');
                fputcsv($output, $headings);
                fclose($output);
            }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
        }

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle(Str::title($type));
        $sheet->fromArray($headings, null, 'A1');
        $sheet->getStyle('A1:'.Coordinate::stringFromColumnIndex(count($headings)).'1')
            ->getFont()->setBold(true);
        $sheet->freezePane('A2');

        if ($type === 'buildings') {
            $sheet->getStyle('A:A')->getNumberFormat()->setFormatCode('@');
        } else {
            $sheet->getStyle('A:B')->getNumberFormat()->setFormatCode('@');
        }

        return response()->streamDownload(function () use ($spreadsheet) {
            (new Xlsx($spreadsheet))->save('php://output');
            $spreadsheet->disconnectWorksheets();
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function preview(UploadedFile $file, string $type, int $userId): array
    {
        $records = $this->readRecords($file);
        if ($records === []) {
            throw ValidationException::withMessages(['file' => 'The uploaded file is empty.']);
        }

        $headers = array_map(fn ($value) => $this->normalizeHeading($value), $records[0]['cells']);
        $expected = $this->headings($type);

        if (count($headers) !== count(array_unique($headers))
            || array_diff($expected, $headers)
            || array_diff($headers, $expected)) {
            throw ValidationException::withMessages([
                'file' => 'The first row must contain each template column exactly once: '.implode(', ', $expected).'.',
            ]);
        }

        $sourceRows = [];
        $blankRows = 0;
        foreach (array_slice($records, 1) as $record) {
            $values = [];
            foreach ($headers as $index => $header) {
                $values[$header] = $record['cells'][$index] ?? null;
            }

            if (count(array_filter($values, fn ($value) => ! $this->isBlank($value))) === 0) {
                $blankRows++;

                continue;
            }

            $sourceRows[] = [
                'row_number' => $record['row_number'],
                'values' => $values,
                'extra_values' => array_values(array_filter(
                    array_slice($record['cells'], count($headers)),
                    fn ($value) => ! $this->isBlank($value),
                )),
            ];
        }

        if ($sourceRows === []) {
            throw ValidationException::withMessages(['file' => 'The file contains headers but no importable data rows.']);
        }

        $rows = $this->validateRows($type, $sourceRows);
        $token = Str::random(48);
        $state = [
            'type' => $type,
            'filename' => basename($file->getClientOriginalName()),
            'headings' => $expected,
            'source_rows' => $sourceRows,
            'blank_rows' => $blankRows,
        ];
        if (strlen(serialize($state)) > self::MAX_PREVIEW_BYTES) {
            throw ValidationException::withMessages([
                'file' => 'The parsed preview is too large to safely process. Split the data into smaller files.',
            ]);
        }
        Cache::put($this->cacheKey($userId, $type, $token), $state, now()->addMinutes(self::PREVIEW_MINUTES));

        return $this->viewData($state, $token, $rows);
    }

    public function commit(string $type, string $token, int $userId): array
    {
        $state = $this->getState($type, $token, $userId);
        if (! $state) {
            return ['expired' => true];
        }

        $rows = $this->validateRows($type, $state['source_rows']);
        if ($this->invalidCount($rows) > 0) {
            Cache::put($this->cacheKey($userId, $type, $token), $state, now()->addMinutes(self::PREVIEW_MINUTES));

            return ['conflict' => true, 'preview' => $this->viewData($state, $token, $rows)];
        }

        $now = now();
        $rowsToInsert = array_map(function (array $row) use ($type, $now) {
            $data = $row['data'];
            if ($type === 'stalls') {
                $data['monthly_rate'] = $data['rental_rate'];
            }

            return $data + ['created_at' => $now, 'updated_at' => $now];
        }, $rows);

        try {
            DB::transaction(function () use ($type, $rowsToInsert, $state, $userId, $now) {
                foreach (array_chunk($rowsToInsert, 50) as $chunk) {
                    DB::table($type)->insert($chunk);
                }

                DB::table('activity_logs')->insert([
                    'user_id' => $userId,
                    'action' => $type === 'buildings' ? 'building.imported' : 'stall.imported',
                    'subject_type' => $type === 'buildings' ? Building::class : Stall::class,
                    'subject_id' => null,
                    'details' => json_encode([
                        'file_name' => $state['filename'],
                        'imported_count' => count($rowsToInsert),
                        'blank_rows' => $state['blank_rows'],
                    ], JSON_THROW_ON_ERROR),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }, 5);
        } catch (QueryException $exception) {
            if (! $this->isIntegrityViolation($exception)) {
                throw $exception;
            }

            $rows = $this->validateRows($type, $state['source_rows']);
            if ($this->invalidCount($rows) === 0) {
                throw $exception;
            }

            Cache::put($this->cacheKey($userId, $type, $token), $state, now()->addMinutes(self::PREVIEW_MINUTES));

            return ['conflict' => true, 'preview' => $this->viewData($state, $token, $rows)];
        }

        Cache::forget($this->cacheKey($userId, $type, $token));

        return [
            'imported' => count($rowsToInsert),
            'blank_rows' => $state['blank_rows'],
        ];
    }

    public function errorReport(string $type, string $token, int $userId)
    {
        $state = $this->getState($type, $token, $userId);
        abort_unless($state, 404);

        $rows = array_values(array_filter(
            $this->validateRows($type, $state['source_rows']),
            fn ($row) => $row['errors'] !== [],
        ));
        $headings = $state['headings'];

        return response()->streamDownload(function () use ($rows, $headings) {
            $output = fopen('php://output', 'wb');
            fputcsv($output, array_merge(['row_number'], $headings, ['errors']));

            foreach ($rows as $row) {
                $values = array_map(fn ($heading) => $row['values'][$heading] ?? '', $headings);
                $messages = [];
                foreach ($row['errors'] as $field => $fieldMessages) {
                    $messages[] = $field.': '.implode(' ', $fieldMessages);
                }
                fputcsv($output, array_map(
                    fn ($value) => $this->safeCsvValue($value),
                    array_merge([$row['row_number']], $values, [implode(' | ', $messages)]),
                ));
            }

            fclose($output);
        }, Str::singular($type).'-import-errors.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function readRecords(UploadedFile $file): array
    {
        $extension = strtolower($file->getClientOriginalExtension());
        if (! in_array($extension, ['csv', 'xls', 'xlsx'], true)) {
            throw ValidationException::withMessages(['file' => 'Upload a CSV, XLS, or XLSX file.']);
        }

        $path = $file->getRealPath();
        if ($extension === 'csv') {
            return $this->readCsv($path);
        }

        if ($extension === 'xlsx') {
            $this->assertWorkbookSize($path);
        }
        try {
            $readerType = IOFactory::identify($path);
            $expectedReaderType = $extension === 'xls' ? 'Xls' : 'Xlsx';
            if ($readerType !== $expectedReaderType) {
                throw ValidationException::withMessages(['file' => 'The uploaded file is not a supported Excel workbook.']);
            }

            $reader = IOFactory::createReader($readerType);
            $reader->setReadDataOnly(true);
            $reader->setReadFilter(new ImportRowLimitFilter(self::MAX_ROWS + 2));
            $sheetNames = $reader->listWorksheetNames($path);
            if ($sheetNames === []) {
                throw ValidationException::withMessages(['file' => 'The workbook does not contain a worksheet.']);
            }
            $reader->setLoadSheetsOnly([$sheetNames[0]]);
            $spreadsheet = $reader->load($path);
            $sheet = $spreadsheet->getActiveSheet();
            $highestRow = $sheet->getHighestDataRow();
            if ($highestRow > self::MAX_ROWS + 1) {
                $spreadsheet->disconnectWorksheets();
                throw ValidationException::withMessages([
                    'file' => 'The file exceeds the limit of '.self::MAX_ROWS.' data rows.',
                ]);
            }

            $highestColumn = $sheet->getHighestDataColumn();
            $columnCount = Coordinate::columnIndexFromString($highestColumn);
            if ($columnCount > 32) {
                $spreadsheet->disconnectWorksheets();
                throw ValidationException::withMessages(['file' => 'The worksheet contains too many columns.']);
            }

            $range = 'A1:'.$highestColumn.$highestRow;
            $values = $sheet->rangeToArray($range, null, false, false, false);
            $spreadsheet->disconnectWorksheets();

            return array_map(
                fn ($cells, $index) => ['row_number' => $index + 1, 'cells' => $cells],
                $values,
                array_keys($values),
            );
        } catch (\PhpOffice\PhpSpreadsheet\Reader\Exception|Exception $exception) {
            throw ValidationException::withMessages([
                'file' => 'The Excel file could not be read. Verify it is a valid XLS or XLSX workbook.',
            ]);
        }
    }

    private function readCsv(string $path): array
    {
        $sample = file_get_contents($path, false, null, 0, 4096);
        if ($sample === false || str_contains($sample, "\0")) {
            throw ValidationException::withMessages(['file' => 'The uploaded CSV file is not valid text.']);
        }

        $handle = fopen($path, 'rb');
        if ($handle === false) {
            throw ValidationException::withMessages(['file' => 'The uploaded CSV file could not be read.']);
        }

        $records = [];
        $rowNumber = 0;
        while (($cells = fgetcsv($handle, 0, ',', '"', '\\')) !== false) {
            $rowNumber++;
            if ($rowNumber > self::MAX_ROWS + 1) {
                fclose($handle);
                throw ValidationException::withMessages([
                    'file' => 'The file exceeds the limit of '.self::MAX_ROWS.' data rows.',
                ]);
            }
            if ($rowNumber === 1 && isset($cells[0]) && is_string($cells[0])) {
                $cells[0] = preg_replace('/^\xEF\xBB\xBF/', '', $cells[0]);
            }
            $records[] = ['row_number' => $rowNumber, 'cells' => $cells];
        }
        fclose($handle);

        return $records;
    }

    private function assertWorkbookSize(string $path): void
    {
        $archive = new ZipArchive;
        $opened = $archive->open($path);
        if ($opened !== true) {
            throw ValidationException::withMessages(['file' => 'The uploaded file is not a valid Excel workbook.']);
        }

        $expandedSize = 0;
        for ($index = 0; $index < $archive->numFiles; $index++) {
            $file = $archive->statIndex($index);
            $expandedSize += (int) ($file['size'] ?? 0);
            if ($expandedSize > 30 * 1024 * 1024) {
                $archive->close();
                throw ValidationException::withMessages(['file' => 'The expanded workbook exceeds the 30 MB processing limit.']);
            }
        }

        $archive->close();
    }

    private function validateRows(string $type, array $sourceRows): array
    {
        $headings = $this->headings($type);
        $rules = $type === 'buildings' ? [
            'code' => ['required', 'string', 'max:10', 'alpha_dash'],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['required', 'boolean'],
        ] : [
            'building_code' => ['required', 'string', 'max:10', 'alpha_dash'],
            'stall_number' => ['required', 'string', 'max:30'],
            'location' => ['nullable', 'string', 'max:120'],
            'size_sqm' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:999999.99'],
            'rental_rate' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:99999999.99'],
            'payment_frequency' => ['required', 'in:monthly,daily'],
            'stall_type' => ['nullable', 'string', 'max:80'],
            'shared_group' => ['nullable', 'string', 'max:30'],
            'shared_capacity' => ['required', 'integer', 'min:1', 'max:20'],
            'needs_verification' => ['required', 'boolean'],
            'source_notes' => ['nullable', 'string', 'max:2000'],
            'display_order' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'description' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'in:available,inactive'],
        ];

        $rows = [];
        foreach ($sourceRows as $source) {
            $values = [];
            foreach ($headings as $heading) {
                $values[$heading] = $source['values'][$heading] ?? null;
            }
            $data = $this->normalizeRow($type, $values);
            $validator = Validator::make($data, $rules);
            $errors = $validator->errors()->messages();
            if ($source['extra_values'] !== []) {
                $errors['_row'][] = 'Unexpected extra columns contain values.';
            }

            $rows[] = [
                'row_number' => $source['row_number'],
                'values' => $values,
                'errors' => $errors,
                'data' => $validator->passes() ? $validator->validated() : [],
            ];
        }

        $identityField = $type === 'buildings' ? 'code' : 'stall_number';
        $counts = [];
        foreach ($rows as $row) {
            $identity = $this->identityKey($row['values'][$identityField] ?? null);
            if ($identity !== '') {
                $counts[$identity] = ($counts[$identity] ?? 0) + 1;
            }
        }
        foreach ($rows as &$row) {
            $identity = $this->identityKey($row['values'][$identityField] ?? null);
            if ($identity !== '' && ($counts[$identity] ?? 0) > 1) {
                $row['errors'][$identityField][] = 'This identifier appears more than once in the uploaded file.';
            }
        }
        unset($row);

        $identifiers = array_values(array_unique(array_filter(array_map(
            fn ($row) => trim((string) ($row['values'][$identityField] ?? '')),
            $rows,
        ))));
        $existing = $this->existingIdentifiers($type, $identifiers);
        foreach ($rows as &$row) {
            $identity = $this->identityKey($row['values'][$identityField] ?? null);
            if ($identity !== '' && isset($existing[$identity])) {
                $row['errors'][$identityField][] = 'This identifier already exists in the database.';
            }
        }
        unset($row);

        if ($type === 'stalls') {
            $buildingCodes = array_values(array_unique(array_filter(array_map(
                fn ($row) => trim((string) ($row['values']['building_code'] ?? '')),
                $rows,
            ))));
            $buildings = $this->buildingsByCode($buildingCodes);
            foreach ($rows as &$row) {
                $code = trim((string) ($row['values']['building_code'] ?? ''));
                $building = $buildings[$this->identityKey($code)] ?? null;
                if ($code !== '' && ! $building) {
                    $row['errors']['building_code'][] = 'No building with this code exists.';
                } elseif ($building && isset($row['data']['stall_number'])) {
                    unset($row['data']['building_code']);
                    $row['data']['building_id'] = $building->id;
                    $row['data']['location'] = $row['data']['location'] ?: 'Building '.$building->code;
                }
            }
            unset($row);
        }

        return $rows;
    }

    private function normalizeRow(string $type, array $values): array
    {
        foreach ($values as $key => $value) {
            if (is_string($value)) {
                $value = trim($value);
                $values[$key] = $value === '' ? null : $value;
            }
        }

        if ($type === 'buildings') {
            $values['is_active'] = $this->normalizeBoolean($values['is_active'] ?? null, true);

            return $values;
        }

        $values['payment_frequency'] = $values['payment_frequency'] === null
            ? null : strtolower((string) $values['payment_frequency']);
        $values['status'] = $values['status'] === null ? null : strtolower((string) $values['status']);
        $values['size_sqm'] = $this->normalizeDecimal($values['size_sqm'] ?? null);
        $values['rental_rate'] = $this->normalizeDecimal($values['rental_rate'] ?? null);
        $values['shared_capacity'] = $this->normalizeInteger($values['shared_capacity'] ?? null);
        $values['display_order'] = $this->normalizeInteger($values['display_order'] ?? null, 0);
        $values['needs_verification'] = $this->normalizeBoolean($values['needs_verification'] ?? null, false);

        return $values;
    }

    private function normalizeDecimal(mixed $value): mixed
    {
        if (! is_numeric($value)) {
            return $value;
        }

        $text = trim((string) $value);
        if (is_float($value) || str_contains(strtolower($text), 'e')) {
            $number = (float) $value;
            $rounded = number_format($number, 2, '.', '');

            return abs($number - (float) $rounded) <= 0.00000001 ? $rounded : $text;
        }

        $normalized = preg_replace('/(\.\d*?)0+$/', '$1', $text);
        $normalized = rtrim((string) $normalized, '.');

        return $normalized === '' ? '0' : $normalized;
    }

    private function normalizeInteger(mixed $value, ?int $default = null): mixed
    {
        if ($value === null || $value === '') {
            return $default;
        }
        if (is_numeric($value) && (float) $value === (float) (int) $value) {
            return (int) $value;
        }

        return $value;
    }

    private function normalizeBoolean(mixed $value, bool $default): mixed
    {
        if ($value === null || $value === '') {
            return $default;
        }

        return match (strtolower(trim((string) $value))) {
            '1', 'true', 'yes', 'y', 'active' => true,
            '0', 'false', 'no', 'n', 'inactive' => false,
            default => $value,
        };
    }

    private function existingIdentifiers(string $type, array $identifiers): array
    {
        $table = $type === 'buildings' ? 'buildings' : 'stalls';
        $column = $type === 'buildings' ? 'code' : 'stall_number';
        $existing = [];

        foreach (array_chunk($identifiers, 500) as $chunk) {
            foreach (DB::table($table)->whereIn($column, $chunk)->pluck($column) as $value) {
                $existing[$this->identityKey($value)] = true;
            }
        }

        return $existing;
    }

    private function buildingsByCode(array $codes): array
    {
        $buildings = [];
        foreach (array_chunk($codes, 500) as $chunk) {
            foreach (Building::query()->whereIn('code', $chunk)->get(['id', 'code']) as $building) {
                $buildings[$this->identityKey($building->code)] = $building;
            }
        }

        return $buildings;
    }

    private function normalizeHeading(mixed $value): string
    {
        $value = ltrim(trim((string) $value), "\xEF\xBB\xBF");

        return Str::of($value)->lower()->replaceMatches('/[^a-z0-9]+/', '_')->trim('_')->toString();
    }

    private function isBlank(mixed $value): bool
    {
        return $value === null || (is_string($value) && trim($value) === '');
    }

    private function identityKey(mixed $value): string
    {
        return mb_strtolower(trim((string) $value));
    }

    private function viewData(array $state, string $token, ?array $rows = null): array
    {
        $rows ??= $this->validateRows($state['type'], $state['source_rows']);
        $invalidRows = $this->invalidCount($rows);

        return [
            'type' => $state['type'],
            'label' => Str::title($state['type']),
            'filename' => $state['filename'],
            'headings' => $state['headings'],
            'previewRows' => array_slice($rows, 0, self::PREVIEW_ROW_LIMIT),
            'totalRows' => count($rows),
            'validRows' => count($rows) - $invalidRows,
            'invalidRows' => $invalidRows,
            'blankRows' => $state['blank_rows'],
            'token' => $token,
            'errorReportRoute' => route($state['type'].'.import.errors', ['token' => $token]),
        ];
    }

    private function invalidCount(array $rows): int
    {
        return count(array_filter($rows, fn ($row) => $row['errors'] !== []));
    }

    private function getState(string $type, string $token, int $userId): ?array
    {
        return Cache::get($this->cacheKey($userId, $type, $token));
    }

    private function cacheKey(int $userId, string $type, string $token): string
    {
        return 'market-import:'.$userId.':'.$type.':'.$token;
    }

    private function isIntegrityViolation(QueryException $exception): bool
    {
        return in_array($exception->errorInfo[0] ?? null, ['23000', '23505'], true);
    }

    private function safeCsvValue(mixed $value): string
    {
        $value = (string) $value;

        return preg_match('/^[\t\r ]*[=+\-@]/u', $value) ? "'".$value : $value;
    }
}
