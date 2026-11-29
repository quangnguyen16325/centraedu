<div id="recording-player-modal" class="recording-player-modal" role="dialog" aria-modal="true" aria-labelledby="recording-player-title" aria-hidden="true">
    <div class="recording-player-backdrop" data-recording-player-close></div>
    <div class="recording-player-dialog">
        <div class="recording-player-header">
            <div>
                <span class="recording-player-label">Bản ghi buổi học</span>
                <h2 id="recording-player-title">Xem lại buổi học</h2>
            </div>
            <button class="recording-player-close" type="button" data-recording-player-close aria-label="Đóng trình phát">
                <i class="fa fa-times" aria-hidden="true"></i>
            </button>
        </div>
        <div class="recording-player-stage">
            <video controls playsinline preload="metadata"></video>
        </div>
        <div class="recording-player-toolbar" aria-label="Điều khiển tua video">
            <button type="button" data-recording-seek="-10" aria-label="Tua lùi 10 giây"><i class="fa fa-backward" aria-hidden="true"></i> 10s</button>
            <button type="button" data-recording-seek="-5" aria-label="Tua lùi 5 giây"><i class="fa fa-step-backward" aria-hidden="true"></i> 5s</button>
            <button type="button" data-recording-seek="5" aria-label="Tua tới 5 giây">5s <i class="fa fa-step-forward" aria-hidden="true"></i></button>
            <button type="button" data-recording-seek="10" aria-label="Tua tới 10 giây">10s <i class="fa fa-forward" aria-hidden="true"></i></button>
        </div>
        <div class="recording-player-footer">
            <span class="recording-player-status" aria-live="polite">Phím ←/→ tua 5 giây, J/L tua 10 giây.</span>
            <a href="#" target="_blank" rel="noopener" data-recording-player-fallback>Mở trong tab mới</a>
        </div>
    </div>
</div>
