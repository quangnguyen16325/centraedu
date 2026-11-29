@extends('admincp.ad_master')
@section('content')
<div role="main">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Cập nhật Thông tin - thông báo</h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                @if (count($errors) > 0)
                <div class="alert alert-danger">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    @foreach ($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        {{ session('error') }}
                    </div>
                @endif
                
                <div class="row">
                    <div class="col-md-9">
                        <form class="form-horizontal form-label-left" action="{{route('ad.cms.post.edit', $cms->CmsID)}}" method="POST" enctype="multipart/form-data">
                            {{ csrf_field() }}
                            <div class="form-group">
                                <label class="control-label col-md-2" for="Title">Tiêu đề</label>
                                <div class="col-md-10">
                                    <input required="required" type="text" class="form-control" name='Title' value="{{ $cms->Title_l0 }}" placeholder="Nhập tiêu đề thông báo...">
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="control-label col-md-4" for="Attachment">File đính kèm mới</label>
                                    <div class="col-md-8">
                                        <input class="form-control" type="file" name="Attachment[]" multiple="multiple">
                                        <small class="text-muted">Có thể chọn nhiều file</small>
                                    </div>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="control-label col-md-4">Quản lý đính kèm</label>
                                    <div class="col-md-8">
                                        @if($cms->Attachment)
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" name="RemoveAttachment"> Xóa tất cả file đính kèm cũ
                                                </label>
                                            </div>
                                            <div class="well well-sm" style="margin-top:10px; max-height:150px; overflow-y:auto;">
                                                <small><strong>Các file hiện có:</strong></small><br/>
                                                @foreach(explode('||', $cms->Attachment) as $file)
                                                    @if($file)
                                                        <?php
                                                            $parts = explode('-', $file);
                                                            $fname = isset($parts[1]) ? str_replace($parts[0]."-", "", $file) : $file;
                                                            $fname = basename($fname);
                                                        ?>
                                                        <i class="fa fa-paperclip"></i> 
                                                        @if(\Illuminate\Support\Str::startsWith($file, ['http://', 'https://']))
                                                            <a href="{{ $file }}" target="_blank">{{ $fname }}</a>
                                                        @else
                                                            <a href="{{ url('/uploads/'.$file) }}" target="_blank">{{ $fname }}</a>
                                                        @endif
                                                        <br/>
                                                    @endif
                                                @endforeach
                                            </div>
                                        @else
                                            <p class="text-muted">Không có file đính kèm</p>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label class="control-label col-md-4" for="CategoryID">Loại tin</label>
                                    <div class="col-md-8">
                                        <select required="required" name="CategoryID" class="form-control">
                                            <option value="">Chọn loại tin..</option>
                                            @foreach($cate as $val)
                                                <option value="{{$val->CategoryID}}" {{ $cms->CategoryID == $val->CategoryID ? 'selected' : '' }}>
                                                    {{$val->CategoryName}}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="control-label col-md-4" for="Status">Trạng thái</label>
                                    <div class="col-md-8">
                                        <select required="required" name="Status" class="form-control">
                                            <option value="0" {{ $cms->Status == 0 ? 'selected' : '' }}>Ẩn</option>
                                            <option value="1" {{ $cms->Status == 1 ? 'selected' : '' }}>Hoạt Động</option>
                                            <option value="2" {{ $cms->Status == 2 ? 'selected' : '' }}>Tin nổi bật</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-2" for="Content">Nội dung</label>
                                <div class="col-md-10">
                                    <textarea id="editor-cms" class="form-control" name="Content" rows="15">{{ $cms->Content_l0 }}</textarea>
                                </div>
                            </div>

                            <div class="ln_solid"></div>
                            <div class="form-group">
                                <div class="col-md-10 col-md-offset-2">
                                    <label>
                                        <input type="checkbox" id="confirm-check" onchange="document.getElementById('submit-btn').disabled = !this.checked;" />
                                        Xác nhận thay đổi
                                    </label>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-md-10 col-md-offset-2">
                                    <button id="submit-btn" type="submit" class="btn btn-success" disabled>Cập nhật</button>
                                    <a href="{{ route('ad.cms.get.list') }}" class="btn btn-default">Quay lại</a>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="col-md-3">
                        <div class="x_panel">
                            <div class="x_title">
                                <h2>Tải ảnh lên hệ thống</h2>
                                <div class="clearfix"></div>
                            </div>
                            <div class="x_content">
                                <p class="text-muted small">Chọn ảnh từ máy tính để lấy đường dẫn chèn vào nội dung (CKEditor)</p>
                                <div class="form-group">
                                    <input type="file" id="image-upload-input" class="form-control" accept="image/*">
                                </div>
                                <button type="button" id="upload-image-btn" class="btn btn-info btn-block">
                                    <i class="fa fa-upload"></i> Tải ảnh lên
                                </button>
                                <div id="upload-status" style="margin-top: 10px; display:none;">
                                    <div class="progress progress-striped active">
                                        <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="width: 100%">
                                            Đang tải...
                                        </div>
                                    </div>
                                </div>
                                <div id="upload-result" style="margin-top: 15px; display:none;">
                                    <label>URL ảnh:</label>
                                    <div class="input-group">
                                        <input type="text" id="image-url-box" class="form-control" readonly>
                                        <span class="input-group-btn">
                                            <button class="btn btn-default" type="button" onclick="copyImageUrl()">Copy</button>
                                        </span>
                                    </div>
                                    <div id="image-preview" style="margin-top:10px;">
                                        <img src="" style="max-width:100%; border:1px solid #ddd;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo env('CDN_URL');?>/public/vendor/unisharp/laravel-ckeditor/ckeditor.js"></script>
<script>
    // Fallback: load CKEditor from official CDN if local load failed
    if (typeof CKEDITOR === 'undefined') {
        document.write('<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"><\/script>');
    }
</script>
<script>
    // Wait until CKEditor is available before initializing
    (function initCKEditor() {
        if (typeof CKEDITOR !== 'undefined') {
            CKEDITOR.replace('editor-cms', {
                height: 400,
                filebrowserUploadMethod: 'form',
                filebrowserImageUploadUrl: '{{ route("ad.cms.post.upload_image") }}?_token={{ csrf_token() }}'
            });
        } else {
            setTimeout(initCKEditor, 100);
        }
    })();

    function copyImageUrl() {
        var copyText = document.getElementById("image-url-box");
        copyText.select();
        copyText.setSelectionRange(0, 99999);
        document.execCommand("copy");
        alert("Đã sao chép URL ảnh!");
    }

    $(document).ready(function() {
        $('#upload-image-btn').click(function() {
            var file_data = $('#image-upload-input').prop('files')[0];
            if (!file_data) {
                alert('Vui lòng chọn ảnh');
                return;
            }

            var form_data = new FormData();
            form_data.append('file', file_data);
            form_data.append('_token', '{{ csrf_token() }}');

            $('#upload-image-btn').attr('disabled', 'disabled');
            $('#upload-status').show();
            $('#upload-result').hide();

            $.ajax({
                url: '{{ route("ad.cms.post.upload_image") }}',
                dataType: 'json',
                cache: false,
                contentType: false,
                processData: false,
                data: form_data,
                type: 'post',
                success: function(response) {
                    $('#upload-image-btn').removeAttr('disabled');
                    $('#upload-status').hide();
                    $('#upload-result').show();
                    $('#image-url-box').val(response.url);
                    $('#image-preview img').attr('src', response.url);
                    alert('Upload thành công!');
                },
                error: function(xhr) {
                    $('#upload-image-btn').removeAttr('disabled');
                    $('#upload-status').hide();
                    alert('Lỗi: ' + (xhr.responseJSON ? xhr.responseJSON.message : 'Không xác định'));
                }
            });
        });
    });
</script>
@endsection
