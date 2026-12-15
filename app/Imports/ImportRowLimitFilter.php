<?php

namespace App\Imports;

use PhpOffice\PhpSpreadsheet\Reader\IReadFilter;

class ImportRowLimitFilter implements IReadFilter
{
    public function __construct(private readonly int $maximumRow) {}

    public function readCell(string $columnAddress, int $row, string $worksheetName = ''): bool
    {
        return $row <= $this->maximumRow;
    }
}
