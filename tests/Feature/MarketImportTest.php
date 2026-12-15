<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\Lease;
use App\Models\Payment;
use App\Models\Registrant;
use App\Models\Stall;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Tests\TestCase;

class MarketImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_buildings_can_be_imported_from_csv_and_audited(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $file = UploadedFile::fake()->createWithContent(
            'buildings.csv',
            "code,name,description,is_active\n01-A,Food Market,Fresh goods,active\n02-B,Dry Market,,inactive\n",
        );

        $preview = $this->actingAs($admin)->post(route('buildings.import.preview'), ['file' => $file])
            ->assertOk()
            ->assertViewHas('validRows', 2)
            ->assertViewHas('invalidRows', 0);

        $this->post(route('buildings.import.commit'), ['token' => $preview->viewData('token')])
            ->assertRedirect(route('buildings.index'));

        $this->assertDatabaseHas('buildings', ['code' => '01-A', 'name' => 'Food Market', 'is_active' => 1]);
        $this->assertDatabaseHas('buildings', ['code' => '02-B', 'name' => 'Dry Market', 'is_active' => 0]);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'action' => 'building.imported',
            'subject_type' => Building::class,
        ]);
    }

    public function test_building_import_reports_file_and_database_duplicates_without_importing_any_rows(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Building::create(['code' => 'EXISTING', 'name' => 'Existing building']);
        $file = UploadedFile::fake()->createWithContent(
            'duplicate-buildings.csv',
            "code,name,description,is_active\nDUP,First,,1\nDUP,Second,,1\nEXISTING,Existing,,1\nINVALID,,Missing required name,maybe\n",
        );

        $preview = $this->actingAs($admin)->post(route('buildings.import.preview'), ['file' => $file])
            ->assertOk()
            ->assertViewHas('validRows', 0)
            ->assertViewHas('invalidRows', 4)
            ->assertSee('appears more than once')
            ->assertSee('already exists in the database')
            ->assertSee('The name field is required.')
            ->assertSee('The is active field must be true or false.');

        $errorReport = $this->get(route('buildings.import.errors', ['token' => $preview->viewData('token')]))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('row_number', $errorReport->streamedContent());

        $this->assertDatabaseCount('buildings', 1);
        $this->assertDatabaseMissing('buildings', ['code' => 'DUP']);
    }

    public function test_stalls_can_be_imported_from_xlsx_without_creating_occupants_or_changing_existing_leases_and_payments(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $building = Building::create(['code' => 'MKT-A', 'name' => 'Market A']);
        $registrantUser = User::factory()->create(['role' => 'user']);
        $registrant = Registrant::create([
            'user_id' => $registrantUser->id,
            'name' => $registrantUser->name,
            'status' => 'Single',
            'citizenship' => 'Filipino',
            'birthdate' => today()->subYears(25),
            'address' => 'Camalaniugan',
            'contact_number' => '09123456789',
        ]);
        $existingStall = Stall::create([
            'building_id' => $building->id,
            'stall_number' => 'OLD-1',
            'location' => 'Existing row',
            'size_sqm' => 8,
            'monthly_rate' => 500,
            'rental_rate' => 500,
            'payment_frequency' => 'monthly',
            'shared_capacity' => 1,
            'status' => 'occupied',
        ]);
        $lease = Lease::create([
            'stall_id' => $existingStall->id,
            'registrant_id' => $registrant->id,
            'start_date' => today(),
            'end_date' => today()->addYear(),
            'monthly_rate' => 500,
            'rental_amount' => 500,
            'payment_frequency' => 'monthly',
            'approved_by' => $admin->id,
            'status' => 'active',
        ]);
        $payment = Payment::create([
            'lease_id' => $lease->id,
            'recorded_by' => $admin->id,
            'reference_number' => 'PM-IMPORT-TEST',
            'amount' => 500,
            'payment_date' => today(),
            'method' => 'cash',
            'status' => 'paid',
        ]);

        $headings = [
            'building_code', 'stall_number', 'location', 'size_sqm', 'rental_rate',
            'payment_frequency', 'stall_type', 'shared_group', 'shared_capacity',
            'needs_verification', 'source_notes', 'display_order', 'description', 'status',
        ];
        $file = $this->xlsxUpload('stalls.xlsx', $headings, [[
            'MKT-A', '0002', 'North aisle', 12.5, 750, 'monthly', 'Groceries',
            '', 1, false, '', 4, 'Imported stall', 'available',
        ]]);

        $preview = $this->actingAs($admin)->post(route('stalls.import.preview'), ['file' => $file])
            ->assertOk()
            ->assertViewHas('validRows', 1);

        $this->post(route('stalls.import.commit'), ['token' => $preview->viewData('token')])
            ->assertRedirect(route('stalls.index'));

        $imported = Stall::where('stall_number', '0002')->firstOrFail();
        $this->assertSame($building->id, $imported->building_id);
        $this->assertNull($imported->registrant_id);
        $this->assertEquals(750, $imported->monthly_rate);
        $this->assertDatabaseCount('leases', 1);
        $this->assertDatabaseCount('payments', 1);
        $this->assertDatabaseHas('leases', ['id' => $lease->id, 'status' => 'active']);
        $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'paid']);
        $this->assertDatabaseMissing('stall_occupants', ['stall_id' => $imported->id]);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'action' => 'stall.imported',
            'subject_type' => Stall::class,
        ]);
    }

    public function test_stall_import_detects_duplicate_identifiers_and_unknown_buildings(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $building = Building::create(['code' => 'KNOWN', 'name' => 'Known building']);
        Stall::create([
            'building_id' => $building->id,
            'stall_number' => 'TAKEN',
            'location' => 'Existing',
            'size_sqm' => 1,
            'monthly_rate' => 1,
            'rental_rate' => 1,
            'payment_frequency' => 'monthly',
            'shared_capacity' => 1,
            'status' => 'available',
        ]);
        $file = UploadedFile::fake()->createWithContent(
            'bad-stalls.csv',
            "building_code,stall_number,location,size_sqm,rental_rate,payment_frequency,stall_type,shared_group,shared_capacity,needs_verification,source_notes,display_order,description,status\n"
                ."UNKNOWN,DUP,,1,1,monthly,,,,0,,0,,available\n"
                ."KNOWN,DUP,,1,1,monthly,,,,0,,0,,available\n"
                ."KNOWN,TAKEN,,1,1,monthly,,,,0,,0,,available\n"
                ."KNOWN,BAD-VALUES,, -1,1.234,yearly,,,,0,,0,,occupied\n",
        );

        $this->actingAs($admin)->post(route('stalls.import.preview'), ['file' => $file])
            ->assertOk()
            ->assertViewHas('validRows', 0)
            ->assertViewHas('invalidRows', 4)
            ->assertSee('appears more than once')
            ->assertSee('No building with this code exists')
            ->assertSee('already exists in the database');

        $this->assertDatabaseCount('stalls', 1);
    }

    public function test_import_endpoints_are_restricted_to_administrators_and_templates_download(): void
    {
        $applicant = User::factory()->create(['role' => 'user']);
        $this->actingAs($applicant)->get(route('buildings.import'))->assertForbidden();
        $this->app['auth']->forgetGuards();
        $this->get(route('stalls.import.template', ['format' => 'xlsx']))->assertRedirect(route('login'));

        $admin = User::factory()->create(['role' => 'admin']);
        $template = $this->actingAs($admin)->get(route('buildings.import.template', ['format' => 'xlsx']))
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $path = tempnam(sys_get_temp_dir(), 'building-template-');
        file_put_contents($path, $template->streamedContent());
        $spreadsheet = IOFactory::load($path);
        $this->assertSame(
            ['code', 'name', 'description', 'is_active'],
            $spreadsheet->getActiveSheet()->rangeToArray('A1:D1', null, true, false, false)[0],
        );
        $spreadsheet->disconnectWorksheets();
        unlink($path);
        $this->get(route('stalls.import'))->assertOk()->assertSee('Stall imports do not assign owners or create leases.');
    }

    public function test_import_rejects_files_over_the_row_limit(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $csv = "code,name,description,is_active\n";
        for ($row = 1; $row <= 5001; $row++) {
            $csv .= 'B-'.$row.',Building '.$row.',,1'."\n";
        }

        $this->actingAs($admin)->from(route('buildings.import'))
            ->post(route('buildings.import.preview'), [
                'file' => UploadedFile::fake()->createWithContent('large.csv', $csv),
            ])
            ->assertRedirect(route('buildings.import'))
            ->assertSessionHasErrors('file');

        $this->assertDatabaseCount('buildings', 0);
    }

    public function test_import_rejects_files_over_the_size_limit(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $contents = str_repeat('x', (5120 * 1024) + 1);

        $this->actingAs($admin)->from(route('buildings.import'))
            ->post(route('buildings.import.preview'), [
                'file' => UploadedFile::fake()->createWithContent('oversized.csv', $contents),
            ])
            ->assertRedirect(route('buildings.import'))
            ->assertSessionHasErrors('file');

        $this->assertDatabaseCount('buildings', 0);
    }

    public function test_building_import_accepts_legacy_xls_files(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->fromArray(['code', 'name', 'description', 'is_active'], null, 'A1');
        $sheet->fromArray(['LEG-1', 'Legacy workbook', '', true], null, 'A2');
        $path = tempnam(sys_get_temp_dir(), 'building-import-xls-');
        (new Xls($spreadsheet))->save($path);
        $contents = file_get_contents($path);
        unlink($path);
        $spreadsheet->disconnectWorksheets();

        $preview = $this->actingAs($admin)->post(route('buildings.import.preview'), [
            'file' => UploadedFile::fake()->createWithContent('buildings.xls', $contents),
        ])->assertOk()->assertViewHas('validRows', 1);

        $this->post(route('buildings.import.commit'), ['token' => $preview->viewData('token')])
            ->assertRedirect(route('buildings.index'));
        $this->assertDatabaseHas('buildings', ['code' => 'LEG-1', 'name' => 'Legacy workbook']);
    }

    public function test_stall_import_rolls_back_all_rows_if_a_late_database_insert_fails(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Building::create(['code' => 'ROLLBACK', 'name' => 'Rollback building']);
        DB::unprepared("CREATE TRIGGER fail_late_imported_stall BEFORE INSERT ON stalls WHEN NEW.stall_number = 'STALL-051' BEGIN SELECT RAISE(ABORT, 'forced test failure'); END");

        $headings = 'building_code,stall_number,location,size_sqm,rental_rate,payment_frequency,stall_type,shared_group,shared_capacity,needs_verification,source_notes,display_order,description,status';
        $csv = $headings."\n";
        for ($row = 1; $row <= 51; $row++) {
            $csv .= 'ROLLBACK,STALL-'.str_pad((string) $row, 3, '0', STR_PAD_LEFT).',Aisle,1,1,monthly,,,1,0,,0,,available'."\n";
        }

        $preview = $this->actingAs($admin)->post(route('stalls.import.preview'), [
            'file' => UploadedFile::fake()->createWithContent('rollback.csv', $csv),
        ])->assertOk()->assertViewHas('validRows', 51);
        $this->withoutExceptionHandling();

        try {
            $this->post(route('stalls.import.commit'), ['token' => $preview->viewData('token')]);
            $this->fail('The database trigger should abort the import.');
        } catch (QueryException) {
            $this->assertDatabaseCount('stalls', 0);
            $this->assertDatabaseMissing('activity_logs', ['action' => 'stall.imported']);
        }
    }

    private function xlsxUpload(string $filename, array $headings, array $rows): UploadedFile
    {
        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->fromArray($headings, null, 'A1');
        foreach ($rows as $index => $row) {
            $sheet->fromArray($row, null, 'A'.($index + 2));
        }
        $sheet->getStyle('A:B')->getNumberFormat()->setFormatCode('@');

        $path = tempnam(sys_get_temp_dir(), 'market-import-');
        (new Xlsx($spreadsheet))->save($path);
        $contents = file_get_contents($path);
        unlink($path);
        $spreadsheet->disconnectWorksheets();

        return UploadedFile::fake()->createWithContent($filename, $contents);
    }
}
