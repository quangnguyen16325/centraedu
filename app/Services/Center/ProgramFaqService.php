<?php

namespace App\Services\Center;

use App\Constants\CenterProgramConstants;
use App\Constants\CenterProgramFaqConstants;
use App\Repository\Center\ChuongTrinhRepository;
use Illuminate\Support\Collection;

class ProgramFaqService
{
    public function __construct(
        private readonly ChuongTrinhRepository $chuongTrinhRepository
    ) {
    }

    /**
     * Build FAQ accordion data for program detail views.
     *
     * @param int $programId
     *
     * @return array
     */
    public function getFaqDetailData(int $programId): array
    {
        $faqs = $this->chuongTrinhRepository->getActiveFaqsByProgramId($programId);

        return $this->buildFaqDetailData($faqs);
    }

    /**
     * Build FAQ accordion data from an already-resolved FAQ collection.
     *
     * @param Collection $faqs
     *
     * @return array
     */
    public function buildFaqDetailData(Collection $faqs): array
    {
        return [
            'faqItems' => $this->mapFaqItems($faqs),
            'faqPartial' => CenterProgramConstants::VIEW_FAQ_PARTIAL,
            'faqTitle' => CenterProgramFaqConstants::TAB_TITLE,
            'faqTabIcon' => CenterProgramFaqConstants::TAB_ICON,
            'faqEmptyMessage' => CenterProgramFaqConstants::EMPTY_MESSAGE,
            'faqSearchPlaceholder' => CenterProgramFaqConstants::SEARCH_PLACEHOLDER,
            'faqSearchEmptyMessage' => CenterProgramFaqConstants::SEARCH_EMPTY_MESSAGE,
            'faqOpenClass' => CenterProgramFaqConstants::ITEM_OPEN_CLASS,
            'faqSearchEmptyShowClass' => CenterProgramFaqConstants::SEARCH_EMPTY_SHOW_CLASS,
            'faqHasItems' => $faqs->isNotEmpty(),
        ];
    }

    /**
     * Map FAQ records into accordion item payloads.
     *
     * @param Collection $faqs
     *
     * @return array
     */
    private function mapFaqItems(Collection $faqs): array
    {
        return $faqs->map(function ($faq) {
            $question = (string) ($faq->cau_hoi ?? '');
            $answer = (string) ($faq->tra_loi ?? '');

            return [
                'id' => (int) ($faq->id ?? 0),
                'question' => $question,
                'answerHtml' => nl2br(e($answer)),
                'searchText' => mb_strtolower($question . ' ' . $answer),
            ];
        })->all();
    }
}
