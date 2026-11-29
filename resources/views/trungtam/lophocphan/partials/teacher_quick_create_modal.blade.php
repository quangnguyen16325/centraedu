<div class="modal fade"
     id="quickAddGvModal"
     tabindex="-1"
     role="dialog"
     aria-labelledby="quickAddGvModalTitle">
    <div class="modal-dialog class-setup-modal-dialog" role="document">
        <div class="modal-content class-setup-modal-content">
            <div class="modal-header class-setup-modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Đóng">&times;</button>
                <h4 class="modal-title class-setup-modal-title" id="quickAddGvModalTitle">
                    <i class="fa fa-user-plus" aria-hidden="true"></i> Thêm giảng viên mới
                </h4>
            </div>
            <div class="modal-body class-setup-modal-body">
                <div id="qgv-error" class="alert alert-danger" style="display:none"></div>
                <p class="class-setup-quick-guidance">
                    Giảng viên được tạo ngay trên hệ thống và tự động chọn làm giảng viên chính của lớp này.
                </p>
                <div class="class-setup-quick-grid">
                    <div class="form-group">
                        <label for="qgv-hodem">Họ đệm <span>*</span></label>
                        <input type="text"
                               id="qgv-hodem"
                               class="form-control"
                               maxlength="255"
                               autocomplete="family-name"
                               placeholder="Nguyễn Văn">
                        <div class="qgv-field-error" data-qgv-error-for="qgv-hodem"></div>
                    </div>
                    <div class="form-group">
                        <label for="qgv-ten">Tên <span>*</span></label>
                        <input type="text"
                               id="qgv-ten"
                               class="form-control"
                               maxlength="100"
                               autocomplete="given-name"
                               placeholder="An">
                        <div class="qgv-field-error" data-qgv-error-for="qgv-ten"></div>
                    </div>
                    <div class="form-group">
                        <label for="qgv-ma-gv">Mã giảng viên <span>*</span></label>
                        <input type="text"
                               id="qgv-ma-gv"
                               class="form-control"
                               maxlength="20"
                               autocomplete="off"
                               placeholder="VD: GV448, GV001">
                        <div class="qgv-field-error" data-qgv-error-for="qgv-ma-gv"></div>
                    </div>
                    <div class="form-group class-setup-quick-grid-wide">
                        <label for="qgv-email">Email <span>*</span></label>
                        <input type="email"
                               id="qgv-email"
                               class="form-control"
                               maxlength="255"
                               autocomplete="email"
                               placeholder="gv@example.com">
                        <div class="qgv-field-error" data-qgv-error-for="qgv-email"></div>
                    </div>
                    <div class="form-group class-setup-quick-grid-wide">
                        <label for="qgv-password">Mật khẩu <span>*</span></label>
                        <input type="password"
                               id="qgv-password"
                               class="form-control"
                               minlength="6"
                               autocomplete="new-password"
                               placeholder="Tối thiểu 6 ký tự">
                        <div class="qgv-field-error" data-qgv-error-for="qgv-password"></div>
                    </div>
                    <div class="form-group">
                        <label for="qgv-chucdanh">Chức danh</label>
                        <input type="text"
                               id="qgv-chucdanh"
                               class="form-control"
                               maxlength="100"
                               autocomplete="organization-title"
                               placeholder="ThS., TS., PGS.">
                    </div>
                    <div class="form-group">
                        <label for="qgv-phone">SĐT</label>
                        <input type="text"
                               id="qgv-phone"
                               class="form-control"
                               maxlength="50"
                               autocomplete="tel"
                               placeholder="09xxxxxxxx">
                    </div>
                </div>
            </div>
            <div class="modal-footer class-setup-modal-footer">
                <x-center.form-button type="button" variant="secondary" data-dismiss="modal">Hủy</x-center.form-button>
                <x-center.form-button type="button" variant="primary" id="qgv-submit">
                    <i class="fa fa-user-plus" aria-hidden="true"></i> Tạo và chọn giảng viên
                </x-center.form-button>
            </div>
        </div>
    </div>
</div>
<script>
    document.body.appendChild(document.getElementById('quickAddGvModal'));
</script>
