<?php

namespace App\Services\Center;

use App\Constants\CenterProgramConstants;
use App\Repository\Center\ChuongTrinhRepository;

class ProgramOverviewService
{
    public function __construct(
        private readonly ChuongTrinhRepository $chuongTrinhRepository
    ) {
    }

    /**
     * Build overview tab and header action data for program detail views.
     *
     * @param object $program
     *
     * @return array
     */
    public function getDetailViewData(object $program): array
    {
        return array_merge(
            $this->getOverviewDetailData($program),
            $this->getProgramActionData((int) $program->id)
        );
    }

    /**
     * Build overview tab display data from mota, muc_tieu and diem_manh.
     *
     * @param object $program
     *
     * @return array
     */
    public function getOverviewDetailData(object $program): array
    {
        $description = trim((string) $this->chuongTrinhRepository->getProgramFieldText(
            $program,
            CenterProgramConstants::COLUMN_MOTA
        ));
        $goalItems = $this->splitLines($this->chuongTrinhRepository->getProgramFieldText(
            $program,
            CenterProgramConstants::COLUMN_MUC_TIEU
        ));
        $strengthItems = $this->splitLines($this->chuongTrinhRepository->getProgramFieldText(
            $program,
            CenterProgramConstants::COLUMN_DIEM_MANH
        ));
        $focusTags = $this->splitTags($this->chuongTrinhRepository->getProgramFieldText(
            $program,
            CenterProgramConstants::COLUMN_TAGS
        ));
        $sessionCount = (int) ($program->{CenterProgramConstants::COLUMN_SO_BUOI_HOC} ?? 0);
        $sessionValue = $sessionCount > 0
            ? $sessionCount . ' ' . CenterProgramConstants::OVERVIEW_SESSION_UNIT
            : CenterProgramConstants::OVERVIEW_EMPTY_SESSION;

        return [
            'overviewPartial' => CenterProgramConstants::VIEW_OVERVIEW_PARTIAL,
            'overviewIntroTitle' => CenterProgramConstants::OVERVIEW_INTRO_TITLE,
            'overviewGoalsTitle' => CenterProgramConstants::OVERVIEW_GOALS_TITLE,
            'overviewStrengthsTitle' => CenterProgramConstants::OVERVIEW_STRENGTHS_TITLE,
            'overviewHasDescription' => '' !== $description,
            'overviewDescriptionHtml' => '' !== $description ? nl2br(e($description)) : '',
            'overviewEmptyDescription' => CenterProgramConstants::OVERVIEW_EMPTY_DESCRIPTION,
            'overviewSessionIcon' => CenterProgramConstants::OVERVIEW_SESSION_ICON,
            'overviewSessionText' => CenterProgramConstants::OVERVIEW_SESSION_PREFIX . $sessionValue,
            'overviewFocusIcon' => CenterProgramConstants::OVERVIEW_FOCUS_ICON,
            'overviewFocusLabel' => CenterProgramConstants::OVERVIEW_FOCUS_LABEL,
            'overviewFocusTags' => $focusTags,
            'overviewHasFocusTags' => [] !== $focusTags,
            'overviewEmptyFocus' => CenterProgramConstants::OVERVIEW_EMPTY_FOCUS,
            'overviewClassFormatIcon' => CenterProgramConstants::OVERVIEW_CLASS_FORMAT_ICON,
            'overviewClassFormat' => CenterProgramConstants::OVERVIEW_CLASS_FORMAT,
            'overviewGoalItems' => $goalItems,
            'overviewHasGoals' => [] !== $goalItems,
            'overviewEmptyGoals' => CenterProgramConstants::OVERVIEW_EMPTY_GOALS,
            'overviewStrengthItems' => $strengthItems,
            'overviewHasStrengths' => [] !== $strengthItems,
            'overviewEmptyStrengths' => CenterProgramConstants::OVERVIEW_EMPTY_STRENGTHS,
        ];
    }

    /**
     * Build header action urls and labels for program detail views.
     *
     * @param int $programId
     *
     * @return array
     */
    public function getProgramActionData(int $programId): array
    {
        return [
            'learnUrl' => route(CenterProgramConstants::ROUTE_STUDY, $programId),
            'editUrl' => route(CenterProgramConstants::ROUTE_EDIT, $programId),
            'indexUrl' => CenterProgramConstants::INDEX_PATH,
            'learnButtonLabel' => CenterProgramConstants::LEARN_BUTTON_LABEL,
            'editButtonLabel' => CenterProgramConstants::EDIT_BUTTON_LABEL,
            'indexButtonLabel' => CenterProgramConstants::INDEX_BUTTON_LABEL,
            'learnButtonIcon' => CenterProgramConstants::OVERVIEW_LEARN_ICON,
            'editButtonIcon' => CenterProgramConstants::OVERVIEW_EDIT_ICON,
            'indexButtonIcon' => CenterProgramConstants::OVERVIEW_INDEX_ICON,
        ];
    }

    /**
     * Split multiline text into bullet items.
     *
     * @param string|null $text
     *
     * @return array
     */
    private function splitLines(?string $text): array
    {
        $text = trim((string) $text);

        if ('' === $text) {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', $text) ?: [];
        $items = [];

        foreach ($lines as $line) {
            $line = trim((string) $line);
            $line = preg_replace('/^([\-\*\x{2022}]+\s*|\d+[\.\)\:]\s+)/u', '', $line);
            $line = trim((string) $line);

            if ('' !== $line) {
                $items[] = $line;
            }
        }

        return $items;
    }

    /**
     * Split tag text into focus knowledge items.
     *
     * @param string|null $tags
     *
     * @return array
     */
    private function splitTags(?string $tags): array
    {
        $tags = trim((string) $tags);

        if ('' === $tags) {
            return [];
        }

        $parts = preg_split('/[,;|]+/', $tags) ?: [];
        $items = [];

        foreach ($parts as $part) {
            $part = trim((string) $part);

            if ('' !== $part) {
                $items[] = $part;
            }
        }

        return $items;
    }
}
