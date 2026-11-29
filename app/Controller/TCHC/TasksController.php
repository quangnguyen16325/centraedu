<?php

namespace App\Controller\TCHC;

use App\Controller\Base\AbstractTCHCController;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\DTO\TCHC\TaskDTO;

class TasksController extends AbstractTCHCController
{
    protected $handler;

    public function __construct(\App\Handler\TCHC\TasksHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $dto = TaskDTO::fromRequest($request);
        $this->handler->createSmallTask($dto);
        session()->flash('flash_message', '<span style=color:#008000>Đã thêm giao công việc</span>');

        return redirect('/congvan/congvanden/' . $dto->id_cong_van_den);
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     */
    public function show($id)
    {
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Contracts\View\View
     */
    public function edit($id)
    {
        return view('tchc.tasks.edit')->with('id', $id);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $this->handler->updateTaskStatus($id, 1);

        $report = $this->handler->createReport($id, $request->summary);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $strAttachment = '';

                $fileType = $file->getClientOriginalExtension();

                if (
                    'doc' == $fileType || 'docx' == $fileType || 'xls' == $fileType || 'xlsx' == $fileType
                    || 'pptx' == $fileType || 'ppt' == $fileType || 'pdf' == $fileType || 'zip' == $fileType || 'jpg' == $fileType
                ) {
                    $year = date('Y');
                    $month = date('m');
                    $filename = time() . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME), '-') . '.' . $fileType;

                    $path = $file->storeAs('uploads/docs/' . $year . '/' . $month, $filename, 'r2');
                    /** @var \Illuminate\Filesystem\FilesystemAdapter $r2Disk */
                    $r2Disk = \Illuminate\Support\Facades\Storage::disk('r2');
                    $url = $r2Disk->url($path);

                    $strAttachment .= $url;
                } else {
                    session()->flash('flash_message', 'Phải là file báo cáo công việc (doc, docx, xls, xlsx, ppt, pptx, pdf, zip, jpg)!');

                    return back()->with('error', 'Phải là file báo cáo công việc(doc, docx, xls, xlsx, ppt, pptx, pdf, zip, jpg)');
                }

                $this->handler->createReportFile($report->id, $strAttachment);
            }
        }

        $task = $this->handler->getTaskById($id);

        return redirect('/congvan/congvanden/' . ($task ? $task->id_cong_van_den : ''));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     */
    public function destroy($id)
    {
    }
}
