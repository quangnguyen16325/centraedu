<?php

namespace App\Services\Center;

use App\Constants\CenterProgramConstants;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ProgramImportService
{
    /**
     * Import programs from rows of Excel/CSV data.
     *
     * @param array $rows
     * @param string $createdBy
     *
     * @return array
     */
    public function importPrograms(array $rows, string $createdBy): array
    {
        $programTree = $this->parseProgramImportRows($rows);

        if (empty($programTree)) {
            return [
                'programs' => 0,
                'subjects' => 0,
                'lessons' => 0,
            ];
        }

        return $this->importFullProgramTree($programTree, $createdBy);
    }

    /**
     * Parse raw rows into hierarchical program tree.
     *
     * @param array $rows
     *
     * @return array
     */
    private function parseProgramImportRows(array $rows): array
    {
        $programs = [];
        $currentProgIndex = -1;
        $currentSubjIndex = -1;
        $currentSessIndex = -1;

        for ($i = 1; $i < count($rows); $i++) {
            $row = $rows[$i];
            $tenKhoaHoc = trim((string)($row[1] ?? ''));
            $monHoc = trim((string)($row[9] ?? ''));
            $giaoTrinh = trim((string)($row[10] ?? ''));
            $baiHoc = trim((string)($row[11] ?? ''));
            $tenVideo = trim((string)($row[12] ?? ''));
            $linkVideo = trim((string)($row[13] ?? ''));
            $motaVideo = trim((string)($row[14] ?? ''));
            $convert = trim((string)($row[15] ?? ''));
            $preview = trim((string)($row[16] ?? ''));

            if ('' !== $tenKhoaHoc) {
                $programs[] = [
                    'info' => [
                        'ten' => $tenKhoaHoc,
                        'tac_gia' => trim((string)($row[2] ?? '')),
                        'thumbnail' => trim((string)($row[3] ?? '')),
                        'muc_tieu' => trim((string)($row[4] ?? '')),
                        'mota' => trim((string)($row[5] ?? '')),
                        'danh_muc' => trim((string)($row[6] ?? '')),
                        'quy_dinh_dang_ky' => trim((string)($row[7] ?? '')),
                        'dieu_kien_tot_nghiep' => trim((string)($row[8] ?? '')),
                    ],
                    'subjects' => [],
                ];
                $currentProgIndex = count($programs) - 1;
                $currentSubjIndex = -1;
                $currentSessIndex = -1;
            }

            if ($currentProgIndex < 0) {
                continue;
            }

            if ('' !== $monHoc) {
                $programs[$currentProgIndex]['subjects'][] = [
                    'ten_monhoc' => $monHoc,
                    'giao_trinh' => $giaoTrinh,
                    'sessions' => [],
                ];
                $currentSubjIndex = count($programs[$currentProgIndex]['subjects']) - 1;
                $currentSessIndex = -1;
            }

            if ($currentSubjIndex < 0 && ('' !== $baiHoc || '' !== $tenVideo || '' !== $linkVideo)) {
                $defaultSubjName = $programs[$currentProgIndex]['info']['ten'] ?: 'Môn học chính';
                $programs[$currentProgIndex]['subjects'][] = [
                    'ten_monhoc' => $defaultSubjName,
                    'giao_trinh' => $giaoTrinh,
                    'sessions' => [],
                ];
                $currentSubjIndex = count($programs[$currentProgIndex]['subjects']) - 1;
                $currentSessIndex = -1;
            }

            if ($currentSubjIndex < 0) {
                continue;
            }

            if ('' !== $baiHoc) {
                $programs[$currentProgIndex]['subjects'][$currentSubjIndex]['sessions'][] = [
                    'title' => $baiHoc,
                    'videos' => [],
                ];
                $currentSessIndex = count($programs[$currentProgIndex]['subjects'][$currentSubjIndex]['sessions']) - 1;
            }

            if ($currentSessIndex < 0 && ('' !== $tenVideo || '' !== $linkVideo)) {
                $programs[$currentProgIndex]['subjects'][$currentSubjIndex]['sessions'][] = [
                    'title' => 'Buổi 1',
                    'videos' => [],
                ];
                $currentSessIndex = count($programs[$currentProgIndex]['subjects'][$currentSubjIndex]['sessions']) - 1;
            }

            if ($currentSessIndex >= 0 && ('' !== $tenVideo || '' !== $linkVideo)) {
                $programs[$currentProgIndex]['subjects'][$currentSubjIndex]['sessions'][$currentSessIndex]['videos'][] = [
                    'name' => $tenVideo,
                    'url' => $linkVideo,
                    'mota' => $motaVideo,
                    'convert' => $convert,
                    'preview' => $preview,
                ];
            }
        }

        return $programs;
    }

    /**
     * Import structured program tree into database.
     *
     * @param array $programTree
     * @param string $createdBy
     *
     * @return array
     */
    private function importFullProgramTree(array $programTree, string $createdBy): array
    {
        $progCount = 0;
        $subjCount = 0;
        $lessonCount = 0;

        DB::transaction(function () use ($programTree, $createdBy, &$progCount, &$subjCount, &$lessonCount) {
            foreach ($programTree as $prog) {
                $info = $prog['info'];
                $categoryId = $this->resolveProgramCategoryId($info['danh_muc'] ?? null);

                $programData = [
                    'ten' => $info['ten'],
                    'tac_gia' => $info['tac_gia'],
                    'thumbnail' => $info['thumbnail'],
                    'muc_tieu' => $info['muc_tieu'],
                    'mota' => $info['mota'],
                    'tags' => '',
                    'quy_dinh_dang_ky' => $info['quy_dinh_dang_ky'],
                    'dieu_kien_tot_nghiep' => $info['dieu_kien_tot_nghiep'],
                    'trang_thai' => CenterProgramConstants::STATUS_ARCHIVED,
                    'created_by' => $createdBy,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                if (Schema::hasColumn(CenterProgramConstants::TABLE, 'category_id')) {
                    $programData['category_id'] = $categoryId;
                }

                $programId = (int)DB::table(CenterProgramConstants::TABLE)->insertGetId($programData);
                $progCount++;

                $totalSessionsInProg = 0;
                $subjectOrder = 1;

                foreach ($prog['subjects'] as $subj) {
                    $subjCount++;
                    $tenMonHoc = $subj['ten_monhoc'];
                    $giaoTrinh = $subj['giao_trinh'];
                    $sessionsList = $subj['sessions'];

                    $subjectRow = DB::table('table_center_monhoc')
                        ->where('ten_monhoc', $tenMonHoc)
                        ->first();

                    if ($subjectRow) {
                        $monhocId = (int)$subjectRow->id;
                    } else {
                        $maMonHoc = $this->generateUniqueSubjectCode($tenMonHoc);
                        $monhocId = (int)DB::table('table_center_monhoc')->insertGetId([
                            'ma_monhoc' => $maMonHoc,
                            'ten_monhoc' => $tenMonHoc,
                            'giao_trinh_files' => $giaoTrinh,
                            'is_active' => 1,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }

                    $sessionsJsonArray = [];

                    foreach ($sessionsList as $sess) {
                        $comps = [];

                        foreach ($sess['videos'] as $video) {
                            $lessonCount++;
                            $isConvert = in_array(strtolower(trim($video['convert'] ?? '')), ['x', '1', 'true', 'yes', 'on'], true);
                            $isPreview = in_array(strtolower(trim($video['preview'] ?? '')), ['x', '1', 'true', 'yes', 'on'], true);

                            $videoUrl = $video['url'];
                            $videoName = !empty($video['name']) ? $video['name'] : ($videoUrl ? basename($videoUrl) : 'Video bài giảng');

                            if (!empty($videoUrl)) {
                                $existingLecture = DB::table('table_center_baigiang')
                                    ->where('url', $videoUrl)
                                    ->where('ten', $videoName)
                                    ->where('loai', 'video')
                                    ->first();

                                if ($existingLecture) {
                                    $lectureId = (int)$existingLecture->id;

                                    if (!$existingLecture->monhoc_id) {
                                        DB::table('table_center_baigiang')->where('id', $lectureId)->update(['monhoc_id' => $monhocId]);
                                    }
                                } else {
                                    $lectureId = (int)DB::table('table_center_baigiang')->insertGetId([
                                        'ten' => $videoName,
                                        'mo_ta' => $video['mota'] ?? '',
                                        'loai' => 'video',
                                        'url' => $videoUrl,
                                        'duration_seconds' => 0,
                                        'monhoc_id' => $monhocId,
                                        'is_active' => 1,
                                        'created_by' => $createdBy,
                                        'storage_type' => 'public',
                                        'hls_status' => $isConvert ? 'pending' : null,
                                        'created_at' => now(),
                                        'updated_at' => now(),
                                    ]);
                                }
                            } else {
                                $lectureId = 0;
                            }

                            $comps[] = [
                                'type' => 'video',
                                'name' => $videoName,
                                'sourceId' => (string)$lectureId,
                                'url' => $videoUrl,
                                'cho_phep_xem_truoc' => $isPreview,
                            ];
                        }

                        $sessionsJsonArray[] = [
                            'title' => $sess['title'],
                            'comps' => $comps,
                        ];
                    }

                    $sessionsJsonStr = json_encode($sessionsJsonArray, JSON_UNESCAPED_UNICODE);
                    $totalSessionsInProg += count($sessionsJsonArray);

                    DB::table('table_center_monhoc')
                        ->where('id', $monhocId)
                        ->update([
                            'sessions_json' => $sessionsJsonStr,
                            'giao_trinh_files' => $giaoTrinh ?: DB::raw('giao_trinh_files'),
                            'updated_at' => now(),
                        ]);

                    DB::table('table_center_program_hocphan')->updateOrInsert(
                        [
                            'program_id' => $programId,
                            'id_hocphan' => $monhocId,
                        ],
                        [
                            'thu_tu' => $subjectOrder,
                            'bat_buoc' => 1,
                            'sessions_json' => $sessionsJsonStr,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]
                    );

                    $subjectOrder++;
                }

                if ($totalSessionsInProg > 0 && Schema::hasColumn(CenterProgramConstants::TABLE, 'so_buoi_hoc')) {
                    DB::table(CenterProgramConstants::TABLE)
                        ->where('id', $programId)
                        ->update(['so_buoi_hoc' => $totalSessionsInProg]);
                }
            }
        });

        return [
            'programs' => $progCount,
            'subjects' => $subjCount,
            'lessons' => $lessonCount,
        ];
    }

    /**
     * Resolve category ID by category name.
     *
     * @param string|null $categoryName
     *
     * @return int|null
     */
    private function resolveProgramCategoryId(?string $categoryName): ?int
    {
        $name = trim((string)$categoryName);

        if ('' === $name) {
            return null;
        }

        if (Schema::hasTable('table_center_category')) {
            $cat = DB::table('table_center_category')
                ->where('ten', $name)
                ->orWhere('slug', Str::slug($name))
                ->first();

            if ($cat) {
                return (int)$cat->id;
            }

            return (int)DB::table('table_center_category')->insertGetId([
                'ten' => $name,
                'slug' => Str::slug($name),
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return null;
    }

    /**
     * Generate unique subject code.
     *
     * @param string $name
     *
     * @return string
     */
    private function generateUniqueSubjectCode(string $name): string
    {
        $slug = Str::slug($name);
        $words = array_filter(explode('-', $slug));
        $initials = '';

        foreach ($words as $w) {
            $initials .= strtoupper($w[0] ?? '');
        }

        if (strlen($initials) < 2) {
            $initials = 'MH';
        }

        $baseCode = $initials . '_' . date('ym');
        $code = $baseCode;
        $counter = 1;

        while (DB::table('table_center_monhoc')->where('ma_monhoc', $code)->exists()) {
            $code = $baseCode . '_' . $counter;
            $counter++;
        }

        return $code;
    }
}
