<?php

namespace App\Handler\Center;

use App\Constants\CenterClassLifecycleConstants;
use App\Constants\CenterExamResultConstants;
use App\Constants\CenterLeadConstants;
use App\Constants\CenterLearningResultConstants;
use App\Constants\CenterTeacherDashboardConstants;
use App\Repository\Center\CenterLearningResultRepository;
use App\Services\Center\AdminExamResultService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use stdClass;

class CenterLearningResultHandler
{
    public function __construct(
        private readonly CenterLearningResultRepository $repository,
        private readonly AdminExamResultService $examResultService
    ) {
    }

    /**
     * Build the class list of one program line.
     *
     * @param Request $request
     * @param string $line
     *
     * @return array
     */
    public function getIndexData(Request $request, string $line): array
    {
        $line = $this->resolveLine($line);
        $search = trim((string)$request->query('q', ''));
        $classes = $this->repository->getClassesByProgramLine($line, mb_substr($search, 0, 100));
        $stats = $this->repository->getClassStats($classes->pluck('id')->map(fn ($id): int => (int)$id)->all());
        $courseNames = $this->repository->getCourseNames($classes);

        return [
            'pageTitle' => CenterLearningResultConstants::LINE_LABELS[$line],
            'pageSubtitle' => CenterLearningResultConstants::PAGE_SUBTITLE,
            'activeLine' => $line,
            'indexUrl' => route(CenterLearningResultConstants::ROUTE_INDEX, ['line' => $line]),
            'search' => $search,
            'classes' => $classes->map(fn (stdClass $class): array => $this->buildClassCard(
                $class,
                $line,
                $stats[(int)$class->id] ?? [],
                $courseNames[(int)$class->id] ?? ''
            ))->all(),
        ];
    }

    /**
     * Build exam result data scoped to one class.
     *
     * @param int $classId
     * @param Request $request
     *
     * @return array
     */
    public function getClassExamData(int $classId, Request $request): array
    {
        $scope = $this->getClassScope($classId, CenterLearningResultConstants::TAB_EXAMS, $request->query('line'));
        $data = $this->examResultService->getIndexData($request, CenterLeadConstants::PARTICIPANT_TYPE_STUDENT, [
            CenterExamResultConstants::FILTER_PARAM_CLASS => $classId,
            'exclude_exam_kinds' => CenterLearningResultConstants::EXCLUDED_EXAM_KINDS,
        ]);
        $class = $this->repository->findClassWithProgramLines($classId);
        $courseName = $class ? ($this->repository->getCourseNames(collect([$class]))[$classId] ?? '') : '';

        if ('' !== $courseName) {
            $data['attempts']->getCollection()->each(function (stdClass $attempt) use ($courseName): void {
                if (CenterTeacherDashboardConstants::EMPTY_DATE_PLACEHOLDER === $attempt->course_name_display) {
                    $attempt->course_name_display = $courseName;
                }
            });
        }

        return array_merge($data, [
            'learningScope' => $scope,
            'indexPath' => route(CenterLearningResultConstants::ROUTE_EXAMS, ['id' => $classId]),
            'showClassFilter' => false,
            'pageTitle' => $scope['class_label'],
            'pageSubtitle' => CenterLearningResultConstants::TAB_LABELS[CenterLearningResultConstants::TAB_EXAMS],
        ]);
    }

    /**
     * Build the class header and tab navigation for a scoped result page.
     *
     * @param int $classId
     * @param string $activeTab
     * @param mixed $line
     *
     * @return array
     */
    public function getClassScope(int $classId, string $activeTab, mixed $line = null): array
    {
        $class = $this->repository->findClassWithProgramLines($classId);
        abort_unless($class, 404);

        $line = in_array($line, $class->program_lines, true)
            ? $line
            : (array_values(array_intersect($class->program_lines, CenterLearningResultConstants::LINES))[0] ?? CenterLearningResultConstants::LINE_JLPT);
        $tabs = [];

        foreach (CenterLearningResultConstants::TAB_LABELS as $tab => $label) {
            $tabs[$tab] = [
                'key' => $tab,
                'label' => $label,
                'url' => route(
                    CenterLearningResultConstants::TAB_EXAMS === $tab
                        ? CenterLearningResultConstants::ROUTE_EXAMS
                        : CenterLearningResultConstants::ROUTE_HOMEWORK,
                    ['id' => $classId, 'line' => $line]
                ),
                'active' => $tab === $activeTab,
            ];
        }

        return [
            'class_id' => $classId,
            'class_label' => $class->ten_lop . (!empty($class->ma_lop) ? ' (' . $class->ma_lop . ')' : ''),
            'line' => $line,
            'line_label' => CenterLearningResultConstants::LINE_LABELS[$line] ?? CenterLearningResultConstants::PAGE_TITLE,
            'back_url' => route(CenterLearningResultConstants::ROUTE_INDEX, ['line' => $line]),
            'tabs' => $tabs,
            'active_tab' => $activeTab,
        ];
    }

    /**
     * Build one class card for the list.
     *
     * @param stdClass $class
     * @param string $line
     * @param array $stats
     * @param string $courseName
     *
     * @return array
     */
    private function buildClassCard(stdClass $class, string $line, array $stats, string $courseName): array
    {
        $status = (string)($class->trang_thai ?? '');

        return [
            'id' => (int)$class->id,
            'name' => (string)$class->ten_lop,
            'code' => (string)($class->ma_lop ?? ''),
            'course_name' => $courseName,
            'status_label' => CenterClassLifecycleConstants::STATUS_LABELS[$status] ?? '',
            'status_badge' => CenterClassLifecycleConstants::STATUS_BADGE_CLASSES[$status] ?? 'cd-badge-gray',
            'date_range' => $this->formatDateRange($class->ngay_bat_dau ?? null, $class->ngay_ket_thuc ?? null),
            'students' => (int)($stats['students'] ?? 0),
            'attempts' => (int)($stats['attempts'] ?? 0),
            'detail_url' => route(CenterLearningResultConstants::ROUTE_EXAMS, ['id' => (int)$class->id, 'line' => $line]),
        ];
    }

    /**
     * Resolve the requested program line tab.
     *
     * @param mixed $line
     *
     * @return string
     */
    private function resolveLine(mixed $line): string
    {
        return in_array($line, CenterLearningResultConstants::LINES, true) ? $line : CenterLearningResultConstants::LINE_JLPT;
    }

    /**
     * Format a class date range for display.
     *
     * @param mixed $from
     * @param mixed $to
     *
     * @return string
     */
    private function formatDateRange(mixed $from, mixed $to): string
    {
        $fromLabel = $from ? Carbon::parse($from)->format('d/m/Y') : '—';
        $toLabel = $to ? Carbon::parse($to)->format('d/m/Y') : '—';

        return $fromLabel . ' — ' . $toLabel;
    }
}
