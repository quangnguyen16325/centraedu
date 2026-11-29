<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\GenericTableHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Throwable;

class GenericTableController extends AbstractAdminController
{
    public function __construct(
        private readonly GenericTableHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * Show all whitelisted tables with record counts.
     *
     * @return View
     */
    public function index(): View
    {
        $groups = $this->handler->getGroupedTableStats();

        return view('admincp.generic_table.index', compact('groups'));
    }

    /**
     * Browse paginated records for a whitelisted table.
     *
     * @param Request $request
     * @param string $table
     *
     * @return View|RedirectResponse
     */
    public function browse(Request $request, string $table): View|RedirectResponse
    {
        if (!$this->handler->isWhitelisted($table)) {
            return redirect()->route('ad.doublecheck.index')->with('error', "Table '$table' không nằm trong danh sách cho phép.");
        }

        if (!$this->handler->tableExists($table)) {
            return redirect()->route('ad.doublecheck.index')->with('error', "Table '$table' không tồn tại trong database.");
        }

        $data = $this->handler->browseTable(
            $table,
            (string)$request->input('search', ''),
            (int)$request->input('per_page', 50),
            $request->only(['search', 'per_page'])
        );

        return view('admincp.generic_table.browse', $data);
    }

    /**
     * Show a single record in read-only mode.
     *
     * @param string $table
     * @param mixed $id
     *
     * @return View|RedirectResponse
     */
    public function show(string $table, $id): View|RedirectResponse
    {
        if (!$this->handler->isWhitelisted($table)) {
            return redirect()->route('ad.doublecheck.index');
        }

        $data = $this->handler->getRecordFormData($table, $id);

        if (!$data) {
            return redirect()->route('ad.doublecheck.browse', $table)->with('error', 'Record không tồn tại.');
        }

        $data['mode'] = 'show';

        return view('admincp.generic_table.form', $data);
    }

    /**
     * Show empty create form for a writable table.
     *
     * @param string $table
     *
     * @return View|RedirectResponse
     */
    public function create(string $table): View|RedirectResponse
    {
        if (!$this->handler->isWhitelisted($table) || $this->handler->isReadonly($table)) {
            return redirect()->route('ad.doublecheck.index');
        }

        return view('admincp.generic_table.form', $this->handler->getCreateFormData($table));
    }

    /**
     * Insert a new record into a writable table.
     *
     * @param Request $request
     * @param string $table
     *
     * @return RedirectResponse
     */
    public function store(Request $request, string $table): RedirectResponse
    {
        if (!$this->handler->isWhitelisted($table) || $this->handler->isReadonly($table)) {
            return redirect()->route('ad.doublecheck.index');
        }

        try {
            $this->handler->insertRecord($table, $request->all());

            return redirect()->route('ad.doublecheck.browse', $table)->with('success', 'Thêm record thành công!');
        } catch (Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Lỗi: ' . $e->getMessage());
        }
    }

    /**
     * Show edit form for an existing record.
     *
     * @param string $table
     * @param mixed $id
     *
     * @return View|RedirectResponse
     */
    public function edit(string $table, $id): View|RedirectResponse
    {
        if (!$this->handler->isWhitelisted($table) || $this->handler->isReadonly($table)) {
            return redirect()->route('ad.doublecheck.index');
        }

        $data = $this->handler->getRecordFormData($table, $id);

        if (!$data) {
            return redirect()->route('ad.doublecheck.browse', $table)->with('error', 'Record không tồn tại.');
        }

        $data['mode'] = 'edit';
        $data['readonly'] = false;

        return view('admincp.generic_table.form', $data);
    }

    /**
     * Update an existing record in a writable table.
     *
     * @param Request $request
     * @param string $table
     * @param mixed $id
     *
     * @return RedirectResponse
     */
    public function update(Request $request, string $table, $id): RedirectResponse
    {
        if (!$this->handler->isWhitelisted($table) || $this->handler->isReadonly($table)) {
            return redirect()->route('ad.doublecheck.index');
        }

        try {
            $this->handler->updateRecord($table, $id, $request->all());

            return redirect()->route('ad.doublecheck.browse', $table)->with('success', 'Cập nhật thành công!');
        } catch (Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Lỗi: ' . $e->getMessage());
        }
    }

    /**
     * Delete a record from a writable table.
     *
     * @param string $table
     * @param mixed $id
     *
     * @return RedirectResponse
     */
    public function destroy(string $table, $id): RedirectResponse
    {
        if (!$this->handler->isWhitelisted($table) || $this->handler->isReadonly($table)) {
            return redirect()->route('ad.doublecheck.index');
        }

        try {
            $this->handler->deleteRecord($table, $id);

            return redirect()->route('ad.doublecheck.browse', $table)->with('success', 'Xóa record thành công!');
        } catch (Throwable $e) {
            return redirect()->back()->with('error', 'Lỗi: ' . $e->getMessage());
        }
    }
}
