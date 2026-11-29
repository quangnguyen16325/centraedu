<?php

namespace App\Repository\Center;

use App\Constants\CenterQuestionBankConstants;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Throwable;

class GvCenterQuestionBankRepository
{
    /**
     * Get question bank view data with filters and pagination.
     *
     * @param array $ctx
     * @param array $filters
     *
     * @return array
     */
    public function getQuestionBankViewData(array $ctx, array $filters = []): array
    {
        $classIds = $ctx['class_ids'] ?? [];
        $gv = $ctx['gv'] ?? null;
        $isAdmin = !empty($ctx['is_admin']);

        $classes = collect();

        if (!empty($classIds)) {
            $classes = DB::table('table_center_lophocphan')
                ->whereIn('id', $classIds)
                ->whereNull('deleted_at')
                ->select('id', 'ten_lop', 'ma_lop', 'id_hocphan', 'program_id')
                ->get();
        }

        $subjectIds = $classes->pluck('id_hocphan')->filter()->map(fn ($id) => (int)$id)->all();
        $programIds = $classes->pluck('program_id')->filter()->map(fn ($id) => (int)$id)->all();

        $programSubjectIds = [];

        if (!empty($programIds) && Schema::hasTable('table_center_program_hocphan')) {
            $programSubjectIds = DB::table('table_center_program_hocphan')
                ->whereIn('program_id', $programIds)
                ->pluck('id_hocphan')
                ->filter()
                ->map(fn ($id) => (int)$id)
                ->all();
        }

        $allSubjectIds = array_values(array_unique(array_merge($subjectIds, $programSubjectIds)));

        $teacherIdentifiers = array_values(array_filter([
            $gv->email ?? null,
            $gv->username ?? null,
            $gv->ma_gv ?? null,
            session('emailgv'),
        ]));

        $classNamesBySubject = [];

        foreach ($classes as $cl) {
            if (!empty($cl->id_hocphan) && !isset($classNamesBySubject[$cl->id_hocphan])) {
                $classNamesBySubject[$cl->id_hocphan] = $cl->ten_lop;
            }
        }

        $subjectsQuery = DB::table('table_center_monhoc')
            ->select('id', 'ten_monhoc', 'ma_monhoc');

        if (!$isAdmin && !empty($allSubjectIds)) {
            $subjectsQuery->whereIn('id', $allSubjectIds);
        }

        $subjects = $subjectsQuery->orderBy('ten_monhoc')->get();

        if ($subjects->isEmpty()) {
            $subjects = DB::table('table_center_monhoc')
                ->select('id', 'ten_monhoc', 'ma_monhoc')
                ->orderBy('ten_monhoc')
                ->limit(50)
                ->get();
        }

        $baseQuery = DB::table('table_center_question_bank AS ch')
            ->leftJoin('table_center_monhoc AS m', 'ch.monhoc_id', '=', 'm.id')
            ->leftJoin('table_center_question_group_item AS gi', 'ch.id', '=', 'gi.question_id')
            ->leftJoin('table_center_question_group AS g', 'gi.group_id', '=', 'g.id')
            ->leftJoin('table_center_category AS cat', 'ch.category_id', '=', 'cat.id')
            ->whereNull('ch.parent_id');

        if (!$isAdmin) {
            $baseQuery->where(function ($subQuery) use ($allSubjectIds, $teacherIdentifiers) {
                $hasCond = false;

                if (!empty($allSubjectIds)) {
                    $subQuery->whereIn('ch.monhoc_id', $allSubjectIds);
                    $hasCond = true;
                }

                if (!empty($teacherIdentifiers)) {
                    if ($hasCond) {
                        $subQuery->orWhereIn('ch.created_by', $teacherIdentifiers);
                    } else {
                        $subQuery->whereIn('ch.created_by', $teacherIdentifiers);
                        $hasCond = true;
                    }
                }

                if ($hasCond) {
                    $subQuery->orWhere(function ($q) {
                        $q->where('ch.is_public', 1)->orWhere('ch.access_scope', 'public');
                    });
                } else {
                    $subQuery->where(function ($q) {
                        $q->where('ch.is_public', 1)->orWhere('ch.access_scope', 'public');
                    });
                }
            });
        }

        $statsRaw = (clone $baseQuery)
            ->select([
                DB::raw('COUNT(*) as total_all'),
                DB::raw("SUM(CASE WHEN ch.loai IN ('CHON_MOT', 'CHON_NHIEU', 'DUNG_SAI', 'CHON_TU_DROP', 'trac_nghiem') THEN 1 ELSE 0 END) as total_mc"),
                DB::raw("SUM(CASE WHEN ch.loai IN ('TL_NGAN', 'TL_DAI', 'DIEN_KHYET', 'DICH_CAU', 'DICH_DOAN', 'VIET_LAI_CAU', 'TAI_FILE', 'tu_luan') THEN 1 ELSE 0 END) as total_essay"),
                DB::raw(!empty($teacherIdentifiers) ? "SUM(CASE WHEN ch.created_by IN ('" . implode("','", array_map('addslashes', $teacherIdentifiers)) . "') THEN 1 ELSE 0 END) as total_my" : '0 as total_my'),
                DB::raw("SUM(CASE WHEN ch.do_kho = 'de' THEN 1 ELSE 0 END) as total_easy"),
                DB::raw("SUM(CASE WHEN ch.do_kho = 'trung_binh' THEN 1 ELSE 0 END) as total_medium"),
                DB::raw("SUM(CASE WHEN ch.do_kho = 'kho' THEN 1 ELSE 0 END) as total_hard"),
            ])
            ->first();

        $stats = [
            'total_all' => (int)($statsRaw->total_all ?? 0),
            'total_mc' => (int)($statsRaw->total_mc ?? 0),
            'total_essay' => (int)($statsRaw->total_essay ?? 0),
            'total_my' => (int)($statsRaw->total_my ?? 0),
            'total_easy' => (int)($statsRaw->total_easy ?? 0),
            'total_medium' => (int)($statsRaw->total_medium ?? 0),
            'total_hard' => (int)($statsRaw->total_hard ?? 0),
        ];

        $search = trim((string)($filters['search'] ?? ($filters['q'] ?? '')));
        $lopId = !empty($filters['lop_id']) ? (int)$filters['lop_id'] : null;
        $categoryId = !empty($filters['category_id']) ? (int)$filters['category_id'] : null;
        $monHocId = !empty($filters['monhoc_id']) ? (int)$filters['monhoc_id'] : null;
        $groupId = !empty($filters['group_id']) ? (int)$filters['group_id'] : null;
        $chuong = !empty($filters['chuong']) ? trim((string)$filters['chuong']) : null;
        $loai = !empty($filters['loai']) ? (string)$filters['loai'] : null;
        $doKho = !empty($filters['do_kho']) ? (string)$filters['do_kho'] : null;
        $scope = !empty($filters['scope']) ? (string)$filters['scope'] : null;
        $trangThai = !empty($filters['trang_thai']) ? (string)$filters['trang_thai'] : null;
        $sort = (string)($filters['sort'] ?? CenterQuestionBankConstants::DEFAULT_SORT);

        $filteredQuery = clone $baseQuery;

        if ($categoryId) {
            $filteredQuery->where('ch.category_id', $categoryId);
        }

        if ($lopId) {
            $targetClass = $classes->firstWhere('id', $lopId);

            if ($targetClass && !empty($targetClass->id_hocphan)) {
                $filteredQuery->where('ch.monhoc_id', (int)$targetClass->id_hocphan);
            }
        }

        if ('' !== $search) {
            $filteredQuery->where(function ($q) use ($search) {
                $q->where('ch.noi_dung', 'LIKE', "%{$search}%")
                    ->orWhere('ch.giai_thich', 'LIKE', "%{$search}%")
                    ->orWhere('ch.dap_an_a', 'LIKE', "%{$search}%")
                    ->orWhere('ch.dap_an_b', 'LIKE', "%{$search}%")
                    ->orWhere('ch.dap_an_c', 'LIKE', "%{$search}%")
                    ->orWhere('ch.dap_an_d', 'LIKE', "%{$search}%")
                    ->orWhere('ch.tag', 'LIKE', "%{$search}%")
                    ->orWhere('ch.chuong', 'LIKE', "%{$search}%")
                    ->orWhere('g.ten_nhom', 'LIKE', "%{$search}%")
                    ->orWhere('cat.ten', 'LIKE', "%{$search}%")
                    ->orWhere('m.ten_monhoc', 'LIKE', "%{$search}%");
            });
        }

        if ($monHocId) {
            $filteredQuery->where('ch.monhoc_id', $monHocId);
        }

        if ($groupId) {
            $filteredQuery->where('gi.group_id', $groupId);
        }

        if ($chuong) {
            $filteredQuery->where('ch.chuong', $chuong);
        }

        if ($loai) {
            if ('trac_nghiem' === $loai) {
                $filteredQuery->whereIn('ch.loai', ['CHON_MOT', 'CHON_NHIEU', 'DUNG_SAI', 'CHON_TU_DROP', 'trac_nghiem']);
            } elseif ('tu_luan' === $loai) {
                $filteredQuery->whereIn('ch.loai', ['TL_NGAN', 'TL_DAI', 'DIEN_KHYET', 'DICH_CAU', 'DICH_DOAN', 'VIET_LAI_CAU', 'TAI_FILE', 'tu_luan']);
            } else {
                $filteredQuery->where('ch.loai', $loai);
            }
        }

        if ($doKho && in_array($doKho, ['de', 'trung_binh', 'kho'], true)) {
            $filteredQuery->where('ch.do_kho', $doKho);
        }

        if ($trangThai && in_array($trangThai, ['active', 'draft'], true)) {
            $filteredQuery->where('ch.trang_thai', $trangThai);
        }

        if ($scope) {
            if ('my' === $scope && !empty($teacherIdentifiers)) {
                $filteredQuery->whereIn('ch.created_by', $teacherIdentifiers);
            } elseif ('shared' === $scope) {
                if (!empty($teacherIdentifiers)) {
                    $filteredQuery->where(function ($q) use ($teacherIdentifiers) {
                        $q->whereNotIn('ch.created_by', $teacherIdentifiers)
                            ->orWhereNull('ch.created_by');
                    });
                }
            } elseif ('subject' === $scope && !empty($allSubjectIds)) {
                $filteredQuery->whereIn('ch.monhoc_id', $allSubjectIds);
            } elseif ('public' === $scope) {
                $filteredQuery->where(function ($q) {
                    $q->where('ch.is_public', 1)->orWhere('ch.access_scope', 'public');
                });
            }
        }

        $tuNgay = !empty($filters['tu_ngay']) ? $filters['tu_ngay'] : null;

        if ($tuNgay) {
            try {
                $filteredQuery->where('ch.created_at', '>=', Carbon::parse($tuNgay)->startOfDay());
            } catch (Throwable) {
            }
        }

        $denNgay = !empty($filters['den_ngay']) ? $filters['den_ngay'] : null;

        if ($denNgay) {
            try {
                $filteredQuery->where('ch.created_at', '<=', Carbon::parse($denNgay)->endOfDay());
            } catch (Throwable) {
            }
        }

        $perPage = 15;

        if (CenterQuestionBankConstants::SORT_OLDEST === $sort || 'oldest' === $sort) {
            $filteredQuery->orderBy('ch.created_at', 'asc')->orderBy('ch.id', 'asc');
        } else {
            $filteredQuery->orderBy('ch.created_at', 'desc')->orderBy('ch.id', 'desc');
        }

        $questions = $filteredQuery
            ->select('ch.*', 'm.ten_monhoc', 'm.ma_monhoc', 'g.id as group_id', 'g.ten_nhom', 'cat.ten as category_name')
            ->paginate($perPage)
            ->withQueryString();

        $questionTypeLabels = CenterQuestionBankConstants::QUESTION_TYPE_LABELS;
        $difficultyLabels = CenterQuestionBankConstants::DIFFICULTY_LABELS;

        $questionIds = $questions->getCollection()->pluck('id')->filter()->map(fn ($id) => (int)$id)->all();
        $attemptStatsMap = [];
        $examUsageMap = [];

        if (!empty($questionIds)) {
            $attemptRows = DB::table('table_center_exam_attempt_question AS eq')
                ->join('table_center_exam_attempt AS ea', 'eq.attempt_id', '=', 'ea.id')
                ->whereIn('eq.bank_question_id', $questionIds)
                ->whereIn('ea.status', ['submitted', 'graded', 'finished', 'completed'])
                ->select('eq.bank_question_id', 'ea.answers', 'eq.answers_snapshot_json', 'eq.question_snapshot_json')
                ->get();

            foreach ($attemptRows as $row) {
                $qId = (int)$row->bank_question_id;

                if (!isset($attemptStatsMap[$qId])) {
                    $attemptStatsMap[$qId] = ['correct' => 0, 'total' => 0];
                }

                $attemptStatsMap[$qId]['total']++;

                $answersMap = json_decode((string)$row->answers, true) ?: [];
                $userAns = $answersMap[$qId] ?? $answersMap[(string)$qId] ?? null;

                if (null !== $userAns) {
                    $answersSnapshot = json_decode((string)$row->answers_snapshot_json, true) ?: [];
                    $isCorrect = false;

                    if (!empty($answersSnapshot)) {
                        $userAnsArr = is_array($userAns) ? $userAns : [$userAns];
                        $correctOptionIds = [];

                        foreach ($answersSnapshot as $opt) {
                            if (!empty($opt['is_correct'])) {
                                $correctOptionIds[] = (string)$opt['id'];
                            }
                        }

                        foreach ($userAnsArr as $val) {
                            if (in_array((string)$val, $correctOptionIds, true)) {
                                $isCorrect = true;

                                break;
                            }
                        }
                    } else {
                        $qSnap = json_decode((string)$row->question_snapshot_json, true) ?: [];
                        $dapAnDung = strtoupper(trim((string)($qSnap['dap_an_dung'] ?? '')));

                        if ('' !== $dapAnDung) {
                            $userAnsStr = strtoupper(trim((string)(is_array($userAns) ? implode('', $userAns) : $userAns)));

                            if ($userAnsStr === $dapAnDung) {
                                $isCorrect = true;
                            }
                        }
                    }

                    if ($isCorrect) {
                        $attemptStatsMap[$qId]['correct']++;
                    }
                }
            }

            $deThis = DB::table('table_center_de_thi')
                ->whereNotNull('noi_dung_json')
                ->get(['id', 'noi_dung_json']);

            foreach ($deThis as $dt) {
                $data = json_decode((string)$dt->noi_dung_json, true);
                $qList = array_map('intval', (array)($data['question_ids'] ?? []));

                foreach ($questionIds as $qId) {
                    if (in_array($qId, $qList, true)) {
                        $examUsageMap[$qId] = ($examUsageMap[$qId] ?? 0) + 1;
                    }
                }
            }
        }

        $baigiangIds = [];

        foreach ($questions as $q) {
            if (!empty($q->options_json)) {
                $optData = is_string($q->options_json) ? json_decode($q->options_json, true) : $q->options_json;

                if (is_array($optData)) {
                    if (!empty($optData['baigiang_id'])) {
                        $baigiangIds[] = (int)$optData['baigiang_id'];
                    }

                    if (!empty($optData['sample_baigiang_id'])) {
                        $baigiangIds[] = (int)$optData['sample_baigiang_id'];
                    }
                }
            }
        }

        $baigiangMap = [];

        if (!empty($baigiangIds)) {
            $baigiangMap = DB::table('table_center_baigiang')
                ->whereIn('id', array_values(array_unique($baigiangIds)))
                ->pluck('file_path', 'id')
                ->all();
        }

        foreach ($questions as $q) {
            $subjectId = (int)($q->monhoc_id ?? 0);
            $q->ten_lop = ($subjectId > 0 && isset($classNamesBySubject[$subjectId]))
                ? $classNamesBySubject[$subjectId]
                : null;

            $q->is_owner = !empty($teacherIdentifiers) && in_array((string)$q->created_by, $teacherIdentifiers, true);
            $q->loai_label = $questionTypeLabels[$q->loai ?? ''] ?? ($q->loai ?? 'Trắc nghiệm');
            $q->do_kho_label = $difficultyLabels[$q->do_kho ?? ''] ?? 'Trung bình';

            $q->do_kho_tone = match ($q->do_kho) {
                'de' => 'green',
                'kho' => 'red',
                default => 'amber',
            };

            $q->loai_tone = match ($q->loai) {
                'CHON_MOT', 'CHON_NHIEU', 'trac_nghiem' => 'blue',
                'DUNG_SAI' => 'teal',
                'TL_NGAN', 'TL_DAI', 'tu_luan' => 'purple',
                'AUDIO_TRAC_NGHIEM', 'AUDIO_CHON_TRANH', 'GHI_AM' => 'amber',
                default => 'neutral',
            };

            $audioUrl = null;
            $imageUrl = null;
            $videoUrl = null;
            $fileUrl = null;

            $optionsData = null;

            if (!empty($q->options_json)) {
                $optionsData = is_string($q->options_json) ? json_decode($q->options_json, true) : $q->options_json;
            }

            if (is_array($optionsData) && !isset($optionsData[0])) {
                if (!empty($optionsData['audio'])) {
                    $audioUrl = (string)$optionsData['audio'];
                } elseif (!empty($optionsData['baigiang_id']) && isset($baigiangMap[$optionsData['baigiang_id']])) {
                    $audioUrl = (string)$baigiangMap[$optionsData['baigiang_id']];
                }

                if (!empty($optionsData['sample_audio'])) {
                    $audioUrl = $audioUrl ?: (string)$optionsData['sample_audio'];
                } elseif (!empty($optionsData['sample_baigiang_id']) && isset($baigiangMap[$optionsData['sample_baigiang_id']])) {
                    $audioUrl = $audioUrl ?: (string)$baigiangMap[$optionsData['sample_baigiang_id']];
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

            $q->audio_url = $audioUrl ? $this->resolveMediaUrl($audioUrl) : null;
            $q->image_url = $imageUrl ? $this->resolveMediaUrl($imageUrl) : null;
            $q->video_url = $videoUrl ? $this->resolveMediaUrl($videoUrl) : null;
            $q->file_url = $fileUrl;

            if ($q->video_url) {
                $q->media_url = $q->video_url;
                $q->media_type = 'video';
            } elseif ($q->audio_url) {
                $q->media_url = $q->audio_url;
                $q->media_type = 'audio';
            } elseif ($q->image_url) {
                $q->media_url = $q->image_url;
                $q->media_type = 'image';
            } elseif ($q->file_url) {
                $q->media_url = $q->file_url;
                $q->media_type = 'file';
            } else {
                $q->media_url = null;
                $q->media_type = null;
            }

            $optionsList = [];
            $dung = strtoupper(trim((string)($q->dap_an_dung ?? '')));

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
                            'is_correct' => ($dung === $key),
                            'image' => null,
                        ];
                    }
                }
            }

            $pairsList = [];

            if (!empty($q->pairs_json)) {
                $rawPairs = is_string($q->pairs_json) ? json_decode($q->pairs_json, true) : $q->pairs_json;

                if (is_array($rawPairs)) {
                    $pairsList = $rawPairs;
                }
            }

            $q->pairs = $pairsList;
            $q->options_list = $optionsList;
            $q->has_options = !empty($optionsList);
            $q->formatted_date = !empty($q->created_at) ? Carbon::parse($q->created_at)->format('d/m/Y') : null;

            $qId = (int)$q->id;
            $q->so_luot_dung = (int)($attemptStatsMap[$qId]['correct'] ?? 0);
            $q->so_luot_lam = (int)($attemptStatsMap[$qId]['total'] ?? 0);
            $q->so_de_su_dung = (int)($examUsageMap[$qId] ?? 0);

            if (!empty($q->created_at)) {
                $createdAt = Carbon::parse($q->created_at);
                $q->created_at_date = $createdAt->format('d/m/Y');
                $q->created_at_time = $createdAt->format('H:i');
            } else {
                $q->created_at_date = null;
                $q->created_at_time = null;
            }

            $q->ten_cat_display = !empty($q->category_name) ? Str::limit((string)$q->category_name, 24) : null;
            $q->creator_display = !empty($q->created_by) ? (string)$q->created_by : 'admin';
        }

        $categories = DB::table('table_center_category')->select('id', 'ten')->orderBy('ten')->get();
        $catOptions = [
            ['value' => '', 'label' => 'Tất cả danh mục'],
        ];

        foreach ($categories as $cat) {
            $catOptions[] = [
                'value' => (string)$cat->id,
                'label' => $cat->ten,
            ];
        }

        $sortOptions = CenterQuestionBankConstants::SORT_OPTIONS;
        $sortSelectOptions = [
            ['value' => 'newest', 'label' => 'Gần nhất'],
            ['value' => 'oldest', 'label' => 'Cũ nhất'],
        ];

        $classOptions = [
            ['value' => '', 'label' => 'Tất cả lớp học'],
        ];

        foreach ($classes as $cl) {
            $classOptions[] = [
                'value' => (string)$cl->id,
                'label' => $cl->ten_lop . (!empty($cl->ma_lop) ? ' (' . $cl->ma_lop . ')' : ''),
            ];
        }

        $subjectOptions = [
            ['value' => '', 'label' => 'Tất cả môn học'],
        ];

        foreach ($subjects as $sub) {
            $subjectOptions[] = [
                'value' => (string)$sub->id,
                'label' => $sub->ten_monhoc . (!empty($sub->ma_monhoc) ? ' (' . $sub->ma_monhoc . ')' : ''),
            ];
        }

        $groupsQuery = DB::table('table_center_question_group')
            ->select('id', 'ten_nhom', 'monhoc_id');

        if ($monHocId) {
            $groupsQuery->where(function ($q) use ($monHocId) {
                $q->where('monhoc_id', $monHocId)->orWhereNull('monhoc_id');
            });
        } elseif (!$isAdmin && !empty($allSubjectIds)) {
            $groupsQuery->where(function ($q) use ($allSubjectIds) {
                $q->whereIn('monhoc_id', $allSubjectIds)->orWhereNull('monhoc_id');
            });
        }

        $questionGroups = $groupsQuery->orderBy('ten_nhom')->get();
        $groupOptions = [
            ['value' => '', 'label' => 'Tất cả bộ câu hỏi'],
        ];

        foreach ($questionGroups as $grp) {
            $groupOptions[] = [
                'value' => (string)$grp->id,
                'label' => $grp->ten_nhom,
            ];
        }

        $chaptersQuery = DB::table('table_center_question_bank')
            ->whereNotNull('chuong')
            ->where('chuong', '!=', '')
            ->whereNull('parent_id');

        if ($monHocId) {
            $chaptersQuery->where('monhoc_id', $monHocId);
        }

        $chapters = $chaptersQuery->distinct()->pluck('chuong')->sort(SORT_NATURAL)->values();
        $chapterOptions = [
            ['value' => '', 'label' => 'Tất cả chương / bài học'],
        ];

        foreach ($chapters as $chItem) {
            $chapterOptions[] = [
                'value' => (string)$chItem,
                'label' => (string)$chItem,
            ];
        }

        $typeOptions = [
            ['value' => '', 'label' => 'Tất cả loại câu hỏi'],
            ['value' => 'trac_nghiem', 'label' => 'Trắc nghiệm (Chung)'],
            ['value' => 'CHON_MOT', 'label' => '1 lựa chọn (A, B, C, D)'],
            ['value' => 'CHON_NHIEU', 'label' => 'Nhiều lựa chọn'],
            ['value' => 'DUNG_SAI', 'label' => 'Đúng / Sai'],
            ['value' => 'tu_luan', 'label' => 'Tự luận (Chung)'],
            ['value' => 'TL_NGAN', 'label' => 'Tự luận ngắn'],
            ['value' => 'TL_DAI', 'label' => 'Tự luận dài'],
            ['value' => 'DIEN_KHYET', 'label' => 'Điền khuyết'],
            ['value' => 'AUDIO_TRAC_NGHIEM', 'label' => 'Audio trắc nghiệm'],
            ['value' => 'AUDIO_CHON_TRANH', 'label' => 'Audio chọn tranh'],
            ['value' => 'GHI_AM', 'label' => 'Ghi âm'],
            ['value' => 'NOI', 'label' => 'Nối cặp'],
        ];

        $difficultyOptions = [
            ['value' => '', 'label' => 'Tất cả độ khó'],
            ['value' => 'de', 'label' => 'Dễ'],
            ['value' => 'trung_binh', 'label' => 'Trung bình'],
            ['value' => 'kho', 'label' => 'Khó'],
        ];

        $scopeOptions = [
            ['value' => '', 'label' => 'Tất cả phạm vi'],
            ['value' => 'my', 'label' => 'Câu hỏi của tôi'],
            ['value' => 'subject', 'label' => 'Câu hỏi theo môn học'],
            ['value' => 'public', 'label' => 'Dùng chung (Công khai)'],
        ];

        $statusOptions = [
            ['value' => '', 'label' => 'Tất cả trạng thái'],
            ['value' => 'active', 'label' => 'Công khai'],
            ['value' => 'draft', 'label' => 'Bản nháp'],
        ];

        $statCards = [
            [
                'label' => 'Tổng câu hỏi',
                'count' => $stats['total_all'],
                'icon' => 'fa-cubes',
                'type' => 'primary',
            ],
            [
                'label' => 'Trắc nghiệm',
                'count' => $stats['total_mc'],
                'icon' => 'fa-check-square-o',
                'type' => 'info',
            ],
            [
                'label' => 'Tự luận / Khác',
                'count' => $stats['total_essay'],
                'icon' => 'fa-pencil-square-o',
                'type' => 'purple',
            ],
            [
                'label' => 'Câu hỏi của tôi',
                'count' => $stats['total_my'],
                'icon' => 'fa-user-circle',
                'type' => 'success',
            ],
        ];

        return [
            'questions' => $questions,
            'totalQ' => $questions->total(),
            'stats' => $stats,
            'statCards' => $statCards,
            'classes' => $classes,
            'classOptions' => $classOptions,
            'categories' => $categories,
            'catOptions' => $catOptions,
            'categoryOptions' => $catOptions,
            'sortOptions' => $sortOptions,
            'sortSelectOptions' => $sortSelectOptions,
            'subjects' => $subjects,
            'subjectOptions' => $subjectOptions,
            'questionGroups' => $questionGroups,
            'allExistingQuestionGroups' => DB::table('table_center_question_group')
                ->whereNotNull('ten_nhom')
                ->where('ten_nhom', '!=', '')
                ->select('id', 'ten_nhom', 'monhoc_id')
                ->get(),
            'groupOptions' => $groupOptions,
            'chapterOptions' => $chapterOptions,
            'typeOptions' => $typeOptions,
            'difficultyOptions' => $difficultyOptions,
            'scopeOptions' => $scopeOptions,
            'statusOptions' => $statusOptions,
            'filters' => [
                'search' => $search,
                'lop_id' => $lopId ? (string)$lopId : '',
                'category_id' => $categoryId ? (string)$categoryId : '',
                'monhoc_id' => $monHocId ? (string)$monHocId : '',
                'group_id' => $groupId ? (string)$groupId : '',
                'chuong' => $chuong ?? '',
                'loai' => $loai ?? '',
                'do_kho' => $doKho ?? '',
                'scope' => $scope ?? '',
                'trang_thai' => $trangThai ?? '',
                'tu_ngay' => $tuNgay ?? '',
                'den_ngay' => $denNgay ?? '',
                'sort' => $sort,
            ],
            'teacherName' => $gv ? trim(($gv->hodem ?? '') . ' ' . ($gv->ten ?? '')) : '',
            'teacherEmail' => $gv->email ?? session('emailgv'),
            'typeLabels' => CenterQuestionBankConstants::QUESTION_TYPE_LABELS,
            'questionTypeLabels' => $questionTypeLabels,
            'isQuestionBankPage' => true,
            'allowPassageMultipleChoice' => true,
            'useRichQuestionEditor' => true,
            'supportsNestedChildPoints' => false,
            'quickCategoryRoute' => route('center.gv.category.quick_create'),
            'questionBankForm' => [
                'store_path' => route('center.gv.questionbank.store'),
                'update_path_prefix' => '/gv/center/ngan-hang-cauhoi/',
                'update_path_suffix' => '/sua',
                'details_path_prefix' => '/gv/center/ngan-hang-cauhoi/',
                'details_path_suffix' => '/chi-tiet',
                'index_path' => route('center.gv.questionbank'),
                'destroy_path_prefix' => '/gv/center/ngan-hang-cauhoi/',
                'destroy_path_suffix' => '/xoa',
                'save_action_save' => CenterQuestionBankConstants::SAVE_ACTION_SAVE,
                'save_action_save_and_continue' => CenterQuestionBankConstants::SAVE_ACTION_SAVE_AND_CONTINUE,
                'default_status' => CenterQuestionBankConstants::STATUS_DRAFT,
                'statuses' => CenterQuestionBankConstants::STATUSES,
                'status_labels' => CenterQuestionBankConstants::STATUS_LABELS,
                'access_values' => CenterQuestionBankConstants::ACCESS_VALUES,
                'access_labels' => CenterQuestionBankConstants::ACCESS_LABELS,
                'access_icons' => CenterQuestionBankConstants::ACCESS_ICONS,
                'default_access' => CenterQuestionBankConstants::ACCESS_PUBLIC,
                'label_status' => CenterQuestionBankConstants::LABEL_STATUS,
                'label_access' => CenterQuestionBankConstants::LABEL_ACCESS,
                'label_description' => CenterQuestionBankConstants::LABEL_DESCRIPTION,
                'label_upload_file' => CenterQuestionBankConstants::LABEL_UPLOAD_FILE,
                'label_cancel' => CenterQuestionBankConstants::LABEL_CANCEL,
                'label_save' => CenterQuestionBankConstants::LABEL_SAVE,
                'label_save_and_continue' => CenterQuestionBankConstants::LABEL_SAVE_AND_CONTINUE,
                'media_upload_max_bytes' => CenterQuestionBankConstants::MEDIA_UPLOAD_MAX_BYTES,
                'ckeditor_local_relative_path' => CenterQuestionBankConstants::CKEDITOR_LOCAL_RELATIVE_PATH,
                'ckeditor_fallback_url' => CenterQuestionBankConstants::CKEDITOR_FALLBACK_URL,
                'message_created' => CenterQuestionBankConstants::MESSAGE_CREATED,
                'message_save_continue_loading' => CenterQuestionBankConstants::MESSAGE_SAVE_CONTINUE_LOADING,
                'message_save_continue_failed' => CenterQuestionBankConstants::MESSAGE_SAVE_CONTINUE_FAILED,
            ],
        ];
    }

    /**
     * Get single question bank detail by id.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function getQuestionBankDetail(int $id): ?object
    {
        return DB::table('table_center_question_bank as ch')
            ->leftJoin('table_center_monhoc as m', 'ch.monhoc_id', '=', 'm.id')
            ->leftJoin('table_center_question_group_item as gi', 'ch.id', '=', 'gi.question_id')
            ->leftJoin('table_center_question_group as g', 'gi.group_id', '=', 'g.id')
            ->leftJoin('table_center_category as cat', 'ch.category_id', '=', 'cat.id')
            ->where('ch.id', $id)
            ->select('ch.*', 'm.ten_monhoc', 'm.ma_monhoc', 'g.id as group_id', 'g.ten_nhom', 'cat.ten as category_name')
            ->first();
    }

    /**
     * Save new question bank item.
     *
     * @param array $data
     *
     * @return int
     */
    public function saveQuestionBankItem(array $data): int
    {
        $optionsJson = $data['options_json'] ?? null;

        if (empty($optionsJson) && !empty($data['media_file'])) {
            $ext = strtolower(pathinfo((string)$data['media_file'], PATHINFO_EXTENSION));

            if (in_array($ext, ['mp3', 'wav', 'ogg', 'm4a'], true)) {
                $optionsJson = json_encode(['audio' => $data['media_file'], 'audio_source' => 'upload']);
            } elseif (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
                $optionsJson = json_encode(['image' => $data['media_file']]);
            } elseif (in_array($ext, ['mp4', 'webm', 'ogv'], true)) {
                $optionsJson = json_encode(['video' => $data['media_file']]);
            }
        }

        $id = DB::table('table_center_question_bank')->insertGetId([
            'noi_dung' => $data['noi_dung'],
            'monhoc_id' => !empty($data['monhoc_id']) ? (int)$data['monhoc_id'] : null,
            'category_id' => !empty($data['category_id']) ? (int)$data['category_id'] : null,
            'tag' => !empty($data['tag']) ? trim((string)$data['tag']) : null,
            'mo_ta' => !empty($data['mo_ta']) ? trim((string)$data['mo_ta']) : null,
            'parent_id' => !empty($data['parent_id']) ? (int)$data['parent_id'] : null,
            'loai' => $data['loai'] ?? 'CHON_MOT',
            'do_kho' => $data['do_kho'] ?? 'trung_binh',
            'chuong' => !empty($data['chuong']) ? trim((string)$data['chuong']) : null,
            'dap_an_a' => $data['dap_an_a'] ?? null,
            'dap_an_b' => $data['dap_an_b'] ?? null,
            'dap_an_c' => $data['dap_an_c'] ?? null,
            'dap_an_d' => $data['dap_an_d'] ?? null,
            'dap_an_dung' => $data['dap_an_dung'] ?? null,
            'options_json' => $optionsJson,
            'pairs_json' => $data['pairs_json'] ?? null,
            'giai_thich' => $data['giai_thich'] ?? null,
            'media_file' => $data['media_file'] ?? null,
            'file_dinh_kem' => $data['file_dinh_kem'] ?? ($data['media_file'] ?? null),
            'trang_thai' => $data['trang_thai'] ?? 'active',
            'is_public' => !empty($data['is_public']) ? 1 : 0,
            'access_scope' => $data['access_scope'] ?? 'public',
            'created_by' => $data['created_by'] ?? 'gv',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if (!empty($data['group_id']) && $id > 0) {
            DB::table('table_center_question_group_item')->insert([
                'group_id' => (int)$data['group_id'],
                'question_id' => $id,
                'loai_cau_hoi' => $data['loai'] ?? 'CHON_MOT',
                'do_kho' => $data['do_kho'] ?? 'trung_binh',
                'thu_tu' => 1,
            ]);
        }

        return $id;
    }

    /**
     * Update existing question bank item.
     *
     * @param int $id
     * @param array $data
     *
     * @return bool
     */
    public function updateQuestionBankItem(int $id, array $data): bool
    {
        $groupId = array_key_exists('group_id', $data) ? $data['group_id'] : 'UNCHANGED';
        unset($data['group_id']);

        if (array_key_exists('media_file', $data)) {
            if (!array_key_exists('file_dinh_kem', $data)) {
                $data['file_dinh_kem'] = $data['media_file'];
            }

            if (!array_key_exists('options_json', $data)) {
                if (!empty($data['media_file'])) {
                    $ext = strtolower(pathinfo((string)$data['media_file'], PATHINFO_EXTENSION));

                    if (in_array($ext, ['mp3', 'wav', 'ogg', 'm4a'], true)) {
                        $data['options_json'] = json_encode(['audio' => $data['media_file'], 'audio_source' => 'upload']);
                    } elseif (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
                        $data['options_json'] = json_encode(['image' => $data['media_file']]);
                    } elseif (in_array($ext, ['mp4', 'webm', 'ogv'], true)) {
                        $data['options_json'] = json_encode(['video' => $data['media_file']]);
                    }
                } elseif (null === $data['media_file']) {
                    $data['options_json'] = null;
                }
            }
        }

        $data['updated_at'] = now();

        $updated = DB::table('table_center_question_bank')
            ->where('id', $id)
            ->update($data) >= 0;

        if ('UNCHANGED' !== $groupId) {
            DB::table('table_center_question_group_item')->where('question_id', $id)->delete();

            if (!empty($groupId)) {
                DB::table('table_center_question_group_item')->insert([
                    'group_id' => (int)$groupId,
                    'question_id' => $id,
                    'loai_cau_hoi' => $data['loai'] ?? 'CHON_MOT',
                    'do_kho' => $data['do_kho'] ?? 'trung_binh',
                    'thu_tu' => 1,
                ]);
            }
        }

        return $updated;
    }

    /**
     * Delete question bank item by id.
     *
     * @param int $id
     *
     * @return bool
     */
    public function deleteQuestionBankItem(int $id): bool
    {
        DB::table('table_center_question_group_item')->where('question_id', $id)->delete();
        DB::table('table_center_question_bank')->where('parent_id', $id)->delete();

        return DB::table('table_center_question_bank')->where('id', $id)->delete() > 0;
    }

    /**
     * Get count of accessible single questions.
     *
     * @param array $ctx
     * @param array $filters
     *
     * @return int
     */
    public function getSingleQuestionsCount(array $ctx, array $filters = []): int
    {
        $classIds = $ctx['class_ids'] ?? [];
        $gv = $ctx['gv'] ?? null;
        $isAdmin = !empty($ctx['is_admin']);

        $classes = collect();

        if (!empty($classIds)) {
            $classes = DB::table('table_center_lophocphan')
                ->whereIn('id', $classIds)
                ->whereNull('deleted_at')
                ->select('id', 'id_hocphan', 'program_id')
                ->get();
        }

        $subjectIds = $classes->pluck('id_hocphan')->filter()->map(fn ($id) => (int)$id)->all();
        $programIds = $classes->pluck('program_id')->filter()->map(fn ($id) => (int)$id)->all();

        $programSubjectIds = [];

        if (!empty($programIds) && Schema::hasTable('table_center_program_hocphan')) {
            $programSubjectIds = DB::table('table_center_program_hocphan')
                ->whereIn('program_id', $programIds)
                ->pluck('id_hocphan')
                ->filter()
                ->map(fn ($id) => (int)$id)
                ->all();
        }

        $allSubjectIds = array_values(array_unique(array_merge($subjectIds, $programSubjectIds)));

        $teacherIdentifiers = array_values(array_filter([
            $gv->email ?? null,
            $gv->username ?? null,
            $gv->ma_gv ?? null,
            session('emailgv'),
        ]));

        $query = DB::table('table_center_question_bank AS ch')
            ->whereNull('ch.parent_id');

        if (!$isAdmin) {
            $query->where(function ($subQuery) use ($allSubjectIds, $teacherIdentifiers) {
                $hasCond = false;

                if (!empty($allSubjectIds)) {
                    $subQuery->whereIn('ch.monhoc_id', $allSubjectIds);
                    $hasCond = true;
                }

                if (!empty($teacherIdentifiers)) {
                    if ($hasCond) {
                        $subQuery->orWhereIn('ch.created_by', $teacherIdentifiers);
                    } else {
                        $subQuery->whereIn('ch.created_by', $teacherIdentifiers);
                        $hasCond = true;
                    }
                }

                if ($hasCond) {
                    $subQuery->orWhere(function ($q) {
                        $q->where('ch.is_public', 1)->orWhere('ch.access_scope', 'public');
                    });
                } else {
                    $subQuery->where(function ($q) {
                        $q->where('ch.is_public', 1)->orWhere('ch.access_scope', 'public');
                    });
                }
            });
        }

        $scope = !empty($filters['scope']) ? (string)$filters['scope'] : null;

        if ('my' === $scope && !empty($teacherIdentifiers)) {
            $query->whereIn('ch.created_by', $teacherIdentifiers);
        }

        return $query->count();
    }

    /**
     * Get count of accessible question groups.
     *
     * @param array $ctx
     * @param array $filters
     *
     * @return int
     */
    public function getQuestionGroupsCount(array $ctx, array $filters = []): int
    {
        $classIds = $ctx['class_ids'] ?? [];
        $gv = $ctx['gv'] ?? null;
        $isAdmin = !empty($ctx['is_admin']);

        $classes = collect();

        if (!empty($classIds)) {
            $classes = DB::table('table_center_lophocphan')
                ->whereIn('id', $classIds)
                ->whereNull('deleted_at')
                ->select('id', 'id_hocphan', 'program_id')
                ->get();
        }

        $subjectIds = $classes->pluck('id_hocphan')->filter()->map(fn ($id) => (int)$id)->all();
        $programIds = $classes->pluck('program_id')->filter()->map(fn ($id) => (int)$id)->all();

        $programSubjectIds = [];

        if (!empty($programIds) && Schema::hasTable('table_center_program_hocphan')) {
            $programSubjectIds = DB::table('table_center_program_hocphan')
                ->whereIn('program_id', $programIds)
                ->pluck('id_hocphan')
                ->filter()
                ->map(fn ($id) => (int)$id)
                ->all();
        }

        $allSubjectIds = array_values(array_unique(array_merge($subjectIds, $programSubjectIds)));

        $teacherIdentifiers = array_values(array_filter([
            $gv->email ?? null,
            $gv->username ?? null,
            $gv->ma_gv ?? null,
            session('emailgv'),
        ]));

        $query = DB::table('table_center_question_group AS g');

        if (!$isAdmin) {
            $query->where(function ($subQuery) use ($allSubjectIds, $teacherIdentifiers) {
                $hasCond = false;

                if (!empty($allSubjectIds)) {
                    $subQuery->whereIn('g.monhoc_id', $allSubjectIds);
                    $hasCond = true;
                }

                if (!empty($teacherIdentifiers)) {
                    if ($hasCond) {
                        $subQuery->orWhereIn('g.created_by', $teacherIdentifiers);
                    } else {
                        $subQuery->whereIn('g.created_by', $teacherIdentifiers);
                        $hasCond = true;
                    }
                }

                if ($hasCond) {
                    $subQuery->orWhereNull('g.monhoc_id');
                } else {
                    $subQuery->whereNull('g.monhoc_id');
                }
            });
        }

        $scope = !empty($filters['scope']) ? (string)$filters['scope'] : null;

        if ('my' === $scope && !empty($teacherIdentifiers)) {
            $query->whereIn('g.created_by', $teacherIdentifiers);
        }

        return $query->count();
    }

    /**
     * Get question groups view data for teacher portal.
     *
     * @param array $ctx
     * @param array $filters
     *
     * @return array
     */
    public function getQuestionGroupsViewData(array $ctx, array $filters = []): array
    {
        $classIds = $ctx['class_ids'] ?? [];
        $gv = $ctx['gv'] ?? null;
        $isAdmin = !empty($ctx['is_admin']);

        $classes = collect();

        if (!empty($classIds)) {
            $classes = DB::table('table_center_lophocphan')
                ->whereIn('id', $classIds)
                ->whereNull('deleted_at')
                ->select('id', 'ten_lop', 'ma_lop', 'id_hocphan', 'program_id')
                ->get();
        }

        $subjectIds = $classes->pluck('id_hocphan')->filter()->map(fn ($id) => (int)$id)->all();
        $programIds = $classes->pluck('program_id')->filter()->map(fn ($id) => (int)$id)->all();

        $programSubjectIds = [];

        if (!empty($programIds) && Schema::hasTable('table_center_program_hocphan')) {
            $programSubjectIds = DB::table('table_center_program_hocphan')
                ->whereIn('program_id', $programIds)
                ->pluck('id_hocphan')
                ->filter()
                ->map(fn ($id) => (int)$id)
                ->all();
        }

        $allSubjectIds = array_values(array_unique(array_merge($subjectIds, $programSubjectIds)));

        $teacherIdentifiers = array_values(array_filter([
            $gv->email ?? null,
            $gv->username ?? null,
            $gv->ma_gv ?? null,
            session('emailgv'),
        ]));

        $subjectsQuery = DB::table('table_center_monhoc')
            ->select('id', 'ten_monhoc', 'ma_monhoc');

        if (!$isAdmin && !empty($allSubjectIds)) {
            $subjectsQuery->whereIn('id', $allSubjectIds);
        }

        $subjects = $subjectsQuery->orderBy('ten_monhoc')->get();

        if ($subjects->isEmpty()) {
            $subjects = DB::table('table_center_monhoc')
                ->select('id', 'ten_monhoc', 'ma_monhoc')
                ->orderBy('ten_monhoc')
                ->limit(50)
                ->get();
        }

        $subjectOptions = [
            ['value' => '', 'label' => 'Tất cả môn học'],
        ];

        foreach ($subjects as $sub) {
            $subjectOptions[] = [
                'value' => (string)$sub->id,
                'label' => $sub->ten_monhoc . (!empty($sub->ma_monhoc) ? ' (' . $sub->ma_monhoc . ')' : ''),
            ];
        }

        $baseQuery = DB::table('table_center_question_group AS g')
            ->leftJoin('table_center_monhoc AS m', 'g.monhoc_id', '=', 'm.id');

        if (!$isAdmin) {
            $baseQuery->where(function ($subQuery) use ($allSubjectIds, $teacherIdentifiers) {
                $hasCond = false;

                if (!empty($allSubjectIds)) {
                    $subQuery->whereIn('g.monhoc_id', $allSubjectIds);
                    $hasCond = true;
                }

                if (!empty($teacherIdentifiers)) {
                    if ($hasCond) {
                        $subQuery->orWhereIn('g.created_by', $teacherIdentifiers);
                    } else {
                        $subQuery->whereIn('g.created_by', $teacherIdentifiers);
                        $hasCond = true;
                    }
                }

                if ($hasCond) {
                    $subQuery->orWhereNull('g.monhoc_id');
                } else {
                    $subQuery->whereNull('g.monhoc_id');
                }
            });
        }

        $totalGroupsAll = (clone $baseQuery)->count('g.id');
        $totalMyGroups = 0;

        if (!empty($teacherIdentifiers)) {
            $totalMyGroups = (clone $baseQuery)->whereIn('g.created_by', $teacherIdentifiers)->count('g.id');
        }

        $accessibleGroupIds = (clone $baseQuery)->pluck('g.id')->filter()->map(fn ($id) => (int)$id)->all();
        $totalGroupQuestions = 0;

        if (!empty($accessibleGroupIds)) {
            $totalGroupQuestions = DB::table('table_center_question_group_item')
                ->whereIn('group_id', $accessibleGroupIds)
                ->count();
        }

        $statCards = [
            [
                'label' => 'Tổng bộ đề nhóm',
                'count' => $totalGroupsAll,
                'icon' => 'fa-object-group',
                'type' => 'primary',
            ],
            [
                'label' => 'Bộ đề của tôi',
                'count' => $totalMyGroups,
                'icon' => 'fa-user-circle',
                'type' => 'success',
            ],
            [
                'label' => 'Tổng câu hỏi con',
                'count' => $totalGroupQuestions,
                'icon' => 'fa-list-ol',
                'type' => 'info',
            ],
        ];

        $filteredQuery = clone $baseQuery;

        $search = trim((string)($filters['search'] ?? ($filters['q'] ?? '')));

        if ('' !== $search) {
            $filteredQuery->where(function ($q) use ($search) {
                $q->where('g.ten_nhom', 'LIKE', "%{$search}%")
                    ->orWhere('g.tieu_de', 'LIKE', "%{$search}%")
                    ->orWhere('g.mo_ta', 'LIKE', "%{$search}%")
                    ->orWhere('m.ten_monhoc', 'LIKE', "%{$search}%");
            });
        }

        $monHocId = !empty($filters['monhoc_id']) ? (int)$filters['monhoc_id'] : null;

        if ($monHocId) {
            $filteredQuery->where('g.monhoc_id', $monHocId);
        }

        $questionCount = (string)($filters['question_count'] ?? '');
        $groupItemCount = '(SELECT COUNT(*) FROM table_center_question_group_item WHERE group_id = g.id)';

        if ('empty' === $questionCount) {
            $filteredQuery->whereRaw($groupItemCount . ' = 0');
        } elseif ('1-5' === $questionCount) {
            $filteredQuery->whereRaw($groupItemCount . ' BETWEEN 1 AND 5');
        } elseif ('6-10' === $questionCount) {
            $filteredQuery->whereRaw($groupItemCount . ' BETWEEN 6 AND 10');
        } elseif ('11+' === $questionCount) {
            $filteredQuery->whereRaw($groupItemCount . ' > 10');
        }

        $tuNgay = !empty($filters['tu_ngay']) ? $filters['tu_ngay'] : null;

        if ($tuNgay) {
            try {
                $filteredQuery->where('g.created_at', '>=', Carbon::parse($tuNgay)->startOfDay());
            } catch (Throwable) {
            }
        }

        $denNgay = !empty($filters['den_ngay']) ? $filters['den_ngay'] : null;

        if ($denNgay) {
            try {
                $filteredQuery->where('g.created_at', '<=', Carbon::parse($denNgay)->endOfDay());
            } catch (Throwable) {
            }
        }

        $sort = (string)($filters['sort'] ?? CenterQuestionBankConstants::DEFAULT_SORT);

        if (CenterQuestionBankConstants::SORT_OLDEST === $sort || 'oldest' === $sort) {
            $filteredQuery->orderBy('g.created_at', 'asc')->orderBy('g.id', 'asc');
        } else {
            $filteredQuery->orderBy('g.created_at', 'desc')->orderBy('g.id', 'desc');
        }

        $groups = $filteredQuery
            ->select([
                'g.*',
                'm.ten_monhoc',
                'm.ma_monhoc',
                DB::raw('(SELECT COUNT(*) FROM table_center_question_group_item WHERE group_id = g.id) AS children_count'),
            ])
            ->paginate(15)
            ->withQueryString();

        foreach ($groups as $g) {
            $g->children_count = (int)($g->children_count ?? 0);
            $g->is_owner = !empty($teacherIdentifiers) && in_array((string)$g->created_by, $teacherIdentifiers, true);
            $g->created_at_display = $g->created_at ? Carbon::parse($g->created_at)->format('H:i d/m/Y') : '—';
            $preview = (string)($g->tieu_de ?: $g->mo_ta);
            $g->preview_description = '' !== trim($preview) ? trim(strip_tags($preview)) : null;
            $g->media_url = !empty($g->file_dinh_kem) ? $this->resolveMediaUrl((string)$g->file_dinh_kem) : null;
        }

        $categories = DB::table('table_center_category')->select('id', 'ten')->orderBy('ten')->get();
        $catOptions = [
            ['value' => '', 'label' => 'Tất cả danh mục'],
        ];

        foreach ($categories as $cat) {
            $catOptions[] = [
                'value' => (string)$cat->id,
                'label' => $cat->ten,
            ];
        }

        $sortSelectOptions = [
            ['value' => 'newest', 'label' => 'Gần nhất'],
            ['value' => 'oldest', 'label' => 'Cũ nhất'],
        ];

        return [
            'groups' => $groups,
            'totalGroups' => $groups->total(),
            'statCards' => $statCards,
            'subjects' => $subjects,
            'subjectOptions' => $subjectOptions,
            'categories' => $categories,
            'catOptions' => $catOptions,
            'categoryOptions' => $catOptions,
            'sortSelectOptions' => $sortSelectOptions,
            'questionGroups' => $groups->getCollection(),
            'allExistingQuestionGroups' => DB::table('table_center_question_group')
                ->whereNotNull('ten_nhom')
                ->where('ten_nhom', '!=', '')
                ->select('id', 'ten_nhom', 'monhoc_id')
                ->get(),
            'questions' => new LengthAwarePaginator([], 0, 15),
            'totalQ' => 0,
            'filters' => [
                'tab' => 'group',
                'search' => $search,
                'monhoc_id' => $monHocId ? (string)$monHocId : '',
                'question_count' => $questionCount,
                'tu_ngay' => $tuNgay ?? '',
                'den_ngay' => $denNgay ?? '',
                'sort' => $sort,
            ],
            'teacherName' => $gv ? trim(($gv->hodem ?? '') . ' ' . ($gv->ten ?? '')) : '',
            'teacherEmail' => $gv->email ?? session('emailgv'),
        ];
    }

    /**
     * Get question group detail with child items.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function getQuestionGroupDetail(int $id): ?object
    {
        $group = DB::table('table_center_question_group AS g')
            ->leftJoin('table_center_monhoc AS m', 'g.monhoc_id', '=', 'm.id')
            ->where('g.id', $id)
            ->select('g.*', 'm.ten_monhoc', 'm.ma_monhoc')
            ->first();

        if (!$group) {
            return null;
        }

        $items = DB::table('table_center_question_group_item')
            ->where('group_id', $id)
            ->orderBy('thu_tu')
            ->orderBy('id')
            ->get();

        $group->items = $items;

        return $group;
    }

    /**
     * Save new question group with child items.
     *
     * @param array $groupData
     * @param array $questions
     *
     * @return int
     */
    public function saveQuestionGroup(array $groupData, array $questions = []): int
    {
        return DB::transaction(function () use ($groupData, $questions) {
            $groupId = (int)DB::table('table_center_question_group')->insertGetId([
                'ten_nhom' => $groupData['ten_nhom'],
                'tieu_de' => $groupData['tieu_de'] ?? null,
                'file_dinh_kem' => $groupData['file_dinh_kem'] ?? null,
                'so_cau_tron' => (int)($groupData['so_cau_tron'] ?? 0),
                'shuffle_questions' => !empty($groupData['shuffle_questions']) ? 1 : 0,
                'mo_ta' => $groupData['mo_ta'] ?? null,
                'monhoc_id' => !empty($groupData['monhoc_id']) ? (int)$groupData['monhoc_id'] : null,
                'created_by' => $groupData['created_by'] ?? 'gv',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($questions as $idx => $q) {
                DB::table('table_center_question_group_item')->insert([
                    'group_id' => $groupId,
                    'question_id' => !empty($q['question_id']) ? (int)$q['question_id'] : (!empty($q['bank_question_id']) ? (int)$q['bank_question_id'] : null),
                    'loai_cau_hoi' => $q['loai_cau_hoi'] ?? 'CHON_MOT',
                    'do_kho' => $q['do_kho'] ?? 'trung_binh',
                    'noi_dung' => $q['noi_dung'] ?? '',
                    'file_dinh_kem' => $q['file_dinh_kem'] ?? null,
                    'media_files' => json_encode($q['media_files'] ?? [], JSON_UNESCAPED_UNICODE),
                    'dap_an' => $this->formatQuestionGroupItemAnswers($q),
                    'thu_tu' => (int)($q['thu_tu'] ?? $idx),
                ]);
            }

            return $groupId;
        });
    }

    /**
     * Update question group with child items.
     *
     * @param int $id
     * @param array $groupData
     * @param array $questions
     *
     * @return bool
     */
    public function updateQuestionGroup(int $id, array $groupData, array $questions = []): bool
    {
        return DB::transaction(function () use ($id, $groupData, $questions) {
            $data = [
                'ten_nhom' => $groupData['ten_nhom'],
                'tieu_de' => $groupData['tieu_de'] ?? null,
                'so_cau_tron' => (int)($groupData['so_cau_tron'] ?? 0),
                'shuffle_questions' => !empty($groupData['shuffle_questions']) ? 1 : 0,
                'mo_ta' => $groupData['mo_ta'] ?? null,
                'monhoc_id' => !empty($groupData['monhoc_id']) ? (int)$groupData['monhoc_id'] : null,
                'updated_at' => now(),
            ];

            if (array_key_exists('file_dinh_kem', $groupData)) {
                $data['file_dinh_kem'] = $groupData['file_dinh_kem'];
            }

            DB::table('table_center_question_group')->where('id', $id)->update($data);

            if (isset($groupData['replace_items']) && $groupData['replace_items']) {
                DB::table('table_center_question_group_item')->where('group_id', $id)->delete();

                foreach ($questions as $idx => $q) {
                    DB::table('table_center_question_group_item')->insert([
                        'group_id' => $id,
                        'question_id' => !empty($q['question_id']) ? (int)$q['question_id'] : (!empty($q['bank_question_id']) ? (int)$q['bank_question_id'] : null),
                        'loai_cau_hoi' => $q['loai_cau_hoi'] ?? 'CHON_MOT',
                        'do_kho' => $q['do_kho'] ?? 'trung_binh',
                        'noi_dung' => $q['noi_dung'] ?? '',
                        'file_dinh_kem' => $q['file_dinh_kem'] ?? null,
                        'media_files' => json_encode($q['media_files'] ?? [], JSON_UNESCAPED_UNICODE),
                        'dap_an' => $this->formatQuestionGroupItemAnswers($q),
                        'thu_tu' => (int)($q['thu_tu'] ?? $idx),
                    ]);
                }
            }

            return true;
        });
    }

    /**
     * Delete question group and child items.
     *
     * @param int $id
     *
     * @return bool
     */
    public function deleteQuestionGroup(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            DB::table('table_center_question_group_item')->where('group_id', $id)->delete();
            DB::table('table_center_question_group')->where('id', $id)->delete();

            return true;
        });
    }

    /**
     * Create category.
     *
     * @param array $data
     *
     * @return object
     */
    public function createCategory(array $data): object
    {
        $id = DB::table('table_center_category')->insertGetId([
            'ten' => $data['ten'],
            'slug' => Str::slug($data['ten']),
            'loai' => $data['loai'] ?? 'cauhoi',
            'mo_ta' => $data['mo_ta'] ?? null,
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return DB::table('table_center_category')->where('id', $id)->first();
    }

    /**
     * Get active subjects.
     *
     * @return Collection
     */
    public function getActiveSubjects(): Collection
    {
        return DB::table('table_center_monhoc')
            ->orderBy('ten_monhoc')
            ->get(['id', 'ten_monhoc', 'ma_monhoc']);
    }

    /**
     * Get normalized group items for group edit form.
     *
     * @param int $id
     *
     * @return Collection
     */
    public function getNormalizedGroupItems(int $id): Collection
    {
        return DB::table('table_center_question_group_item')
            ->where('group_id', $id)
            ->orderBy('thu_tu')
            ->orderBy('id')
            ->get()
            ->map(function ($item) {
                $decoded = $item->dap_an ? json_decode($item->dap_an, true) : null;
                $isRich = is_array($decoded) && (($decoded['schema'] ?? null) === 'group_question_rich_v1');

                if ($isRich) {
                    $item->dap_an_parsed = $decoded['answers'] ?? [];
                    $item->dap_an_dung = $decoded['dap_an_dung'] ?? '';
                    $item->giai_thich = $decoded['giai_thich'] ?? '';
                    $item->options_json = $decoded['options_json'] ?? null;
                    $item->pairs_json = $decoded['pairs_json'] ?? null;
                    $item->source_bank_id = $decoded['source_bank_id'] ?? null;
                    $item->source_group_item_id = $decoded['source_group_item_id'] ?? null;
                } else {
                    $item->dap_an_parsed = is_array($decoded) ? $decoded : [];
                    $item->dap_an_dung = '';
                    $item->giai_thich = '';
                    $item->options_json = null;
                    $item->pairs_json = null;
                    $item->source_bank_id = null;
                    $item->source_group_item_id = null;
                }

                return $item;
            });
    }

    /**
     * Search standalone questions for group picker.
     *
     * @param string $search
     * @param array $monhocIds
     *
     * @return array
     */
    public function searchStandaloneQuestionsForGroup(string $search, array $monhocIds = []): array
    {
        $query = DB::table('table_center_question_bank as q')
            ->leftJoin('table_center_monhoc as m', 'q.monhoc_id', '=', 'm.id')
            ->whereNull('q.deleted_at')
            ->whereNull('q.group_id')
            ->whereNull('q.parent_id')
            ->select('q.id', 'q.noi_dung', 'q.loai', 'q.do_kho', 'q.monhoc_id', 'm.ten_monhoc');

        if (!empty($monhocIds)) {
            $query->whereIn('q.monhoc_id', array_map('intval', $monhocIds));
        }

        if ('' !== $search) {
            $query->where(function ($sub) use ($search) {
                $sub->where('q.noi_dung', 'like', "%{$search}%")
                    ->orWhere('q.tag', 'like', "%{$search}%");
            });
        }

        return $query->orderByDesc('q.id')->limit(50)->get()->toArray();
    }

    /**
     * Preview bank questions for group.
     *
     * @param array $ids
     *
     * @return array
     */
    public function previewBankQuestionsForGroup(array $ids): array
    {
        $ids = array_values(array_unique(array_map('intval', $ids)));

        if (empty($ids)) {
            return [];
        }

        $questions = DB::table('table_center_question_bank')
            ->whereIn('id', $ids)
            ->whereNull('deleted_at')
            ->get()
            ->keyBy('id');

        return collect($ids)->filter(fn ($id) => isset($questions[$id]))->map(function ($id) use ($questions) {
            $q = $questions[$id];
            $answers = [];
            $optionsJson = $q->options_json;

            if (!empty($optionsJson)) {
                $decoded = json_decode($optionsJson, true);

                if (is_array($decoded) && isset($decoded['options'])) {
                    $answers = $decoded['options'];
                } elseif (is_array($decoded)) {
                    $answers = $decoded;
                }
            }

            return [
                'bank_question_id' => (int)$q->id,
                'loai_cau_hoi' => $q->loai ?: 'CHON_MOT',
                'do_kho' => $q->do_kho ?: 'trung_binh',
                'noi_dung' => $q->noi_dung ?: '',
                'dap_an' => $answers,
                'dap_an_dung' => $q->dap_an_dung ?: '',
                'giai_thich' => $q->giai_thich ?: '',
                'options_json' => $q->options_json,
                'pairs_json' => $q->pairs_json,
                'existing_file' => $q->media_file ?: ($q->file_dinh_kem ?: null),
            ];
        })->values()->all();
    }

    /**
     * Search source groups for group picker.
     *
     * @param string $search
     * @param int|null $exceptId
     *
     * @return array
     */
    public function searchSourceGroupsForGroup(string $search, ?int $exceptId = null): array
    {
        $query = DB::table('table_center_question_group as g')
            ->leftJoin('table_center_monhoc as m', 'g.monhoc_id', '=', 'm.id')
            ->select(
                'g.id',
                'g.ten_nhom',
                'g.tieu_de',
                'g.created_at',
                'm.ten_monhoc',
                DB::raw('(SELECT COUNT(*) FROM table_center_question_group_item WHERE group_id = g.id) as total_questions')
            );

        if ($exceptId) {
            $query->where('g.id', '!=', $exceptId);
        }

        if ('' !== $search) {
            $query->where(function ($sub) use ($search) {
                $sub->where('g.ten_nhom', 'like', "%{$search}%")
                    ->orWhere('g.tieu_de', 'like', "%{$search}%");
            });
        }

        return $query->orderByDesc('g.id')->limit(30)->get()->toArray();
    }

    /**
     * Get items of source group for picker.
     *
     * @param int $groupId
     *
     * @return array
     */
    public function getSourceGroupItems(int $groupId): array
    {
        return DB::table('table_center_question_group_item')
            ->where('group_id', $groupId)
            ->orderBy('thu_tu')
            ->orderBy('id')
            ->select('id', 'noi_dung', 'loai_cau_hoi', 'do_kho', 'dap_an', 'file_dinh_kem', 'media_files')
            ->get()
            ->map(function ($item) {
                $decoded = $item->dap_an ? json_decode($item->dap_an, true) : null;
                $isRich = is_array($decoded) && (($decoded['schema'] ?? null) === 'group_question_rich_v1');

                return [
                    'id' => (int)$item->id,
                    'noi_dung' => $item->noi_dung,
                    'loai_cau_hoi' => $item->loai_cau_hoi,
                    'dap_an' => $isRich ? ($decoded['answers'] ?? []) : (is_array($decoded) ? $decoded : []),
                    'dap_an_dung' => $isRich ? ($decoded['dap_an_dung'] ?? '') : '',
                    'options_json' => $isRich ? ($decoded['options_json'] ?? null) : null,
                    'existing_file' => $item->file_dinh_kem,
                    'media_files' => json_decode((string)($item->media_files ?? '[]'), true) ?: null,
                ];
            })->all();
    }

    /**
     * Preview selected group items for copying.
     *
     * @param int $groupId
     * @param array $ids
     *
     * @return array
     */
    public function previewGroupItems(int $groupId, array $ids): array
    {
        $ids = array_values(array_unique(array_map('intval', $ids)));

        if (empty($ids)) {
            return [];
        }

        $items = DB::table('table_center_question_group_item')
            ->where('group_id', $groupId)
            ->whereIn('id', $ids)
            ->get()
            ->keyBy('id');

        return collect($ids)->filter(fn ($id) => isset($items[$id]))->map(function ($id) use ($items) {
            $item = $items[$id];
            $decoded = $item->dap_an ? json_decode($item->dap_an, true) : null;
            $isRich = is_array($decoded) && (($decoded['schema'] ?? null) === 'group_question_rich_v1');

            return [
                'source_group_item_id' => (int)$item->id,
                'bank_question_id' => $isRich ? ($decoded['source_bank_id'] ?? null) : null,
                'loai_cau_hoi' => $item->loai_cau_hoi ?: 'TL_DAI',
                'do_kho' => $item->do_kho ?: 'trung_binh',
                'noi_dung' => $item->noi_dung ?: '',
                'dap_an' => $isRich ? ($decoded['answers'] ?? []) : (is_array($decoded) ? $decoded : []),
                'dap_an_dung' => $isRich ? ($decoded['dap_an_dung'] ?? '') : '',
                'giai_thich' => $isRich ? ($decoded['giai_thich'] ?? '') : '',
                'options_json' => $isRich ? ($decoded['options_json'] ?? null) : null,
                'pairs_json' => $isRich ? ($decoded['pairs_json'] ?? null) : null,
                'existing_file' => $item->file_dinh_kem,
                'media_files' => json_decode((string)($item->media_files ?? '[]'), true) ?: null,
            ];
        })->values()->all();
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

        if (file_exists(public_path('uploads/' . ltrim($trimPath, '/')))) {
            return asset('uploads/' . ltrim($trimPath, '/'));
        }

        return asset('storage/' . ltrim($trimPath, '/'));
    }

    /**
     * Format question group item answer data into rich JSON format.
     *
     * @param array $q
     *
     * @return string|null
     */
    private function formatQuestionGroupItemAnswers(array $q): ?string
    {
        $dapAn = $q['dap_an'] ?? null;

        if (is_array($dapAn) && isset($dapAn['schema']) && 'group_question_rich_v1' === $dapAn['schema']) {
            return json_encode($dapAn, JSON_UNESCAPED_UNICODE);
        }

        $answers = is_array($dapAn) ? $dapAn : [];
        $dapAnDung = $q['dap_an_dung'] ?? ($dapAn['dap_an_dung'] ?? null);
        $giaiThich = $q['giai_thich'] ?? ($dapAn['giai_thich'] ?? null);
        $optionsJson = $q['options_json'] ?? ($dapAn['options_json'] ?? null);
        $pairsJson = $q['pairs_json'] ?? ($dapAn['pairs_json'] ?? null);

        return json_encode([
            'schema' => 'group_question_rich_v1',
            'answers' => $answers,
            'dap_an_dung' => $dapAnDung,
            'giai_thich' => $giaiThich,
            'options_json' => $optionsJson,
            'pairs_json' => $pairsJson,
        ], JSON_UNESCAPED_UNICODE);
    }
}
