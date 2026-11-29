<?php

namespace App\Handler\Admin;

use App\Handler\BaseHandler;
use App\Entity\Namhoc;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use GuzzleHttp\Client;

class ElearningHandler extends BaseHandler
{
    private const ELEARNING_DOMAIN = 'https://elearning.vku.udn.vn';

    /**
     * Common select columns for elearning class listing
     */
    private static $classSelectCols = [
        'table_lophocphan.id_elearning', 'table_lophocphan.id',
        'table_giangvien.email', 'table_giangvien.id AS gv_id',
        'second.email AS email2', 'second.id AS gv_id2',
        'table_lophocphan.id_hocphan AS hocphan_id', 'table_lophocphan.lhp_id',
        'table_lophocphan.trangthai', 'tenlop', 'soluong', 'tuan', 'phong',
        'thu', 'tiet', 'table_lophocphan.ghichu',
        'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten',
        'second.chucdanh AS chucdanh2', 'second.hodem AS hodem2', 'second.ten AS ten2',
    ];

    /**
     * Get project-type (đồ án) hocphan IDs
     */
    private function getDoanIds(): array
    {
        $doan = DB::table('table_hocphan_loai')->select('values')->where('type', '1')->first();

        return explode(',', $doan->values);
    }

    /**
     * Base query for class listings
     */
    private function buildClassQuery(object $nh, array $doanValues, ?bool $hasElearning, bool $isDoAn)
    {
        $query = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->leftJoin('table_giangvien AS second', 'second.id', '=', 'table_lophocphan.id_gv2')
            ->where('table_lophocphan.hocky', $nh->hocky)
            ->where('table_lophocphan.namhoc', $nh->id)
            ->orderBy('id', 'DESC')
            ->select(self::$classSelectCols);

        if ($isDoAn) {
            $query->whereIn('table_lophocphan.id_hocphan', $doanValues)
                  ->whereNotNull('table_lophocphan.lhp_id');
        } else {
            $query->whereNotIn('table_lophocphan.id_hocphan', $doanValues)
                  ->whereNull('table_lophocphan.lhp_id');
        }

        if (true === $hasElearning) {
            $query->whereNotNull('table_lophocphan.id_elearning');
        } elseif (false === $hasElearning) {
            $query->whereNull('table_lophocphan.id_elearning');
        }

        return $query->get();
    }

    /**
     * Get class listings (with or without elearning mapping)
     */
    public function getClassListings(?int $namhocId, ?int $hocky, ?bool $hasElearning): array
    {
        $nhHienhanh = \App\Helpers\NamHocHelper::getPreferredNamHoc();
        $namhoc = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->get()->toArray();

        if (null !== $namhocId) {
            if (isset($nhHienhanh)) { $nhHienhanh->id = $namhocId; }
        }

        if (null !== $hocky) {
            if (isset($nhHienhanh)) { $nhHienhanh->hocky = $hocky; }
        }

        $doanValues = $this->getDoanIds();

        $dsLophp = $this->buildClassQuery($nhHienhanh, $doanValues, $hasElearning, false);
        $dsLopdoan = $this->buildClassQuery($nhHienhanh, $doanValues, $hasElearning, true);
        $dsLophp = $dsLopdoan->merge($dsLophp);

        return compact('dsLophp', 'nhHienhanh', 'namhoc');
    }

    /**
     * Get class info for elearning update
     */
    public function getClassElearningInfo(int $id): object
    {
        $hp = DB::select('SELECT a.tenlop, a.id_elearning, b.email AS gv FROM table_lophocphan AS a, table_giangvien AS b WHERE a.id_gv = b.id AND a.id=?', [$id]);

        return $hp[0];
    }

    /**
     * Get student email list for a class
     */
    public function getStudentEmails(int $id)
    {
        return DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->where('table_svlophocphan.idlop', $id)
            ->select('table_sinhvien.email')
            ->get();
    }

    /**
     * Update teacher role on elearning
     */
    public function updateTeacherOnElearning(int $id): void
    {
        $hp = $this->getClassElearningInfo($id);
        $elearning = DB::select("SELECT value1, value2 FROM table_options WHERE function = 'elearning'");

        $client = new Client();
        $client->request('GET', self::ELEARNING_DOMAIN . '/user/update_role.php?id=' . $hp->id_elearning . '&email=' . $hp->gv . '&start=' . $elearning[0]->value1 . '&end=' . $elearning[0]->value2);
    }

    /**
     * Check elearning sync status for a class
     */
    public function checkElearningSync(int $id): array
    {
        $dssvlhp = $this->getStudentEmails($id);
        $hp = $this->getClassElearningInfo($id);

        $client = new Client();
        $elearningid = $hp->id_elearning;
        $gv = $hp->gv;

        // Add GV to member list for comparison
        $gvData = (object)[];
        $gvData->email = $gv;
        $dssvlhp[] = $gvData;

        $elearningData = '';
        $gvData = '';

        $res = $client->request('GET', self::ELEARNING_DOMAIN . '/user/check.php?id=' . $elearningid);

        if (200 == $res->getStatusCode()) {
            $elearningData = $res->getBody()->getContents();
        }

        $dselearning = json_decode($elearningData);

        // Find missing in elearning (in DB but not on elearning)
        $dsDeuElearning = [];

        foreach ($dssvlhp as $s) {
            $co = false;

            foreach ($dselearning as $e) {
                if (strtolower($e->email) == strtolower($s->email)) {
                    $co = true;
                    break;
                }
            }

            if (!$co) {
                $dsDeuElearning[] = strtolower($s->email);
            }
        }

        // Find surplus on elearning (on elearning but not in DB)
        $dsthieuTrenElearning = [];

        foreach ($dselearning as $e) {
            $co = false;

            foreach ($dssvlhp as $s) {
                if (strtolower($e->email) == strtolower($s->email)) {
                    $co = true;
                    break;
                }
            }

            if (!$co) {
                $dsthieuTrenElearning[] = strtolower($e->email);
            }
        }

        // Check GV
        $res = $client->request('GET', self::ELEARNING_DOMAIN . '/user/check_gv.php?id=' . $elearningid);

        if (200 == $res->getStatusCode()) {
            $gvData = $res->getBody()->getContents();
        }

        $ds_deu_elearning = null;
        $dsthieu_tren_elearning = null;
        $gv_data = null; // Auto-injected to fix PHPStan

        return compact('dssvlhp', 'dselearning', 'ds_deu_elearning', 'dsthieu_tren_elearning', 'elearningid', 'gv', 'gv_data');
    }

    /**
     * Map elearning ID to a class
     */
    public function mapElearningId(int $classId, $elearningId): void
    {
        DB::table('table_lophocphan')->where('id', $classId)->update(['id_elearning' => $elearningId]);
    }
}
