<div class="ctr-form-card"
     data-class-setup-step-panel="{{ $setupStepKeys[3] }}"
     id="student-assignment"
     data-import-preview-url="{{ route('ad.center.lhp.students.import_preview') }}"
     data-student-browser-url="{{ route('ad.center.sv.class_setup_browser') }}"
     data-student-quick-create-url="{{ route('ad.center.sv.quick_create') }}">
    <input type="hidden" name="student_assignment_submitted" value="1">
    @if(isset($lhp))
        <input type="hidden"
               name="student_roster_version"
               value="{{ old('student_roster_version', $studentRosterVersion) }}">
    @endif

    @php
        $defaultSelectedTab = isset($lhp) && count($selectedStudents) > 0;
    @endphp

    <h4>
        <span class="ctr-form-card-icon"><i class="fa fa-users" aria-hidden="true"></i></span> {{ $sectionTitle ?? 'Học viên' }}
        <span class="class-inline-form-actions">
            <x-center.form-button type="button"
                                  id="btn-quick-add-sv"
                                  variant="primary"
                                  data-toggle="modal"
                                  data-bs-toggle="modal"
                                  data-target="#quickAddSvModal"
                                  data-bs-target="#quickAddSvModal">
                <i class="fa fa-user-plus" aria-hidden="true"></i> Thêm học viên mới
            </x-center.form-button>
            <x-center.form-button type="button"
                                  id="btn-import-sv"
                                  variant="secondary"
                                  data-toggle="modal"
                                  data-bs-toggle="modal"
                                  data-target="#importSvModal"
                                  data-bs-target="#importSvModal">
                <i class="fa fa-upload" aria-hidden="true"></i> Import Excel/CSV
            </x-center.form-button>
        </span>
    </h4>

    <div id="student-assignment-error"
         class="alert alert-danger invalid-feedback"
         data-class-setup-inline-error-field="masv_select"
         style="display:{{ $errors->has('masv_select') || $errors->has('masv_select.*') ? 'block' : 'none' }};margin-bottom:10px;border-radius:8px">
        @if($errors->has('masv_select') || $errors->has('masv_select.*'))
            <i class="fa fa-exclamation-triangle"></i>
            {{ $errors->first('masv_select') ?: $errors->first('masv_select.*') }}
        @endif
    </div>

    <div class="student-browser">
        <div class="student-browser-tabs" role="tablist" aria-label="Danh sách học viên">
            <button type="button" class="student-browser-tab {{ $defaultSelectedTab ? '' : 'is-active' }}" data-student-tab="all" role="tab" aria-selected="{{ $defaultSelectedTab ? 'false' : 'true' }}">
                Danh sách học viên
            </button>
            <button type="button" class="student-browser-tab" data-student-tab="unassigned" role="tab" aria-selected="false">
                Học viên chưa xếp
            </button>
            <button type="button" class="student-browser-tab {{ $defaultSelectedTab ? 'is-active' : '' }}" data-student-tab="selected" role="tab" aria-selected="{{ $defaultSelectedTab ? 'true' : 'false' }}">
                Đã chọn <span class="student-browser-count" id="selected-student-count">{{ count($selectedStudents) }}</span>
            </button>
        </div>

        <div class="student-browser-panel" data-student-browser-panel {{ $defaultSelectedTab ? 'hidden' : '' }}>
            <div class="student-browser-toolbar">
                <label class="student-browser-search" for="student-browser-search">
                    <i class="fa fa-search" aria-hidden="true"></i>
                    <input type="search"
                           id="student-browser-search"
                           class="form-control"
                           placeholder="Tìm theo mã, tên, email hoặc số điện thoại"
                           autocomplete="off">
                </label>
                <div class="student-browser-periods" role="group" aria-label="Lọc theo ngày đăng ký">
                    <button type="button" class="student-browser-period is-active" data-student-period="all">Tất cả</button>
                    <button type="button" class="student-browser-period" data-student-period="today">Hôm nay</button>
                    <button type="button" class="student-browser-period" data-student-period="7">7 ngày vừa qua</button>
                    <button type="button" class="student-browser-period" data-student-period="30">30 ngày gần đây</button>
                </div>
            </div>
            <div class="student-browser-summary">
                Đã chọn <strong data-selected-student-count>0</strong>/<strong id="selected-student-maximum">{{ $defaultStudentMaximum }}</strong> học viên
            </div>
            <div class="student-browser-table" role="table" aria-label="Học viên có thể chọn">
                <div class="student-browser-table-head" role="row">
                    <span role="columnheader">Học viên</span>
                    <span role="columnheader">Liên hệ</span>
                    <span role="columnheader">Ngày đăng ký</span>
                    <span role="columnheader">Thao tác</span>
                </div>
                <div id="student-browser-results"></div>
            </div>
            <div id="student-browser-message" class="student-browser-message">Đang tải danh sách học viên...</div>
            <button type="button" id="student-browser-load-more" class="student-browser-load-more" hidden>Tải thêm</button>
        </div>

        <div id="selected-sv-container" class="student-browser-selected" data-selected-student-panel {{ $defaultSelectedTab ? '' : 'hidden' }}>
            <div class="student-browser-selected-heading">
                <span>Danh sách học viên đã chọn</span>
                <span><strong data-selected-student-count>{{ count($selectedStudents) }}</strong>/<strong data-selected-student-maximum>{{ $defaultStudentMaximum }}</strong> học viên</span>
            </div>
            <div id="selected-sv-list" class="class-teacher-list">
            @foreach($selectedStudents as $student)
                @if(!is_array(old('masv_select')) || in_array($student->masv, old('masv_select'), true))
                    <div id="sv_row_{{ $student->masv }}"
                         class="selected-student-row"
                         data-student-id="{{ $student->masv }}">
                        <input type="hidden" name="masv_select[]" value="{{ $student->masv }}">
                        <span class="gv-row-avatar"><i class="fa fa-user" aria-hidden="true"></i></span>
                        <div class="gv-row-body">
                            <span class="gv-row-name">{{ $student->masv }} - {{ trim(($student->hodem ?? '') . ' ' . ($student->ten ?? '')) }}</span>
                            <span class="gv-row-badge gv-row-badge-primary">Đã chọn</span>
                            @if(!empty($student->email))
                                <span class="selected-student-email">{{ $student->email }}</span>
                            @endif
                        </div>
                        <button type="button"
                                class="gv-row-remove remove-student"
                                data-student-id="{{ $student->masv }}"
                                aria-label="Bỏ học viên này">
                            <i class="fa fa-times" aria-hidden="true"></i>
                        </button>
                    </div>
                @endif
            @endforeach

            @if(!is_array(old('masv_select')) && !empty($assignmentRequest) && !$selectedStudents->contains('masv', $assignmentRequest->masv))
                <div id="sv_row_{{ $assignmentRequest->masv }}"
                     class="selected-student-row"
                     data-student-id="{{ $assignmentRequest->masv }}">
                    <input type="hidden" name="masv_select[]" value="{{ $assignmentRequest->masv }}">
                    <span class="gv-row-avatar"><i class="fa fa-user" aria-hidden="true"></i></span>
                    <div class="gv-row-body">
                        <span class="gv-row-name">
                            {{ $assignmentRequest->masv }}
                            @if(!empty($assignmentStudent))
                                - {{ trim(($assignmentStudent->hodem ?? '') . ' ' . ($assignmentStudent->ten ?? '')) }}
                            @endif
                        </span>
                        @if(!empty($assignmentStudent) && !empty($assignmentStudent->email))
                            <span class="selected-student-email">{{ $assignmentStudent->email }}</span>
                        @endif
                    </div>
                    <button type="button"
                            class="gv-row-remove remove-student"
                            data-student-id="{{ $assignmentRequest->masv }}"
                            aria-label="Bỏ học viên này">
                        <i class="fa fa-times" aria-hidden="true"></i>
                    </button>
                </div>
            @endif
            </div>
            <p class="class-teacher-list-empty" data-student-list-empty {{ ($selectedStudents->isNotEmpty() || !empty($assignmentRequest)) ? 'hidden' : '' }}>Chưa chọn học viên nào.</p>
        </div>
    </div>
</div>

<div class="modal fade" id="quickAddSvModal" tabindex="-1" role="dialog" aria-labelledby="quickAddSvModalTitle">
    <div class="modal-dialog class-setup-modal-dialog" role="document">
        <div class="modal-content class-setup-modal-content">
            <div class="modal-header class-setup-modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Đóng">&times;</button>
                <h4 class="modal-title class-setup-modal-title" id="quickAddSvModalTitle">
                    <i class="fa fa-user-plus"></i> Thêm học viên mới
                </h4>
            </div>
            <div class="modal-body class-setup-modal-body">
                <div id="quick-student-error" class="alert alert-danger" style="display:none"></div>
                <p class="class-setup-quick-guidance">
                    Tài khoản được tạo ngay trên hệ thống và tự động thêm vào danh sách học viên của lớp này.
                </p>
                <div class="class-setup-quick-grid">
                    <div class="form-group">
                        <label for="quick-student-masv">Mã học viên <span>*</span></label>
                        <input type="text"
                               id="quick-student-masv"
                               class="form-control"
                               maxlength="50"
                               autocomplete="off"
                               placeholder="VD: TT-2026-0001">
                        <div class="class-setup-field-error" data-quick-student-error="masv"></div>
                    </div>
                    <div class="form-group">
                        <label for="quick-student-name">Họ tên học viên <span>*</span></label>
                        <input type="text"
                               id="quick-student-name"
                               class="form-control"
                               maxlength="255"
                               autocomplete="name"
                               placeholder="Nguyễn Văn An">
                        <div class="class-setup-field-error" data-quick-student-error="ho_ten"></div>
                    </div>
                    <div class="form-group">
                        <label for="quick-student-email">Email đăng nhập <span>*</span></label>
                        <input type="email"
                               id="quick-student-email"
                               class="form-control"
                               maxlength="255"
                               autocomplete="email"
                               placeholder="hocvien@example.com">
                        <div class="class-setup-field-error" data-quick-student-error="email"></div>
                    </div>
                    <div class="form-group">
                        <label for="quick-student-phone">SĐT / Zalo / Line</label>
                        <input type="text"
                               id="quick-student-phone"
                               class="form-control"
                               maxlength="50"
                               autocomplete="tel"
                               placeholder="0901234567">
                        <div class="class-setup-field-error" data-quick-student-error="sdt_zalo_line"></div>
                    </div>
                    <div class="form-group">
                        <label for="quick-student-password">Mật khẩu <span>*</span></label>
                        <input type="password"
                               id="quick-student-password"
                               class="form-control"
                               minlength="6"
                               autocomplete="new-password"
                               placeholder="Tối thiểu 6 ký tự">
                        <div class="class-setup-field-error" data-quick-student-error="password"></div>
                    </div>
                    <div class="form-group">
                        <label for="quick-student-password-confirmation">Nhập lại mật khẩu <span>*</span></label>
                        <input type="password"
                               id="quick-student-password-confirmation"
                               class="form-control"
                               minlength="6"
                               autocomplete="new-password"
                               placeholder="Nhập lại mật khẩu">
                        <div class="class-setup-field-error" data-quick-student-error="password_confirmation"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer class-setup-modal-footer">
                <x-center.form-button type="button" variant="secondary" data-dismiss="modal">Hủy</x-center.form-button>
                <x-center.form-button type="button" variant="primary" id="quick-student-submit">
                    <i class="fa fa-user-plus" aria-hidden="true"></i> Tạo và chọn học viên
                </x-center.form-button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="importSvModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg class-setup-modal-dialog" role="document">
        <div class="modal-content class-setup-modal-content">
            <div class="modal-header class-setup-modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title class-setup-modal-title"><i class="fa fa-upload"></i> Import học viên</h4>
            </div>
            <div class="modal-body class-setup-modal-body">
                <div id="import-sv-error" class="alert alert-danger" style="display:none"></div>
                <div class="form-group">
                    <label for="import-sv-file">File Excel/CSV</label>
                    <x-center.form-file id="import-sv-file"
                                        name="student_file"
                                        accept=".xlsx,.xls,.csv"
                                        choose-label="Chọn tệp"
                                        empty-label="Chưa chọn tệp" />
                    <div class="class-import-template-row">
                        <small>File phải có cột Mã học viên và chỉ gắn các học viên đã tồn tại.</small>
                        <x-center.form-button
                            variant="secondary"
                            :href="route('ad.center.lhp.students.import_template')"
                            title="Tải file CSV mẫu">
                            <i class="fa fa-download" aria-hidden="true"></i> Tải file mẫu
                        </x-center.form-button>
                    </div>
                    <small class="class-import-template-note">
                        File mẫu chỉ có cột <strong>masv</strong>. Mỗi dòng nhập một mã học viên đã tồn tại trong hệ thống.
                    </small>
                </div>
                <div id="import-sv-summary" style="display:none;margin-bottom:10px"></div>
                <div class="table-responsive" id="import-sv-preview" style="display:none;max-height:360px;overflow:auto">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Mã học viên</th>
                                <th>Họ tên</th>
                                <th>Email</th>
                            </tr>
                        </thead>
                        <tbody id="import-sv-tbody"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer class-setup-modal-footer">
                <x-center.form-button type="button" variant="secondary" data-dismiss="modal">Đóng</x-center.form-button>
                <x-center.form-button type="button" variant="primary" id="import-sv-confirm" disabled>
                    <i class="fa fa-check"></i> Thêm vào danh sách
                </x-center.form-button>
            </div>
            <div id="import-sv-loading"
                 class="class-import-loading"
                 role="status"
                 aria-live="assertive"
                 hidden>
                <div class="class-import-loading-card">
                    <span class="class-import-loading-spinner" aria-hidden="true"></span>
                    <strong>Đang tải và đọc file học viên</strong>
                    <span>Vui lòng chờ trong giây lát, không đóng cửa sổ này.</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="class-schedule-toast-region"
     data-student-import-toast-region
     role="status"
     aria-live="polite"></div>
<script>
    if (document.getElementById('quickAddSvModal')) {
        document.body.appendChild(document.getElementById('quickAddSvModal'));
    }
    if (document.getElementById('importSvModal')) {
        document.body.appendChild(document.getElementById('importSvModal'));
    }
</script>
