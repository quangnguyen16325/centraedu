<?php

namespace Tests\Unit\Center;

use App\Constants\BaoCaoConstants;
use App\Exports\UserAccountsExport;
use App\Validators\Request\BaoCaoValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Excel as ExcelWriter;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

class UserAccountsExportTest extends TestCase
{
    /**
     * Export timeline metrics with a readable period label.
     *
     * @return void
     */
    public function testExportMapsUserAccountTimelineRow(): void
    {
        $row = (object)[
            'period_label' => '2026-11',
            'cumulative_total' => 1250,
            'new_count' => 85,
            'inactive_count' => 12,
        ];
        $export = new UserAccountsExport(
            new Collection([$row]),
            BaoCaoConstants::PERIOD_MONTH
        );

        $this->assertSame(['Tháng 11/2026', 1250, 85, 12], $export->map($row));
        $this->assertSame(BaoCaoConstants::USER_ACCOUNTS_EXPORT_COLUMNS, $export->headings());
    }

    /**
     * Accept Excel export and reject unsupported export formats.
     *
     * @return void
     */
    public function testUserAccountsValidatorAcceptsExcelExport(): void
    {
        $validator = new BaoCaoValidator();
        $request = Request::create('/', 'GET', ['export' => 'xlsx']);

        $this->assertSame('xlsx', $validator->validateUserAccountsFilters($request)['export']);

        $this->expectException(ValidationException::class);
        $validator->validateUserAccountsFilters(
            Request::create('/', 'GET', ['export' => 'csv'])
        );
    }

    /**
     * Build a valid XLSX archive from the user-accounts export.
     *
     * @return void
     */
    public function testExportBuildsXlsxWorkbook(): void
    {
        $content = Excel::raw(
            new UserAccountsExport(collect(), BaoCaoConstants::PERIOD_MONTH),
            ExcelWriter::XLSX
        );

        $this->assertStringStartsWith('PK', $content);
        $this->assertGreaterThan(1000, strlen($content));
    }
}
