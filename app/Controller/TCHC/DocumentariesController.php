<?php

namespace App\Controller\TCHC;

use App\Controller\Base\AbstractTCHCController;
use App\Entity\CongVanDen;
use App\Entity\DocsPermission;
use App\Entity\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Auth;
use Illuminate\Support\Str;
use PHPMailer\PHPMailer\PHPMailer;
use App\DTO\TCHC\CongvanDTO;

class DocumentariesController extends AbstractTCHCController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    protected $handler;

    public function __construct(\App\Handler\TCHC\DocumentariesHandler $handler)
    {
        parent::__construct();
        $this->middleware('csrf')->except(['index', 'show', 'create', 'edit']);
        $this->handler = $handler;
    }

    public function index()
    {
        if (null == session()->get('email')) {
            return redirect()->to('/congvan/');
        }
        $email = session()->get('email');

        $ttGv = $this->handler->getGiangVienByEmail($email);

        if (true) {
            return view('tchc.documentaries.index')
                ->with('cameDocumentaries', $this->handler->getPaginatedCongVanDen())
                ->with('tasks', $this->handler->getTasksForUser($ttGv->id))
                ->with('title', 'Công văn đến');
        }

        return redirect()->to('/congvan/');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $types_base = $this->handler->getAllLoaiCongVan();
        $types = [];

        foreach ($types_base as $t) {
            $types[$t->id] = $t->name;
        }
        $from_base = $this->handler->getAllNoiBanHanh();
        $from = [];

        foreach ($from_base as $t) {
            $from[$t->id] = $t->name;
        }

        return view('tchc.documentaries.create')->with('types', $types)->with('from', $from);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $dto = CongvanDTO::fromRequest($request);
        $doc = $this->handler->createCongVanDen($dto);

        if ($dto->docs && count($dto->docs) > 0) {
            foreach ($dto->docs as $docItem) {
                $ext = $docItem->getClientOriginalExtension();
                $nameToStore = Str::slug($dto->index . '_' . $dto->receive_date . '___' . rand(0, 10000)) . '.' . $ext;
                $docItem->storeAs('docs', $nameToStore);
                $this->handler->createDocumentFile($doc->id, $nameToStore);
            }
        }

        return $this->index();
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        //
        // if (auth()->user()->level > 10 && DocsPermission::where('id_user', auth()->user()->id)->where('id_cong_van_den', $id)->count() == 0){
        //   return redirect('/congvan');
        // }

        $received = $this->handler->getDocPermissions($id);

        $managers = $this->handler->getAllLecturers();
        $filtedManagers = [];

        $link = $this->handler->getFilenameById($id);

        foreach ($managers as $key => $m) {
            $ok = false;

            foreach ($received as $r) {
                $ok = $ok || $m->id == $r->id_user;
            }

            if (!$ok) {
                $filtedManagers[] = $m;
            }
        }

        $email = session()->get('email');
        $ttGv = $this->handler->getGiangVienByEmail($email);

        $donvi = $this->handler->getDepartmentsByEmail($email);

        $departments = $donvi;

        /* @phpstan-ignore-next-line */
        \JavaScript::put([
            'receivers' => $filtedManagers,
            'ems' => [],
            'objectId' => $id,
        ]);

        return view('tchc.documentaries.show')->with('detail', $this->handler->getCongVanDenDetail($id))
            ->with('receivedPeople', $received)->with('departments', $departments)->with('link', $link)->with('email', $email)->with('ttGv', $ttGv)->with('id', $id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function edit($id)
    {
        $types_base = $this->handler->getAllLoaiCongVan();
        $types = [];

        foreach ($types_base as $t) {
            $types[$t->id] = $t->name;
        }

        $from_base = $this->handler->getAllNoiBanHanh();
        $from = [];

        foreach ($from_base as $t) {
            $from[$t->id] = $t->name;
        }

        $detail = $this->handler->getCongVanDenById($id);

        /* @phpstan-ignore-next-line */
        \JavaScript::put([
            'departments' => $this->handler->getAllDonVi(),
            'people' => $this->handler->getAllUsers(),
            'selectedDepartment' => $detail->id_don_vi,
            'selectedPerson' => $detail->signed_by,
        ]);

        return view('documentaries.edit')->with('types', $types)->with('detail', $detail)->with('from', $from);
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
        $dto = CongvanDTO::fromRequest($request);
        $doc = $this->handler->updateCongVanDen($id, $dto);

        if ($dto->docs && count($dto->docs) > 0) {
            foreach ($dto->docs as $docItem) {
                $ext = $docItem->getClientOriginalExtension();
                $nameToStore = Str::slug($dto->index . '_' . $dto->receive_date . '___' . rand(0, 10000)) . '.' . $ext;
                $docItem->storeAs('docs', $nameToStore);
                $this->handler->createDocumentFile($doc->id, $nameToStore);
            }
        }

        return redirect('/congvan');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        $this->handler->destroyCongVanDen($id);

        return redirect('/congvan/congvanden/');
    }

    public function download($id)
    {
        return response()->download(base_path('uploads\\docs\\') . $this->handler->getFilenameById($id));
    }

    public function quickview($id)
    {
        $link = $this->handler->getFilenameById($id);
        echo '<iframe class="iframe' . $id . '" style="width: 100%; height:1080px" src=\'' . url('/uploads/docs/' . $link) . '\'  frameborder=0></iframe>';
    }

    public function forward(Request $request, $id)
    {
        $receivers = $request->receivers;

        //CÂP NHẬT QUYỀN XEM
        foreach ($receivers as $r) {
            $tt_tam = $this->handler->getGiangVienByEmail($r);
            $checkcochua = $this->handler->checkDocPermission($id, $tt_tam->id);

            if (0 == count($checkcochua)) {
                $this->handler->grantDocPermission($id, $tt_tam->id);
            }
        }

        $docDetail = $this->handler->getCongVanDenDetail($id);

        $email = session()->get('email');
        $ttGv = $this->handler->getGiangVienByEmail($email);
        $emailgv = session()->get('email');
        $ten = $ttGv->hodem . ' ' . $ttGv->ten;

        $subject = '[Hệ thống tác nghiệp VKU] Công văn - ' . $docDetail->index . ' - ' . $docDetail->abstract;

        $text = '';

        //GUI EMAIL CHO TAT CA SINH VIEN

        $text .= '<b>Hệ thống tác nghiệp kính chuyển công văn mới:</b><br><b>Số hiệu:</b>' . $docDetail->index . '<br><b>Nội dung:</b> ' . $docDetail->abstract . '<br>';
        $text .= '<b>Ngày ban hành:</b> ' . $docDetail->release_date . '<br><b>Link xem công văn và xử lý công việc:</b> <a href=' . url('/congvan/congvanden/' . $docDetail->id) . '>link xem</a>';
        $text .= '<br><b>Người gửi:</b> ' . $ttGv->hodem . ' ' . $ttGv->ten . '<br><br>';
        $text .= 'Trân trọng.<br>';
        $text .= 'Để truy cập hệ thống, vui lòng thực hiện theo hướng dẫn:<br>';
        $text .= '<ul><li>Đăng nhập bằng tài khoản: @vku.udn.vn</li>';
        $text .= '<li>Sau khi xem Công văn, Lãnh đạo đơn vị có thể <b>1. chuyển Công văn</b> hoặc <b>2. Giao công việc</b> cho CBVC đơn vị mình và quản lý quá trình xử lý công việc</li>';
        $text .= '</ul><br><i> Đây là email tự động, vui lòng không phản hồi lại email này.</i>';

        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->SMTPDebug = 0;
        $mail->SMTPAuth = true;
        $mail->SMTPSecure = env('MAIL_ENCRYPTION', 'ssl');
        $mail->Host = env('MAIL_HOST', 'smtp.gmail.com');
        $mail->Port = env('MAIL_PORT', 465);
        $mail->IsHTML(true);
        $mail->Username = env('MAIL_USERNAME', 'no-reply@sict.udn.vn');
        $mail->Password = env('MAIL_PASSWORD', 'noreply1234');
        $mail->CharSet = 'UTF-8';
        $mail->SetFrom(env('MAIL_FROM_ADDRESS', $emailgv), $ten);
        $mail->Subject = $subject;
        $mail->Body = $text;
        $mail->AddAddress($emailgv, $ten);

        $mail->AddBCC('natuan@vku.udn.vn');

        foreach ($receivers as $e) {
            $mail->AddAddress($e);
        }

        if ($mail->Send()) {
            session()->flash('flash_message', 'Đã ghi nhận việc chuyển tiếp văn bản  ' . $docDetail->abstract);
        } else {
            session()->flash('flash_message', 'Đã ghi nhận việc chuyển tiếp văn bản  ' . $docDetail->abstract);
        }

        return redirect('/congvan/');
    }

    /**
     * Gửi công văn đến danh sách người nhận và tạo quyền xem.
     * POST /congvan/api/docs/{id}/send
     */
    public function send(Request $request, $id)
    {
        $validatedData = $request->validate([
            'receivers' => 'required',
        ]);

        $tomail = [];

        foreach ($validatedData['receivers'] as $r) {
            if (!DocsPermission::where('id_user', $r)->where('id_cong_van_den', $id)->count()) {
                $permission = new DocsPermission();
                $permission->id_cong_van_den = $id;
                $permission->id_user = $r;
                $permission->save();
            }

            $tomail[] = User::find($r)->email;
        }

        $doc = CongVanDen::where('id', $id)->with('from')->with('filenames')->first();

        Mail::send(
            ['html' => 'forms.mail'],
            ['name' => 'Stark', 'docDetail' => $doc],
            function ($message) use ($tomail, $doc) {
                $message->to($tomail, 'To Ec')
                    ->subject('Công văn - ' . $doc->index . ' - ' . $doc->abstract);
                $message->from('congvan@vku.udn.vn', 'Văn thư CIT');
            }
        );

        return redirect('/congvan');
    }
}
