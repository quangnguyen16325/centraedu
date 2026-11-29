<?php

namespace App\Controller\Center\BaiTapVeNha;

use App\Controller\Controller;
use Illuminate\Http\Request;
use App\Handler\Center\BaiTapVeNha\GiangVienHomeWorkHandler;
use Illuminate\View\View;
use Illuminate\View\Factory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GiangVienHomeWorkController extends Controller
{
    public function __construct(private readonly GiangVienHomeWorkHandler $handler)
    {
    }

    /**
     * @return View|Factory|RedirectResponse
     */
    public function index(): View|Factory|RedirectResponse
    {
        if ($res = $this->checkAuth()) {
            return $res;
        }

        $data = $this->handler->getIndexData(session('emailgv'));

        return view('trungtam.giangvien.bai_tap', $data);
    }

    /**
     * @param Request $request
     * @param int $id
     *
     * @return View|Factory|RedirectResponse
     */
    public function submissions(Request $request, int $id): View|Factory|RedirectResponse
    {
        if ($res = $this->checkAuth()) {
            return $res;
        }

        $classId = $request->integer('class_id') ?: null;

        $data = $this->handler->getSubmissions(
            $id,
            session('emailgv'),
            $classId
        );

        return view('trungtam.giangvien.bai_tap_submissions', $data);
    }

    /**
     * @param int $submitId
     * @return View|Factory|RedirectResponse
     */
    public function grading(int $submitId): View|Factory|RedirectResponse
    {
        if ($res = $this->checkAuth()) {
            return $res;
        }

        $data = $this->handler->getGradingDetail($submitId);

        return view('trungtam.giangvien.bai_tap_grading', $data);
    }

    /**
     * @param int $submitId
     * @param int|null $fileId
     *
     * @return StreamedResponse|RedirectResponse
     */
    public function downloadAssignmentFile(int $submitId, ?int $fileId = null): StreamedResponse|RedirectResponse
    {
        if ($res = $this->checkAuth()) {
            return $res;
        }

        $file = $this->handler->getDownloadableAssignmentFile(
            $submitId,
            session('emailgv'),
            $fileId,
            (bool)session('emailtrungtam')
        );

        $localPath = str_replace('/storage/', '', $file->file_path);

        if (Storage::disk('public')->exists($localPath)) {
            return Storage::disk('public')->download($localPath, $file->file_name);
        }

        foreach ($this->guessR2Paths($file->file_path) as $path) {
            if (Storage::disk('r2')->exists($path)) {
                return Storage::disk('r2')->download($path, $file->file_name);
            }
        }

        return redirect($file->file_path);
    }

    /**
     * @param Request $request
     * @param int $submitId
     *
     * @return RedirectResponse
     */
    public function saveGrade(Request $request, int $submitId): RedirectResponse
    {
        if ($res = $this->checkAuth()) {
            return $res;
        }

        $this->handler->saveGrade($request, $submitId);

        $submission = $this->handler->findSubmissionById($submitId);

        return redirect()
            ->route('center.gv.homework.submissions', ['id' => $submission->bai_tap_id])
            ->with('flash_message', 'Đã lưu và công bố điểm thành công');
    }

    /**
     * @return RedirectResponse|null
     */
    private function checkAuth(): ?RedirectResponse
    {
        if (!session('is_center_gv') && !session('emailtrungtam')) {
            return redirect('/admincp');
        }

        return null;
    }

    /**
     * @param string $filePath
     *
     * @return array<int, string>
     */
    private function guessR2Paths(string $filePath): array
    {
        $candidates = [];
        $trimmedPath = trim($filePath);

        if ('' === $trimmedPath || str_starts_with($trimmedPath, '/storage/')) {
            return [];
        }

        $candidates[] = ltrim($trimmedPath, '/');

        $r2Url = config('filesystems.disks.r2.url');

        if ($r2Url && str_starts_with($trimmedPath, rtrim($r2Url, '/'))) {
            $candidates[] = ltrim(str_replace(rtrim($r2Url, '/') . '/', '', $trimmedPath), '/');
        }

        if (str_contains($trimmedPath, '://')) {
            $parsedPath = parse_url($trimmedPath, PHP_URL_PATH);

            if (is_string($parsedPath) && '' !== $parsedPath) {
                $candidates[] = ltrim($parsedPath, '/');
            }
        }

        return array_values(array_unique(array_filter($candidates)));
    }
}
