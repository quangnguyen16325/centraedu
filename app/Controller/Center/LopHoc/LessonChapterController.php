<?php

namespace App\Controller\Center\LopHoc;

use App\Handler\Center\LopHoc\LessonChapterHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LessonChapterController
{
    public function __construct(
        private readonly LessonChapterHandler $handler
    ) {
    }

    /**
     * Return chaptered curriculum JSON for admin curriculum tab.
     *
     * @param int $lhpId
     *
     * @return JsonResponse
     */
    public function curriculum(int $lhpId): JsonResponse
    {
        return response()->json([
            'chapters' => $this->handler->getChapteredCurriculum($lhpId),
            'programSurveys' => $this->handler->getProgramSurveysForClass($lhpId),
        ]);
    }

    /**
     * Edit one class-scoped content item.
     *
     * @param Request $request
     * @param int $lhpId
     *
     * @return JsonResponse
     */
    public function editContent(Request $request, int $lhpId): JsonResponse
    {
        $this->handler->editProgramContent($request, $lhpId);

        return response()->json(['success' => true]);
    }

    /**
     * Update subject sessions from class curriculum editor.
     *
     * @param Request $request
     * @param int $lhpId
     *
     * @return JsonResponse
     */
    public function updateCurriculum(Request $request, int $lhpId): JsonResponse
    {
        $subjects = $request->input('subjects', []);

        if (!is_array($subjects)) {
            return response()->json(['success' => false, 'message' => 'Dữ liệu buổi học không hợp lệ.'], 422);
        }

        $this->handler->updateProgramSubjectSessions($lhpId, $subjects);

        return response()->json(['success' => true]);
    }

    /**
     * Create a class-owned homework copy before editing shared content.
     *
     * @param Request $request
     * @param int $lhpId
     * @param int $id
     *
     * @return JsonResponse
     */
    public function copyHomeworkForClass(Request $request, int $lhpId, int $id): JsonResponse
    {
        $copy = $this->handler->copyHomeworkForClass($id, $lhpId, $request);

        if (!$copy) {
            return response()->json([
                'success' => false,
                'message' => 'Nội dung lớp học đã thay đổi. Vui lòng tải lại trang trước khi tạo bản riêng.',
            ], 409);
        }

        return response()->json(['success' => true] + $copy);
    }

    /**
     * Create a class-owned exam copy before editing shared content.
     *
     * @param Request $request
     * @param int $lhpId
     * @param int $id
     *
     * @return JsonResponse
     */
    public function copyExamForClass(Request $request, int $lhpId, int $id): JsonResponse
    {
        $copy = $this->handler->copyExamForClass($id, $lhpId, $request);

        if (!$copy) {
            return response()->json([
                'success' => false,
                'message' => 'Nội dung lớp học đã thay đổi. Vui lòng tải lại trang trước khi tạo bản riêng.',
            ], 409);
        }

        return response()->json(['success' => true] + $copy);
    }

    /**
     * Attach an existing subject to the class's training program.
     *
     * @param Request $request
     * @param int $lhpId
     *
     * @return JsonResponse
     */
    public function attachProgramSubject(Request $request, int $lhpId): JsonResponse
    {
        $subjectId = (int) $request->input('subject_id');

        if (!$subjectId) {
            return response()->json(['success' => false, 'message' => 'Vui lòng chọn môn học.'], 422);
        }

        $result = $this->handler->attachSubjectToProgram($lhpId, $subjectId);

        return response()->json($result, $result['success'] ? 200 : 422);
    }

    /**
     * Detach a subject from the class's training program.
     *
     * @param Request $request
     * @param int $lhpId
     * @param int $subjectId
     *
     * @return JsonResponse
     */
    public function detachProgramSubject(Request $request, int $lhpId, int $subjectId): JsonResponse
    {
        $result = $this->handler->detachSubjectFromProgram(
            $lhpId,
            (int) $request->input('program_id'),
            $subjectId
        );

        return response()->json($result, $result['success'] ? 200 : 422);
    }

    /**
     * Attach an existing survey template to the class's training program.
     *
     * @param Request $request
     * @param int $lhpId
     *
     * @return JsonResponse
     */
    public function attachProgramSurvey(Request $request, int $lhpId): JsonResponse
    {
        $surveyId = (int) $request->input('survey_id');

        if (!$surveyId) {
            return response()->json(['success' => false, 'message' => 'Vui lòng chọn mẫu khảo sát.'], 422);
        }

        $result = $this->handler->attachSurveyToProgram($lhpId, $surveyId);

        return response()->json($result, $result['success'] ? 200 : 422);
    }

    /**
     * Detach a survey template from the class's training program.
     *
     * @param int $lhpId
     * @param int $surveyId
     *
     * @return JsonResponse
     */
    public function detachProgramSurvey(int $lhpId, int $surveyId): JsonResponse
    {
        $result = $this->handler->detachSurveyFromProgram($lhpId, $surveyId);

        return response()->json($result, $result['success'] ? 200 : 422);
    }

    /**
     * Create a new chapter.
     *
     * @param Request $request
     * @param int $lhpId
     *
     * @return JsonResponse
     */
    public function storeChapter(Request $request, int $lhpId): JsonResponse
    {
        $title = trim($request->input('title', ''));

        if ($title === '') {
            return response()->json(['success' => false, 'message' => 'Tên chương/buổi không được để trống.'], 422);
        }

        $id = $this->handler->createChapter($lhpId, ['title' => $title]);

        return response()->json(['success' => true, 'id' => $id]);
    }

    /**
     * Update a chapter title.
     *
     * @param Request $request
     * @param int $chapterId
     *
     * @return JsonResponse
     */
    public function updateChapter(Request $request, int $chapterId): JsonResponse
    {
        $title = trim($request->input('title', ''));

        if ($title === '') {
            return response()->json(['success' => false, 'message' => 'Tên không được để trống.'], 422);
        }

        $this->handler->updateChapter($chapterId, ['title' => $title]);

        return response()->json(['success' => true]);
    }

    /**
     * Delete a chapter.
     *
     * @param int $chapterId
     *
     * @return JsonResponse
     */
    public function deleteChapter(int $chapterId): JsonResponse
    {
        $this->handler->deleteChapter($chapterId);

        return response()->json(['success' => true]);
    }

    /**
     * Reorder chapters.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function reorderChapters(Request $request): JsonResponse
    {
        $ids = $request->input('ids', []);
        $this->handler->reorderChapters($ids);

        return response()->json(['success' => true]);
    }

    /**
     * Create or update a lesson.
     *
     * @param Request $request
     * @param int $lhpId
     *
     * @return JsonResponse
     */
    public function saveLesson(Request $request, int $lhpId): JsonResponse
    {
        $title = trim($request->input('title', ''));

        if ($title === '') {
            return response()->json(['success' => false, 'message' => 'Tiêu đề bài học không được để trống.'], 422);
        }

        $id = $this->handler->saveLesson($lhpId, $request->all());

        return response()->json(['success' => true, 'id' => $id]);
    }

    /**
     * Delete a lesson.
     *
     * @param int $lessonId
     *
     * @return JsonResponse
     */
    public function deleteLesson(int $lessonId): JsonResponse
    {
        $this->handler->deleteLesson($lessonId);

        return response()->json(['success' => true]);
    }

    /**
     * Assign a lesson to a chapter.
     *
     * @param Request $request
     * @param int $lessonId
     *
     * @return JsonResponse
     */
    public function assignLesson(Request $request, int $lessonId): JsonResponse
    {
        $chapterId = $request->input('chapter_id') ? (int) $request->input('chapter_id') : null;
        $this->handler->assignLesson($lessonId, $chapterId);

        return response()->json(['success' => true]);
    }

    /**
     * Reorder lessons.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function reorderLessons(Request $request): JsonResponse
    {
        $ids = $request->input('ids', []);
        $this->handler->reorderLessons($ids);

        return response()->json(['success' => true]);
    }

    /**
     * Search the global lecture library (AJAX).
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function librarySearch(Request $request): JsonResponse
    {
        $search = trim($request->input('q', ''));
        $monhocId = $request->input('monhoc_id') ? (int) $request->input('monhoc_id') : null;

        $results = $this->handler->searchLibrary($search, $monhocId);

        return response()->json(['items' => $results]);
    }
}
