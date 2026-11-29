<?php

namespace App\Service\Admin;


use App\Helpers\CacheHelper;
use App\DTO\Admin\CourseRegistration\CourseLoadQueryDTO;
use Illuminate\Support\Facades\Storage;
use App\Entity\Namhoc;

/**
 * CourseLoadService
 *
 * Handles all course load statistics and reporting
 * Extracted from DangKyTinChiController
 */
class CourseLoadService
{
    /**
     * Get total course load statistics
     * Replaces: getKhoiLuongTong() and getKhoiLuongTong2()
     */
    public function getTotalCourseLoad(CourseLoadQueryDTO $dto, bool $variant2 = false): array
    {
        // Validate DTO
        $errors = $dto->validate();

        if (!empty($errors)) {
            throw new \InvalidArgumentException(json_encode($errors));
        }

        // Get current academic year if not provided
        $academicYear = $this->getAcademicYear($dto->academicYearId);
        $semester = $dto->semester ?? $academicYear->hocky;

        // Load cached data
        $suffix = $variant2 ? '_2' : '';
        $ds1 = $this->loadCachedData("khoiluong/tong_hk{$semester}_{$academicYear->id}_lan1{$suffix}.json");

        if (!$variant2) {
            $ds2 = $this->loadCachedData("khoiluong/tong_hk{$semester}_{$academicYear->id}_lan2{$suffix}.json");
            $dstc = $this->loadCachedData("khoiluong/tong_hk{$semester}_{$academicYear->id}_gdtc{$suffix}.json");
            $tadb = $this->loadCachedData("khoiluong/tong_hk{$semester}_{$academicYear->id}_tadb{$suffix}.json");
        } else {
            $ds2 = [];
            $dstc = $this->loadCachedData("khoiluong/tong_hk{$semester}_{$academicYear->id}_gdtc{$suffix}.json");
            $tadb = [];
        }

        // Process student list
        $students = $this->processStudentList($ds1, $ds2, $dstc, $tadb);

        return [
            'students' => $students,
            'ds1' => $ds1,
            'ds2' => $ds2,
            'dstc' => $dstc,
            'tadb' => $tadb,
            'academicYear' => $academicYear,
            'semester' => $semester,
        ];
    }

    /**
     * Get course load summary
     * Replaces: getKhoiLuong() and getKhoiLuong2()
     */
    public function getCourseLoadSummary(CourseLoadQueryDTO $dto, bool $variant2 = false): array
    {
        // Validate DTO
        $errors = $dto->validate();

        if (!empty($errors)) {
            throw new \InvalidArgumentException(json_encode($errors));
        }

        // Get current academic year if not provided
        $academicYear = $this->getAcademicYear($dto->academicYearId);
        $semester = $dto->semester ?? $academicYear->hocky;

        // Load cached summary data
        $suffix = $variant2 ? '_2' : '';
        $data = $this->loadCachedData("khoiluong/tong_hk{$semester}_{$academicYear->id}_chung{$suffix}.json");

        // Get cache timestamp
        $filename = storage_path("/app/public/khoiluong/tong_hk{$semester}_{$academicYear->id}_chung{$suffix}.json");
        $cacheTime = file_exists($filename) ? date('F d Y H:i:s.', filemtime($filename)) : '';

        return [
            'data' => $data,
            'cacheTime' => $cacheTime,
            'academicYear' => $academicYear,
            'semester' => $semester,
        ];
    }

    /**
     * Export course load to Excel
     * Replaces: getKhoiLuongTongExcel() and getKhoiLuongTongExcel2()
     */
    public function exportCourseLoadToExcel(CourseLoadQueryDTO $dto, bool $variant2 = false): string
    {
        // Get course load data
        $data = $this->getTotalCourseLoad($dto, $variant2);

        // Generate Excel output
        $output = $this->generateExcelHeader($data['academicYear'], $data['semester'], $variant2);
        $output .= $this->generateExcelTable($data['students'], $data['ds1'], $data['ds2'], $data['dstc'], $data['tadb'], $variant2);

        return $output;
    }

    /**
     * Get academic year by ID or current
     */
    private function getAcademicYear(?int $id): object
    {
        if ($id) {
            return Namhoc::findOrFail($id);
        }

        return Namhoc::where('hienhanh', 1)->firstOrFail();
    }

    /**
     * Load cached JSON data
     */
    private function loadCachedData(string $path): array
    {
        if (!CacheHelper::exists($path)) {
            return [];
        }

        $content = CacheHelper::getRaw($path);

        return json_decode($content, false) ?: [];
    }

    /**
     * Process student list from multiple data sources
     */
    private function processStudentList($ds1, $ds2, $dstc, $tadb): array
    {
        $students = [];
        $studentIds = [];

        // Helper function to add student
        $addStudent = function ($ds) use (&$students, &$studentIds) {
            if (!in_array($ds->masv, $studentIds)) {
                $studentIds[] = trim($ds->masv);
                $students[] = [
                    trim($ds->masv),
                    $ds->ten,
                    $ds->lopsinhhoat,
                    $ds->tennganh ?? '',
                ];
            }
        };

        // Process all data sources
        foreach ($ds1 as $ds) {
            $addStudent($ds);
        }

        foreach ($ds2 as $ds) {
            $addStudent($ds);
        }

        foreach ($dstc as $ds) {
            $addStudent($ds);
        }

        foreach ($tadb as $ds) {
            $addStudent($ds);
        }

        return $students;
    }

    /**
     * Generate Excel header
     */
    private function generateExcelHeader($academicYear, $semester, bool $variant2): string
    {
        $title = $variant2 ? 'HỌC GHÉP' : '';

        return <<<EOF
		<table width="100%" style="font-family: Times !important">
		<tr>
		<td colspan="3" align="center" width="55%">ĐẠI HỌC ĐÀ NẴNG</td>
		<td colspan="3" align="center" width="45%"><b>CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</b></td>
		</tr>
		<tr>
		<td colspan="3" align="center"><b>TRƯỜNG ĐẠI HỌC CNTT & TT VIỆT - HÀN</b></td>
		<td colspan="3" align="center"><b>Độc lập - Tự do - Hạnh phúc</b></td>
		</tr>
		<tr>
		<td colspan="3" align="center">-----------------***-----------------</td>
		<td colspan="3" align="center">      -------------***-------------</td>
		</tr>
		<tr>
		<td align="center" colspan="7" height="100"><span style=" font-size:15px;" class="title"><b>DỮ LIỆU SINH VIÊN ĐĂNG KÝ KHỐI LƯỢNG HỌC TẬP HỌC KỲ {$semester} NĂM HỌC {$academicYear->nambatdau} - {$academicYear->namketthuc}
		<br/>
		{$title}
		</b></span></td>
		</tr>
		</table>
<br/>
<br/>

		<table  class="table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th style="vertical-align: middle" rowspan="2">STT</th>
            <th style="vertical-align: middle"  rowspan="2">Mã sinh viên</th>
            <th style="vertical-align: middle"  rowspan="2">Họ và tên</th>
            <th style="vertical-align: middle"  rowspan="2">Lớp sinh hoạt</th>
            <th style="vertical-align: middle; text-align:center"  colspan="4">TC đăng ký</th>
            <th style="vertical-align: middle"  rowspan="2">Tổng</th>
            <th style="vertical-align: middle"  rowspan="2">Ngành</th>
		</tr>
          <tr>
            <th>TC học lần 1</th>
            <th>TC học lại</th>
            <th>GDTC</th>
            <th>TADB</th>
		  </tr>
          </thead>
          <tbody class="lophocphan">
EOF;
    }

    /**
     * Generate Excel table rows
     */
    private function generateExcelTable(array $students, $ds1, $ds2, $dstc, $tadb, bool $variant2): string
    {
        $output = '';
        $stt = 0;
        $total1 = 0;
        $total2 = 0;
        $total3 = 0;
        $total4 = 0;

        foreach ($students as $student) {
            $stt++;
            $total = 0;

            $output .= <<<EOF
		     <tr class="even pointer">
                <td class=" ">{$stt}</a></td>
                <td class=" ">
			{$student[0]}
			</td> 
			<td class=" ">
			{$student[1]}
			</td>
			<td class=" ">
			{$student[2]}
			</td>
			<td class=" ">
EOF;

            // TC học lần 1
            foreach ($ds1 as $v) {
                if (trim($v->masv) == trim($student[0])) {
                    $total1 += $v->sotc;
                    $total += $v->sotc;
                    $output .= $v->sotc;
                }
            }

            $output .= '</td><td class="">';

            // TC học lại
            if (!$variant2) {
                foreach ($ds2 as $v) {
                    if ($v->masv == $student[0]) {
                        $total2 += $v->sotc;
                        $total += $v->sotc;
                        $output .= $v->sotc;
                    }
                }
            }

            $output .= '</td><td class=" ">';

            // GDTC
            foreach ($dstc as $v) {
                if ($v->masv == $student[0]) {
                    $total3 += $v->sotc;
                    $total += $v->sotc;
                    $output .= $v->sotc;
                }
            }

            $output .= '</td><td class=" ">';

            // TADB
            if (!$variant2) {
                foreach ($tadb as $v) {
                    if ($v->masv == $student[0]) {
                        $total4 += $v->sotc;
                        $total += $v->sotc;
                        $output .= $v->sotc;
                    }
                }
            }

            $output .= <<<EOF
			</td>
			<td class=" ">
{$total}
			</td>
			<td class=" ">
			{$student[3]}
EOF;
        }

        $output .= <<<EOF
			<tr>
				<td colspan="4" align="right">Tổng</td>
				<td><b>{$total1}</b></td>
				<td><b>{$total2}</b></td>
				<td><b>{$total3}</b></td>
				<td></td>
			</tr>
          </tbody>
        </table>
EOF;

        return $output;
    }
}
