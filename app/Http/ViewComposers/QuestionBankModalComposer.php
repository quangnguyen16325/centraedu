<?php

namespace App\Http\ViewComposers;

use App\Constants\CenterQuestionBankConstants;
use App\Repository\Center\QuestionBankRepository;
use Illuminate\View\View;

class QuestionBankModalComposer
{
    public function __construct(
        private readonly QuestionBankRepository $repository
    ) {
    }

    /**
     * Share question modal lookup data when missing from the parent view.
     *
     * @param View $view
     *
     * @return void
     */
    public function compose(View $view): void
    {
        $data = $view->getData();
        $isQuestionBankPage = (bool) ($data['isQuestionBankPage']
            ?? request()->is(CenterQuestionBankConstants::INDEX_ROUTE_PATTERN));
        $allowPassageMultipleChoice = (bool) ($data['allowPassageMultipleChoice']
            ?? ($isQuestionBankPage || request()->is(CenterQuestionBankConstants::EXAM_ROUTE_PATTERN)));
        $supportsNestedChildPoints = (bool) ($data['supportsNestedChildPoints']
            ?? request()->is(CenterQuestionBankConstants::EXAM_ROUTE_PATTERN));

        $view->with([
            'subjects' => $data['subjects'] ?? $this->repository->getSubjectOptions(),
            'categories' => $data['categories']
                ?? $this->repository->getCategoryOptions($isQuestionBankPage),
            'audioLectures' => $data['audioLectures'] ?? $this->repository->getAudioLectureOptions(),
            'useRichQuestionEditor' => $data['useRichQuestionEditor'] ?? true,
            'allowPassageMultipleChoice' => $allowPassageMultipleChoice,
            'isQuestionBankPage' => $isQuestionBankPage,
            'supportsNestedChildPoints' => $supportsNestedChildPoints,
            'questionBankForm' => $data['questionBankForm'] ?? CenterQuestionBankConstants::formConfig(),
        ]);
    }
}
