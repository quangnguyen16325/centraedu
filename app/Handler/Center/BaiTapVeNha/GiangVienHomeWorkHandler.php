<?php

namespace App\Handler\Center\BaiTapVeNha;

use App\Repository\Center\BaiTapVeNhaRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use stdClass;

class GiangVienHomeWorkHandler
{
    private const OBJECTIVE_TYPES = [
        'CHON_MOT',
        '1_LUA_CHON',
        'AUDIO_CHON_TRANH',
        'CHON_NHIEU',
        'NHIEU_LUA_CHON',
    ];
    private const NESTED_CHILD_TYPES = ['AUDIO_TRAC_NGHIEM', 'DOC_DOAN_TRAC_NGHIEM'];

    public function __construct(
        private readonly BaiTapVeNhaRepository $repository
    ) {
    }

    /**
     * @param Collection $questions
     *
     * @return void
     */
    protected function attachQuestionChildren(Collection $questions): void
    {
        $parentIds = $questions->pluck('id')->filter()->values();

        if ($parentIds->isEmpty()) {
            return;
        }

        $childrenByParent = DB::table('table_center_question_bank')
            ->whereIn('parent_id', $parentIds)
            ->orderBy('id')
            ->get()
            ->groupBy('parent_id');

        foreach ($questions as $question) {
            $children = ($childrenByParent[$question->id] ?? collect())->values();

            if ($children->isEmpty() && $this->usesNestedChildQuestions((string)($question->loai ?? ''))) {
                $children = collect($this->extractEmbeddedNestedChildren($question))
                    ->map(fn (array $child) => $this->normalizeEmbeddedNestedChild($child))
                    ->values();
            }

            $question->children = $children;
        }
    }

    /**
     * @param string $questionType
     *
     * @return bool
     */
    protected function usesNestedChildQuestions(string $questionType): bool
    {
        return in_array(strtoupper(trim($questionType)), self::NESTED_CHILD_TYPES, true);
    }

    /**
     * @param object $question
     *
     * @return array
     */
    protected function extractEmbeddedNestedChildren(object $question): array
    {
        if (is_array($question->children ?? null)) {
            return $question->children;
        }

        $options = json_decode((string)($question->options_json ?? ''), true);

        return is_array($options['children'] ?? null) ? $options['children'] : [];
    }

    /**
     * @param array $child
     *
     * @return stdClass
     */
    protected function normalizeEmbeddedNestedChild(array $child): stdClass
    {
        $question = new stdClass();
        $question->noi_dung = $child['noi_dung'] ?? $child['content'] ?? '';
        $question->loai = strtoupper((string)($child['loai'] ?? $child['type'] ?? 'CHON_MOT'));
        $question->giai_thich = $child['giai_thich'] ?? $child['explanation'] ?? null;
        $question->dap_an_dung = null;
        $question->options_json = null;
        $question->pairs_json = null;

        $options = collect($child['options'] ?? $child['answers'] ?? [])
            ->map(function ($option, int $index) use (&$question) {
                $label = strtoupper((string)($option['label'] ?? chr(65 + $index)));

                if (!empty($option['is_correct'])) {
                    $question->dap_an_dung = trim(($question->dap_an_dung ? $question->dap_an_dung . ',' : '') . $label, ',');
                }

                return [
                    'label' => $label,
                    'text' => $option['text'] ?? $option['content'] ?? '',
                    'is_correct' => !empty($option['is_correct']),
                ];
            })
            ->filter(fn (array $option) => '' !== trim((string)($option['text'] ?? '')))
            ->values()
            ->all();

        $question->options_json = !empty($options) ? json_encode($options, JSON_UNESCAPED_UNICODE) : null;

        return $question;
    }

    /**
     * @param int $homeworkId
     *
     * @return Collection
     */
    protected function loadHomeworkQuestions(int $homeworkId): Collection
    {
        $refs = DB::table('table_center_bai_tap_questions')
            ->where('bai_tap_id', $homeworkId)
            ->orderBy('thu_tu')
            ->get();

        $rubric = json_decode((string)(DB::table('table_center_bai_tap')->where('id', $homeworkId)->value('rubric') ?? ''), true);
        $selectedRefs = collect(is_array($rubric['selected_question_refs'] ?? null) ? $rubric['selected_question_refs'] : []);
        $normalizedRefs = $this->normalizeStoredHomeworkRefs($selectedRefs);
        $groupIds = collect(is_array($rubric['question_group_ids'] ?? null) ? $rubric['question_group_ids'] : [])
            ->filter()
            ->map(fn ($id) => (int)$id)
            ->values();

        if ($refs->isEmpty() && $groupIds->isEmpty() && $selectedRefs->isEmpty()) {
            return collect();
        }

        $bankIds = $refs->pluck('question_id')->filter()->values();

        if ($normalizedRefs->isNotEmpty()) {
            $bankIds = $normalizedRefs->filter(fn ($ref) => ($ref['source'] ?? 'bank') === 'bank')
                ->pluck('id')->map(fn ($id) => (int)$id)->filter()->values();
            $groupIds = $groupIds
                ->merge($this->extractGroupIdsFromNormalizedRefs($normalizedRefs))
                ->filter()
                ->unique()
                ->values();
        }

        $bankQuestions = $bankIds->isNotEmpty()
            ? DB::table('table_center_question_bank')->whereIn('id', $bankIds)->get()->keyBy('id')
            : collect();

        if ($bankQuestions->isNotEmpty()) {
            $this->attachQuestionChildren($bankQuestions);
        }

        $groupQuestions = $this->loadQuestionGroups($groupIds)->keyBy('id');
        $groupItemQuestions = $groupQuestions->flatMap(function ($group) {
            return collect($group->children ?? [])->mapWithKeys(function ($child) {
                $key = (string)($child->ref_id ?? (($child->group_id ?? '') . ':' . ($child->item_id ?? '')));

                return ':' !== $key ? [$key => $child] : [];
            });
        });

        $ordered = collect();

        if ($normalizedRefs->isNotEmpty()) {
            $order = 1;

            foreach ($normalizedRefs as $ref) {
                $source = strtolower((string)($ref['source'] ?? 'bank'));
                $id = $ref['id'] ?? 0;

                if ('group' === $source && isset($groupQuestions[$id])) {
                    $question = clone $groupQuestions[$id];
                    $question->thu_tu = $order++;
                    $ordered->push($question);
                } elseif ('group_item' === $source && isset($groupItemQuestions[(string)$id])) {
                    $question = clone $groupItemQuestions[(string)$id];
                    $question->thu_tu = $order++;
                    $ordered->push($question);
                } elseif ('bank' === $source && isset($bankQuestions[$id])) {
                    $question = clone $bankQuestions[$id];
                    $question->source = 'bank';
                    $question->thu_tu = $order++;
                    $ordered->push($question);
                }
            }
        } else {
            foreach ($refs as $ref) {
                if ($ref->question_id && isset($bankQuestions[$ref->question_id])) {
                    $question = clone $bankQuestions[$ref->question_id];
                    $question->source = 'bank';
                    $question->thu_tu = $ref->thu_tu;
                    $ordered->push($question);
                }
            }

            $nextOrder = $ordered->count();

            foreach ($groupIds as $groupId) {
                if (isset($groupQuestions[$groupId])) {
                    $question = clone $groupQuestions[$groupId];
                    $question->thu_tu = ++$nextOrder;
                    $ordered->push($question);
                }
            }
        }

        $rowMap = $refs->keyBy(function ($row) {
            return (string)(
                data_get($row, 'question_key')
                ?: data_get($row, 'question_id')
                ?: data_get($row, 'ref_value')
                ?: data_get($row, 'id')
            );
        });

        return $ordered
            ->sortBy('thu_tu')
            ->values()
            ->map(fn ($question) => $this->enrichQuestionWithSubmissionMeta($question, $rowMap));
    }

    /**
     * @param Collection $selectedRefs
     *
     * @return Collection
     */
    protected function normalizeStoredHomeworkRefs(Collection $selectedRefs): Collection
    {
        return $selectedRefs->map(function ($ref) {
            if (is_array($ref)) {
                $source = strtolower((string)($ref['source'] ?? 'bank'));
                $id = $ref['id'] ?? null;

                if ('group_item' === $source) {
                    $id = (string)($id ?? $ref['ref_id'] ?? '');

                    return '' !== $id ? ['source' => 'group_item', 'id' => $id] : null;
                }

                if ('group' === $source) {
                    $id = (int)($id ?? $ref['group_id'] ?? 0);

                    return $id > 0 ? ['source' => 'group', 'id' => $id] : null;
                }

                $id = (int)($id ?? $ref['question_id'] ?? 0);

                return $id > 0 ? ['source' => 'bank', 'id' => $id] : null;
            }

            if (is_numeric($ref)) {
                $id = (int)$ref;

                return $id > 0 ? ['source' => 'bank', 'id' => $id] : null;
            }

            if (is_string($ref)) {
                $value = trim($ref);

                if ('' === $value) {
                    return null;
                }

                if (preg_match('/^\d+:\d+$/', $value)) {
                    return ['source' => 'group_item', 'id' => $value];
                }

                if (ctype_digit($value)) {
                    return ['source' => 'bank', 'id' => (int)$value];
                }
            }

            return null;
        })->filter()->values();
    }

    /**
     * @param Collection $normalizedRefs
     *
     * @return Collection
     */
    protected function extractGroupIdsFromNormalizedRefs(Collection $normalizedRefs): Collection
    {
        return $normalizedRefs->map(function ($ref) {
            $source = strtolower((string)($ref['source'] ?? 'bank'));
            $id = $ref['id'] ?? null;

            if ('group' === $source) {
                return (int)$id;
            }

            if ('group_item' === $source && is_string($id) && preg_match('/^(\d+):\d+$/', $id, $matches)) {
                return (int)$matches[1];
            }

            return null;
        })->filter()->values();
    }

    /**
     * @param Collection $groupIds
     *
     * @return Collection
     */
    protected function loadQuestionGroups(Collection $groupIds): Collection
    {
        if ($groupIds->isEmpty()) {
            return collect();
        }

        $groups = DB::table('table_center_question_group AS g')
            ->leftJoin('table_center_monhoc AS m', 'g.monhoc_id', '=', 'm.id')
            ->select('g.*', 'm.ten_monhoc AS mon_hoc_ten')
            ->whereIn('g.id', $groupIds)
            ->get();

        $itemsByGroup = DB::table('table_center_question_group_item')
            ->whereIn('group_id', $groupIds)
            ->orderBy('thu_tu')
            ->get()
            ->groupBy('group_id');

        return $groups->map(function ($group) use ($itemsByGroup) {
            $children = collect($itemsByGroup[$group->id] ?? [])
                ->map(fn ($item) => $this->mapGroupItemToQuestion($item, $group->id))
                ->values();

            $question = new stdClass();
            $question->id = $group->id;
            $question->source = 'group';
            $question->loai = 'CUM_CAU_HOI';
            $question->noi_dung = $group->tieu_de ?: $group->ten_nhom;
            $question->giai_thich = $group->mo_ta;
            $question->children = $children;
            $question->child_count = $children->count();
            $question->mon_hoc_ten = $group->mon_hoc_ten ?? null;

            return $question;
        });
    }

    /**
     * @param object $item
     * @param int $groupId
     *
     * @return stdClass
     */
    protected function mapGroupItemToQuestion(object $item, int $groupId): stdClass
    {
        $question = new stdClass();
        $question->id = 'g_' . $groupId . '_' . $item->id;
        $question->source = 'group_item';
        $question->group_id = $groupId;
        $question->item_id = (int)$item->id;
        $question->ref_id = $groupId . ':' . $item->id;
        $question->loai = strtoupper((string)($item->loai_cau_hoi ?? 'TL_DAI'));
        $question->noi_dung = $item->noi_dung;
        $question->giai_thich = null;
        $question->options_json = null;
        $question->pairs_json = null;
        $question->dap_an_dung = null;

        $decoded = json_decode($item->dap_an ?? '[]', true);
        $isRich = is_array($decoded) && isset($decoded['schema']) && 'group_question_rich_v1' === $decoded['schema'];
        $answers = $isRich ? ($decoded['answers'] ?? []) : (is_array($decoded) ? $decoded : []);
        $question->giai_thich = $isRich ? ($decoded['giai_thich'] ?? null) : null;
        $question->options_json = $isRich ? ($decoded['options_json'] ?? null) : null;
        $question->pairs_json = $isRich ? ($decoded['pairs_json'] ?? null) : null;
        $question->dap_an_dung = $isRich ? ($decoded['dap_an_dung'] ?? null) : null;

        if (in_array($question->loai, ['CHON_MOT', 'CHON_NHIEU'], true) && !$question->options_json) {
            $options = [];

            foreach (array_values($answers) as $idx => $answer) {
                $options[] = [
                    'label' => chr(65 + $idx),
                    'text' => $answer['text'] ?? '',
                    'is_correct' => !empty($answer['is_correct']),
                ];
            }

            $question->options_json = json_encode($options, JSON_UNESCAPED_UNICODE);
        } elseif ('NOI' === $question->loai && !$question->pairs_json) {
            $pairs = [];

            foreach ($answers as $answer) {
                $pairs[] = [
                    'left' => $answer['text'] ?? '',
                    'right' => $answer['match_key'] ?? '',
                ];
            }

            $question->pairs_json = json_encode($pairs, JSON_UNESCAPED_UNICODE);
        } elseif (!$question->dap_an_dung && !empty($answers)) {
            $question->dap_an_dung = collect($answers)
                ->filter(fn ($answer) => !empty($answer['is_correct']))
                ->pluck('text')
                ->filter()
                ->implode("\n");
        }

        if ('VUNG_NONG' === $question->loai) {
            $options = is_string($question->options_json) ? (json_decode($question->options_json, true) ?: []) : (is_array($question->options_json) ? $question->options_json : []);

            if ($item->file_dinh_kem && empty($options['image'])) {
                $options['image'] = $item->file_dinh_kem;
            }
            $question->options_json = json_encode($options, JSON_UNESCAPED_UNICODE);
        }

        if ('AUDIO_TRAC_NGHIEM' === $question->loai) {
            $options = is_string($question->options_json) ? (json_decode($question->options_json, true) ?: []) : (is_array($question->options_json) ? $question->options_json : []);

            if ($item->file_dinh_kem && empty($options['audio'])) {
                $options['audio'] = $item->file_dinh_kem;
            }
            $question->options_json = json_encode($options, JSON_UNESCAPED_UNICODE);
            $question->children = $options['children'] ?? [];
        }

        return $question;
    }

    /**
     * @param object $question
     * @param Collection $rowMap
     *
     * @return object
     */
    protected function enrichQuestionWithSubmissionMeta(object $question, Collection $rowMap): object
    {
        $questionKey = (string)($question->id ?? '');
        $row = $rowMap->get($questionKey);

        if (!$row && !empty($question->ref_id)) {
            $row = $rowMap->first(function ($candidate) use ($question) {
                return (string)data_get($candidate, 'ref_value', '') === (string)$question->ref_id;
            });
        }

        if ($row) {
            $resolvedQuestionType = (string)(data_get($row, 'question_type') ?: $this->resolveQuestionType((string)($question->loai ?? '')));
            $resolvedAutoGradeable = 1 === (int)data_get($row, 'auto_gradeable', 0)
                || $this->isObjectiveQuestionType((string)($question->loai ?? ''))
                || in_array($resolvedQuestionType, ['multiple_choice_single', 'multiple_choice_multi'], true);

            $question->question_row_id = (int)data_get($row, 'id');
            $question->submission_key = (string)(data_get($row, 'question_key') ?: $questionKey);
            $question->score = (float)data_get($row, 'score', 1);
            $question->auto_gradeable = $resolvedAutoGradeable ? 1 : 0;
            $question->question_type = $resolvedQuestionType;
        } else {
            $question->question_row_id = null;
            $question->submission_key = $questionKey;
            $question->score = 1.0;
            $question->auto_gradeable = $this->isObjectiveQuestionType((string)($question->loai ?? '')) ? 1 : 0;
            $question->question_type = $this->resolveQuestionType((string)($question->loai ?? ''));
        }

        if (collect($question->children ?? [])->isNotEmpty()) {
            $question->children = collect($question->children)
                ->map(fn ($child) => $this->enrichQuestionWithSubmissionMeta($child, $rowMap))
                ->values();
        }

        return $question;
    }

    /**
     * Check if a homework belongs to a JLPT curriculum.
     *
     * @param object $homework
     *
     * @return bool
     */
    public function isJlptHomework(object $homework): bool
    {
        $title = (string)($homework->ten ?? $homework->tieu_de ?? '');

        if (preg_match('/\b(jlpt|n[1-5])\b|tiếng nhật|japan/iu', $title)) {
            return true;
        }

        $programName = (string)($homework->ten_chuong_trinh ?? $homework->program_name ?? '');

        if (preg_match('/\b(jlpt|n[1-5])\b|tiếng nhật|japan/iu', $programName)) {
            return true;
        }

        $programId = (int)($homework->program_id ?? 0);

        if ($programId <= 0 && !empty($homework->center_lhp_id)) {
            $programId = (int)(DB::table('table_center_lophocphan')->where('id', $homework->center_lhp_id)->value('program_id') ?? 0);
        }

        if ($programId > 0) {
            $program = DB::table('table_center_program')->where('id', $programId)->select('ten', 'tags')->first();

            if ($program) {
                $text = ($program->ten ?? '') . ' ' . ($program->tags ?? '');

                if (preg_match('/\b(jlpt|n[1-5])\b|tiếng nhật|japan/iu', $text)) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Get teacher homework dashboard data.
     *
     * @param string $emailgv
     *
     * @return array
     */
    public function getIndexData(string $emailgv): array
    {
        $classes = $this->getTeacherClasses($emailgv);

        $classIds = $classes->pluck('id')->toArray();
        $classProgramIds = $this->buildClassProgramIds($classes);
        $curriculumHomeworkIdsByClass = $this->getProgramLinkedHomeworkIdsByClass($classes);
        $programIds = collect($classProgramIds)->flatten()->filter()->unique()->values()->toArray();

        if (empty($classIds)) {
            return [
                'classes' => $classes,
                'totalUngraded' => 0,
                'programs' => collect(),
                'examResults' => collect(),
                'students' => collect(),
            ];
        }

        $classHomeworks = DB::table('table_center_bai_tap')
            ->whereIn('center_lhp_id', $classIds)->orderBy('id', 'desc')
            ->get()->groupBy('center_lhp_id');

        $programHomeworks = !empty($programIds)
            ? DB::table('table_center_bai_tap AS bt')
                ->join('table_center_program AS p', 'bt.program_id', '=', 'p.id')
                ->whereIn('bt.program_id', $programIds)
                ->whereNull('bt.center_lhp_id')
                ->select('bt.*', 'p.ten AS ten_chuong_trinh')
                ->orderBy('bt.id', 'desc')
                ->get()
                ->groupBy('program_id')
            : collect();

        $curriculumHomeworkIds = collect($curriculumHomeworkIdsByClass)
            ->flatten()
            ->filter()
            ->unique()
            ->values()
            ->toArray();
        $curriculumHomeworks = !empty($curriculumHomeworkIds)
            ? DB::table('table_center_bai_tap')
                ->whereIn('id', $curriculumHomeworkIds)
                ->orderBy('id', 'desc')
                ->get()
                ->keyBy('id')
            : collect();

        $hwIds = $classHomeworks->flatten()->pluck('id')
            ->merge($programHomeworks->flatten()->pluck('id'))
            ->merge($curriculumHomeworkIds)
            ->unique()->values()->toArray();

        $submissions = $this->repository->getLatestOrderedSubmissions($hwIds, true);

        $enrollmentsByClass = DB::table('table_center_sv_lophocphan')
            ->whereIn('center_lhp_id', $classIds)
            ->where('trang_thai', 0)
            ->get(['center_lhp_id', 'masv'])
            ->groupBy('center_lhp_id')
            ->map(fn (Collection $rows) => $rows->pluck('masv')->map(fn ($masv) => (string)$masv)->all());

        $studentCounts = $enrollmentsByClass->map(fn (array $masvList) => count($masvList))->all();
        $studentClassIdsMap = [];

        foreach ($enrollmentsByClass as $cId => $masvList) {
            foreach ($masvList as $masv) {
                $studentClassIdsMap[$masv][] = (int)$cId;
            }
        }

        $programs = !empty($programIds)
            ? DB::table('table_center_program')
                ->whereIn('id', $programIds)
                ->select('id', 'ten', 'tags')
                ->orderBy('ten')
                ->get()
            : collect();
        $programMap = $programs->keyBy('id');

        $uniqueUngradedIds = [];

        foreach ($classes as $c) {
            $classId = (int)$c->id;
            $classMasv = $enrollmentsByClass->get($classId, []);
            $classMasvMap = array_fill_keys($classMasv, true);
            $c->student_masvs = $classMasv;

            $cProgramId = $classProgramIds[$classId][0] ?? ($c->resolved_program_id ?? $c->program_id ?? null);
            $c->program_id = $cProgramId ? (int)$cProgramId : null;
            $c->program_name = $c->program_id && isset($programMap[$c->program_id]) ? (string)$programMap[$c->program_id]->ten : '';

            $directHW = $classHomeworks->get($c->id, collect());
            $progHW = collect();
            $curriculumHW = collect();

            foreach ($classProgramIds[$classId] ?? [] as $programId) {
                if ($programHomeworks->has($programId)) {
                    $progHW = $progHW->merge($programHomeworks->get($programId));
                }
            }

            foreach ($curriculumHomeworkIdsByClass[$classId] ?? [] as $homeworkId) {
                $homework = $curriculumHomeworks->get((int)$homeworkId);

                if ($homework) {
                    $curriculumHW->push($homework);
                }
            }

            $merged = $directHW->merge($progHW)->merge($curriculumHW)
                ->unique('id')
                ->sortByDesc('id')
                ->values()
                ->map(function ($homework) {
                    return clone $homework;
                });

            foreach ($merged as $hw) {
                $scoped = $submissions->filter(function ($submission) use ($hw, $classId, $classMasvMap, $studentClassIdsMap) {
                    if ((int)$submission->bai_tap_id !== (int)$hw->id) {
                        return false;
                    }

                    return $this->submissionBelongsToClass($submission, $hw, $classId, $classMasvMap, $studentClassIdsMap);
                });

                $latestByStudent = $scoped
                    ->groupBy(fn ($submission) => (string)$submission->masv)
                    ->map(fn (Collection $attempts) => $attempts->first());

                $hw->is_jlpt = $this->isJlptHomework($hw);
                $hw->program_id = $hw->program_id ?: $c->program_id;
                $hw->program_name = $hw->ten_chuong_trinh ?? $c->program_name ?? '';
                $hw->tieu_de = $hw->ten;
                $hw->submission_count = $latestByStudent->count();

                if ($hw->is_jlpt) {
                    $hw->ungraded_count = 0;
                } else {
                    $hw->ungraded_count = $latestByStudent
                        ->filter(fn ($submission) => null === $submission->diem)
                        ->count();
                }

                $hw->is_program_level = empty($hw->center_lhp_id);
                $hw->is_curriculum_linked = empty($hw->center_lhp_id) && empty($hw->program_id)
                    && in_array((int)$hw->id, $curriculumHomeworkIdsByClass[$classId] ?? [], true);

                if (!$hw->is_jlpt) {
                    foreach ($latestByStudent as $submission) {
                        if (null === $submission->diem) {
                            $uniqueUngradedIds[(int)$hw->id . ':' . $classId . ':' . (string)$submission->masv] = true;
                        }
                    }
                }
            }

            $c->homeworks = $merged;
            $c->student_count = $studentCounts[$classId] ?? 0;
            $c->ungraded_total = $merged->sum(fn ($hw) => (int)$hw->ungraded_count);
        }

        $totalUngraded = count($uniqueUngradedIds);

        /** @var Collection<int|string, object> $allHomeworkMap */
        $allHomeworkMap = collect();

        foreach ($classes as $c) {
            foreach ($c->homeworks as $hw) {
                if (!$allHomeworkMap->has($hw->id)) {
                    $allHomeworkMap->put($hw->id, $hw);
                }
            }
        }

        $subMasvList = $submissions->pluck('masv')->map(fn ($m) => (string)$m)->unique()->filter()->values()->all();
        $allStudentCodes = collect($subMasvList)
            ->merge($enrollmentsByClass->flatten())
            ->map(fn ($m) => (string)$m)
            ->unique()
            ->filter()
            ->values()
            ->all();
        $studentDetailsMap = $this->repository->getStudentsByCodes($allStudentCodes)->keyBy('masv');
        $students = $studentDetailsMap->values()->sortBy('ten')->values();
        $classLookup = $classes->keyBy('id');

        $examResults = $submissions->map(function ($sub) use ($allHomeworkMap, $classLookup, $studentDetailsMap, $studentClassIdsMap) {
            $hw = $allHomeworkMap->get($sub->bai_tap_id);

            if (!$hw) {
                return null;
            }

            $cId = (int)($sub->center_lhp_id ?: ($hw->center_lhp_id ?: 0));

            if (!$cId && isset($studentClassIdsMap[(string)$sub->masv])) {
                foreach ($studentClassIdsMap[(string)$sub->masv] as $candidateCId) {
                    if ($classLookup->has($candidateCId)) {
                        $cId = $candidateCId;
                        break;
                    }
                }
            }

            $class = $cId ? $classLookup->get($cId) : null;
            $student = $studentDetailsMap->get((string)$sub->masv);

            $score = $sub->final_score ?? $sub->diem ?? $sub->auto_score ?? null;
            $maxScore = (float)($sub->max_score ?? $hw->total_score ?? 10);

            if ($maxScore <= 0) {
                $maxScore = 10;
            }
            $scoreFloat = null !== $score ? (float)$score : null;
            $pct = null !== $scoreFloat ? (int)round(min(100, max(0, ($scoreFloat / $maxScore) * 100))) : 0;
            $passThreshold = (float)($hw->pass_score ?? ($maxScore * 0.5));
            $passed = null !== $scoreFloat && $scoreFloat >= $passThreshold;

            $isJlpt = !empty($hw->is_jlpt);
            $questionCount = (int)($hw->total_questions ?? $hw->auto_question_count ?? 10);

            if ($questionCount <= 0) {
                $answerMap = json_decode($sub->quiz_answers ?? '[]', true) ?: [];
                $questionCount = count($answerMap) ?: 10;
            }

            $timeSubmitted = $sub->ngay_nop ?? ($sub->created_at ?? now());

            $scoreDisplay = null !== $scoreFloat
                ? ((floor($scoreFloat) == $scoreFloat ? (int)$scoreFloat : number_format($scoreFloat, 1)) . '/' . (floor($maxScore) == $maxScore ? (int)$maxScore : $maxScore))
                : '—';

            $status = 'pending';

            if ($isJlpt || 1 === (int)($sub->is_result_published ?? 0) || null !== $scoreFloat) {
                $status = $passed ? 'passed' : 'failed';
            }

            return (object)[
                'id' => $sub->id,
                'bai_tap_id' => $hw->id,
                'exam_title' => $hw->tieu_de ?? $hw->ten ?? '',
                'class_id' => $cId,
                'class_code' => $class->ma_lop ?? ($class ? ('LHP' . $class->id) : 'JLPT'),
                'class_name' => $class->ten_lop ?? 'Lớp học phần',
                'program_id' => $hw->program_id ?? ($class->program_id ?? null),
                'submitted_at' => $timeSubmitted,
                'question_count' => $questionCount,
                'duration' => '2 phút',
                'attempt_no' => $sub->attempt_no ?? 1,
                'student_code' => $sub->masv,
                'student_name' => $student ? trim(($student->hodem ?? '') . ' ' . ($student->ten ?? '')) : (string)$sub->masv,
                'student_email' => $student->email ?? ($sub->masv . '@student.edu.vn'),
                'student_dept' => 'chưa có chức vụ - chưa có phòng ban',
                'score' => $scoreFloat,
                'max_score' => $maxScore,
                'score_display' => $scoreDisplay,
                'score_percent' => $pct,
                'passed' => $passed,
                'status' => $status,
                'is_jlpt' => $isJlpt,
                'detail_url' => route('center.gv.homework.grading', $sub->id),
            ];
        })->filter()->values();

        return compact('classes', 'totalUngraded', 'programs', 'examResults', 'students');
    }

    /**
     * Get student submissions for a homework in the teacher class scope.
     *
     * @param int $hwId
     * @param string $emailgv
     * @param int|null $classId
     *
     * @return array
     */
    public function getSubmissions(int $hwId, string $emailgv, ?int $classId = null): array
    {
        $classes = $this->getTeacherClasses($emailgv);
        $classIds = $classes->pluck('id')->values()->toArray();
        $classProgramIds = $this->buildClassProgramIds($classes);
        $curriculumHomeworkIdsByClass = $this->getProgramLinkedHomeworkIdsByClass($classes);

        $hw = DB::table('table_center_bai_tap AS bt')
            ->leftJoin('table_center_lophocphan AS l', 'bt.center_lhp_id', '=', 'l.id')
            ->leftJoin('table_center_program AS p', 'bt.program_id', '=', 'p.id')
            ->where('bt.id', $hwId)
            ->select('bt.*', 'l.ten_lop', 'p.ten AS ten_chuong_trinh')
            ->first();

        if (!$hw) {
            abort(404);
        }

        $hw->tieu_de = $hw->ten;
        $hw->is_jlpt = $this->isJlptHomework($hw);

        if (!empty($hw->center_lhp_id)) {
            if (!in_array($hw->center_lhp_id, $classIds, true)) {
                abort(404);
            }

            $targetClassIds = [$hw->center_lhp_id];
            $hw->scope_label = 'Lớp: ' . ($hw->ten_lop ?? ('#' . $hw->center_lhp_id));
            $hw->scope_classes = $classes->whereIn('id', $targetClassIds)->values();
        } elseif (!empty($hw->program_id)) {
            $programClasses = $classes->filter(function ($class) use ($classProgramIds, $hw) {
                return in_array((int)$hw->program_id, $classProgramIds[(int)$class->id] ?? [], true);
            })->values();

            if ($programClasses->isEmpty()) {
                abort(404);
            }

            $targetClassIds = $programClasses->pluck('id')->values()->toArray();
            $hw->scope_label = 'Chương trình: ' . ($hw->ten_chuong_trinh ?? ('#' . $hw->program_id));
            $hw->scope_classes = $programClasses;
        } else {
            $linkedClassIds = collect($curriculumHomeworkIdsByClass)
                ->filter(fn ($homeworkIds) => in_array($hwId, $homeworkIds, true))
                ->keys()
                ->map(fn ($id) => (int)$id)
                ->values()
                ->all();

            if (empty($linkedClassIds)) {
                abort(404);
            }

            $targetClassIds = $linkedClassIds;
            $hw->scope_label = 'Theo nội dung chương trình';
            $hw->scope_classes = $classes->whereIn('id', $targetClassIds)->values();
        }

        if ($classId) {
            if (!in_array($classId, $targetClassIds, true)) {
                abort(404);
            }

            $targetClassIds = [$classId];
        }

        $studentCounts = DB::table('table_center_sv_lophocphan')
            ->whereIn('center_lhp_id', $targetClassIds)
            ->where('trang_thai', 0)
            ->selectRaw('center_lhp_id, COUNT(*) as cnt')
            ->groupBy('center_lhp_id')
            ->pluck('cnt', 'center_lhp_id');

        foreach ($hw->scope_classes as $scopeClass) {
            $scopeClass->student_count = (int)($studentCounts[$scopeClass->id] ?? 0);
            $scopeClass->submission_link = route('center.gv.homework.submissions', ['id' => $hwId, 'class_id' => $scopeClass->id]);
        }

        $hw->selected_class_id = $classId;
        $hw->selected_class_name = $classId
            ? optional($hw->scope_classes->firstWhere('id', $classId))->ten_lop
            : null;

        $students = DB::table('table_center_sv_lophocphan AS sl')
            ->join('table_sinhvien AS sv', DB::raw('sl.masv COLLATE utf8mb4_unicode_ci'), '=', DB::raw('sv.masv COLLATE utf8mb4_unicode_ci'))
            ->join('table_center_lophocphan AS l', 'sl.center_lhp_id', '=', 'l.id')
            ->whereIn('sl.center_lhp_id', $targetClassIds)
            ->where('sl.trang_thai', 0)
            ->select('sv.masv', 'sv.ten', 'sv.hodem', 'sv.email', 'l.ten_lop', 'l.ma_lop', 'sl.center_lhp_id')
            ->orderBy('l.ten_lop')
            ->orderBy('sv.ten')
            ->get();

        $rawSubmissions = $this->repository->getLatestOrderedSubmissions([$hwId], true);

        $classMasvMaps = $students
            ->groupBy('center_lhp_id')
            ->map(fn (Collection $rows) => array_fill_keys(
                $rows->pluck('masv')->map(fn ($masv) => (string)$masv)->all(),
                true
            ))
            ->all();

        $submissionsByClassAndMasv = [];
        $unassignedSubmissionsByMasv = [];
        $matchedSubmissionIds = [];

        foreach ($rawSubmissions as $submission) {
            $subClassId = (int)($submission->center_lhp_id ?? 0);
            $subMasv = (string)$submission->masv;

            if ($subClassId > 0) {
                $key = $subClassId . ':' . $subMasv;

                if (!isset($submissionsByClassAndMasv[$key])) {
                    $submissionsByClassAndMasv[$key] = $submission;
                }
            } else {
                $hwClassId = (int)($hw->center_lhp_id ?? 0);

                if ($hwClassId > 0) {
                    $key = $hwClassId . ':' . $subMasv;

                    if (!isset($submissionsByClassAndMasv[$key])) {
                        $submissionsByClassAndMasv[$key] = $submission;
                    }
                } elseif (!isset($unassignedSubmissionsByMasv[$subMasv])) {
                    $unassignedSubmissionsByMasv[$subMasv] = $submission;
                }
            }
        }

        $activeStudentCount = $students->count();

        foreach ($students as $sv) {
            $key = (int)$sv->center_lhp_id . ':' . (string)$sv->masv;

            if (isset($submissionsByClassAndMasv[$key])) {
                $sv->submission = $submissionsByClassAndMasv[$key];
                $matchedSubmissionIds[$sv->submission->id] = true;
            } elseif (isset($unassignedSubmissionsByMasv[(string)$sv->masv])) {
                $sv->submission = $unassignedSubmissionsByMasv[(string)$sv->masv];
                $matchedSubmissionIds[$sv->submission->id] = true;
                unset($unassignedSubmissionsByMasv[(string)$sv->masv]);
            } else {
                $sv->submission = null;
            }
        }

        $orphanSubmissions = $rawSubmissions->filter(function ($sub) use ($matchedSubmissionIds, $hw, $targetClassIds, $classMasvMaps) {
            if (isset($matchedSubmissionIds[$sub->id])) {
                return false;
            }

            return $this->submissionBelongsToTargetClasses($sub, $hw, $targetClassIds, $classMasvMaps);
        })->unique('id')->values();

        if ($orphanSubmissions->isNotEmpty()) {
            $orphanMasv = $orphanSubmissions->pluck('masv')->map(fn ($m) => (string)$m)->unique()->values()->all();
            $orphanStudents = $this->repository->getStudentsByCodes($orphanMasv);

            foreach ($orphanSubmissions as $submission) {
                $st = $orphanStudents->firstWhere('masv', $submission->masv);
                $orphanSv = new stdClass();
                $orphanSv->masv = $submission->masv;
                $orphanSv->ten = $st->ten ?? '';
                $orphanSv->hodem = $st->hodem ?? '';
                $submissionClassId = (int)($submission->center_lhp_id ?? 0);
                $scopeClass = $hw->scope_classes->firstWhere('id', $submissionClassId);

                $orphanSv->ten_lop = $scopeClass->ten_lop ?? null;
                $orphanSv->center_lhp_id = $submissionClassId ?: null;
                $orphanSv->submission = $submission;
                $orphanSv->is_orphan_submission = true;
                $students->push($orphanSv);
            }
        }

        $hw->active_student_count = $activeStudentCount;
        $hw->orphan_submission_count = $orphanSubmissions->count();

        $maxScore = (float)($hw->total_score ?? 10);

        if ($maxScore <= 0) {
            $maxScore = 10;
        }
        $passThreshold = (float)($hw->pass_score ?? ($maxScore * 0.5));
        $hwQuestionCount = (int)($hw->total_questions ?? $hw->auto_question_count ?? 10);

        foreach ($students as $sv) {
            if ($sv->submission) {
                if ($hw->is_jlpt) {
                    if (null === $sv->submission->diem && null !== ($sv->submission->auto_score ?? null)) {
                        $sv->submission->diem = $sv->submission->auto_score;
                        $sv->submission->final_score = $sv->submission->auto_score;
                    }
                    $sv->submission->is_result_published = 1;
                }

                $sub = $sv->submission;
                $score = $sub->final_score ?? $sub->diem ?? $sub->auto_score ?? null;
                $scoreFloat = null !== $score ? (float)$score : null;
                $pct = null !== $scoreFloat ? (int)round(min(100, max(0, ($scoreFloat / $maxScore) * 100))) : 0;
                $sub->score_float = $scoreFloat;
                $sub->max_score_float = $maxScore;
                $sub->score_percent = $pct;
                $sub->passed = null !== $scoreFloat && $scoreFloat >= $passThreshold;
                $sub->score_display = null !== $scoreFloat
                    ? ((floor($scoreFloat) == $scoreFloat ? (int)$scoreFloat : number_format($scoreFloat, 1)) . '/' . (floor($maxScore) == $maxScore ? (int)$maxScore : $maxScore))
                    : '—';
                $answerMap = json_decode($sub->quiz_answers ?? '[]', true) ?: [];
                $sub->question_count = $hwQuestionCount > 0 ? $hwQuestionCount : (count($answerMap) ?: 10);
                $sub->duration = '2 phút';
            }
        }

        return compact('hw', 'students');
    }

    /**
     * @param int $submitId
     *
     * @return array
     */
    public function getGradingDetail(int $submitId): array
    {
        $submission = DB::table('table_center_bai_tap_nop AS s')
            ->join('table_sinhvien AS sv', DB::raw('s.masv COLLATE utf8mb4_unicode_ci'), '=', DB::raw('sv.masv COLLATE utf8mb4_unicode_ci'))
            ->join('table_center_bai_tap AS h', 's.bai_tap_id', '=', 'h.id')
            ->where('s.id', $submitId)
            ->select('s.*', 'sv.ten', 'sv.hodem', 'h.ten AS tieu_de', 'h.mo_ta AS homework_description', 'h.file_path AS homework_file_path', 'h.file_name AS homework_file_name', 'h.result_publish_mode', 'h.id AS bai_tap_id')
            ->first();

        if (!$submission) {
            abort(404);
        }

        $homeworkFiles = collect();

        if ($submission->bai_tap_id) {
            $homeworkFiles = DB::table('table_center_bai_tap_files')
                ->where('bai_tap_id', $submission->bai_tap_id)
                ->orderBy('thu_tu')
                ->get();
        }

        $homework = $this->findHomework((int)$submission->bai_tap_id);
        $isJlpt = $homework ? $this->isJlptHomework($homework) : false;
        $questions = $submission->bai_tap_id ? $this->loadHomeworkQuestions($submission->bai_tap_id) : collect();
        $questionRows = $submission->bai_tap_id
            ? $this->getHomeworkQuestionRows((int)$submission->bai_tap_id)
                ->keyBy(fn ($row) => (string)(data_get($row, 'question_key') ?: data_get($row, 'question_id') ?: data_get($row, 'id')))
            : collect();
        $answerRows = $this->getSubmissionAnswersKeyed($submitId);
        $gradingState = $homework
            ? $this->buildQuestionGradingState($questions, $submission, $homework)
            : [
                'auto_score' => 0.0,
                'final_score' => (float)($submission->final_score ?? $submission->diem ?? 0),
            ];

        $submission->display_auto_score = $gradingState['auto_score'] ?? 0.0;
        $submission->display_final_score = $gradingState['final_score'] ?? (float)($submission->final_score ?? $submission->diem ?? 0);

        return compact('submission', 'questions', 'homeworkFiles', 'questionRows', 'answerRows', 'isJlpt');
    }

    /**
     * @param int $submitId
     * @param string|null $emailgv
     * @param int|null $fileId
     * @param bool $isAdmin
     *
     * @return object
     */
    public function getDownloadableAssignmentFile(int $submitId, ?string $emailgv, ?int $fileId = null, bool $isAdmin = false): object
    {
        $submission = DB::table('table_center_bai_tap_nop AS s')
            ->join('table_center_bai_tap AS h', 's.bai_tap_id', '=', 'h.id')
            ->where('s.id', $submitId)
            ->select('s.id', 'h.id AS bai_tap_id', 'h.center_lhp_id', 'h.program_id', 'h.file_path AS homework_file_path', 'h.file_name AS homework_file_name')
            ->first();

        if (!$submission) {
            abort(404);
        }

        if (!$isAdmin) {
            $classes = $this->getTeacherClasses((string)$emailgv);
            $classIds = $classes->pluck('id')->values()->toArray();
            $programIds = collect($this->buildClassProgramIds($classes))->flatten()->filter()->unique()->values()->toArray();
            $curriculumHomeworkIdsByClass = $this->getProgramLinkedHomeworkIdsByClass($classes);

            $hasAccess = false;

            if (!empty($submission->center_lhp_id)) {
                $hasAccess = in_array($submission->center_lhp_id, $classIds, true);
            } elseif (!empty($submission->program_id)) {
                $hasAccess = in_array($submission->program_id, $programIds, true);
            } else {
                $hasAccess = collect($curriculumHomeworkIdsByClass)
                    ->contains(fn ($homeworkIds) => in_array((int)$submission->bai_tap_id, $homeworkIds, true));
            }

            if (!$hasAccess) {
                abort(403);
            }
        }

        if ($fileId) {
            $file = DB::table('table_center_bai_tap_files')
                ->where('id', $fileId)
                ->where('bai_tap_id', $submission->bai_tap_id)
                ->first(['id', 'file_path', 'file_name']);

            if (!$file || empty($file->file_path)) {
                abort(404);
            }

            return (object)[
                'file_name' => $file->file_name ?: basename($file->file_path),
                'file_path' => $file->file_path,
            ];
        }

        if (empty($submission->homework_file_path)) {
            abort(404);
        }

        return (object)[
            'file_name' => $submission->homework_file_name ?: basename($submission->homework_file_path),
            'file_path' => $submission->homework_file_path,
        ];
    }

    /**
     * @param Request $r
     * @param int $submitId
     *
     * @return void
     */
    public function saveGrade(Request $r, int $submitId): void
    {
        $submission = $this->findSubmissionById($submitId);

        if (!$submission) {
            return;
        }

        $homework = $this->findHomework((int)$submission->bai_tap_id);

        if (!$homework) {
            return;
        }

        $publishResult = !$r->has('publish_result') || $r->boolean('publish_result');
        $graderEmail = session('emailgv') ?: session('emailtrungtam');

        if (($homework->loai_bai_tap ?? 'file') === 'file') {
            $score = $r->filled('diem') ? (float)$r->input('diem') : 0.0;
            $status = $publishResult ? 'published' : 'fully_graded';
            $this->updateSubmission($submitId, [
                'diem' => $score,
                'manual_score' => $score,
                'final_score' => $score,
                'max_score' => $homework->total_score ?? 10,
                'nhan_xet' => $r->nhan_xet,
                'grader_email' => $graderEmail,
                'grading_status' => $status,
                'submit_status' => $status,
                'is_result_published' => $publishResult ? 1 : 0,
                'published_scope' => $publishResult ? 'full' : null,
                'result_published_at' => $publishResult ? now() : null,
                'published_by' => $publishResult ? $graderEmail : null,
                'ngay_cham' => now(),
                'manual_graded_at' => now(),
                'updated_at' => now(),
            ]);

            return;
        }

        $questions = $this->loadHomeworkQuestions((int)$submission->bai_tap_id);
        $gradingState = $this->buildQuestionGradingState($questions, $submission, $homework);
        $manualScoresInput = (array)$r->input('manual_scores', []);
        $manualGrades = [];
        $manualScore = 0.0;
        $allManualGraded = true;

        foreach ($gradingState['manual_questions'] as $question) {
            $scoreKey = (string)($question->resolved_submission_key ?? $question->submission_key ?? $question->id ?? '');
            $manualValue = $manualScoresInput[$scoreKey] ?? null;

            if (null === $manualValue || '' === $manualValue) {
                $allManualGraded = false;
                continue;
            }

            $maxScore = (float)($question->resolved_score ?? $question->score ?? 1);
            $normalizedScore = round(max(0, min((float)$manualValue, $maxScore)), 2);
            $manualScore += $normalizedScore;
            $manualGrades[$scoreKey] = [
                'score' => $normalizedScore,
                'max_score' => $maxScore,
            ];
        }

        $autoScore = round((float)($gradingState['auto_score'] ?? 0), 2);
        $hasManualQuestions = $gradingState['manual_questions']->isNotEmpty();
        $finalScore = (!$hasManualQuestions || $allManualGraded)
            ? round($autoScore + $manualScore, 2)
            : null;

        if (!$hasManualQuestions) {
            $status = $publishResult ? 'published' : 'auto_graded';
        } else {
            $status = $allManualGraded
                ? ($publishResult ? 'published' : 'fully_graded')
                : 'pending_manual';
        }

        $isPublished = 'published' === $status ? 1 : 0;

        $this->updateSubmission($submitId, [
            'auto_score' => $autoScore,
            'manual_score' => $manualScore,
            'final_score' => $finalScore,
            'max_score' => $homework->total_score ?? ($gradingState['max_score'] ?? 0),
            'auto_grades' => !empty($gradingState['auto_grades']) ? json_encode($gradingState['auto_grades'], JSON_UNESCAPED_UNICODE) : null,
            'manual_grades' => !empty($manualGrades) ? json_encode($manualGrades, JSON_UNESCAPED_UNICODE) : null,
            'diem' => $finalScore,
            'nhan_xet' => $r->input('nhan_xet'),
            'grader_email' => $graderEmail,
            'grading_status' => $status,
            'submit_status' => $status,
            'auto_graded_at' => $gradingState['auto_questions']->isNotEmpty() ? now() : null,
            'manual_graded_at' => $hasManualQuestions ? now() : null,
            'ngay_cham' => now(),
            'is_result_published' => $isPublished,
            'published_scope' => $isPublished ? 'full' : null,
            'result_published_at' => $isPublished ? now() : null,
            'published_by' => $isPublished ? $graderEmail : null,
            'updated_at' => now(),
        ]);
    }

    /**
     * @param string $loai
     *
     * @return bool
     */
    protected function isObjectiveQuestionType(string $loai): bool
    {
        return in_array(strtoupper($loai), self::OBJECTIVE_TYPES, true);
    }

    /**
     * @param string $loai
     *
     * @return string
     */
    protected function resolveQuestionType(string $loai): string
    {
        $normalized = strtoupper($loai);

        if (in_array($normalized, ['CHON_NHIEU', 'NHIEU_LUA_CHON'], true)) {
            return 'multiple_choice_multi';
        }

        if ($this->isObjectiveQuestionType($normalized)) {
            return 'multiple_choice_single';
        }

        return 'essay';
    }

    /**
     * Find one homework submission by ID.
     *
     * @param int $submitId
     *
     * @return object|null
     */
    public function findSubmissionById(int $submitId): ?object
    {
        return DB::table('table_center_bai_tap_nop')->where('id', $submitId)->first();
    }

    /**
     * @param Collection $questions
     * @param object $submission
     * @param object $homework
     *
     * @return array
     */
    private function buildQuestionGradingState(Collection $questions, object $submission, object $homework): array
    {
        $answerMap = json_decode((string)($submission->quiz_answers ?? '{}'), true) ?: [];
        $manualGrades = json_decode((string)($submission->manual_grades ?? '[]'), true) ?: [];
        $leafQuestions = $this->flattenLeafQuestions($questions)->values();
        $this->assignResolvedScores($leafQuestions, $homework);

        $autoQuestions = collect();
        $manualQuestions = collect();
        $autoGrades = [];
        $autoScore = 0.0;

        foreach ($leafQuestions as $question) {
            $question->resolved_submission_key = $this->resolveSubmissionKey($question);
            $question->resolved_auto_gradeable = $this->isAutomaticallyGradableQuestion($question) ? 1 : 0;

            if (1 === (int)$question->resolved_auto_gradeable) {
                $answerValue = $this->resolveAnswerValue($question, $answerMap);
                $isCorrect = $this->isQuestionAnswerCorrect($question, $answerValue);
                $awardedScore = $isCorrect ? (float)($question->resolved_score ?? $question->score ?? 1) : 0.0;

                $question->resolved_is_correct = $isCorrect;
                $question->resolved_awarded_score = $awardedScore;
                $autoQuestions->push($question);
                $autoScore += $awardedScore;

                if ('' !== $question->resolved_submission_key) {
                    $autoGrades[$question->resolved_submission_key] = [
                        'is_correct' => $isCorrect,
                        'score' => $awardedScore,
                        'max_score' => (float)($question->resolved_score ?? $question->score ?? 1),
                    ];
                }
            } else {
                $question->resolved_manual_score = data_get($manualGrades, $question->resolved_submission_key . '.score');
                $manualQuestions->push($question);
            }
        }

        $finalScore = $manualQuestions->isEmpty()
            ? round($autoScore, 2)
            : (float)($submission->final_score ?? $submission->diem ?? 0);

        return [
            'leaf_questions' => $leafQuestions,
            'auto_questions' => $autoQuestions,
            'manual_questions' => $manualQuestions,
            'auto_grades' => $autoGrades,
            'auto_score' => round($autoScore, 2),
            'final_score' => $finalScore,
            'max_score' => round((float)$leafQuestions->sum(fn ($question) => (float)($question->resolved_score ?? $question->score ?? 0)), 2),
        ];
    }

    /**
     * @param Collection $questions
     *
     * @return Collection
     */
    private function flattenLeafQuestions(Collection $questions): Collection
    {
        $items = collect();

        foreach ($questions as $question) {
            $children = collect($question->children ?? []);

            if ($children->isNotEmpty()) {
                $items = $items->merge($this->flattenLeafQuestions($children));
                continue;
            }

            $items->push($question);
        }

        return $items;
    }

    /**
     * @param Collection $leafQuestions
     * @param object $homework
     *
     * @return void
     */
    private function assignResolvedScores(Collection $leafQuestions, object $homework): void
    {
        $autoQuestions = $leafQuestions->filter(fn ($question) => $this->isAutomaticallyGradableQuestion($question))->values();
        $manualQuestions = $leafQuestions->reject(fn ($question) => $this->isAutomaticallyGradableQuestion($question))->values();
        [$autoTotal, $manualTotal] = $this->resolveScoreTotals($homework, $autoQuestions->count(), $manualQuestions->count());
        $autoScores = $this->distributeScores($autoQuestions->count(), $autoTotal);
        $manualScores = $this->distributeScores($manualQuestions->count(), $manualTotal);

        foreach ($autoQuestions as $index => $question) {
            $question->resolved_score = (float)($autoScores[$index] ?? 0.0);
        }

        foreach ($manualQuestions as $index => $question) {
            $question->resolved_score = (float)($manualScores[$index] ?? 0.0);
        }
    }

    /**
     * @param object $homework
     * @param int $autoCount
     * @param int $manualCount
     *
     * @return array
     */
    private function resolveScoreTotals(object $homework, int $autoCount, int $manualCount): array
    {
        $defaultTotal = (float)max(1, $autoCount + $manualCount);
        $totalScore = round((float)($homework->total_score ?? $defaultTotal), 2);

        if ($totalScore <= 0) {
            $totalScore = $defaultTotal;
        }

        if (0 === $autoCount) {
            return [0.0, $totalScore];
        }

        if (0 === $manualCount) {
            return [$totalScore, 0.0];
        }

        $autoTotal = round((float)($homework->auto_score_max ?? 0), 2);
        $manualTotal = round((float)($homework->essay_score_max ?? 0), 2);

        if ($autoTotal <= 0 && $manualTotal <= 0) {
            $ratioTotal = max(1, $autoCount + $manualCount);
            $autoTotal = round($totalScore * ($autoCount / $ratioTotal), 2);
            $manualTotal = round($totalScore - $autoTotal, 2);

            return [$autoTotal, $manualTotal];
        }

        if ($autoTotal <= 0) {
            $autoTotal = round($totalScore - $manualTotal, 2);
        }

        if ($manualTotal <= 0) {
            $manualTotal = round($totalScore - $autoTotal, 2);
        }

        if (abs(($autoTotal + $manualTotal) - $totalScore) > 0.01) {
            $manualTotal = round($totalScore - $autoTotal, 2);
        }

        return [$autoTotal, $manualTotal];
    }

    /**
     * @param int $count
     * @param float $total
     *
     * @return array
     */
    private function distributeScores(int $count, float $total): array
    {
        if ($count <= 0) {
            return [];
        }

        $scores = [];
        $remaining = round($total, 2);

        for ($index = 0; $index < $count; $index++) {
            $slotsLeft = $count - $index;

            if (1 === $slotsLeft) {
                $score = $remaining;
            } else {
                $score = round($remaining / $slotsLeft, 2);
                $remaining = round($remaining - $score, 2);
            }

            $scores[] = $score;
        }

        return $scores;
    }

    /**
     * @param object $question
     *
     * @return bool
     */
    private function isAutomaticallyGradableQuestion(object $question): bool
    {
        return in_array(strtoupper((string)($question->loai ?? '')), [
            'CHON_MOT',
            '1_LUA_CHON',
            'AUDIO_CHON_TRANH',
            'CHON_NHIEU',
            'NHIEU_LUA_CHON',
            'MATCHING',
            'NOI',
            'DIEN_KHYET',
            'KEO_THA',
            'CHON_TU_DROP',
            'KEO_THA_CHU',
            'VUNG_NONG',
        ], true);
    }

    /**
     * @param object $question
     *
     * @return string
     */
    private function resolveSubmissionKey(object $question): string
    {
        return (string)($question->submission_key ?? $question->ref_id ?? $question->id ?? '');
    }

    /**
     * @param object $question
     * @param array $answerMap
     *
     * @return mixed
     */
    private function resolveAnswerValue(object $question, array $answerMap): mixed
    {
        foreach (array_unique(array_filter([
            (string)($question->resolved_submission_key ?? ''),
            (string)($question->submission_key ?? ''),
            (string)($question->ref_id ?? ''),
            (string)($question->id ?? ''),
        ], fn ($key) => '' !== $key)) as $key) {
            if (array_key_exists($key, $answerMap)) {
                return $answerMap[$key];
            }
        }

        return null;
    }

    /**
     * @param object $question
     * @param mixed $answerValue
     *
     * @return bool
     */
    private function isQuestionAnswerCorrect(object $question, mixed $answerValue): bool
    {
        $type = strtoupper((string)($question->loai ?? ''));

        if (in_array($type, ['CHON_MOT', '1_LUA_CHON', 'AUDIO_CHON_TRANH'], true)) {
            $selected = is_array($answerValue) ? ($answerValue[0] ?? null) : $answerValue;
            $selected = strtoupper(trim((string)$selected));
            $correctChoices = $this->extractCorrectChoiceLabels($question);

            return !empty($correctChoices) && '' !== $selected && $selected === ($correctChoices[0] ?? '');
        }

        if (in_array($type, ['CHON_NHIEU', 'NHIEU_LUA_CHON'], true)) {
            $selected = collect(is_array($answerValue) ? $answerValue : [$answerValue])
                ->map(fn ($item) => strtoupper(trim((string)$item)))
                ->filter()
                ->values()
                ->all();
            $correctChoices = $this->extractCorrectChoiceLabels($question);
            sort($selected);
            sort($correctChoices);

            return !empty($correctChoices) && $selected === $correctChoices;
        }

        if (in_array($type, ['MATCHING', 'NOI'], true)) {
            $pairs = json_decode((string)($question->pairs_json ?? '[]'), true) ?: [];

            if (empty($pairs) || !is_array($answerValue)) {
                return false;
            }

            foreach ($pairs as $index => $pair) {
                if (($answerValue[$index] ?? null) !== ($pair['right'] ?? null)) {
                    return false;
                }
            }

            return true;
        }

        if (in_array($type, ['DIEN_KHYET', 'KEO_THA', 'CHON_TU_DROP', 'KEO_THA_CHU'], true)) {
            return $this->isComplexAnswerCorrect($question, $answerValue);
        }

        if ('VUNG_NONG' === $type) {
            return $this->isHotspotAnswerCorrect($question, $answerValue);
        }

        return false;
    }

    /**
     * @param object $question
     *
     * @return array
     */
    private function extractCorrectChoiceLabels(object $question): array
    {
        $rawOptions = json_decode((string)($question->options_json ?? '[]'), true);
        $rawOptions = is_array($rawOptions['options'] ?? null) ? $rawOptions['options'] : $rawOptions;
        $options = [];

        if (is_array($rawOptions) && ([] === $rawOptions || array_keys($rawOptions) === range(0, count($rawOptions) - 1))) {
            foreach ($rawOptions as $index => $option) {
                if (!is_array($option) || !isset($option['text'])) {
                    continue;
                }

                $options[] = [
                    'label' => strtoupper((string)($option['label'] ?? chr(65 + $index))),
                    'is_correct' => !empty($option['is_correct']),
                ];
            }
        }

        $correctChoices = collect($options)
            ->filter(fn ($option) => !empty($option['is_correct']))
            ->pluck('label')
            ->values()
            ->all();

        if (!empty($correctChoices)) {
            return $correctChoices;
        }

        preg_match_all('/[A-Z]/', strtoupper((string)($question->dap_an_dung ?? '')), $matches);

        return array_values(array_unique($matches[0] ?? []));
    }

    /**
     * @param object $question
     * @param mixed $answerValue
     *
     * @return bool
     */
    private function isComplexAnswerCorrect(object $question, mixed $answerValue): bool
    {
        if (!is_array($answerValue)) {
            return false;
        }

        $content = (string)($question->noi_dung ?? '');
        $decodedOptions = json_decode((string)($question->options_json ?? '{}'), true) ?: [];
        $extractedAnswers = $decodedOptions['extracted_answers'] ?? [];

        if (!preg_match_all('/\[([^\]]+)\]/', $content, $matches)) {
            return false;
        }

        foreach ($matches[1] as $index => $inner) {
            $answerKey = 'b_' . $index;
            $submitted = trim((string)($answerValue[$answerKey] ?? ''));
            $correct = isset($extractedAnswers[$index]) ? trim((string)$extractedAnswers[$index]) : '';

            if ('' === $correct && str_contains($inner, '|')) {
                foreach (explode('|', $inner) as $piece) {
                    $piece = trim($piece);

                    if (str_starts_with($piece, '*')) {
                        $correct = trim(substr($piece, 1));
                        break;
                    }
                }
            }

            if ('' === $correct) {
                $correct = trim((string)$inner);
            }

            if (mb_strtolower($submitted) !== mb_strtolower($correct)) {
                return false;
            }
        }

        return true;
    }

    /**
     * @param object $question
     * @param mixed $answerValue
     *
     * @return bool
     */
    private function isHotspotAnswerCorrect(object $question, mixed $answerValue): bool
    {
        if (!is_array($answerValue)) {
            return false;
        }

        $selectedX = $answerValue['x'] ?? null;
        $selectedY = $answerValue['y'] ?? null;

        if (null === $selectedX || null === $selectedY || '' === $selectedX || '' === $selectedY) {
            return false;
        }

        $options = json_decode((string)($question->options_json ?? '{}'), true) ?: [];

        foreach (($options['coords'] ?? []) as $coord) {
            if (sqrt(pow($selectedX - ($coord['x'] ?? 0), 2) + pow($selectedY - ($coord['y'] ?? 0), 2)) <= ($coord['r'] ?? 20)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param string $emailgv
     *
     * @return Collection
     */
    private function getTeacherClasses(string $emailgv): Collection
    {
        return $this->repository->getVisibleTeacherClasses($emailgv);
    }

    /**
     * @param Collection $classes
     *
     * @return array<int, array<int>>
     */
    private function buildClassProgramIds(Collection $classes): array
    {
        $result = [];

        foreach ($classes as $class) {
            $programIds = collect(json_decode((string)($class->programs_json ?? '[]'), true) ?: [])
                ->pluck('id')
                ->filter()
                ->map(fn ($id) => (int)$id)
                ->values()
                ->all();

            if (empty($programIds) && !empty($class->resolved_program_id)) {
                $programIds = [(int)$class->resolved_program_id];
            }

            $result[(int)$class->id] = array_values(array_unique(array_map('intval', $programIds)));
        }

        return $result;
    }

    /**
     * @param Collection $classes
     *
     * @return array<int, array<int>>
     */
    private function getProgramLinkedHomeworkIdsByClass(Collection $classes): array
    {
        $classProgramIds = $this->buildClassProgramIds($classes);
        $allProgramIds = collect($classProgramIds)->flatten()->filter()->unique()->values()->all();

        if (empty($allProgramIds)) {
            return [];
        }

        $sessionRows = DB::table('table_center_program_hocphan AS ph')
            ->join('table_center_monhoc AS m', 'ph.id_hocphan', '=', 'm.id')
            ->whereIn('ph.program_id', $allProgramIds)
            ->select('ph.program_id', DB::raw('COALESCE(ph.sessions_json, m.sessions_json) AS sessions_json'))
            ->get();

        $homeworkIdsByProgram = [];

        foreach ($sessionRows as $row) {
            $sessions = json_decode((string)($row->sessions_json ?? '[]'), true);

            if (!is_array($sessions)) {
                continue;
            }

            foreach ($sessions as $session) {
                $items = $session['comps'] ?? $session['items'] ?? null;

                if (!is_array($items)) {
                    continue;
                }

                foreach ($items as $item) {
                    $type = strtolower((string)($item['type'] ?? ''));

                    if (!in_array($type, ['hw', 'homework', 'bai_tap', 'bai-tap'], true)) {
                        continue;
                    }

                    $sourceId = (int)($item['sourceId'] ?? $item['source_id'] ?? 0);

                    if ($sourceId > 0) {
                        $homeworkIdsByProgram[(int)$row->program_id][] = $sourceId;
                    }
                }
            }
        }

        foreach ($homeworkIdsByProgram as $programId => $homeworkIds) {
            $homeworkIdsByProgram[$programId] = array_values(array_unique(array_map('intval', $homeworkIds)));
        }

        $homeworkIdsByClass = [];

        foreach ($classProgramIds as $classId => $programIds) {
            $homeworkIdsByClass[$classId] = [];

            foreach ($programIds as $programId) {
                $homeworkIdsByClass[$classId] = array_merge(
                    $homeworkIdsByClass[$classId],
                    $homeworkIdsByProgram[$programId] ?? []
                );
            }

            $homeworkIdsByClass[$classId] = array_values(array_unique(array_map('intval', $homeworkIdsByClass[$classId])));
        }

        return $homeworkIdsByClass;
    }

    /**
     * Check whether a submission belongs to a teacher class scope.
     *
     * @param object $submission
     * @param object $homework
     * @param int $classId
     * @param array $classMasvMap
     * @param array $studentClassIdsMap
     *
     * @return bool
     */
    private function submissionBelongsToClass(
        object $submission,
        object $homework,
        int $classId,
        array $classMasvMap,
        array $studentClassIdsMap = []
    ): bool {
        $submissionClassId = (int)($submission->center_lhp_id ?? 0);

        if ($submissionClassId > 0) {
            return $submissionClassId === $classId;
        }

        $homeworkClassId = (int)($homework->center_lhp_id ?? 0);

        if ($homeworkClassId > 0) {
            return $homeworkClassId === $classId;
        }

        if (!isset($classMasvMap[(string)$submission->masv])) {
            return false;
        }

        $studentClasses = $studentClassIdsMap[(string)$submission->masv] ?? [];

        if (count($studentClasses) > 1) {
            return (int)reset($studentClasses) === $classId;
        }

        return true;
    }

    /**
     * Check whether a submission belongs to one of the target classes.
     *
     * @param object $submission
     * @param object $homework
     * @param array $targetClassIds
     * @param array $classMasvMaps
     * @param array $studentClassIdsMap
     *
     * @return bool
     */
    private function submissionBelongsToTargetClasses(
        object $submission,
        object $homework,
        array $targetClassIds,
        array $classMasvMaps,
        array $studentClassIdsMap = []
    ): bool {
        foreach ($targetClassIds as $classId) {
            if ($this->submissionBelongsToClass(
                $submission,
                $homework,
                (int)$classId,
                $classMasvMaps[(int)$classId] ?? [],
                $studentClassIdsMap
            )) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param int $homeworkId
     *
     * @return object|null
     */
    private function findHomework(int $homeworkId): ?object
    {
        return DB::table('table_center_bai_tap')
            ->where('id', $homeworkId)
            ->first();
    }

    /**
     * @param int $homeworkId
     *
     * @return Collection
     */
    private function getHomeworkQuestionRows(int $homeworkId): Collection
    {
        return DB::table('table_center_bai_tap_questions')
            ->where('bai_tap_id', $homeworkId)
            ->orderBy('thu_tu')
            ->get();
    }

    /**
     * @param int $submissionId
     *
     * @return Collection
     */
    private function getSubmissionAnswersKeyed(int $submissionId): Collection
    {
        return DB::table('table_center_bai_tap_submission_answers')
            ->where('submission_id', $submissionId)
            ->orderBy('bai_tap_question_id')
            ->get()
            ->keyBy('bai_tap_question_id');
    }

    /**
     * @param int $submissionId
     * @param array $data
     *
     * @return void
     */
    private function updateSubmission(int $submissionId, array $data): void
    {
        $data = $this->filterSubmissionData($data);

        if (empty($data)) {
            return;
        }

        DB::table('table_center_bai_tap_nop')
            ->where('id', $submissionId)
            ->update($data);
    }

    /**
     * @param array $data
     *
     * @return array
     */
    private function filterSubmissionData(array $data): array
    {
        $columns = $this->getSubmissionColumns();

        return array_filter(
            $data,
            fn (string $column) => in_array($column, $columns, true),
            ARRAY_FILTER_USE_KEY
        );
    }

    /**
     * @return array
     */
    private function getSubmissionColumns(): array
    {
        static $columns = null;

        if (null === $columns) {
            $columns = Schema::hasTable('table_center_bai_tap_nop')
                ? Schema::getColumnListing('table_center_bai_tap_nop')
                : [];
        }

        return $columns;
    }
}
