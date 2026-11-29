<?php

namespace App\Controller\Center\ChuongTrinh;

use App\Constants\CenterProgramConstants;
use App\Controller\Base\AbstractAdminController;
use App\Handler\Center\ChuongTrinh\ChuongTrinhHandler;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;
use RuntimeException;

class ChuongTrinhController extends AbstractAdminController
{
    public function __construct(
        private readonly ChuongTrinhHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * @param Request $request
     *
     * @return Factory|View|Application
     */
    public function index(Request $request): Factory|Application|View
    {
        $search = $request->input('search');
        $status = $request->input('trang_thai');
        $tag = $request->input('tag');
        $sortBy = $request->input('sort', 'id_desc');

        $programs = $this->handler->getList($search, $status, $tag, $sortBy);
        $allTags = $this->handler->getAllTags();
        $categories = $this->handler->getCreateResources()['categories'];

        return view('trungtam.program.index', compact('programs', 'allTags', 'search', 'status', 'tag', 'sortBy', 'categories'));
    }

    /**
     * @param int $id
     *
     * @return Factory|View|Application
     */
    public function show(int $id): Application|View|Factory
    {
        $detail = $this->handler->getDetail($id);

        if (!$detail) {
            abort(404);
        }

        return view('trungtam.program.show', $detail);
    }

    /**
     * @param int $id
     *
     * @return JsonResponse
     */
    public function detailJson(int $id): JsonResponse
    {
        $data = $this->handler->getDetailJsonData($id);

        if (!$data) {
            return response()->json(['error' => 'Không tìm thấy'], 404);
        }

        return response()->json($data);
    }

    /**
     * @param int $id
     * @param Request $request
     *
     * @return Factory|View|Application
     */
    public function detail(int $id, Request $request): Application|View|Factory
    {
        $data = $this->handler->getProgramDetailData($id, $request);

        return view(CenterProgramConstants::VIEW_DETAIL, $data);
    }

    /**
     * @param int $id
     *
     * @return Factory|View|Application
     */
    public function learn(int $id): Application|Factory|View
    {
        $learnData = $this->handler->getLearnData($id);

        return view('trungtam.program.learn', $learnData);
    }

    /**
     * @return Factory|View|Application
     */
    public function create(): Factory|Application|View
    {
        $data = $this->handler->getCreateResources();

        return view('trungtam.program.create', $data);
    }

    /**
     * @param Request $request
     *
     * @throws ContainerExceptionInterface|NotFoundExceptionInterface
     *
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'ten' => 'required|string|max:255',
        ]);

        $id = $this->handler->create([
            'ten' => $request->input('ten'),
            'mota' => $request->input('mota'),
            'muc_tieu' => $request->input('muc_tieu'),
            'diem_manh' => $request->input('diem_manh'),
            'tac_gia' => $request->input('tac_gia'),
            'quy_dinh_dang_ky' => $request->input('quy_dinh_dang_ky'),
            'dieu_kien_tot_nghiep' => $request->input('dieu_kien_tot_nghiep'),
            'tags' => $request->input('tags'),
            'category_id' => $request->input('category_id'),
            'trang_thai' => $request->input('trang_thai', CenterProgramConstants::STATUS_ARCHIVED),
            'created_by' => session()->get('email'),
        ]);

        $hocphanIds = $request->input('hocphan_ids', []);

        foreach ($hocphanIds as $index => $hpId) {
            $this->handler->addHocPhan($id, (int)$hpId, $index + 1);
        }

        $cdrTens = $request->input('cdr_ten', []);
        $cdrNoidungs = $request->input('cdr_noidung', []);

        foreach ($cdrTens as $index => $tenCdr) {
            if (!empty($tenCdr)) {
                $this->handler->addCdr($id, $tenCdr, $cdrNoidungs[$index] ?? '', $index + 1);
            }
        }

        $this->handler->recordProgramSave(
            $id,
            (string)(session('emailtrungtam') ?: session('email') ?: 'system'),
            'Tạo chương trình'
        );

        return redirect()->route('ad.center.program.show', $id)
            ->with('flash_message', 'Đã tạo chương trình thành công');
    }

    /**
     * @param int $id
     *
     * @return Factory|View|Application
     */
    public function edit(int $id): Factory|Application|View
    {
        $detail = $this->handler->getDetail($id);

        if (!$detail) {
            abort(404);
        }

        $allHocPhan = $this->handler->getAllHocPhan();
        $categories = $this->handler->getCreateResources()['categories'];

        return view('trungtam.program.edit', array_merge($detail, compact('allHocPhan', 'categories')));
    }

    /**
     * @param Request $request
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'ten' => 'required|string|max:255',
        ]);

        $this->handler->update($id, [
            'ten' => $request->input('ten'),
            'mota' => $request->input('mota'),
            'tags' => $request->input('tags'),
            'category_id' => $request->input('category_id'),
            'trang_thai' => $request->input('trang_thai'),
        ]);

        $this->handler->recordProgramSave(
            $id,
            (string)(session('emailtrungtam') ?: session('email') ?: 'system'),
            'Cập nhật chương trình'
        );

        return redirect()->route('ad.center.program.show', $id)
            ->with('flash_message', 'Đã cập nhật chương trình');
    }

    /**
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function destroy(int $id): RedirectResponse
    {
        $this->handler->softDelete($id);

        return redirect()->route('ad.center.program.index')
            ->with('flash_message', 'Đã xoá chương trình');
    }

    /**
     * @param Request $request
     * @param int $programId
     *
     * @return JsonResponse
     */
    public function addHocPhan(Request $request, int $programId): JsonResponse
    {
        $request->validate(['id_hocphan' => 'required|integer']);

        $this->handler->addHocPhan(
            $programId,
            (int)$request->input('id_hocphan'),
            (int)$request->input('thu_tu', 0),
            (bool)$request->input('bat_buoc', true)
        );

        return response()->json(['success' => true]);
    }

    /**
     * @param Request $request
     * @param int $programId
     *
     * @return JsonResponse
     */
    public function removeHocPhan(Request $request, int $programId): JsonResponse
    {
        $request->validate(['id_hocphan' => 'required|integer']);
        $this->handler->removeHocPhan($programId, (int)$request->input('id_hocphan'));

        return response()->json(['success' => true]);
    }

    /**
     * @param Request $request
     * @param int $programId
     *
     * @return JsonResponse
     */
    public function reorderHocPhan(Request $request, int $programId): JsonResponse
    {
        $order = $request->input('order', []);
        $this->handler->reorderHocPhan($programId, $order);

        return response()->json(['success' => true]);
    }

    /**
     * @param Request $request
     * @param int $programId
     *
     * @return JsonResponse
     */
    public function addCdr(Request $request, int $programId): JsonResponse
    {
        $request->validate([
            'ten_cdr' => 'required|string|max:50',
            'noidung' => 'required|string',
        ]);

        $id = $this->handler->addCdr(
            $programId,
            $request->input('ten_cdr'),
            $request->input('noidung'),
            (int)$request->input('thu_tu', 0)
        );

        return response()->json(['success' => true, 'id' => $id]);
    }

    /**
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function updateCdr(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'ten_cdr' => 'required|string|max:50',
            'noidung' => 'required|string',
        ]);

        $this->handler->updateCdr($id, $request->input('ten_cdr'), $request->input('noidung'));

        return response()->json(['success' => true]);
    }

    /**
     * @param int $id
     *
     * @return JsonResponse
     */
    public function deleteCdr(int $id): JsonResponse
    {
        $this->handler->deleteCdr($id);

        return response()->json(['success' => true]);
    }

    /**
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    /**
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $request->validate(['trang_thai' => 'required|in:active,archived']);
        $this->handler->updateStatus($id, $request->input('trang_thai'));

        return response()->json(['success' => true]);
    }

    /**
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function checkMa(Request $request): JsonResponse
    {
        $ma = $request->input('ma');

        if (empty($ma)) {
            return response()->json(['exists' => false]);
        }

        $exists = $this->handler->checkMaExists($ma);

        return response()->json(['exists' => $exists]);
    }

    /**
     * @return Factory|View|Application
     */
    public function wizardCreate(): Factory|Application|View
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        return view('trungtam.program.create', $this->getWizardFormData());
    }

    /**
     * Create a completion configuration from the program form.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function createCompletionConfig(Request $request): JsonResponse
    {
        return response()->json($this->handler->createCompletionConfig($request), 201);
    }

    /**
     * @param Request $request
     *
     * @return Factory|View|Application|RedirectResponse
     */
    public function wizardIndex(Request $request): Factory|Application|View|RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $data = $this->handler->getWizardIndexData($request);
        $programs = $data['programs'];
        $programStats = $data['programStats'] ?? [
            'programs' => $programs->total(),
            'classes' => 0,
            'students' => 0,
        ];
        $categories = $data['categories'];
        $authors = $data['authors'] ?? [];
        $tags = $data['tags'] ?? [];
        $hasActiveFilter = $data['hasActiveFilter'] ?? false;
        $categorySelectOptions = $data['categorySelectOptions'];
        $authorSelectOptions = $data['authorSelectOptions'];
        $statusSelectOptions = $data['statusSelectOptions'];
        $tagSelectOptions = $data['tagSelectOptions'] ?? [];
        $sortSelectOptions = $data['sortSelectOptions'];

        return view('trungtam.program.index', compact(
            'programs',
            'programStats',
            'categories',
            'authors',
            'tags',
            'hasActiveFilter',
            'categorySelectOptions',
            'authorSelectOptions',
            'statusSelectOptions',
            'tagSelectOptions',
            'sortSelectOptions'
        ));
    }

    /**
     * Store wizard program data.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function wizardStore(Request $request): RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $this->handler->validateWizardStoreRequest($request);

        if ($request->filled('ma') && $this->handler->checkMaExists($request->ma)) {
            return redirect()->back()->withInput()->with('flash_message', 'Mã chương trình đã tồn tại!')->with('flash_level', 'danger');
        }

        try {
            $message = $this->handler->storeWizardProgram($request, session('emailtrungtam'));
        } catch (RuntimeException $e) {
            return redirect()->back()->withInput()->with('flash_message', $e->getMessage())->with('flash_level', 'danger');
        }

        return redirect('/admincp/center/chuong-trinh')->with('flash_message', $message);
    }

    /**
     * @param int $id
     *
     * @return Factory|View|Application|RedirectResponse
     */
    public function wizardEdit(Request $request, int $id): Factory|Application|View|RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $editData = $this->handler->getWizardEditData($id);

        if (!$editData) {
            return redirect('/admincp/center/chuong-trinh')->with('flash_message', 'Không tìm thấy chương trình');
        }

        $returnTo = $request->input('return_to', 'index');

        return view('trungtam.program.create', array_merge(
            $this->getWizardFormData(
                $editData['editProgram'],
                $editData['editSubjects'],
                $editData['editStandaloneExams'],
                $editData['editProgramSurveys'] ?? null
            ),
            [
                'returnTo' => $returnTo,
                'programDraft' => $editData['programDraft'] ?? null,
                'programCurrentRevisionId' => $editData['programCurrentRevisionId'] ?? null,
            ]
        ));
    }

    /**
     * Update wizard program data.
     *
     * @param Request $request
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function wizardUpdate(Request $request, int $id): RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $this->handler->validateWizardUpdateRequest($request, $id);

        try {
            $message = $this->handler->updateWizardProgram($id, $request, session('emailtrungtam'));
        } catch (RuntimeException $e) {
            return redirect()->back()->withInput()->with('flash_message', $e->getMessage())->with('flash_level', 'danger');
        }

        $returnTo = $request->input('return_to', 'index');
        $redirectUrl = '/admincp/center/chuong-trinh';

        if ('learn' === $returnTo) {
            $redirectUrl = '/admincp/center/chuong-trinh/' . $id . '/hoc';
        } elseif ('detail' === $returnTo) {
            $redirectUrl = '/admincp/center/chuong-trinh/' . $id . '/chi-tiet';
        }

        return redirect($redirectUrl)->with('flash_message', $message);
    }

    /**
     * Publish the saved program draft.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function wizardPublishDraft(int $id): RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        try {
            $this->handler->publishWizardDraft($id, session('emailtrungtam'));
        } catch (RuntimeException $e) {
            return redirect()->back()->with('flash_message', $e->getMessage())->with('flash_level', 'danger');
        }

        return redirect()->route('ad.center.program_version.index')
            ->with('flash_message', 'Đã áp dụng bản nháp và tạo phiên bản mới.');
    }

    /**
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function wizardDestroy(int $id): RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $this->handler->destroyWizardProgram($id);

        return redirect('/admincp/center/chuong-trinh')->with('flash_message', 'Đã xóa chương trình');
    }

    /**
     * Render dedicated import training program page.
     *
     * @return Factory|Application|View|RedirectResponse
     */
    public function importView(): Factory|Application|View|RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        return view('trungtam.program.import');
    }

    /**
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function import(Request $request): RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $request->validate(['file' => 'required|file|mimes:xlsx,xls,csv']);
        $file = $request->file('file');
        $ext = strtolower($file->getClientOriginalExtension());
        $rows = [];

        if (in_array($ext, ['xlsx', 'xls'])) {
            if (!class_exists('\PhpOffice\PhpSpreadsheet\IOFactory')) {
                return redirect('/admincp/center/chuong-trinh')
                    ->with('flash_message', 'Cần cài đặt phpoffice/phpspreadsheet để import Excel. Chạy: composer require phpoffice/phpspreadsheet')
                    ->with('flash_level', 'warning');
            }

            $spreadsheet = IOFactory::load($file->getRealPath());
            $sheet = $spreadsheet->getActiveSheet();

            foreach ($sheet->toArray() as $row) {
                $rows[] = $row;
            }
        } else {
            $handle = fopen($file->getRealPath(), 'r');

            while (($row = fgetcsv($handle)) !== false) {
                $rows[] = $row;
            }
            fclose($handle);
        }

        if (count($rows) < 2) {
            return redirect('/admincp/center/chuong-trinh')
                ->with('flash_message', 'File rỗng hoặc không đúng định dạng')
                ->with('flash_level', 'danger');
        }

        $imported = $this->handler->importPrograms($rows, session('emailtrungtam'));

        if (is_array($imported)) {
            $msg = "Đã import {$imported['programs']} chương trình, {$imported['subjects']} môn học, {$imported['lessons']} bài giảng từ file Excel";
        } else {
            $msg = "Đã import {$imported} chương trình từ file Excel";
        }

        return redirect('/admincp/center/chuong-trinh')
            ->with('flash_message', $msg);
    }

    /**
     * Store exam from configuration form via AJAX.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function ajaxStoreDeThi(Request $request): JsonResponse
    {
        if (!session('emailtrungtam')) {
            return response()->json(['success' => false, 'error' => 'Chưa đăng nhập'], 401);
        }

        $request->validate([
            'ten' => 'required|string|max:255',
        ]);

        $exam = $this->handler->createExamWithConfig($request->all(), session('emailtrungtam'));

        return response()->json([
            'success' => true,
            'exam' => $exam,
        ]);
    }

    /**
     * @param object|null $editProgram
     * @param mixed $editSubjects
     * @param mixed $editStandaloneExams
     * @param mixed $editProgramSurveys
     *
     * @return array
     */
    private function getWizardFormData(
        object $editProgram = null,
        mixed $editSubjects = null,
        mixed $editStandaloneExams = null,
        mixed $editProgramSurveys = null
    ): array {
        $selectedCertTemplateId = !empty($editProgram?->cert_template_id) ? (int)$editProgram->cert_template_id : null;
        $data = $this->handler->getCreateResources($selectedCertTemplateId);

        if (null !== $editProgram) {
            $data['editProgram'] = $editProgram;
        }

        if (null !== $editSubjects) {
            $data['editSubjects'] = $editSubjects;
        }

        if (null !== $editStandaloneExams) {
            $data['editStandaloneExams'] = $editStandaloneExams;
        }

        if (null !== $editProgramSurveys) {
            $data['editProgramSurveys'] = $editProgramSurveys;
        }

        return $data;
    }
}
