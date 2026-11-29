@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
@section('content')
<link href="/public/css/chuongtrinhdaotao.css" rel="stylesheet">

<style>
    .pdf-management-page {
        padding: 20px 0;
    }
    .pdf-management-page .page-header-card {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        border-radius: 12px;
        padding: 24px 30px;
        color: #fff;
        margin-bottom: 24px;
        box-shadow: 0 4px 15px rgba(30,60,114,0.3);
    }
    .pdf-management-page .page-header-card h4 {
        margin: 0;
        font-size: 1.3rem;
        font-weight: 700;
        letter-spacing: 0.3px;
    }
    .pdf-management-page .page-header-card .subtitle {
        opacity: 0.85;
        font-size: 0.9rem;
        margin-top: 4px;
    }
    .pdf-management-page .content-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        border: 1px solid #e8ecf1;
        overflow: hidden;
    }
    .pdf-management-page .content-card .card-header-custom {
        background: #f8f9fc;
        border-bottom: 1px solid #e8ecf1;
        padding: 18px 24px;
    }
    .pdf-management-page .content-card .card-header-custom h5 {
        margin: 0;
        font-weight: 700;
        color: #2c3e50;
        font-size: 1rem;
    }
    .pdf-management-page .content-card .card-body-custom {
        padding: 24px;
    }
    .pdf-management-page .form-label-custom {
        font-weight: 600;
        color: #495057;
        font-size: 0.9rem;
        margin-bottom: 8px;
    }
    .pdf-management-page .input-group-modern {
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 1px 4px rgba(0,0,0,0.06);
    }
    .pdf-management-page .input-group-modern .input-group-text {
        background: #e9ecef;
        border: 1px solid #ced4da;
        color: #6c757d;
        font-size: 0.85rem;
    }
    .pdf-management-page .input-group-modern .form-control {
        border: 1px solid #ced4da;
        font-size: 0.9rem;
        padding: 10px 14px;
    }
    .pdf-management-page .input-group-modern .form-control:focus {
        border-color: #2a5298;
        box-shadow: 0 0 0 0.15rem rgba(42,82,152,0.2);
    }
    .pdf-management-page .btn-save {
        background: linear-gradient(135deg, #28a745, #20c997);
        border: none;
        color: #fff;
        padding: 10px 28px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.2s;
        box-shadow: 0 2px 8px rgba(40,167,69,0.3);
    }
    .pdf-management-page .btn-save:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(40,167,69,0.4);
        background: linear-gradient(135deg, #20c997, #28a745);
    }
    .pdf-management-page .pdf-preview-wrapper {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        border: 1px solid #e8ecf1;
        overflow: hidden;
    }
    .pdf-management-page .pdf-preview-header {
        background: #f8f9fc;
        border-bottom: 1px solid #e8ecf1;
        padding: 14px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .pdf-management-page .pdf-preview-header h5 {
        margin: 0;
        font-weight: 700;
        color: #2c3e50;
        font-size: 1rem;
    }
    .pdf-management-page .pdf-viewer-container {
        position: relative;
        background: #f0f2f5;
        min-height: 600px;
    }
    .pdf-management-page .pdf-viewer-container iframe {
        width: 100%;
        height: 700px;
        border: none;
    }
    .pdf-management-page .pdf-empty-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 500px;
        color: #adb5bd;
        text-align: center;
        padding: 40px;
    }
    .pdf-management-page .pdf-empty-state i {
        font-size: 4rem;
        margin-bottom: 16px;
        opacity: 0.5;
    }
    .pdf-management-page .pdf-empty-state p {
        font-size: 1rem;
        margin: 0;
        color: #868e96;
    }
    .pdf-management-page .pdf-empty-state .hint {
        font-size: 0.85rem;
        color: #adb5bd;
        margin-top: 6px;
    }
    .pdf-management-page .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.78rem;
        font-weight: 600;
    }
    .pdf-management-page .status-badge.active {
        background: #d4edda;
        color: #155724;
    }
    .pdf-management-page .status-badge.inactive {
        background: #fff3cd;
        color: #856404;
    }
    .pdf-management-page .btn-open-link {
        background: transparent;
        border: 1px solid #dee2e6;
        color: #6c757d;
        padding: 6px 14px;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 500;
        transition: all 0.2s;
    }
    .pdf-management-page .btn-open-link:hover {
        background: #2a5298;
        border-color: #2a5298;
        color: #fff;
    }
    .pdf-management-page .upload-zone {
        border: 2px dashed #ced4da;
        border-radius: 10px;
        padding: 24px;
        text-align: center;
        background: #fafbfc;
        transition: all 0.2s;
        cursor: pointer;
    }
    .pdf-management-page .upload-zone:hover,
    .pdf-management-page .upload-zone.drag-over {
        border-color: #2a5298;
        background: #f0f4ff;
    }
    .pdf-management-page .upload-zone-file {
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>

<div class="pdf-management-page">
    <div class="container-fluid">
        {{-- Page Header --}}
        <div class="page-header-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4><i class="fa fa-file-pdf mr-2"></i>Quản lý PDF Chương trình đào tạo</h4>
                    <div class="subtitle">{{$khungchuongtrinh->tenkhungchuongtrinh}}</div>
                </div>
                <button class="btn btn-sm btn-outline-light font-weight-bold" id="doi-khung-chuong-trinh">
                    <i class="fa fa-exchange-alt mr-1"></i> Đổi khung
                </button>
            </div>
        </div>

        {{-- Switch Khung Modal --}}
        <div id="modal-doi-khung-chuong-trinh" class="modal">
            <div class="modal-content" style="max-width: 700px; border-radius: 12px;">
                <span class="close-modal">&times;</span>
                <div style="padding: 24px;">
                    <h5 class="font-weight-bold text-dark mb-3"><i class="fa fa-exchange-alt text-primary mr-2"></i>Đổi khung chương trình</h5>
                    <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-bordered table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th style="width:5%;" class="text-center">#</th>
                                    <th>Khung chương trình</th>
                                    <th style="width:10%;" class="text-center">Chọn</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $stt = 1; ?>
                                @foreach ($all_khungchuongtrinh as $value)
                                @if (isset($value->hasChild) && $value->hasChild == 0 || !isset($value->hasChild))
                                <tr>
                                    <td class="text-center">{{$stt++}}</td>
                                    <td>
                                        <a href="<?php echo url('admincp/quan-ly/quan-ly-pdf/' . $value->id); ?>" class="text-decoration-none">{{$value->tenkhungchuongtrinh}}</a>
                                    </td>
                                    <td class="text-center">
                                        @if ($value->id == $idKhung)
                                        <i class="fa fa-check-circle text-success"></i>
                                        @endif
                                    </td>
                                </tr>
                                @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <?php
            $pdf = DB::select("SELECT pdf FROM table_khungchuongtrinh WHERE id = ?", [$idKhung]);
            $pdfUrl = ($pdf && isset($pdf[0]) && $pdf[0]->pdf != "") ? $pdf[0]->pdf : "";
        ?>

        <div class="row">
            {{-- Left: Form --}}
            <div class="col-lg-4 mb-4">
                <div class="content-card">
                    <div class="card-header-custom">
                        <h5><i class="fa fa-cloud-upload-alt text-primary mr-2"></i>Tải lên / Cập nhật PDF</h5>
                    </div>
                    <div class="card-body-custom">
                        <form action="<?php echo url('admincp/quan-ly/quan-ly-pdf/' . $idKhung); ?>" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="_token" value="{!! csrf_token() !!}">

                            {{-- Upload Zone --}}
                            <div class="mb-3">
                                <label class="form-label-custom">Tải lên file PDF:</label>
                                <div class="upload-zone" id="upload-zone">
                                    <input type="file" name="pdf_file" id="pdf-file-input" accept=".pdf" style="display:none;">
                                    <div class="upload-zone-content" id="upload-zone-content">
                                        <i class="fa fa-cloud-upload-alt" style="font-size: 2rem; color: #adb5bd;"></i>
                                        <p style="margin: 8px 0 0; color: #6c757d; font-size: 0.88rem;">Kéo thả file PDF vào đây hoặc</p>
                                        <button type="button" class="btn btn-sm btn-outline-primary mt-2" onclick="document.getElementById('pdf-file-input').click();">
                                            <i class="fa fa-folder-open mr-1"></i> Chọn file
                                        </button>
                                    </div>
                                    <div class="upload-zone-file" id="upload-zone-file" style="display:none;">
                                        <i class="fa fa-file-pdf" style="font-size: 1.5rem; color: #e74c3c;"></i>
                                        <span id="upload-file-name" style="font-size: 0.85rem; color: #2c3e50; font-weight: 600; margin-left: 8px;"></span>
                                        <button type="button" class="btn btn-sm btn-outline-danger ml-2" id="remove-upload" title="Xóa file">
                                            <i class="fa fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center my-3">
                                <span style="font-size: 0.78rem; color: #adb5bd; text-transform: uppercase; letter-spacing: 1px;">— hoặc nhập link —</span>
                            </div>

                            {{-- URL Input --}}
                            <div class="mb-3">
                                <label class="form-label-custom">Link PDF trực tiếp:</label>
                                <div class="input-group input-group-modern">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fa fa-link"></i></span>
                                    </div>
                                    <input class="form-control" type="text" name="pdf" id="pdf" value="<?php echo $pdfUrl; ?>" placeholder="https://example.com/document.pdf" />
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label-custom">Trạng thái:</label>
                                <div>
                                    @if($pdfUrl != "")
                                        <span class="status-badge active"><i class="fa fa-check-circle mr-1"></i>Đã có PDF</span>
                                    @else
                                        <span class="status-badge inactive"><i class="fa fa-exclamation-circle mr-1"></i>Chưa có PDF</span>
                                    @endif
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <button type="submit" class="btn btn-save"><i class="fa fa-save mr-1"></i> Cập nhật</button>
                                @if($pdfUrl != "")
                                    <a href="<?php echo $pdfUrl; ?>" target="_blank" class="btn btn-open-link"><i class="fa fa-external-link-alt mr-1"></i> Mở link</a>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Right: PDF Preview --}}
            <div class="col-lg-8 mb-4">
                <div class="pdf-preview-wrapper">
                    <div class="pdf-preview-header">
                        <h5><i class="fa fa-eye text-primary mr-2"></i>Xem trước PDF</h5>
                        @if($pdfUrl != "")
                            <a href="<?php echo $pdfUrl; ?>" target="_blank" class="btn btn-open-link"><i class="fa fa-external-link-alt mr-1"></i> Mở tab mới</a>
                        @endif
                    </div>
                    <div class="pdf-viewer-container">
                        @if($pdfUrl != "")
                            <iframe src="https://docs.google.com/viewer?embedded=true&url=<?php echo urlencode($pdfUrl); ?>"></iframe>
                        @else
                            <div class="pdf-empty-state">
                                <i class="fa fa-file-pdf"></i>
                                <p>Chưa có file PDF nào được liên kết</p>
                                <span class="hint">Nhập link PDF ở bên trái và nhấn "Cập nhật" để xem trước tại đây</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Modal
        $('#doi-khung-chuong-trinh').click(function() {
            document.getElementById("modal-doi-khung-chuong-trinh").style.display = "block";
        });
        $('.close-modal').click(function() {
            document.getElementById("modal-doi-khung-chuong-trinh").style.display = "none";
        });
        window.onclick = function(event) {
            let modal = document.getElementById("modal-doi-khung-chuong-trinh");
            if (event.target == modal) { modal.style.display = "none"; }
        }

        // File upload interactions
        var zone = document.getElementById('upload-zone');
        var fileInput = document.getElementById('pdf-file-input');
        var zoneContent = document.getElementById('upload-zone-content');
        var zoneFile = document.getElementById('upload-zone-file');
        var fileName = document.getElementById('upload-file-name');

        // Click zone to open file picker
        zone.addEventListener('click', function(e) {
            if (e.target.closest('#remove-upload') || e.target.closest('button[onclick]')) return;
            fileInput.click();
        });

        // Drag events
        ['dragenter', 'dragover'].forEach(function(ev) {
            zone.addEventListener(ev, function(e) { e.preventDefault(); zone.classList.add('drag-over'); });
        });
        ['dragleave', 'drop'].forEach(function(ev) {
            zone.addEventListener(ev, function(e) { e.preventDefault(); zone.classList.remove('drag-over'); });
        });
        zone.addEventListener('drop', function(e) {
            var files = e.dataTransfer.files;
            if (files.length && files[0].type === 'application/pdf') {
                fileInput.files = files;
                showFile(files[0].name);
            } else {
                alert('Vui lòng chọn file PDF.');
            }
        });

        // File selected
        fileInput.addEventListener('change', function() {
            if (fileInput.files.length) {
                showFile(fileInput.files[0].name);
            }
        });

        function showFile(name) {
            zoneContent.style.display = 'none';
            zoneFile.style.display = 'flex';
            fileName.textContent = name;
        }

        // Remove file
        document.getElementById('remove-upload').addEventListener('click', function() {
            fileInput.value = '';
            zoneContent.style.display = 'block';
            zoneFile.style.display = 'none';
        });
    });
</script>

@endsection
