<div class="class-learning-mode-options" role="group" aria-label="Loại hình học tập">
    <label class="class-learning-mode-option offline">
        <input
            type="checkbox"
            name="loai_hinh_hoc[]"
            value="{{ $offlineMode }}"
            id="chk_truc_tiep"
            onchange="toggleLoaiHinh()"
            @checked($offlineChecked)
        >
        <span class="class-learning-mode-badge"><i class="fa fa-building"></i> Trực tiếp (Offline)</span>
    </label>
    <label class="class-learning-mode-option online">
        <input
            type="checkbox"
            name="loai_hinh_hoc[]"
            value="{{ $onlineMode }}"
            id="chk_truc_tuyen"
            onchange="toggleLoaiHinh()"
            @checked($onlineChecked)
        >
        <span class="class-learning-mode-badge"><i class="fa fa-video-camera"></i> Trực tuyến</span>
    </label>
    <label class="class-learning-mode-option video">
        <input
            type="checkbox"
            name="loai_hinh_hoc[]"
            value="{{ $videoMode }}"
            id="chk_video"
            onchange="toggleLoaiHinh()"
            @checked($videoChecked)
        >
        <span class="class-learning-mode-badge"><i class="fa fa-film"></i> Học Video</span>
    </label>
</div>
