<div class="et-submit-modal {{ $isEduraExamTheme ? 'is-edura-exam' : '' }}" id="examSubmitModal" aria-hidden="true">
    <div class="et-submit-dialog" id="examSubmitDialog" role="dialog" aria-modal="true" aria-labelledby="examSubmitTitle">
        <div class="et-submit-head">
            <div class="et-submit-icon">
                <i class="fa fa-paper-plane"></i>
            </div>
            <div>
                <div class="et-submit-eyebrow">
                    <i class="fa fa-shield"></i> Xác nhận nộp bài
                </div>
                <h3 class="et-submit-title" id="examSubmitTitle">Sẵn sàng nộp bài?</h3>
                <p class="et-submit-message" id="examSubmitMessage"></p>
            </div>
        </div>
        <div class="et-submit-body">
            <div class="et-submit-stats">
                <div class="et-submit-stat">
                    <div class="et-submit-stat-label">Đã hoàn thành</div>
                    <div class="et-submit-stat-value" id="examSubmitAnswered">0</div>
                </div>
                <div class="et-submit-stat">
                    <div class="et-submit-stat-label">Chưa trả lời</div>
                    <div class="et-submit-stat-value" id="examSubmitUnanswered">0</div>
                </div>
            </div>
            <div class="et-submit-note" id="examSubmitNote">
                <i class="fa fa-info-circle" style="margin-top:2px"></i>
                <span>Sau khi nộp, hệ thống sẽ ghi nhận bài làm hiện tại của bạn.</span>
            </div>
        </div>
        <div class="et-submit-actions">
            <button type="button" class="et-submit-btn et-submit-btn-secondary" id="examSubmitCancel">Quay lại kiểm tra</button>
            <button type="button" class="et-submit-btn et-submit-btn-primary" id="examSubmitConfirm">Xác nhận nộp bài</button>
        </div>
    </div>
</div>

<div class="et-submit-modal {{ $isEduraExamTheme ? 'is-edura-exam' : '' }}" id="sectionTransitionModal" aria-hidden="true">
    <div class="et-submit-dialog et-transition-dialog" id="sectionTransitionDialog" role="dialog" aria-modal="true" aria-labelledby="sectionTransitionTitle">
        <div class="et-submit-head">
            <div class="et-submit-icon" id="sectionTransitionIcon">
                <i class="fa fa-headphones"></i>
            </div>
            <div>
                <h3 class="et-submit-title" id="sectionTransitionTitle">Chuyển phần thi tiếp theo</h3>
                <p class="et-submit-message" id="sectionTransitionMessage">
                    Chúng tôi hiểu rằng việc giới hạn thời gian làm bài có thể gây áp lực. Tuy nhiên, điều này là cần thiết để đảm bảo tính công bằng cho tất cả các học viên.
                </p>
            </div>
        </div>
        <div class="et-submit-body">
            <div class="et-listening-prep" id="listeningPrepPanel">
                <div class="et-listening-checklist">
                    <div class="et-listening-checkitem">
                        <i class="fa fa-check-circle"></i>
                        <span>Tai nghe hoặc loa</span>
                    </div>
                    <div class="et-listening-checkitem">
                        <i class="fa fa-check-circle"></i>
                        <span>Âm lượng phù hợp</span>
                    </div>
                    <div class="et-listening-checkitem">
                        <i class="fa fa-check-circle"></i>
                        <span>Môi trường yên tĩnh</span>
                    </div>
                </div>
                <div class="et-mobile-silent-alert" aria-label="Nhắc bật chuông trên thiết bị di động">
                    <div class="et-mobile-silent-alert-inner">
                        <div class="et-mobile-silent-visual" aria-hidden="true">
                            <div class="et-mobile-silent-phone"></div>
                            <div class="et-mobile-silent-switch"></div>
                            <div class="et-mobile-silent-bell">
                                <i class="fa fa-bell"></i>
                            </div>
                        </div>
                        <div class="et-mobile-silent-copy">
                            <strong>Đang thi trên điện thoại? Hãy bật chuông trước khi phát thử.</strong>
                            <ul>
                                <li>iPhone: kiểm tra nút gạt bên cạnh trái, không để lộ vạch màu cam.</li>
                                <li>Android: tắt chế độ Im lặng/Rung và tăng âm lượng phương tiện.</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="et-listening-test">
                    <div class="et-listening-wave" id="listeningSoundWave" aria-hidden="true">
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                    <button type="button" class="et-listening-test-btn" id="listeningAudioTestButton">
                        <i class="fa fa-play"></i> Phát thử âm thanh
                    </button>
                    <audio id="listeningAudioTest" src="{{ asset('audio/trial-test.mp3') }}" preload="none"></audio>
                    <p class="et-listening-test-status" id="listeningAudioTestStatus" aria-live="polite">
                        Nếu không nghe thấy âm thanh, hãy bật loa/tai nghe, tắt mute và tăng âm lượng rồi thử lại.
                    </p>
                </div>
            </div>
        </div>
        <div class="et-submit-actions">
            <button type="button" class="et-submit-btn et-submit-btn-primary" id="sectionTransitionConfirm">Chuyển phần thi</button>
        </div>
    </div>
</div>

<div class="et-image-lightbox" id="imageLightbox" aria-hidden="true">
    <div class="et-image-lightbox-dialog" role="dialog" aria-modal="true" aria-label="Xem ảnh phóng to">
        <button type="button" class="et-image-lightbox-close" id="imageLightboxClose" aria-label="Đóng xem ảnh">
            <i class="fa fa-times"></i>
        </button>
        <div class="et-image-lightbox-body">
            <img src="" alt="Ảnh phóng to" class="et-image-lightbox-image" id="imageLightboxPreview">
        </div>
    </div>
</div>

@include('partials.exam_submission')
@if($errors->has('exam_submit'))
<p class="alert alert-danger" role="alert">{{ $errors->first('exam_submit') }}</p>
@endif

