<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use App\Entity\Exam\ExamSchema;
use App\Handler\Admin\ExamFinalHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExamFinalController extends AbstractAdminController
{
    public function __construct(
        private readonly ExamFinalHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * List courses with question bank and final exam counts.
     *
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function index(Request $request): View|RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('email')) {
            return redirect()->to('/gv');
        }

        $data = $this->handler->getIndexData(
            (string)$request->input('search', ''),
            $request->input('khung_id', '')
        );

        return view('admincp.examfinal.index', $data);
    }

    /**
     * Show question bank, final exams, and sessions for a course.
     *
     * @param int $hocphanId
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function detail(int $hocphanId, Request $request): View|RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('email')) {
            return redirect()->to('/gv');
        }

        $data = $this->handler->getDetailData($hocphanId);

        if (!$data) {
            abort(404);
        }

        return view('admincp.examfinal.detail', $data);
    }

    /**
     * Store a new question in the question bank.
     *
     * @param int $hocphanId
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function storeQuestion(int $hocphanId, Request $request): RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('email')) {
            return redirect()->to('/gv');
        }

        $createdBy = session()->get('emailadmin') ?? session()->get('email');
        $this->handler->storeQuestion($hocphanId, $request->all(), $createdBy ? (string)$createdBy : null);

        return redirect()->route('ad.examfinal.detail', $hocphanId)
            ->with('flash_message', 'Đã thêm câu hỏi vào ngân hàng!')
            ->with('flash_level', 'success');
    }

    /**
     * Delete a question from the question bank.
     *
     * @param int $questionId
     *
     * @return RedirectResponse
     */
    public function deleteQuestion(int $questionId): RedirectResponse
    {
        $hocphanId = $this->handler->deleteQuestion($questionId);

        if (null === $hocphanId) {
            abort(404);
        }

        return redirect()->route('ad.examfinal.detail', $hocphanId)
            ->with('flash_message', 'Đã xóa câu hỏi!')
            ->with('flash_level', 'info');
    }

    /**
     * Import questions from an uploaded CSV file.
     *
     * @param int $hocphanId
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function importCsv(int $hocphanId, Request $request): RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('email')) {
            return redirect()->to('/gv');
        }

        $file = $request->file('csv_file');

        if (!$file) {
            return redirect()->back()->with('flash_message', 'Vui lòng chọn file CSV!')->with('flash_level', 'danger');
        }

        $createdBy = session()->get('emailadmin') ?? session()->get('email');
        $imported = $this->handler->importCsvQuestions($hocphanId, $file->getPathname(), $createdBy ? (string)$createdBy : null);

        return redirect()->route('ad.examfinal.detail', $hocphanId)
            ->with('flash_message', "Đã import {$imported} câu hỏi!")
            ->with('flash_level', 'success');
    }

    /**
     * Create a final exam from selected questions.
     *
     * @param int $hocphanId
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function createExam(int $hocphanId, Request $request): RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('email')) {
            return redirect()->to('/gv');
        }

        $createdBy = session()->get('emailadmin') ?? session()->get('email');
        $count = $this->handler->createExamFromQuestions(
            $hocphanId,
            $request->all(),
            $request->has('shuffle_questions'),
            $request->has('shuffle_options'),
            $createdBy ? (string)$createdBy : null
        );

        return redirect()->route('ad.examfinal.detail', $hocphanId)
            ->with('flash_message', 'Đã tạo đề thi với ' . $count . ' câu hỏi!')
            ->with('flash_level', 'success');
    }

    /**
     * Save exam matrix configuration.
     *
     * @param int $hocphanId
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function saveMatrix(int $hocphanId, Request $request): RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('email')) {
            return redirect()->to('/gv');
        }

        $createdBy = session()->get('emailadmin') ?? session()->get('email');
        $this->handler->saveMatrix(
            $hocphanId,
            $request->all(),
            $request->has('shuffle_questions'),
            $request->has('shuffle_options'),
            $createdBy ? (string)$createdBy : null
        );

        return redirect()->route('ad.examfinal.detail', [$hocphanId, '#exams'])
            ->with('flash_message', 'Đã lưu ma trận đề thi!')
            ->with('flash_level', 'success');
    }

    /**
     * Auto-generate a final exam from a matrix configuration.
     *
     * @param int $hocphanId
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function autoGenerate(int $hocphanId, Request $request): RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('email')) {
            return redirect()->to('/gv');
        }

        $createdBy = session()->get('emailadmin') ?? session()->get('email');
        $result = $this->handler->autoGenerateExam(
            $hocphanId,
            $request->all(),
            $request->has('shuffle_questions'),
            $request->has('shuffle_options'),
            $createdBy ? (string)$createdBy : null
        );

        if (!$result['ok']) {
            return redirect()->route('ad.examfinal.detail', $hocphanId)
                ->with('flash_message', $result['message'])
                ->with('flash_level', 'danger');
        }

        return redirect()->route('ad.examfinal.detail', [$hocphanId, '#exams'])
            ->with('flash_message', $result['message'])
            ->with('flash_level', $result['level']);
    }

    /**
     * Create a new final exam session.
     *
     * @param int $hocphanId
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function storeSession(int $hocphanId, Request $request): RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('email')) {
            return redirect()->to('/gv');
        }

        $request->validate([
            'exam_final_id' => 'required|integer',
            'start_time' => 'nullable|date',
            'end_time' => 'nullable|date|after:start_time',
            'max_attempts' => 'nullable|integer|min:1',
            'grading_policy' => ['nullable', Rule::in(ExamSchema::GRADING_POLICIES)],
        ]);

        $this->handler->storeSession($request->all());

        return redirect()->route('ad.examfinal.detail', [$hocphanId, '#sessions'])
            ->with('flash_message', 'Đã tạo suất thi!')
            ->with('flash_level', 'success');
    }

    /**
     * Toggle final exam session status.
     *
     * @param int $sessionId
     *
     * @return RedirectResponse
     */
    public function toggleSession(int $sessionId): RedirectResponse
    {
        $result = $this->handler->toggleSession($sessionId);

        if (!$result) {
            abort(404);
        }

        return redirect()->route('ad.examfinal.detail', [$result['hocphan_id'], '#sessions'])
            ->with('flash_message', 'Đã chuyển trạng thái suất thi → ' . $result['status'])
            ->with('flash_level', 'info');
    }

    /**
     * Delete a final exam session.
     *
     * @param int $sessionId
     *
     * @return RedirectResponse
     */
    public function deleteSession(int $sessionId): RedirectResponse
    {
        $hocphanId = $this->handler->deleteSession($sessionId);

        if (null === $hocphanId) {
            abort(404);
        }

        return redirect()->route('ad.examfinal.detail', [$hocphanId, '#sessions'])
            ->with('flash_message', 'Đã xóa suất thi!')
            ->with('flash_level', 'info');
    }

    /**
     * Delete a final exam and its linked records.
     *
     * @param int $examId
     *
     * @return RedirectResponse
     */
    public function deleteExam(int $examId): RedirectResponse
    {
        $hocphanId = $this->handler->deleteExam($examId);

        if (null === $hocphanId) {
            abort(404);
        }

        return redirect()->route('ad.examfinal.detail', [$hocphanId, '#exams'])
            ->with('flash_message', 'Đã xóa đề thi và dữ liệu liên quan!')
            ->with('flash_level', 'info');
    }

    /**
     * Toggle final exam status.
     *
     * @param int $examId
     *
     * @return RedirectResponse
     */
    public function toggleExam(int $examId): RedirectResponse
    {
        $result = $this->handler->toggleExam($examId);

        if (!$result) {
            abort(404);
        }

        return redirect()->route('ad.examfinal.detail', [$result['hocphan_id'], '#exams'])
            ->with('flash_message', 'Đề thi → ' . $result['status'])
            ->with('flash_level', 'info');
    }

    /**
     * Export CSV gradebook for all final exam attempts of a course.
     *
     * @param int $hocphanId
     *
     * @return StreamedResponse
     */
    public function exportCsv(int $hocphanId): StreamedResponse
    {
        $data = $this->handler->getExportCsvData($hocphanId);

        if (!$data) {
            abort(404);
        }

        $hocphan = $data['hocphan'];
        $attempts = $data['attempts'];
        $filename = 'bangdiem_' . $hocphan->mahocphan . '_' . date('Ymd') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($attempts) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, [
                'MSSV',
                'Họ tên',
                'Lớp',
                'Lớp HP',
                'Đề thi',
                'Điểm',
                'Tổng điểm',
                'Điểm đạt',
                'Kết quả',
                'Trạng thái',
                'Bắt đầu',
                'Kết thúc',
            ]);

            foreach ($attempts as $attempt) {
                $result = '';

                if ('graded' === $attempt->status) {
                    $result = $attempt->score >= $attempt->pass_score ? 'ĐẠT' : 'KHÔNG ĐẠT';
                }

                fputcsv($file, [
                    $attempt->masv,
                    $attempt->tensinhvien ?? '',
                    $attempt->lop ?? '',
                    $attempt->tenlop ?? 'Tất cả',
                    $attempt->exam_title,
                    $attempt->score ?? '',
                    $attempt->total_score,
                    $attempt->pass_score,
                    $result,
                    $attempt->status,
                    $attempt->start_time,
                    $attempt->end_time,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Show analytics dashboard for final exams of a course.
     *
     * @param int $hocphanId
     *
     * @return View
     */
    public function analytics(int $hocphanId): View
    {
        $data = $this->handler->getAnalyticsData($hocphanId);

        if (!$data) {
            abort(404);
        }

        return view('admincp.examfinal.analytics', $data);
    }

    /**
     * Show essay grading queue for a course.
     *
     * @param int $hocphanId
     *
     * @return View
     */
    public function essayGrading(int $hocphanId): View
    {
        $data = $this->handler->getEssayGradingData($hocphanId);

        if (!$data) {
            abort(404);
        }

        return view('admincp.examfinal.essay_grading', $data);
    }

    /**
     * Save manual essay grade for an attempt question.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return JsonResponse
     */
    public function saveEssayGrade(Request $request, int $attemptId): JsonResponse
    {
        $totalScore = $this->handler->saveEssayGrade(
            $attemptId,
            $request->input('question_id'),
            (float)$request->input('grade', 0)
        );

        if (null === $totalScore) {
            return response()->json(['error' => 'Not found'], 404);
        }

        return response()->json(['ok' => true, 'total_score' => $totalScore]);
    }

    /**
     * Export final exam gradebook as HTML Excel spreadsheet.
     *
     * @param int $hocphanId
     *
     * @return Response
     */
    public function exportExcel(int $hocphanId): Response
    {
        $data = $this->handler->getExportExcelData($hocphanId);

        if (!$data) {
            abort(404);
        }

        $hocphan = $data['hocphan'];
        $attempts = $data['attempts'];
        $filename = 'bangdiem_' . $hocphan->mahocphan . '_' . date('Ymd') . '.xls';

        $html = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel">
        <head><meta charset="UTF-8">
        <style>
            table { border-collapse: collapse; font-family: Arial; font-size: 11pt; }
            th { background-color: #1e3a5f; color: #fff; font-weight: bold; padding: 8px; border: 1px solid #ccc; }
            td { padding: 6px 8px; border: 1px solid #ccc; }
            .pass { background-color: #d4edda; color: #155724; font-weight: bold; }
            .fail { background-color: #f8d7da; color: #721c24; font-weight: bold; }
            .header-row { background-color: #f8f9fa; font-weight: bold; font-size: 14pt; }
        </style></head><body>';
        $html .= '<table><tr class="header-row"><td colspan="12">BẢNG ĐIỂM THI KẾT THÚC HP — ' . e($hocphan->tenhocphan) . ' (' . e($hocphan->mahocphan) . ')</td></tr>';
        $html .= '<tr><th>STT</th><th>MSSV</th><th>Họ tên</th><th>Lớp</th><th>Lớp HP</th><th>Đề thi</th><th>Điểm</th><th>Tổng</th><th>Đạt</th><th>Kết quả</th><th>Bắt đầu</th><th>IP</th></tr>';

        $i = 1;

        foreach ($attempts as $attempt) {
            $result = '';
            $cls = '';

            if ('graded' === $attempt->status) {
                $result = $attempt->score >= $attempt->pass_score ? 'ĐẠT' : 'KHÔNG ĐẠT';
                $cls = $attempt->score >= $attempt->pass_score ? 'pass' : 'fail';
            }

            $html .= '<tr><td>' . $i++ . '</td><td>' . e($attempt->masv) . '</td><td>' . e($attempt->tensinhvien ?? '') . '</td>';
            $html .= '<td>' . e($attempt->lop ?? '') . '</td><td>' . e($attempt->tenlop ?? 'Tất cả') . '</td>';
            $html .= '<td>' . e($attempt->exam_title) . '</td><td>' . ($attempt->score ?? '') . '</td>';
            $html .= '<td>' . $attempt->total_score . '</td><td>' . $attempt->pass_score . '</td>';
            $html .= '<td class="' . $cls . '">' . $result . '</td>';
            $html .= '<td>' . $attempt->start_time . '</td><td>' . ($attempt->ip_address ?? '') . '</td></tr>';
        }

        $html .= '</table></body></html>';

        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-excel',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Import questions from an uploaded SCORM/QTI ZIP package.
     *
     * @param int $hocphanId
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function importScorm(int $hocphanId, Request $request): RedirectResponse
    {
        $file = $request->file('scorm_file');

        if (!$file || 'zip' !== $file->getClientOriginalExtension()) {
            return redirect()->route('ad.examfinal.detail', $hocphanId)
                ->with('flash_message', 'Vui lòng upload file .zip')
                ->with('flash_level', 'danger');
        }

        $result = $this->handler->importScormPackage($hocphanId, $file->getRealPath());

        if ('not_found' === $result['status']) {
            abort(404);
        }

        if ('zip_error' === $result['status']) {
            return redirect()->route('ad.examfinal.detail', $hocphanId)
                ->with('flash_message', 'Không thể mở file ZIP')
                ->with('flash_level', 'danger');
        }

        $imported = $result['imported'];
        $level = $imported > 0 ? 'success' : 'danger';
        $msg = $imported > 0
            ? "Đã import $imported câu hỏi từ SCORM/QTI."
            : 'Không tìm thấy câu hỏi trong file ZIP. Kiểm tra định dạng QTI.';

        return redirect()->route('ad.examfinal.detail', $hocphanId)
            ->with('flash_message', $msg)
            ->with('flash_level', $level);
    }

    /**
     * Send notifications to students enrolled in a final exam session.
     *
     * @param int $sessionId
     *
     * @return RedirectResponse
     */
    public function notifyStudents(int $sessionId): RedirectResponse
    {
        $result = $this->handler->notifySessionStudents($sessionId);

        if (!$result) {
            abort(404);
        }

        return redirect()->route('ad.examfinal.detail', [$result['hocphan_id'], '#sessions'])
            ->with('flash_message', "Đã gửi thông báo cho {$result['count']} sinh viên.")
            ->with('flash_level', 'success');
    }

    /**
     * Get KhaoThi exam schedules for a course as JSON.
     *
     * @param int $hocphanId
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function getLichThi(int $hocphanId, Request $request): JsonResponse
    {
        return response()->json($this->handler->getLichThiForCourse($hocphanId));
    }

    /**
     * Create final exam sessions from a KhaoThi schedule record.
     *
     * @param int $hocphanId
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function createSessionFromKhaoThi(int $hocphanId, Request $request): RedirectResponse
    {
        $result = $this->handler->createSessionsFromKhaoThi(
            $request->input('lichthi_id'),
            $request->input('exam_final_id')
        );

        if (!$result['ok']) {
            return redirect()->route('ad.examfinal.detail', [$hocphanId, '#sessions'])
                ->with('flash_message', $result['message'])
                ->with('flash_level', 'danger');
        }

        return redirect()->route('ad.examfinal.detail', [$hocphanId, '#sessions'])
            ->with('flash_message', "Đã tạo {$result['created']} suất thi từ lịch thi khảo thí.")
            ->with('flash_level', 'success');
    }
}
