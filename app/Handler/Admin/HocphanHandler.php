<?php

namespace App\Handler\Admin;

use App\Handler\BaseHandler;
use Illuminate\Http\Request;
use App\DTO\Admin\Course\CourseQueryDTO;
use App\DTO\Admin\Course\CourseUpdateDTO;
use App\DTO\Admin\Course\CourseContentDTO;
use App\DTO\Admin\ClassManagement\AcademicContextDTO;
use App\Entity\Hocphan;
use App\Entity\SVlophocphan;
use App\Entity\Namhoc;
use Illuminate\Support\Facades\DB;

class HocphanHandler extends BaseHandler
{
    /**
     * Get data for the Hoc Phan list page.
     */
    public function getHocPhanListPageData(CourseQueryDTO $dto)
    {
        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();

        $filterKhoa = $dto->khoa ?? '';

        $query = Hocphan::query()->select('*')->orderBy('khoa', 'asc')->orderBy('tenhocphan', 'asc');

        if ('' !== $filterKhoa && 'Tất cả' !== $filterKhoa) {
            $query->where('khoa', $filterKhoa);
        }

        $dshp = $query->get();

        // Build unique khoa list (from ALL hoc phan, not filtered)
        $excludedKhoa = ['Cao đẳng ko làm', 'Khoa GDTC', 'TTGDQP'];
        $danhSachKhoa = Hocphan::query()->select('khoa')
            ->whereNotNull('khoa')
            ->where('khoa', '!=', '')
            ->whereNotIn('khoa', $excludedKhoa)
            ->distinct()
            ->orderBy('khoa', 'asc')
            ->pluck('khoa')
            ->toArray();

        // Precompute nội dung counts per học phần
        $hocphanIds = $dshp->pluck('id')->toArray();

        $noiDungCounts = [];
        $noiDungData = [];

        if (!empty($hocphanIds)) {
            $noiDungRaw = DB::table('table_hocphan_noidung')
                ->whereIn('id_hocphan', $hocphanIds)
                ->select('id_hocphan', 'noidung_chuong')
                ->get();

            foreach ($noiDungRaw as $nd) {
                $noiDungCounts[$nd->id_hocphan] = ($noiDungCounts[$nd->id_hocphan] ?? 0) + 1;
                $noiDungData[$nd->id_hocphan][] = $nd->noidung_chuong;
            }
        }

        // Precompute giảng viên list per học phần (all-time)
        $giangVienByHp = [];

        if (!empty($hocphanIds)) {
            $gvRaw = DB::table('table_giangvien')
                ->join('table_lophocphan', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
                ->whereIn('table_lophocphan.id_hocphan', $hocphanIds)
                ->select('table_lophocphan.id_hocphan', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten', 'table_giangvien.phone')
                ->distinct()
                ->get();

            foreach ($gvRaw as $gv) {
                $giangVienByHp[$gv->id_hocphan][] = $gv;
            }
        }

        // Precompute teaching status for current semester
        $dangGiangDay = [];

        if ($nhHienhanh && !empty($hocphanIds)) {
            $teachingRaw = DB::table('table_lophocphan')
                ->whereIn('id_hocphan', $hocphanIds)
                ->where('hocky', ($nhHienhanh->hocky ?? null))
                ->where('namhoc', ($nhHienhanh->id ?? null))
                ->select('id_hocphan')
                ->distinct()
                ->pluck('id_hocphan')
                ->toArray();

            $dangGiangDay = array_flip($teachingRaw);
        }

        return [
            'dshp' => $dshp,
            'nhHienhanh' => $nhHienhanh,
            'danhSachKhoa' => $danhSachKhoa,
            'filterKhoa' => $filterKhoa,
            'noiDungCounts' => $noiDungCounts,
            'noiDungData' => $noiDungData,
            'giangVienByHp' => $giangVienByHp,
            'dangGiangDay' => $dangGiangDay,
        ];
    }

    /**
     * Store new Hoc Phan.
     */
    public function storeHocPhan(CourseUpdateDTO $dto)
    {
        for ($i = 0; $i < count($dto->mahocphan); $i++) {
            $hp = new Hocphan();
            $hp->mahocphan = $dto->mahocphan[$i];
            $hp->tenhocphan = $dto->tenhocphan[$i];
            $hp->soTC = $dto->soTC[$i];
            $hp->save();
        }
    }

    /**
     * Update Ma Hoc Phan.
     */
    public function updateMaHocPhan($id, $mahp)
    {
        if (null == $id || null == $mahp) {
            return;
        }
        DB::update('UPDATE table_hocphan SET mahocphan = ? WHERE id = ?', [$mahp, $id]);
    }

    /**
     * Check if Ma Hoc Phan is unique.
     */
    public function checkUniqueMaHocPhan($mahp)
    {
        $hp = Hocphan::query()->select('*')->where('mahocphan', strtolower($mahp))->count();

        return ($hp > 0) ? 'true' : 'false';
    }

    /**
     * Get data for statistics page.
     */
    public function getStatisticsPageData(?AcademicContextDTO $dto = null)
    {
        // $namhoc = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->orderBy('hienhanh')->get()->toArray();
        // $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();
        $nhHienhanh = \App\Helpers\NamHocHelper::getPreferredNamHoc($dto?->academicYearId, $dto?->semester);

        $dshp = SVlophocphan::query()->selectRaw('SUM(IF(diemchu="A", 1, 0)) AS countA,
                SUM(IF(diemchu="B", 1, 0)) AS countB,SUM(IF(diemchu="C", 1, 0)) AS countC,
                SUM(IF(diemchu="D", 1, 0)) AS countD,SUM(IF(diemchu="F", 1, 0)) AS countF, tenhocphan')
            ->join('table_hocphan', 'hocphan_id', 'table_hocphan.id')
            ->join('table_sinhvien', 'table_svlophocphan.masv', 'table_sinhvien.masv')
            ->where('namhoc', ($nhHienhanh->id ?? null))
            ->where('hocky', ($nhHienhanh->hocky ?? null))
            ->where('is_tn', '0')
            ->groupby('hocphan_id')
            ->get();

        return compact('dshp', 'nhHienhanh');
    }

    /**
     * Get data for Hoc Phan Content page.
     */
    public function getHocPhanContentPageData($id)
    {
        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();

        // Get hoc phan info
        $hocphan = Hocphan::query()->find($id);

        // Get noi dung list
        $danhsachchitiet = DB::select('SELECT * FROM table_hocphan_noidung WHERE id_hocphan=? ORDER BY buoi ASC', [$id]);

        // Get file attachments for each noi dung
        $tailieu = [];

        if (!empty($danhsachchitiet)) {
            $noiDungIds = array_column($danhsachchitiet, 'id');
            $filesRaw = DB::table('table_hocphan_noidung_tailieu')->whereIn('id_noidung', $noiDungIds)->get();

            foreach ($filesRaw as $file) {
                $tailieu[$file->id_noidung][] = $file;
            }
        }

        // Get giảng viên who have taught this course
        $giangVien = DB::table('table_giangvien')
            ->join('table_lophocphan', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->where('table_lophocphan.id_hocphan', $id)
            ->select('table_giangvien.id', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten', 'table_giangvien.email', 'table_giangvien.phone')
            ->distinct()
            ->orderBy('table_giangvien.ten', 'asc')
            ->get();

        // Get teaching history for those lecturers in this course, including student evaluation score
        $teachingHistoryRaw = DB::table('table_lophocphan')
            ->join('table_namhoc_hocky', 'table_lophocphan.namhoc', '=', 'table_namhoc_hocky.id')
            ->leftJoin('table_khaosat_lophocphan', 'table_lophocphan.id', '=', 'table_khaosat_lophocphan.idlop')
            ->where('table_lophocphan.id_hocphan', $id)
            ->select(
                'table_lophocphan.id as id_lophocphan',
                'table_lophocphan.id_gv',
                'table_lophocphan.tenlop',
                'table_lophocphan.hocky',
                'table_namhoc_hocky.nambatdau',
                'table_namhoc_hocky.namketthuc',
                'table_khaosat_lophocphan.diemtrungbinh'
            )
            ->distinct()
            ->orderBy('table_namhoc_hocky.nambatdau', 'desc')
            ->orderBy('table_lophocphan.hocky', 'desc')
            ->orderBy('table_lophocphan.tenlop', 'asc')
            ->get();

        $teachingHistory = [];

        foreach ($teachingHistoryRaw as $th) {
            $teachingHistory[$th->id_gv][] = $th;
        }

        return compact('danhsachchitiet', 'nhHienhanh', 'hocphan', 'giangVien', 'teachingHistory', 'tailieu');
    }

    /**
     * Save/update nội dung giảng dạy for a học phần.
     */
    public function saveHocPhanContent(CourseContentDTO $dto)
    {
        $id = $dto->id;
        $noiDungList = $dto->noidung;
        $idList = $dto->id_noidung;

        // Keep track of which IDs we are retaining to delete the rest
        $retainedIds = [];

        foreach ($noiDungList as $index => $noidung) {
            $noidung = trim($noidung);

            if ('' !== $noidung) {
                $noidungId = $idList[$index] ?? null;

                $data = [
                    'buoi' => $index + 1,
                    'thu_tu' => $index + 1,
                    'noidung_chuong' => $noidung,
                    'mo_ta' => trim($dto->mo_ta[$index] ?? ''),
                    'media_url' => trim($dto->media_url[$index] ?? ''),
                    'ngay_hien_thi' => !empty($dto->ngay_hien_thi[$index]) ? $dto->ngay_hien_thi[$index] : null,
                    'han_hoan_thanh' => !empty($dto->han_hoan_thanh[$index]) ? $dto->han_hoan_thanh[$index] : null,
                    'updated_at' => now(),
                ];

                if ($noidungId) {
                    // Update existing
                    DB::table('table_hocphan_noidung')
                        ->where('id', $noidungId)
                        ->where('id_hocphan', $id)
                        ->update($data);
                    $retainedIds[] = $noidungId;
                } else {
                    // Insert new
                    $data['id_hocphan'] = $id;
                    $data['created_at'] = now();
                    $noidungId = DB::table('table_hocphan_noidung')->insertGetId($data);
                    $retainedIds[] = $noidungId;
                }

                // Handle file uploads for this row
                if (isset($dto->files[$index])) {
                    $files = $dto->files[$index];
                    if (!is_array($files)) {
                        $files = [$files];
                    }

                    foreach ($files as $file) {
                        if ($file instanceof \Illuminate\Http\UploadedFile && $file->isValid()) {
                            $fileName = time() . '_' . $file->getClientOriginalName();
                            $fileSize = $file->getSize();
                            $destinationPath = public_path('uploads/tailieu_noidung');

                            if (!file_exists($destinationPath)) {
                                mkdir($destinationPath, 0755, true);
                            }
                            $file->move($destinationPath, $fileName);

                            DB::table('table_hocphan_noidung_tailieu')->insert([
                                'id_noidung' => $noidungId,
                                'ten_file' => $file->getClientOriginalName(),
                                'duong_dan' => 'uploads/tailieu_noidung/' . $fileName,
                                'kich_thuoc' => $fileSize,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }
                    }
                }
            }
        }

        // Delete rows that were removed in the UI
        if (!empty($retainedIds)) {
            DB::table('table_hocphan_noidung')
                ->where('id_hocphan', $id)
                ->whereNotIn('id', $retainedIds)
                ->delete();
        } else {
            // If all were empty, delete all
            DB::table('table_hocphan_noidung')->where('id_hocphan', $id)->delete();
        }
    }

    /**
     * Reorder lessons via AJAX drag-drop.
     */
    public function updateLessonOrder(int $hocphanId, array $order): bool
    {
        foreach ($order as $position => $noidungId) {
            DB::table('table_hocphan_noidung')
                ->where('id', $noidungId)
                ->where('id_hocphan', $hocphanId)
                ->update([
                    'thu_tu' => $position + 1,
                    'buoi' => $position + 1,
                    'updated_at' => now(),
                ]);
        }
        return true;
    }

    /**
     * Delete a single attachment file.
     */
    public function deleteLessonAttachment(int $id): bool
    {
        $file = DB::table('table_hocphan_noidung_tailieu')->where('id', $id)->first();
        if ($file) {
            $filePath = public_path($file->duong_dan);
            if (file_exists($filePath)) {
                @unlink($filePath);
            }
            DB::table('table_hocphan_noidung_tailieu')->where('id', $id)->delete();
            return true;
        }
        return false;
    }

    /**
     * Get data for Survey Result page.
     */
    public function getSurveyResultPageData(?AcademicContextDTO $dto = null)
    {
        $namhoc = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->orderBy('hienhanh')->get()->toArray();
        $nhHienhanh = \App\Helpers\NamHocHelper::getPreferredNamHoc($dto?->academicYearId, $dto?->semester);

        //TONG SO SINH VIEN LAM KHAO SAT
        $soluong = DB::select('SELECT DISTINCT (masv) FROM table_khaosat_hocphan ');

        //LAY TAT CA HOC PHAN CUA IT
        $hocphanIts = "SELECT DISTINCT(hocphan_id) FROM table_svlophocphan WHERE masv LIKE '17IT044' AND hocphan_id NOT IN (33, 18, 8, 63, 50, 11, 166, 167) ";
        $hocphanIt = DB::select("SELECT DISTINCT(a.hocphan_id), b.tenhocphan FROM table_svlophocphan AS a, table_hocphan AS b WHERE a.hocphan_id = b.id AND a.masv LIKE '17IT044' AND hocphan_id NOT IN (33, 18, 8, 63, 50, 11, 166, 167)");

        //LAY TAT CA HOC PHAN CUA BA
        $hocphanBa = DB::select("SELECT DISTINCT(hocphan_id), b.tenhocphan FROM table_svlophocphan AS a, table_hocphan AS b WHERE a.hocphan_id = b.id AND a.masv LIKE '17BA053' AND hocphan_id NOT IN (33, 18, 8, 63, 50, 11, 166, 167)");
        $hocphanBas = "SELECT DISTINCT(hocphan_id) FROM table_svlophocphan WHERE masv LIKE '17BA053' AND hocphan_id NOT IN (33, 18, 8, 63, 50, 11, 166, 167) ";

        //TONG SINH VIEN
        $tongsinhvien = DB::select('SELECT DISTINCT (masv) FROM table_sinhvien WHERE masv NOT IN (SELECT masv FROM table_hocvu_ketqua) AND lopsh_id != 0');

        //TONG LOP SINH HOAT
        $tonglop = DB::select('SELECT tenlop FROM table_lopsh WHERE id != 0');

        //KHONG CAN THIET
        $khongcanIt = DB::select('SELECT COUNT(a.hocphan_id) AS count, a.*, b.tenhocphan FROM table_khaosat_hocphan AS a, table_hocphan AS b WHERE a.hocphan_id = b.id  AND a.level = 0 AND a.hocphan_id IN(' . $hocphanIts . ') GROUP BY a.hocphan_id');
        $khongcanBa = DB::select('SELECT COUNT(a.hocphan_id) AS count, a.*, b.tenhocphan FROM table_khaosat_hocphan AS a, table_hocphan AS b WHERE a.hocphan_id = b.id  AND a.level = 0 AND a.hocphan_id IN(' . $hocphanBas . ') GROUP BY a.hocphan_id');

        //CAN THIET
        $canIt = DB::select('SELECT COUNT(a.hocphan_id) AS count, a.*, b.tenhocphan FROM table_khaosat_hocphan AS a, table_hocphan AS b WHERE a.hocphan_id = b.id  AND a.level = 1 AND a.hocphan_id IN(' . $hocphanIts . ') GROUP BY a.hocphan_id');
        $canBa = DB::select('SELECT COUNT(a.hocphan_id) AS count, a.*, b.tenhocphan FROM table_khaosat_hocphan AS a, table_hocphan AS b WHERE a.hocphan_id = b.id  AND a.level = 1 AND a.hocphan_id IN(' . $hocphanBas . ') GROUP BY a.hocphan_id');

        //RAT CAN THIET
        $ratcanIt = DB::select('SELECT COUNT(a.hocphan_id) AS count, a.*, b.tenhocphan FROM table_khaosat_hocphan AS a, table_hocphan AS b WHERE a.hocphan_id = b.id  AND a.level = 2 AND a.hocphan_id IN(' . $hocphanIts . ') GROUP BY a.hocphan_id');
        $ratcanBa = DB::select('SELECT COUNT(a.hocphan_id) AS count, a.*, b.tenhocphan FROM table_khaosat_hocphan AS a, table_hocphan AS b WHERE a.hocphan_id = b.id  AND a.level = 2 AND a.hocphan_id IN(' . $hocphanBas . ') GROUP BY a.hocphan_id');

        return [
            'soluong' => $soluong,
            'tongsinhvien' => $tongsinhvien,
            'tonglop' => $tonglop,
            'nhHienhanh' => $nhHienhanh,
            'namhoc' => $namhoc,
            'khongcan_it' => $khongcanIt,
            'can_it' => $canIt,
            'ratcan_it' => $ratcanIt,
            'khongcan_ba' => $khongcanBa,
            'can_ba' => $canBa,
            'ratcan_ba' => $ratcanBa,
            'hocphan_it' => $hocphanIt,
            'hocphan_ba' => $hocphanBa,
        ];
    }

    /**
     * Get data for Survey Result Detail page.
     */
    public function getSurveyResultDetailPageData(?AcademicContextDTO $dto = null)
    {
        $namhoc = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->orderBy('hienhanh')->get()->toArray();
        $nhHienhanh = \App\Helpers\NamHocHelper::getPreferredNamHoc($dto?->academicYearId, $dto?->semester);

        //TONG SO SINH VIEN LAM KHAO SAT
        $soluong = DB::select('SELECT DISTINCT (masv) FROM table_khaosat_hocphan ');

        //LAY TAT CA HOC PHAN CUA IT
        $hocphanIts = "SELECT DISTINCT(hocphan_id) FROM table_svlophocphan WHERE masv LIKE '17IT044' AND hocphan_id NOT IN (33, 18, 8, 63, 50, 11, 166, 167) ";
        $hocphanIt = DB::select("SELECT DISTINCT(a.hocphan_id), b.tenhocphan FROM table_svlophocphan AS a, table_hocphan AS b WHERE a.hocphan_id = b.id AND a.masv LIKE '17IT044' AND hocphan_id NOT IN (33, 18, 8, 63, 50, 11, 166, 167)");

        //LAY TAT CA HOC PHAN CUA BA
        $hocphanBa = DB::select("SELECT DISTINCT(hocphan_id), b.tenhocphan FROM table_svlophocphan AS a, table_hocphan AS b WHERE a.hocphan_id = b.id AND a.masv LIKE '17BA053' AND hocphan_id NOT IN (33, 18, 8, 63, 50, 11, 166, 167)");
        $hocphanBas = "SELECT DISTINCT(hocphan_id) FROM table_svlophocphan WHERE masv LIKE '17BA053' AND hocphan_id NOT IN (33, 18, 8, 63, 50, 11, 166, 167) ";

        //TONG SINH VIEN
        $tongsinhvien = DB::select('SELECT DISTINCT (masv) FROM table_sinhvien WHERE masv NOT IN (SELECT masv FROM table_hocvu_ketqua) AND lopsh_id != 0');

        //TONG LOP SINH HOAT
        $tonglop = DB::select('SELECT tenlop FROM table_lopsh WHERE id != 0');

        //KHONG CAN THIET
        $khongcan = DB::select('SELECT DISTINCT a.masv, a.hocphan_id, a.*, b.tenhocphan FROM table_khaosat_hocphan AS a, table_hocphan AS b WHERE a.hocphan_id = b.id  AND a.level = 0');
        $khongcanIt = DB::select('SELECT COUNT(a.hocphan_id) AS count, a.*, b.tenhocphan FROM table_khaosat_hocphan AS a, table_hocphan AS b WHERE a.hocphan_id = b.id  AND a.level = 0 AND a.hocphan_id IN(' . $hocphanIts . ') GROUP BY a.hocphan_id');
        $khongcanBa = DB::select('SELECT COUNT(a.hocphan_id) AS count, a.*, b.tenhocphan FROM table_khaosat_hocphan AS a, table_hocphan AS b WHERE a.hocphan_id = b.id  AND a.level = 0 AND a.hocphan_id IN(' . $hocphanBas . ') GROUP BY a.hocphan_id');

        //CAN THIET
        $can = DB::select('SELECT a.*, b.tenhocphan FROM table_khaosat_hocphan AS a, table_hocphan AS b WHERE a.hocphan_id = b.id   AND a.level = 1');
        $canIt = DB::select('SELECT COUNT(a.hocphan_id) AS count, a.*, b.tenhocphan FROM table_khaosat_hocphan AS a, table_hocphan AS b WHERE a.hocphan_id = b.id  AND a.level = 1 AND a.hocphan_id IN(' . $hocphanIts . ') GROUP BY a.hocphan_id');
        $canBa = DB::select('SELECT COUNT(a.hocphan_id) AS count, a.*, b.tenhocphan FROM table_khaosat_hocphan AS a, table_hocphan AS b WHERE a.hocphan_id = b.id  AND a.level = 1 AND a.hocphan_id IN(' . $hocphanBas . ') GROUP BY a.hocphan_id');

        //RAT CAN THIET
        $ratcan = DB::select('SELECT a.*, b.tenhocphan FROM table_khaosat_hocphan AS a, table_hocphan AS b WHERE a.hocphan_id = b.id   AND a.level = 2');
        $ratcanIt = DB::select('SELECT COUNT(a.hocphan_id) AS count, a.*, b.tenhocphan FROM table_khaosat_hocphan AS a, table_hocphan AS b WHERE a.hocphan_id = b.id  AND a.level = 2 AND a.hocphan_id IN(' . $hocphanIts . ') GROUP BY a.hocphan_id');
        $ratcanBa = DB::select('SELECT COUNT(a.hocphan_id) AS count, a.*, b.tenhocphan FROM table_khaosat_hocphan AS a, table_hocphan AS b WHERE a.hocphan_id = b.id  AND a.level = 2 AND a.hocphan_id IN(' . $hocphanBas . ') GROUP BY a.hocphan_id');

        return [
            'soluong' => $soluong,
            'tongsinhvien' => $tongsinhvien,
            'tonglop' => $tonglop,
            'nhHienhanh' => $nhHienhanh,
            'namhoc' => $namhoc,
            'khongcan_it' => $khongcanIt,
            'can_it' => $canIt,
            'ratcan_it' => $ratcanIt,
            'khongcan_ba' => $khongcanBa,
            'can_ba' => $canBa,
            'ratcan_ba' => $ratcanBa,
            'hocphan_it' => $hocphanIt,
            'hocphan_ba' => $hocphanBa,
            'khongcan' => $khongcan,
            'can' => $can,
            'ratcan' => $ratcan,
        ];
    }

    /**
     * Get data for Class Statistics page.
     */
    public function getClassStatisticsPageData(CourseQueryDTO $dto)
    {
        $namhoc = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->orderBy('hienhanh')->get()->toArray();
        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();

        if (isset($dto->namhoc) && '' != $dto->namhoc) {
            if (isset($nhHienhanh)) { $nhHienhanh['id'] = $dto->namhoc; }
        }

        if (isset($dto->hocky) && '' != $dto->hocky) {
            if (isset($nhHienhanh)) { $nhHienhanh['hocky'] = $dto->hocky; }
        }

        return compact('namhoc', 'nhHienhanh');
    }
}
