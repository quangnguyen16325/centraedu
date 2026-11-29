<?php

namespace App\Services\Center;

use App\Constants\CenterQuestionBankConstants;
use App\Repository\Center\GvCenterQuestionBankRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class GvCenterQuestionBankService
{
    public function __construct(
        private readonly GvCenterQuestionBankRepository $repository,
        private readonly GroupQuestionMediaService $groupQuestionMediaService,
        private readonly CenterQuestionPayloadNormalizerService $questionPayloadNormalizerService
    ) {
    }

    /**
     * Get question bank view data for teacher portal.
     *
     * @param array $ctx
     * @param array $filters
     *
     * @return array
     */
    public function getQuestionBankViewData(array $ctx, array $filters = []): array
    {
        $tab = $filters['tab'] ?? 'single';

        if ('group' === $tab) {
            $viewData = $this->repository->getQuestionGroupsViewData($ctx, $filters);
            $viewData['activeTab'] = 'group';
            $viewData['groupQuestionsCount'] = $viewData['totalGroups'] ?? 0;
            $viewData['singleQuestionsCount'] = $this->repository->getSingleQuestionsCount($ctx, $filters);

            return $viewData;
        }

        $viewData = $this->repository->getQuestionBankViewData($ctx, $filters);
        $viewData['activeTab'] = 'single';
        $viewData['singleQuestionsCount'] = $viewData['totalQ'] ?? 0;
        $viewData['groupQuestionsCount'] = $this->repository->getQuestionGroupsCount($ctx, $filters);

        return $viewData;
    }

    /**
     * Get question bank item detail.
     *
     * @param array $ctx
     * @param int $id
     *
     * @return array|null
     */
    public function getQuestionBankDetail(array $ctx, int $id): ?array
    {
        $q = $this->repository->getQuestionBankDetail($id);

        if (!$q) {
            return null;
        }

        $gv = $ctx['gv'] ?? null;
        $teacherIdentifiers = array_values(array_filter([
            $gv->email ?? null,
            $gv->username ?? null,
            $gv->ma_gv ?? null,
            session('emailgv'),
        ]));

        $optionsList = [];
        $dung = strtoupper(trim((string)($q->dap_an_dung ?? '')));
        $optionsData = null;

        if (!empty($q->options_json)) {
            $optionsData = is_string($q->options_json) ? json_decode($q->options_json, true) : $q->options_json;
        }

        if (is_array($optionsData) && isset($optionsData[0])) {
            foreach ($optionsData as $optItem) {
                if (!is_array($optItem)) {
                    continue;
                }

                $label = (string)($optItem['label'] ?? ($optItem['key'] ?? ''));
                $text = (string)($optItem['text'] ?? ($optItem['content'] ?? ''));
                $isCorrect = !empty($optItem['is_correct']) || ('' !== $dung && strtoupper($label) === $dung);
                $optImage = !empty($optItem['image']) ? $this->resolveMediaUrl((string)$optItem['image']) : null;

                $optionsList[] = [
                    'key' => $label,
                    'text' => $text,
                    'text_html' => render_safe_html($text),
                    'is_correct' => $isCorrect,
                    'image' => $optImage,
                ];
            }
        } else {
            foreach (['A' => $q->dap_an_a, 'B' => $q->dap_an_b, 'C' => $q->dap_an_c, 'D' => $q->dap_an_d] as $key => $val) {
                if (null !== $val && '' !== trim((string)$val)) {
                    $optionsList[] = [
                        'key' => $key,
                        'text' => $val,
                        'text_html' => render_safe_html($val),
                        'is_correct' => ($dung === $key),
                        'image' => null,
                    ];
                }
            }
        }

        $questionTypeLabels = CenterQuestionBankConstants::QUESTION_TYPE_LABELS;
        $difficultyLabels = CenterQuestionBankConstants::DIFFICULTY_LABELS;

        $audioUrl = null;
        $imageUrl = null;
        $videoUrl = null;
        $fileUrl = null;

        if (is_array($optionsData) && !isset($optionsData[0])) {
            if (!empty($optionsData['audio'])) {
                $audioUrl = (string)$optionsData['audio'];
            } elseif (!empty($optionsData['baigiang_id'])) {
                $bg = DB::table('table_center_baigiang')->find((int)$optionsData['baigiang_id']);

                if ($bg && !empty($bg->file_path)) {
                    $audioUrl = (string)$bg->file_path;
                }
            }

            if (!empty($optionsData['sample_audio'])) {
                $audioUrl = $audioUrl ?: (string)$optionsData['sample_audio'];
            } elseif (!empty($optionsData['sample_baigiang_id'])) {
                $bg = DB::table('table_center_baigiang')->find((int)$optionsData['sample_baigiang_id']);

                if ($bg && !empty($bg->file_path)) {
                    $audioUrl = $audioUrl ?: (string)$bg->file_path;
                }
            }

            if (!empty($optionsData['image'])) {
                $imageUrl = (string)$optionsData['image'];
            }

            if (!empty($optionsData['video'])) {
                $videoUrl = (string)$optionsData['video'];
            }
        }

        $rawMedia = $q->media_file ?: ($q->file_dinh_kem ?: null);

        if (!empty($rawMedia)) {
            $resolvedMedia = $this->resolveMediaUrl((string)$rawMedia);
            $ext = strtolower(pathinfo((string)$rawMedia, PATHINFO_EXTENSION));

            if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'], true)) {
                $imageUrl = $imageUrl ?: $resolvedMedia;
            } elseif (in_array($ext, ['mp3', 'wav', 'ogg', 'm4a'], true)) {
                $audioUrl = $audioUrl ?: $resolvedMedia;
            } elseif (in_array($ext, ['mp4', 'webm', 'ogv'], true)) {
                $videoUrl = $videoUrl ?: $resolvedMedia;
            } else {
                $fileUrl = $resolvedMedia;
            }
        }

        $resolvedAudioUrl = $audioUrl ? $this->resolveMediaUrl($audioUrl) : null;
        $resolvedImageUrl = $imageUrl ? $this->resolveMediaUrl($imageUrl) : null;
        $resolvedVideoUrl = $videoUrl ? $this->resolveMediaUrl($videoUrl) : null;

        $mediaUrl = null;
        $mediaType = null;

        if ($resolvedVideoUrl) {
            $mediaUrl = $resolvedVideoUrl;
            $mediaType = 'video';
        } elseif ($resolvedAudioUrl) {
            $mediaUrl = $resolvedAudioUrl;
            $mediaType = 'audio';
        } elseif ($resolvedImageUrl) {
            $mediaUrl = $resolvedImageUrl;
            $mediaType = 'image';
        } elseif ($fileUrl) {
            $mediaUrl = $fileUrl;
            $mediaType = 'file';
        }

        return [
            'id' => (int)$q->id,
            'noi_dung' => (string)($q->noi_dung ?? ''),
            'noi_dung_html' => render_safe_html($q->noi_dung ?? ''),
            'monhoc_id' => $q->monhoc_id ? (int)$q->monhoc_id : null,
            'ten_monhoc' => (string)($q->ten_monhoc ?? 'Chung'),
            'group_id' => $q->group_id ? (int)$q->group_id : null,
            'ten_nhom' => (string)($q->ten_nhom ?? ''),
            'chuong' => (string)($q->chuong ?? ''),
            'category_id' => $q->category_id ? (int)$q->category_id : null,
            'category_name' => (string)($q->category_name ?? ''),
            'tag' => (string)($q->tag ?? ''),
            'mo_ta' => (string)($q->mo_ta ?? ''),
            'parent_id' => $q->parent_id ? (int)$q->parent_id : null,
            'is_public' => isset($q->is_public) ? (int)$q->is_public : 1,
            'options_json' => $q->options_json ?? null,
            'loai' => (string)($q->loai ?? 'CHON_MOT'),
            'loai_label' => $questionTypeLabels[$q->loai ?? ''] ?? ($q->loai ?? 'Trắc nghiệm'),
            'do_kho' => (string)($q->do_kho ?? 'trung_binh'),
            'do_kho_label' => $difficultyLabels[$q->do_kho ?? ''] ?? 'Trung bình',
            'dap_an_a' => (string)($q->dap_an_a ?? ''),
            'dap_an_a_html' => render_safe_html($q->dap_an_a ?? ''),
            'dap_an_b' => (string)($q->dap_an_b ?? ''),
            'dap_an_b_html' => render_safe_html($q->dap_an_b ?? ''),
            'dap_an_c' => (string)($q->dap_an_c ?? ''),
            'dap_an_c_html' => render_safe_html($q->dap_an_c ?? ''),
            'dap_an_d' => (string)($q->dap_an_d ?? ''),
            'dap_an_d_html' => render_safe_html($q->dap_an_d ?? ''),
            'dap_an_dung' => (string)($q->dap_an_dung ?? ''),
            'dap_an_dung_html' => render_safe_html($q->dap_an_dung ?? ''),
            'giai_thich' => (string)($q->giai_thich ?? ''),
            'giai_thich_html' => render_safe_html($q->giai_thich ?? ''),
            'trang_thai' => (string)($q->trang_thai ?? 'active'),
            'trang_thai_label' => 'active' === $q->trang_thai ? 'Công khai' : 'Bản nháp',
            'created_by' => (string)($q->created_by ?? 'Hệ thống'),
            'created_at' => !empty($q->created_at) ? Carbon::parse($q->created_at)->format('H:i d/m/Y') : '—',
            'updated_at' => !empty($q->updated_at) ? Carbon::parse($q->updated_at)->format('H:i d/m/Y') : '—',
            'is_owner' => !empty($teacherIdentifiers) && in_array((string)$q->created_by, $teacherIdentifiers, true),
            'options_list' => $optionsList,
            'pairs_json' => $q->pairs_json ?? null,
            'pairs' => !empty($q->pairs_json)
                ? collect(json_decode((string)$q->pairs_json, true) ?: [])
                    ->filter(fn ($pair) => is_array($pair))
                    ->map(fn (array $pair) => [
                        'left' => (string)($pair['left'] ?? ''),
                        'left_html' => render_safe_html($pair['left'] ?? ''),
                        'right' => (string)($pair['right'] ?? ''),
                        'right_html' => render_safe_html($pair['right'] ?? ''),
                    ])
                    ->values()
                    ->all()
                : [],
            'media_file' => (string)($q->media_file ?? ''),
            'media_url' => $mediaUrl,
            'media_type' => $mediaType,
            'audio_url' => $resolvedAudioUrl,
            'image_url' => $resolvedImageUrl,
            'video_url' => $resolvedVideoUrl,
            'file_url' => $fileUrl,
        ];
    }

    /**
     * Store new question bank item.
     *
     * @param array $ctx
     * @param array $data
     * @param UploadedFile|null $mediaFile
     *
     * @return array
     */
    public function storeQuestionBankItem(array $ctx, array $data, ?UploadedFile $mediaFile = null): array
    {
        if (empty($ctx['is_admin'])) {
            return [
                'success' => false,
                'message' => 'Giáo viên chỉ có quyền xem, không được thêm câu hỏi.',
            ];
        }

        $gv = $ctx['gv'] ?? null;
        $content = trim((string)($data['noi_dung'] ?? ''));

        if ('' === $content) {
            return [
                'success' => false,
                'message' => 'Vui lòng nhập nội dung câu hỏi.',
            ];
        }

        $monHocId = !empty($data['monhoc_id']) ? (int)$data['monhoc_id'] : null;
        $loai = (string)($data['loai'] ?? 'CHON_MOT');
        $doKho = (string)($data['do_kho'] ?? 'trung_binh');

        if (!in_array($doKho, ['de', 'trung_binh', 'kho'], true)) {
            $doKho = 'trung_binh';
        }

        $normalized = $this->normalizeQuestionOptionsAndAnswers($data);
        $loai = $normalized['loai'];
        $dapAnA = $normalized['dap_an_a'];
        $dapAnB = $normalized['dap_an_b'];
        $dapAnC = $normalized['dap_an_c'];
        $dapAnD = $normalized['dap_an_d'];
        $dapAnDung = $normalized['dap_an_dung'];
        $optionsJson = $normalized['options_json'];
        $pairsJson = $normalized['pairs_json'];

        if (in_array($loai, ['CHON_MOT', 'AUDIO_TRAC_NGHIEM', 'CHON_NHIEU'], true)) {
            if (empty($dapAnA) || empty($dapAnB)) {
                return [
                    'success' => false,
                    'message' => 'Câu hỏi trắc nghiệm cần ít nhất 2 phương án (A và B).',
                ];
            }

            if ('CHON_MOT' === $loai || 'AUDIO_TRAC_NGHIEM' === $loai) {
                if (empty($dapAnDung) || !in_array(strtoupper($dapAnDung), ['A', 'B', 'C', 'D'], true)) {
                    return [
                        'success' => false,
                        'message' => 'Vui lòng chọn đáp án đúng (A, B, C hoặc D).',
                    ];
                }
            }
        }

        $mediaPath = $this->uploadQuestionMediaFile($mediaFile);
        $trangThai = ('draft' === ($data['trang_thai'] ?? '')) ? 'draft' : 'active';
        $createdBy = $gv->email ?? (session('emailgv') ?? ($gv->username ?? 'gv'));

        $insertData = [
            'noi_dung' => $content,
            'monhoc_id' => $monHocId,
            'category_id' => !empty($data['category_id']) ? (int)$data['category_id'] : null,
            'tag' => !empty($data['tag']) ? trim((string)$data['tag']) : null,
            'mo_ta' => !empty($data['mo_ta']) ? trim((string)$data['mo_ta']) : null,
            'parent_id' => !empty($data['parent_id']) ? (int)$data['parent_id'] : null,
            'group_id' => !empty($data['group_id']) ? (int)$data['group_id'] : null,
            'chuong' => !empty($data['chuong']) ? trim((string)$data['chuong']) : null,
            'loai' => $loai,
            'do_kho' => $doKho,
            'dap_an_a' => $dapAnA,
            'dap_an_b' => $dapAnB,
            'dap_an_c' => $dapAnC,
            'dap_an_d' => $dapAnD,
            'dap_an_dung' => is_string($dapAnDung) ? $dapAnDung : (null !== $dapAnDung ? (string)$dapAnDung : null),
            'options_json' => $optionsJson,
            'pairs_json' => $pairsJson,
            'giai_thich' => !empty($data['giai_thich']) ? trim((string)$data['giai_thich']) : null,
            'media_file' => $mediaPath,
            'file_dinh_kem' => $mediaPath,
            'trang_thai' => $trangThai,
            'is_public' => 'active' === $trangThai ? 1 : 0,
            'access_scope' => 'public',
            'created_by' => $createdBy,
        ];

        $newId = $this->repository->saveQuestionBankItem($insertData);

        return [
            'success' => true,
            'message' => 'Đã thêm câu hỏi mới vào ngân hàng thành công.',
            'id' => $newId,
        ];
    }

    /**
     * Update question bank item.
     *
     * @param array $ctx
     * @param int $id
     * @param array $data
     * @param UploadedFile|null $mediaFile
     *
     * @return array
     */
    public function updateQuestionBankItem(array $ctx, int $id, array $data, ?UploadedFile $mediaFile = null): array
    {
        $question = $this->repository->getQuestionBankDetail($id);

        if (!$question) {
            return [
                'success' => false,
                'message' => 'Không tìm thấy câu hỏi cần cập nhật.',
            ];
        }

        $isAdmin = !empty($ctx['is_admin']);

        if (!$isAdmin) {
            return [
                'success' => false,
                'message' => 'Giáo viên chỉ có quyền xem, không được sửa câu hỏi.',
            ];
        }

        $content = trim((string)($data['noi_dung'] ?? ''));

        if ('' === $content) {
            return [
                'success' => false,
                'message' => 'Nội dung câu hỏi không được để trống.',
            ];
        }

        $monHocId = !empty($data['monhoc_id']) ? (int)$data['monhoc_id'] : ($question->monhoc_id ?? null);
        $doKho = (string)($data['do_kho'] ?? ($question->do_kho ?? 'trung_binh'));

        if (!in_array($doKho, ['de', 'trung_binh', 'kho'], true)) {
            $doKho = 'trung_binh';
        }

        $normalized = $this->normalizeQuestionOptionsAndAnswers($data, $question);
        $loai = $normalized['loai'];
        $dapAnA = $normalized['dap_an_a'];
        $dapAnB = $normalized['dap_an_b'];
        $dapAnC = $normalized['dap_an_c'];
        $dapAnD = $normalized['dap_an_d'];
        $dapAnDung = $normalized['dap_an_dung'];
        $optionsJson = $normalized['options_json'];
        $pairsJson = $normalized['pairs_json'];

        if (in_array($loai, ['CHON_MOT', 'AUDIO_TRAC_NGHIEM', 'CHON_NHIEU'], true)) {
            if (empty($dapAnA) || empty($dapAnB)) {
                return [
                    'success' => false,
                    'message' => 'Câu hỏi trắc nghiệm cần ít nhất 2 phương án (A và B).',
                ];
            }
        }

        $trangThai = ('draft' === ($data['trang_thai'] ?? '')) ? 'draft' : 'active';

        $updateData = [
            'noi_dung' => $content,
            'monhoc_id' => $monHocId,
            'category_id' => array_key_exists('category_id', $data) ? (!empty($data['category_id']) ? (int)$data['category_id'] : null) : ($question->category_id ?? null),
            'tag' => array_key_exists('tag', $data) ? (!empty($data['tag']) ? trim((string)$data['tag']) : null) : ($question->tag ?? null),
            'mo_ta' => array_key_exists('mo_ta', $data) ? (!empty($data['mo_ta']) ? trim((string)$data['mo_ta']) : null) : ($question->mo_ta ?? null),
            'parent_id' => array_key_exists('parent_id', $data) ? (!empty($data['parent_id']) ? (int)$data['parent_id'] : null) : ($question->parent_id ?? null),
            'group_id' => array_key_exists('group_id', $data) ? (!empty($data['group_id']) ? (int)$data['group_id'] : null) : 'UNCHANGED',
            'chuong' => array_key_exists('chuong', $data) ? (!empty($data['chuong']) ? trim((string)$data['chuong']) : null) : $question->chuong,
            'loai' => $loai,
            'do_kho' => $doKho,
            'dap_an_a' => $dapAnA,
            'dap_an_b' => $dapAnB,
            'dap_an_c' => $dapAnC,
            'dap_an_d' => $dapAnD,
            'dap_an_dung' => is_string($dapAnDung) ? $dapAnDung : (null !== $dapAnDung ? (string)$dapAnDung : null),
            'options_json' => $optionsJson,
            'pairs_json' => $pairsJson,
            'giai_thich' => isset($data['giai_thich']) ? trim((string)$data['giai_thich']) : $question->giai_thich,
            'trang_thai' => $trangThai,
            'is_public' => 'active' === $trangThai ? 1 : 0,
        ];

        $mediaPath = $this->uploadQuestionMediaFile($mediaFile);

        if ($mediaPath) {
            $updateData['media_file'] = $mediaPath;
            $updateData['file_dinh_kem'] = $mediaPath;
        } elseif (!empty($data['delete_media'])) {
            $updateData['media_file'] = null;
            $updateData['file_dinh_kem'] = null;
        }

        $this->repository->updateQuestionBankItem($id, $updateData);

        return [
            'success' => true,
            'message' => 'Cập nhật câu hỏi thành công.',
        ];
    }

    /**
     * Delete question bank item.
     *
     * @param array $ctx
     * @param int $id
     *
     * @return array
     */
    public function deleteQuestionBankItem(array $ctx, int $id): array
    {
        $question = $this->repository->getQuestionBankDetail($id);

        if (!$question) {
            return [
                'success' => false,
                'message' => 'Không tìm thấy câu hỏi cần xóa.',
            ];
        }

        $isAdmin = !empty($ctx['is_admin']);

        if (!$isAdmin) {
            return [
                'success' => false,
                'message' => 'Giáo viên chỉ có quyền xem, không được xóa câu hỏi.',
            ];
        }

        $this->repository->deleteQuestionBankItem($id);

        return [
            'success' => true,
            'message' => 'Đã xóa câu hỏi khỏi ngân hàng thành công.',
        ];
    }

    /**
     * Get question group detail for teacher portal.
     *
     * @param array $ctx
     * @param int $id
     *
     * @return array|null
     */
    public function getQuestionGroupDetail(array $ctx, int $id): ?array
    {
        $group = $this->repository->getQuestionGroupDetail($id);

        if (!$group) {
            return null;
        }

        $gv = $ctx['gv'] ?? null;
        $isAdmin = !empty($ctx['is_admin']);
        $teacherIdentifiers = array_values(array_filter([
            $gv->email ?? null,
            $gv->username ?? null,
            $gv->ma_gv ?? null,
            session('emailgv'),
        ]));

        $isOwner = !empty($teacherIdentifiers) && in_array((string)$group->created_by, $teacherIdentifiers, true);

        if (!$isAdmin && !$isOwner && !empty($group->monhoc_id)) {
            $classIds = $ctx['class_ids'] ?? [];
            $classes = !empty($classIds)
                ? DB::table('table_center_lophocphan')->whereIn('id', $classIds)->whereNull('deleted_at')->pluck('id_hocphan')->all()
                : [];
            $allSubjectIds = array_map('intval', array_filter($classes));

            if (!empty($allSubjectIds) && !in_array((int)$group->monhoc_id, $allSubjectIds, true)) {
                return null;
            }
        }

        $items = collect($group->items ?? [])->map(function ($item, $idx) {
            $answers = [];
            $dung = null;
            $giaiThich = null;

            if (!empty($item->dap_an)) {
                $decoded = is_string($item->dap_an) ? json_decode($item->dap_an, true) : $item->dap_an;

                if (is_array($decoded)) {
                    if (isset($decoded['schema']) && 'group_question_rich_v1' === $decoded['schema']) {
                        $answers = $decoded['answers'] ?? [];
                        $dung = $decoded['dap_an_dung'] ?? null;
                        $giaiThich = $decoded['giai_thich'] ?? null;
                    } elseif (isset($decoded[0])) {
                        $answers = $decoded;
                    }
                }
            }

            $mediaUrl = !empty($item->file_dinh_kem) ? $this->resolveMediaUrl((string)$item->file_dinh_kem) : null;
            $questionTypeLabels = CenterQuestionBankConstants::QUESTION_TYPE_LABELS;
            $difficultyLabels = CenterQuestionBankConstants::DIFFICULTY_LABELS;

            return [
                'id' => (int)$item->id,
                'question_id' => !empty($item->question_id) ? (int)$item->question_id : null,
                'loai_cau_hoi' => (string)($item->loai_cau_hoi ?? 'CHON_MOT'),
                'loai_label' => $questionTypeLabels[$item->loai_cau_hoi ?? ''] ?? ($item->loai_cau_hoi ?? 'Trắc nghiệm'),
                'do_kho' => (string)($item->do_kho ?? 'trung_binh'),
                'do_kho_label' => $difficultyLabels[$item->do_kho ?? ''] ?? 'Trung bình',
                'noi_dung' => (string)($item->noi_dung ?? ''),
                'noi_dung_html' => render_safe_html((string)($item->noi_dung ?? '')),
                'file_dinh_kem' => (string)($item->file_dinh_kem ?? ''),
                'media_files' => json_decode((string)($item->media_files ?? '[]'), true) ?: [],
                'media_url' => $mediaUrl,
                'answers' => $answers,
                'dap_an_dung' => $dung,
                'giai_thich' => $giaiThich,
                'thu_tu' => (int)($item->thu_tu ?? $idx),
            ];
        })->values()->all();

        return [
            'id' => (int)$group->id,
            'ten_nhom' => (string)$group->ten_nhom,
            'tieu_de' => (string)($group->tieu_de ?? ''),
            'tieu_de_html' => render_safe_html((string)($group->tieu_de ?? '')),
            'mo_ta' => (string)($group->mo_ta ?? ''),
            'monhoc_id' => $group->monhoc_id ? (int)$group->monhoc_id : null,
            'ten_monhoc' => (string)($group->ten_monhoc ?? 'Chung'),
            'file_dinh_kem' => (string)($group->file_dinh_kem ?? ''),
            'media_url' => !empty($group->file_dinh_kem) ? $this->resolveMediaUrl((string)$group->file_dinh_kem) : null,
            'shuffle_questions' => !empty($group->shuffle_questions),
            'created_by' => (string)($group->created_by ?? 'Hệ thống'),
            'created_at' => !empty($group->created_at) ? Carbon::parse($group->created_at)->format('H:i d/m/Y') : '—',
            'is_owner' => $isOwner,
            'items' => $items,
            'item_count' => count($items),
        ];
    }

    /**
     * Store new question group for teacher portal.
     *
     * @param array $ctx
     * @param array $data
     * @param UploadedFile|null $mediaFile
     *
     * @return array
     */
    public function storeQuestionGroup(array $ctx, array $data, ?UploadedFile $mediaFile = null): array
    {
        if (empty($ctx['is_admin'])) {
            return [
                'success' => false,
                'message' => 'Giáo viên chỉ có quyền xem, không được thêm nhóm câu hỏi.',
            ];
        }

        $tenNhom = trim((string)($data['ten_nhom'] ?? ''));

        if ('' === $tenNhom) {
            return [
                'success' => false,
                'message' => 'Vui lòng nhập tên nhóm câu hỏi.',
            ];
        }

        $monHocId = !empty($data['monhoc_id']) ? (int)$data['monhoc_id'] : null;

        $gv = $ctx['gv'] ?? null;
        $createdBy = $gv->email ?? ($gv->username ?? session('emailgv'));

        $mediaPath = $this->uploadQuestionMediaFile($mediaFile);

        $questions = [];

        if (!empty($data['questions_json'])) {
            $decoded = json_decode((string)$data['questions_json'], true);

            if (is_array($decoded)) {
                $questions = $decoded;
            }
        }

        $questions = $this->groupQuestionMediaService->prepare($questions, request());

        $groupData = [
            'ten_nhom' => $tenNhom,
            'tieu_de' => !empty($data['tieu_de']) ? trim((string)$data['tieu_de']) : null,
            'file_dinh_kem' => $mediaPath,
            'so_cau_tron' => (int)($data['so_cau_tron'] ?? 0),
            'shuffle_questions' => !empty($data['shuffle_questions']) ? 1 : 0,
            'mo_ta' => !empty($data['mo_ta']) ? trim((string)$data['mo_ta']) : null,
            'monhoc_id' => $monHocId,
            'created_by' => $createdBy,
        ];

        $newId = $this->repository->saveQuestionGroup($groupData, $questions);

        return [
            'success' => true,
            'message' => 'Đã tạo nhóm câu hỏi mới thành công.',
            'id' => $newId,
        ];
    }

    /**
     * Update question group for teacher portal.
     *
     * @param array $ctx
     * @param int $id
     * @param array $data
     * @param UploadedFile|null $mediaFile
     *
     * @return array
     */
    public function updateQuestionGroup(array $ctx, int $id, array $data, ?UploadedFile $mediaFile = null): array
    {
        $group = $this->repository->getQuestionGroupDetail($id);

        if (!$group) {
            return [
                'success' => false,
                'message' => 'Không tìm thấy nhóm câu hỏi cần cập nhật.',
            ];
        }

        $isAdmin = !empty($ctx['is_admin']);

        if (!$isAdmin) {
            return [
                'success' => false,
                'forbidden' => true,
                'message' => 'Giáo viên chỉ có quyền xem, không được sửa nhóm câu hỏi.',
            ];
        }

        $tenNhom = trim((string)($data['ten_nhom'] ?? ''));

        if ('' === $tenNhom) {
            return [
                'success' => false,
                'message' => 'Tên nhóm câu hỏi không được để trống.',
            ];
        }

        $monHocId = !empty($data['monhoc_id']) ? (int)$data['monhoc_id'] : ($group->monhoc_id ?? null);

        $groupData = [
            'ten_nhom' => $tenNhom,
            'tieu_de' => isset($data['tieu_de']) ? trim((string)$data['tieu_de']) : $group->tieu_de,
            'so_cau_tron' => (int)($data['so_cau_tron'] ?? ($group->so_cau_tron ?? 0)),
            'shuffle_questions' => !empty($data['shuffle_questions']) ? 1 : 0,
            'mo_ta' => isset($data['mo_ta']) ? trim((string)$data['mo_ta']) : $group->mo_ta,
            'monhoc_id' => $monHocId,
        ];

        $mediaPath = $this->uploadQuestionMediaFile($mediaFile);

        if ($mediaPath) {
            $groupData['file_dinh_kem'] = $mediaPath;
        } elseif (!empty($data['delete_media'])) {
            $groupData['file_dinh_kem'] = null;
        }

        $questions = [];

        if (isset($data['questions_json'])) {
            $groupData['replace_items'] = true;
            $decoded = json_decode((string)$data['questions_json'], true);

            if (is_array($decoded)) {
                $questions = $decoded;
            }

            $questions = $this->groupQuestionMediaService->prepare($questions, request(), $id);
        }

        $this->repository->updateQuestionGroup($id, $groupData, $questions);

        return [
            'success' => true,
            'message' => 'Cập nhật nhóm câu hỏi thành công.',
        ];
    }

    /**
     * Delete question group for teacher portal.
     *
     * @param array $ctx
     * @param int $id
     *
     * @return array
     */
    public function deleteQuestionGroup(array $ctx, int $id): array
    {
        $group = $this->repository->getQuestionGroupDetail($id);

        if (!$group) {
            return [
                'success' => false,
                'message' => 'Không tìm thấy nhóm câu hỏi cần xóa.',
            ];
        }

        $isAdmin = !empty($ctx['is_admin']);

        if (!$isAdmin) {
            return [
                'success' => false,
                'forbidden' => true,
                'message' => 'Giáo viên chỉ có quyền xem, không được xóa nhóm câu hỏi.',
            ];
        }

        $this->repository->deleteQuestionGroup($id);

        return [
            'success' => true,
            'message' => 'Đã xóa nhóm câu hỏi thành công.',
        ];
    }

    /**
     * Quick create a category for question bank.
     *
     * @param array $ctx
     * @param array $data
     *
     * @return array
     */
    public function danhMucThemNhanh(array $ctx, array $data): array
    {
        $ten = trim((string)($data['ten'] ?? ''));

        if ('' === $ten) {
            return [
                'success' => false,
                'message' => 'Vui lòng nhập tên danh mục.',
            ];
        }

        $category = $this->repository->createCategory([
            'ten' => $ten,
            'loai' => $data['loai'] ?? null,
            'mo_ta' => $data['mo_ta'] ?? null,
        ]);

        return [
            'success' => true,
            'id' => $category->id,
            'label' => $category->ten,
            'ten' => $category->ten,
            'slug' => $category->slug ?? null,
            'message' => 'Tạo danh mục thành công.',
            'category' => $category,
        ];
    }

    /**
     * Get question group create view data for teacher.
     *
     * @param array $ctx
     *
     * @return array|null
     */
    public function getGroupCreateViewData(array $ctx): ?array
    {
        if (empty($ctx['is_admin'])) {
            return null;
        }

        return [
            'subjects' => $this->repository->getActiveSubjects(),
        ];
    }

    /**
     * Get question group edit view data for teacher.
     *
     * @param array $ctx
     * @param int $id
     *
     * @return array|null
     */
    public function getGroupEditViewData(array $ctx, int $id): ?array
    {
        if (empty($ctx['is_admin'])) {
            return null;
        }

        $group = $this->repository->getQuestionGroupDetail($id);

        if (!$group) {
            return null;
        }

        return [
            'group' => $group,
            'items' => $this->repository->getNormalizedGroupItems($id),
            'subjects' => $this->repository->getActiveSubjects(),
        ];
    }

    /**
     * Search standalone bank questions for a question group.
     *
     * @param array $ctx
     * @param Request $request
     *
     * @return array
     */
    public function searchBankQuestionsForGroup(array $ctx, Request $request): array
    {
        $search = trim((string)($request->input('q') ?? ''));
        $monhocIds = (array)($request->input('monhoc_ids') ?? []);

        return $this->repository->searchStandaloneQuestionsForGroup($search, $monhocIds);
    }

    /**
     * Preview selected bank questions for a question group.
     *
     * @param array $ctx
     * @param array $ids
     *
     * @return array
     */
    public function previewBankQuestionsForGroup(array $ctx, array $ids): array
    {
        return $this->repository->previewBankQuestionsForGroup($ids);
    }

    /**
     * Search question groups available as copy sources.
     *
     * @param array $ctx
     * @param Request $request
     *
     * @return array
     */
    public function searchSourceGroupsForGroup(array $ctx, Request $request): array
    {
        $search = trim((string)($request->input('q') ?? ''));
        $exceptId = $request->filled('except_id') ? (int)$request->input('except_id') : null;

        return $this->repository->searchSourceGroupsForGroup($search, $exceptId);
    }

    /**
     * List questions in a source group for picker.
     *
     * @param array $ctx
     * @param int $groupId
     *
     * @return array
     */
    public function sourceGroupItemsForGroup(array $ctx, int $groupId): array
    {
        return $this->repository->getSourceGroupItems($groupId);
    }

    /**
     * Preview selected group questions as independent copies.
     *
     * @param array $ctx
     * @param int $groupId
     * @param array $ids
     *
     * @return array
     */
    public function previewGroupItemsForGroup(array $ctx, int $groupId, array $ids): array
    {
        return $this->repository->previewGroupItems($groupId, $ids);
    }

    /**
     * Upload question media file.
     *
     * @param UploadedFile|null $file
     *
     * @return string|null
     */
    private function uploadQuestionMediaFile(?UploadedFile $file): ?string
    {
        if (!$file || !$file->isValid()) {
            return null;
        }

        $extension = strtolower((string)$file->getClientOriginalExtension());
        $allowedExtensions = ['mp3', 'wav', 'ogg', 'm4a', 'mp4', 'webm', 'ogv', 'jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf'];

        if (!in_array($extension, $allowedExtensions, true)) {
            return null;
        }

        try {
            if (config('filesystems.disks.r2.key') && config('filesystems.disks.r2.bucket')) {
                $path = $file->store('center_question_media', 'r2');
                $baseUrl = rtrim((string)config('filesystems.disks.r2.url'), '/');

                if ($baseUrl) {
                    return $baseUrl . '/' . ltrim($path, '/');
                }

                return Storage::disk('r2')->url($path);
            }
        } catch (Throwable $e) {
            report($e);
        }

        $path = $file->store('center_question_media', 'public');

        return '/storage/' . ltrim($path, '/');
    }

    /**
     * Resolve public URL for a media file or external URL.
     *
     * @param string $path
     *
     * @return string
     */
    private function resolveMediaUrl(string $path): string
    {
        $trimPath = trim($path);

        if (str_starts_with($trimPath, 'http://') || str_starts_with($trimPath, 'https://')) {
            return $trimPath;
        }

        if (str_starts_with($trimPath, '/storage/') || str_starts_with($trimPath, '/uploads/')) {
            return $trimPath;
        }

        $baseUrl = rtrim((string)config('filesystems.disks.r2.url'), '/');

        if ($baseUrl && !str_starts_with($trimPath, '/')) {
            return $baseUrl . '/' . ltrim($trimPath, '/');
        }

        if (file_exists(public_path('uploads/' . ltrim($trimPath, '/')))) {
            return asset('uploads/' . ltrim($trimPath, '/'));
        }

        return asset('storage/' . ltrim($trimPath, '/'));
    }

    /**
     * Normalize question options, pairs, and correct answer.
     *
     * @param array $data
     * @param object|null $existing
     *
     * @return array
     */
    private function normalizeQuestionOptionsAndAnswers(array $data, ?object $existing = null): array
    {
        return $this->questionPayloadNormalizerService->normalize($data, $existing);
    }
}
