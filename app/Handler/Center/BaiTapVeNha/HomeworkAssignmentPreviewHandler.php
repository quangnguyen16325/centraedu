<?php

namespace App\Handler\Center\BaiTapVeNha;

use App\Repository\Center\SinhVienHomeWorkRepository;
use App\Services\Api\StudentHomeworkScopeService;
use App\Services\Center\CenterOfficePreviewService;
use App\Services\Center\HomeworkPdfStreamService;
use App\Validators\Request\Api\HocVienAssessmentValidator;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use InvalidArgumentException;

class HomeworkAssignmentPreviewHandler
{
    public function __construct(
        private readonly SinhVienHomeWorkRepository $repository,
        private readonly StudentHomeworkScopeService $scope,
        private readonly CenterOfficePreviewService $previewService,
        private readonly HocVienAssessmentValidator $validator,
        private readonly HomeworkPdfStreamService $pdfStream
    ) {
    }

    /**
     * Authorize a session student before rendering an assignment document.
     *
     * @param Request $request
     * @param int $id
     * @param int $fileId
     *
     * @return Response|StreamedResponse
     */
    public function previewWeb(Request $request, int $id, int $fileId): Response|StreamedResponse
    {
        abort_unless($request->session()->get('is_center_sv'), 403);

        return $this->preview($request, (string)$request->session()->get('masv'), $id, $fileId);
    }

    /**
     * Authorize a bearer-authenticated student before rendering a document.
     *
     * @param Request $request
     * @param int $id
     * @param int $fileId
     *
     * @return Response|StreamedResponse
     */
    public function previewApi(Request $request, int $id, int $fileId): Response|StreamedResponse
    {
        return $this->preview($request, (string)($request->user()?->masv ?? ''), $id, $fileId);
    }

    /**
     * Authorize each PDF range request before reading storage.
     *
     * @param Request $request
     * @param int $id
     * @param int $fileId
     *
     * @return StreamedResponse
     */
    public function pdfWeb(Request $request, int $id, int $fileId): StreamedResponse
    {
        abort_unless($request->session()->get('is_center_sv'), 403);
        $file = $this->authorizedFile($request, (string)$request->session()->get('masv'), $id, $fileId);
        abort_unless('pdf' === $this->resolveExtension($file), 422);

        return $this->pdfStream->stream($file->file_path, (string)$request->header('Range', ''), $request->isMethod('HEAD'));
    }

    /**
     * Resolve a stored file only after checking current homework access.
     *
     * @param Request $request
     * @param string $studentCode
     * @param int $id
     * @param int $fileId
     *
     * @return Response|StreamedResponse
     */
    private function preview(Request $request, string $studentCode, int $id, int $fileId): Response|StreamedResponse
    {
        $file = $this->authorizedFile($request, $studentCode, $id, $fileId);
        $extension = $this->resolveExtension($file);

        if ('pdf' === $extension) {
            return $this->pdfStream->stream($file->file_path, (string)$request->header('Range', ''), $request->isMethod('HEAD'));
        }

        $displayName = trim((string)($file->file_name ?? ''));

        if ('' === $displayName) {
            $displayName = basename((string)(parse_url((string)$file->file_path, PHP_URL_PATH) ?: $file->file_path));
        } elseif ('' !== $extension && '' === pathinfo($displayName, PATHINFO_EXTENSION)) {
            $displayName .= '.' . $extension;
        }

        return $this->previewService->previewReadOnlyFile($file->file_path, $displayName);
    }

    /**
     * Resolve the lowercase file extension from file_name with fallback to file_path.
     *
     * @param object $file
     *
     * @return string
     */
    private function resolveExtension(object $file): string
    {
        $nameExtension = strtolower(pathinfo(trim((string)($file->file_name ?? '')), PATHINFO_EXTENSION));

        if ('' !== $nameExtension) {
            return $nameExtension;
        }

        $path = parse_url((string)($file->file_path ?? ''), PHP_URL_PATH) ?: (string)($file->file_path ?? '');

        return strtolower(pathinfo($path, PATHINFO_EXTENSION));
    }

    /**
     * Resolve an attachment in the current student's exact class scope.
     *
     * @param Request $request
     * @param string $studentCode
     * @param int $id
     * @param int $fileId
     *
     * @return object
     */
    private function authorizedFile(Request $request, string $studentCode, int $id, int $fileId): object
    {
        abort_if('' === trim($studentCode), 403);
        $data = $this->validator->validateHomeworkPreview($request);

        try {
            $homework = $this->scope->find($studentCode, $id, isset($data['class_id']) ? (int)$data['class_id'] : null);
        } catch (InvalidArgumentException) {
            abort(422, 'Vui lòng chọn lớp học để xem tài liệu.');
        }

        abort_unless($homework, 404);
        $file = 0 === $fileId ? $this->repository->findHomework($id) : $this->repository->findHomeworkFile($id, $fileId);
        abort_unless($file && !empty($file->file_path), 404);

        return $file;
    }
}
