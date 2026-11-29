@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<link rel="stylesheet" href="{{ asset('css/center-management-responsive.css') }}">
<style>
.ctr-card{background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:24px;margin-bottom:16px;box-shadow:0 1px 3px rgba(0,0,0,.04)}
.ctr-card h4{font-size:16px;font-weight:600;color:#1e293b;margin:0 0 16px;padding-bottom:10px;border-bottom:2px solid #f1f5f9;display:flex;align-items:center;gap:8px}
.ctr-card .form-group label{font-weight:500;color:#374151;font-size:13px;margin-bottom:6px}
.ctr-card .form-control, .form-control, select, input, textarea{border-radius:10px;border:1.5px solid #cbd5e1;padding:10px 14px;font-size:13px;transition:all .2s}
.ctr-card .form-control:focus, .form-control:focus, select:focus, input:focus, textarea:focus, .ctr-card select:focus, .ctr-card input:focus{border-color:#94a3b8!important;box-shadow:0 0 0 3px rgba(148, 163, 184, 0.25)!important;outline:none!important}
.ctr-nav-btn{border-radius:10px!important;padding:10px 20px!important;font-weight:500!important;font-size:13px!important;transition:all .2s!important}
.ctr-nav-btn:hover{transform:translateY(-1px);box-shadow:0 4px 12px rgba(var(--primary-rgb, 30, 58, 138),.15)}
.ctr-info-box{background:rgba(var(--primary-rgb, 30, 58, 138), 0.05);border:1.5px solid var(--primary-light, #3B82F6);border-radius:10px;padding:12px 16px;margin-bottom:16px;font-size:12px;color:var(--primary-dark, #172554)}
.ctr-btn-submit{background:var(--primary-color, #1E3A8A)!important;border-color:var(--primary-color, #1E3A8A)!important;color:#ffffff!important;font-weight:600!important;box-shadow:0 4px 12px rgba(30, 58, 138, 0.2)!important}
.ctr-btn-submit:hover, .ctr-btn-submit:focus{background:var(--primary-dark, #172554)!important;border-color:var(--primary-dark, #172554)!important;color:#ffffff!important}
</style>

<div class="col-md-8 col-md-offset-2 center-management-responsive">
    <x-center.page-header
        title="Tạo bài kiểm tra"
        description="Tạo quiz kiểm tra cho bài học cụ thể."
        icon="fa-plus-circle"
        action-url="/admincp/center/quiz"
        action-label="Quay lại"
        action-icon="fa-arrow-left"
    />

    @if($errors->any())
    <div class="alert alert-danger" style="border-radius:10px;border:none;background:#fef2f2;color:#991b1b">
        @foreach($errors->all() as $e)<div>⚠ {{ $e }}</div>@endforeach
    </div>
    @endif

    <div class="ctr-info-box">
        💡 <strong>Lưu ý:</strong> Sau khi tạo quiz, bạn có thể thêm câu hỏi và đáp án trực tiếp trong trang chi tiết quiz.
    </div>

    <form action="/admincp/center/quiz/them" method="POST">@csrf

        <div class="ctr-card">
            <h4><i class="fa fa-info-circle" style="color:var(--primary-color, #1E3A8A)"></i> Thông tin quiz</h4>
            
            <div class="form-group">
                <label>Tiêu đề Quiz <span style="color:#ef4444">*</span></label>
                <input type="text" name="title" class="form-control" required value="{{ old('title') }}" placeholder="VD: Quiz bài 3 — Cấu trúc dữ liệu">
            </div>

            <div style="background:rgba(var(--primary-rgb, 30, 58, 138), 0.04); border:1px solid rgba(var(--primary-rgb, 30, 58, 138), 0.12); border-radius:10px; padding:12px; font-size:12px; color:#64748b; margin-bottom:12px">
                <i class="fa fa-info-circle" style="color:var(--primary-color, #1E3A8A)"></i>
                <strong>Đối tượng áp dụng:</strong> Chọn Lớp học (Blended) nếu dùng cho một lớp cụ thể. Hoặc chọn Học phần VOD nếu dùng làm bài thi tự học. Có thể tùy chọn gắn Quiz ngay sau một Video Bài giảng.
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>➤ Áp dụng cho Lớp học (Tùy chọn)</label>
                        <select name="center_lhp_id" class="form-control">
                            <option value="">-- Không áp dụng lớp học --</option>
                            @foreach($classes as $c)
                            <option value="{{ $c->id }}" {{ old('center_lhp_id') == $c->id ? 'selected':'' }}>{{ $c->ma_lop ? $c->ma_lop.' — ':'' }}{{ $c->ten_lop }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>➤ Áp dụng cho Khóa VOD / Môn học</label>
                        <select name="hocphan_id" class="form-control">
                            <option value="">-- Không gắn Khóa VOD --</option>
                            @foreach($subjects ?? [] as $s)
                            <option value="{{ $s->id }}" {{ old('hocphan_id') == $s->id ? 'selected':'' }}>{{ $s->ten_monhoc }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>➤ Gắn sau Bài giảng (Tùy chọn)</label>
                        <select name="baigiang_id" class="form-control">
                            <option value="">-- Không đính kèm bài giảng --</option>
                            @foreach($baiGiangs ?? [] as $bg)
                            <option value="{{ $bg->id }}" {{ old('baigiang_id') == $bg->id ? 'selected':'' }}>{{ $bg->ten }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="ctr-card">
            <h4><i class="fa fa-sliders" style="color:var(--primary-color, #1E3A8A)"></i> Hình thức & Phương thức chấm</h4>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Loại Quiz (Học viên thi cái gì?) <span style="color:#ef4444">*</span></label>
                        <select name="quiz_type" id="quiz_type" class="form-control" required style="border-color:var(--primary-color, #1E3A8A)">
                            <option value="multiple_choice" {{ old('quiz_type') == 'multiple_choice' ? 'selected':'' }}>1. Chỉ Trắc Nghiệm (Hệ thống tự động chấm 100%)</option>
                            <option value="mixed" {{ old('quiz_type') == 'mixed' ? 'selected':'' }}>2. Hỗn hợp: Trắc nghiệm (Máy) + Tự luận (Người/AI)</option>
                            <option value="essay" {{ old('quiz_type') == 'essay' ? 'selected':'' }}>3. Chỉ Tự luận (Người hoặc AI chấm 100%)</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group" id="grade_method_box">
                        <label>Ai là người chấm phần thi Tự luận?</label>
                        <select name="grade_method" id="grade_method" class="form-control">
                            <option value="">🌟 [Khuyên dùng] Hệ thống tự động phân loại chấm điểm</option>
                            <option value="auto" {{ old('grade_method')=='auto'?'selected':'' }}>Chỉ chấm Trắc nghiệm (Máy chấm)</option>
                            <option value="gv" {{ old('grade_method')=='gv'?'selected':'' }}>🙋‍♂️ Giảng viên tự chấm thủ công</option>
                            <option value="ai" {{ old('grade_method')=='ai'?'selected':'' }}>🤖 AI Chấm (Chấm tự động bằng máy học)</option>
                            <option value="peer" {{ old('grade_method')=='peer'?'selected':'' }}>🤝 Đánh giá chéo giữa các học viên</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="form-group" id="ai_grade_box" style="margin-top: 15px; background: #fffcf0; border: 1.5px dashed #fcd34d; padding: 14px; border-radius: 10px; display: none;">
                <label class="checkbox-inline" style="font-weight:600; font-size:13px; color: #b45309; margin: 0;">
                    <input type="checkbox" name="enable_ai_grade" value="1" {{ old('enable_ai_grade') ? 'checked':'' }}>
                    Bật AI hỗ trợ (Dành cho VOD / Tự học)
                </label>
                <div style="font-size:11.5px; color:#92400e; margin-top:6px; padding-left: 20px; line-height: 1.4;">
                    Nếu bài thi này dành cho khóa tự học (không có giảng viên chấm bài), AI sẽ thay thế Giảng viên đọc và chấm phần tự luận. Tránh việc bài thi bị treo kết quả vĩnh viễn.
                </div>
            </div>
        </div>

        <div class="ctr-card">
            <h4><i class="fa fa-calculator" style="color:var(--primary-color, #1E3A8A)"></i> Cấu hình điểm số & Số câu</h4>
            <div class="row" style="margin-bottom: 16px;">
                <div class="col-md-4">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label style="font-weight:700">Tổng điểm bài thi</label>
                        <input type="number" step="0.5" name="total_score" id="total_score" class="form-control" value="{{ old('total_score', 10) }}" min="0" style="font-weight: 700; color: var(--primary-color, #1E3A8A); font-size: 16px;">
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div id="mc_config_box" class="col-md-6">
                    <div style="background:#f8fafc; padding:16px; border-radius:12px; border:1px solid #e2e8f0; height: 100%">
                        <label style="display:block; margin-bottom:10px; font-weight:700; color:var(--primary-color, #1E3A8A)">PHẦN TRẮC NGHIỆM</label>
                        <div class="row">
                            <div class="col-xs-6">
                                <label>Số câu TN</label>
                                <input type="number" name="mc_count" id="mc_count" class="form-control" value="{{ old('mc_count',10) }}" min="0">
                            </div>
                            <div class="col-xs-6">
                                <label>Tổng điểm TN</label>
                                <input type="number" step="0.5" name="multiple_choice_score" id="multiple_choice_score" class="form-control" value="{{ old('multiple_choice_score', 10) }}" min="0">
                            </div>
                        </div>
                        <div id="mc_point_per_q" style="font-size:12px; color:#64748b; margin-top:10px; font-weight: 500">Mỗi câu TN: 1.0đ</div>
                    </div>
                </div>
                <div id="essay_config_box" class="col-md-6">
                    <div style="background:rgba(var(--primary-rgb, 30, 58, 138), 0.03); padding:16px; border-radius:12px; border:1px solid var(--primary-light, #3B82F6); height: 100%">
                        <label style="display:block; margin-bottom:10px; font-weight:700; color:var(--primary-dark, #172554)">PHẦN TỰ LUẬN</label>
                        <div class="row">
                            <div class="col-xs-6">
                                <label>Số câu TL</label>
                                <input type="number" name="essay_count" id="essay_count" class="form-control" value="{{ old('essay_count',0) }}" min="0">
                            </div>
                            <div class="col-xs-6">
                                <label>Tổng điểm TL</label>
                                <input type="number" step="0.5" name="essay_score" id="essay_score" class="form-control" value="{{ old('essay_score', 0) }}" min="0">
                            </div>
                        </div>
                        <div id="essay_point_per_q" style="font-size:12px; color:var(--primary-color, #1E3A8A); margin-top:10px; font-weight: 500">Mỗi câu TL: 0đ</div>
                    </div>
                </div>
            </div>
            
            <div class="ctr-info-box" id="score_validation_msg" style="margin-top:16px; margin-bottom:0; display:none; background:#fff1f2; border-color:#fecdd3; color:#be123c">
                <i class="fa fa-exclamation-triangle"></i> <span>Tổng điểm trắc nghiệm + tự luận phải bằng tổng điểm toàn bài.</span>
            </div>
        </div>

        <div class="ctr-card">
            <h4><i class="fa fa-cog" style="color:var(--primary-color, #1E3A8A)"></i> Thiết lập khác</h4>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>⏱️ Thời gian làm bài (phút)</label>
                        <input type="number" name="duration_minutes" class="form-control" value="{{ old('duration_minutes', 15) }}" min="1">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>🔄 Số lượt thi tối đa</label>
                        <input type="number" name="max_attempts" class="form-control" value="{{ old('max_attempts', 3) }}" min="1">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>✅ Điểm đạt yêu cầu (%)</label>
                        <input type="number" name="pass_score" class="form-control" value="{{ old('pass_score', 50) }}" min="0" max="100">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Trạng thái</label>
                        <select name="status" class="form-control">
                            <option value="draft" {{ old('status') == 'draft' ? 'selected':'' }}>📝 Bản nháp — Chỉ quản trị viên thấy</option>
                            <option value="published" {{ old('status') == 'published' ? 'selected':'' }}>✅ Phát hành — Học viên làm được ngay</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Công bố điểm thi</label>
                        <select name="publish_grade" class="form-control">
                            <option value="0" {{ old('publish_grade') == '0' ? 'selected':'' }}>Chờ giáo viên phê duyệt công bố</option>
                            <option value="1" {{ old('publish_grade') == '1' ? 'selected':'' }}>Hiển thị công khai ngay sau khi chấm xong</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const typeSelect = document.getElementById('quiz_type');
            const totalInput = document.getElementById('total_score');
            const mcCountInput = document.getElementById('mc_count');
            const mcScoreInput = document.getElementById('multiple_choice_score');
            const mcBox        = document.getElementById('mc_config_box');
            const mcPointPerQ  = document.getElementById('mc_point_per_q');
            const essayCountInput = document.getElementById('essay_count');
            const essayScoreInput = document.getElementById('essay_score');
            const essayBox        = document.getElementById('essay_config_box');
            const essayPointPerQ  = document.getElementById('essay_point_per_q');
            const validationMsg = document.getElementById('score_validation_msg');
            const gradeMethodBox = document.getElementById('grade_method_box');
            const aiGradeBox = document.getElementById('ai_grade_box');

            function updateFields() {
                const type = typeSelect.value;
                const total = parseFloat(totalInput.value) || 0;

                if (type === 'multiple_choice') {
                    mcBox.style.display = 'block';
                    essayBox.style.display = 'none';
                    mcScoreInput.value = total;
                    essayScoreInput.value = 0;
                    essayCountInput.value = 0;

                    if (gradeMethodBox) gradeMethodBox.style.display = 'none';

                    if (aiGradeBox) aiGradeBox.style.display = 'none';

                } else if (type === 'essay') {
                    mcBox.style.display = 'none';
                    essayBox.style.display = 'block';
                    mcScoreInput.value = 0;
                    mcCountInput.value = 0;
                    essayScoreInput.value = total;

                    if (gradeMethodBox) gradeMethodBox.style.display = 'block';
                    
                    if (aiGradeBox) aiGradeBox.style.display = 'block';

                } else {
                    mcBox.style.display = 'block';
                    essayBox.style.display = 'block';

                    if (gradeMethodBox) gradeMethodBox.style.display = 'block';
                    
                    if (aiGradeBox) aiGradeBox.style.display = 'block';

                }

                validateScores();
            }

            function validateScores() {
                const total = parseFloat(totalInput.value) || 0;
                const mcScore = parseFloat(mcScoreInput.value) || 0;
                const mcCount = parseInt(mcCountInput.value) || 0;
                const esScore = parseFloat(essayScoreInput.value) || 0;
                const esCount = parseInt(essayCountInput.value) || 0;

                if (mcCount > 0) mcPointPerQ.innerText = `Mỗi câu TN: ${(mcScore/mcCount).toFixed(2)}đ`;
                else mcPointPerQ.innerText = 'Chưa thiết lập số câu';
                
                if (esCount > 0) essayPointPerQ.innerText = `Mỗi câu TL: ${(esScore/esCount).toFixed(2)}đ`;
                else essayPointPerQ.innerText = 'Chưa thiết lập số câu';

                if (Math.abs((mcScore + esScore) - total) > 0.01) {
                    validationMsg.style.display = 'block';
                    validationMsg.querySelector('span').innerText = `Lưu ý: Tổng điểm (${mcScore} + ${esScore} = ${mcScore+esScore}) đang lệch so với Tổng bài (${total}).`;
                } else {
                    validationMsg.style.display = 'none';
                }
            }

            typeSelect.addEventListener('change', updateFields);
            totalInput.addEventListener('input', updateFields);
            [mcCountInput, mcScoreInput, essayCountInput, essayScoreInput].forEach(el => {
                el.addEventListener('input', validateScores);
            });

            updateFields();
        });
        </script>

        <div style="display:flex;justify-content:space-between;padding:4px 0 20px">
            <a href="/admincp/center/quiz" class="btn btn-default ctr-nav-btn">Huỷ</a>
            <button type="submit" class="btn ctr-btn-submit ctr-nav-btn">
                <i class="fa fa-save"></i> Tạo Quiz
            </button>
        </div>
    </form>
</div>
@stop
