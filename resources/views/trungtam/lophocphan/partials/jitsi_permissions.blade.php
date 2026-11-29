<div id="cfg-jitsi-perms" class="class-mode-panel online" style="display:none">
    <div class="class-mode-panel-header">
        <span class="class-mode-panel-title"><i class="fa fa-cogs"></i> Phân quyền Jitsi Meet</span>
        <span style="font-size:12px;color:var(--mode-color-dark)">Cấu hình các chức năng cho phép trong phòng học Jitsi</span>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="class-mode-inner-box" style="height:100%">
                <div style="font-weight:700;color:var(--mode-color-dark);margin-bottom:10px;font-size:13px;border-bottom:1px solid #e2e8f0;padding-bottom:6px">
                    👨‍🏫 Quyền của Giảng Viên
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
                    @foreach($jitsiPermissionOptions as $key => $info)
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;margin:0;font-size:12px;color:#334155">
                        <input type="hidden" name="jitsi_teacher_perms[{{ $key }}]" value="0">
                        <input type="checkbox" name="jitsi_teacher_perms[{{ $key }}]" value="1"
                               {{ filter_var(old("jitsi_teacher_perms.$key", $jitsiPermissions['teacher'][$key] ?? false), FILTER_VALIDATE_BOOLEAN) ? 'checked' : '' }}>
                        <span><i class="fa {{ $info['icon'] }}" style="width:14px;text-align:center;color:#64748b"></i> {{ $info['label'] }}</span>
                    </label>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="class-mode-inner-box" style="height:100%">
                <div style="font-weight:700;color:var(--mode-color-dark);margin-bottom:10px;font-size:13px;border-bottom:1px solid #e2e8f0;padding-bottom:6px">
                    👨‍🎓 Quyền của Học Viên
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
                    @foreach($jitsiPermissionOptions as $key => $info)
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;margin:0;font-size:12px;color:#334155">
                        <input type="hidden" name="jitsi_student_perms[{{ $key }}]" value="0">
                        <input type="checkbox" name="jitsi_student_perms[{{ $key }}]" value="1"
                               {{ filter_var(old("jitsi_student_perms.$key", $jitsiPermissions['student'][$key] ?? false), FILTER_VALIDATE_BOOLEAN) ? 'checked' : '' }}>
                        <span><i class="fa {{ $info['icon'] }}" style="width:14px;text-align:center;color:#64748b"></i> {{ $info['label'] }}</span>
                    </label>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleJitsiPermissionConfig() {
    const permissionConfig = document.getElementById('cfg-jitsi-perms');

    if (!permissionConfig) {
        return;
    }

    const onlineCheckbox = document.getElementById('chk_truc_tuyen');
    const selectedRoomType = document.querySelector('input[name="room_type"]:checked');
    const isOnline = !onlineCheckbox || onlineCheckbox.checked;
    const jitsiRoomType = @json($jitsiRoomType);
    const isJitsi = selectedRoomType && selectedRoomType.value === jitsiRoomType;

    permissionConfig.style.display = isOnline && isJitsi ? 'block' : 'none';
}

document.addEventListener('DOMContentLoaded', function() {
    const onlineCheckbox = document.getElementById('chk_truc_tuyen');

    document.querySelectorAll('input[name="room_type"]').forEach(function(radio) {
        radio.addEventListener('change', toggleJitsiPermissionConfig);
    });

    if (onlineCheckbox) {
        onlineCheckbox.addEventListener('change', toggleJitsiPermissionConfig);
    }

    toggleJitsiPermissionConfig();
});
</script>
