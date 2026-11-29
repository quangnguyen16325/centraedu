<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Chứng chỉ — {{ $cert->certificate_no }}</title>
<link rel="shortcut icon" id="center-favicon" href="{{ $faviconUrl }}" type="image/png">
<link rel="icon" id="center-favicon-png" href="{{ $faviconUrl }}" type="image/png">
<style>
@page {
    size: landscape;
    margin: 0;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Times New Roman', Georgia, serif;
    background: #f0f0f0;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

.cert {
    width: 1100px;
    height: 760px;
    background: #fff;
    position: relative;
    overflow: hidden;
    box-shadow: 0 8px 32px rgba(0, 0, 0, .15);
}

.cert::before {
    content: '';
    position: absolute;
    top: 12px;
    right: 12px;
    bottom: 12px;
    left: 12px;
    border: 3px solid #c9a85c;
    pointer-events: none;
}

.cert::after {
    content: '';
    position: absolute;
    top: 20px;
    right: 20px;
    bottom: 20px;
    left: 20px;
    border: 1px solid #d4b96a;
    pointer-events: none;
}

.corner {
    position: absolute;
    width: 60px;
    height: 60px;
    border: 2px solid #c9a85c;
}

.corner-tl {
    top: 28px;
    left: 28px;
    border-right: none;
    border-bottom: none;
}

.corner-tr {
    top: 28px;
    right: 28px;
    border-left: none;
    border-bottom: none;
}

.corner-bl {
    bottom: 28px;
    left: 28px;
    border-right: none;
    border-top: none;
}

.corner-br {
    right: 28px;
    bottom: 28px;
    border-left: none;
    border-top: none;
}

.cert-content {
    position: absolute;
    top: 50px;
    right: 80px;
    bottom: 50px;
    left: 80px;
    text-align: center;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}

.cert-emblem {
    font-size: 48px;
    margin-bottom: 10px;
}

.cert-type {
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 6px;
    color: #c9a85c;
    margin-bottom: 6px;
    font-weight: 600;
}

.cert-title-main {
    font-family: 'Times New Roman', serif;
    font-size: 42px;
    font-weight: 700;
    color: #1a1a2e;
    margin-bottom: 4px;
}

.cert-subtitle {
    font-size: 16px;
    color: #64748b;
    letter-spacing: 2px;
    margin-bottom: 30px;
}

.cert-presented {
    font-size: 14px;
    color: #94a3b8;
    margin-bottom: 6px;
}

.cert-name {
    font-size: 36px;
    font-weight: 700;
    color: #1a1a2e;
    border-bottom: 2px solid #c9a85c;
    padding-bottom: 6px;
    margin-bottom: 6px;
    letter-spacing: 1px;
}

.cert-masv {
    font-size: 13px;
    color: #94a3b8;
    margin-bottom: 20px;
}

.cert-description {
    font-size: 15px;
    color: #475569;
    max-width: 600px;
    line-height: 1.6;
    margin-bottom: 30px;
}

.cert-footer {
    display: flex;
    justify-content: space-between;
    width: 100%;
    padding: 0 40px;
    margin-top: auto;
}

.cert-footer-item {
    text-align: center;
    min-width: 180px;
}

.cert-footer-line {
    width: 180px;
    height: 1px;
    background: #c9a85c;
    margin: 0 auto 8px;
}

.cert-footer-label {
    font-size: 11px;
    color: #94a3b8;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.cert-footer-value {
    font-size: 13px;
    color: #1a1a2e;
    font-weight: 600;
    margin-bottom: 4px;
}

.cert-no {
    position: absolute;
    right: 40px;
    bottom: 16px;
    font-size: 10px;
    color: #c4b5fd;
    letter-spacing: 1px;
}

.no-print {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 100;
}

.no-print button {
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    cursor: pointer;
    margin-left: 8px;
}

@if($isDownloadPng)
.no-print {
    display: none !important;
}

body {
    background: white !important;
    margin: 0 !important;
    padding: 0 !important;
}
@endif

@media print {
    .no-print {
        display: none !important;
    }

    body {
        background: #fff;
    }

    .cert {
        box-shadow: none;
    }
}
</style>
<script>
    (function() {
        const fav = document.getElementById('center-favicon');
        const favPng = document.getElementById('center-favicon-png');

        @if(!$centerFaviconIsRemote)
            const fallbackUrl = "{{ $faviconFallbackUrl }}";
            const img = new Image();

            img.onerror = function() {
                if (fav) {
                    fav.href = fallbackUrl;
                }

                if (favPng) {
                    favPng.href = fallbackUrl;
                }
            };

            img.src = "{{ $faviconUrl }}";
        @endif
    })();
</script>
</head>
<body>
@empty($downloadMode)
<div class="no-print">
    <button onclick="window.print()" style="background:#f59e0b;color:#fff"><i class="fa fa-print"></i> In chứng chỉ</button>
    @if($hasTemplate)
        <button id="btnPrintDownloadPng" style="background:#10b981;color:#fff"><i class="fa fa-download"></i> Tải ảnh PNG</button>
    @endif
    <button onclick="closeCertificatePrint()" style="background:#e2e8f0;color:#475569">Đóng</button>
</div>
@endempty

@if($hasTemplate)
    {!! $compiledHtml !!}
@else
<div class="cert">
    <div class="corner corner-tl"></div>
    <div class="corner corner-tr"></div>
    <div class="corner corner-bl"></div>
    <div class="corner corner-br"></div>

    <div class="cert-content">
        <div class="cert-emblem">
            @if($cert->loai=='excellence') 🏆
            @elseif($cert->loai=='completion') 🎓
            @else 📜 @endif
        </div>
        <div class="cert-type">TRUNG TÂM ĐÀO TẠO</div>
        <div class="cert-title-main">CHỨNG CHỈ</div>
        <div class="cert-subtitle">
            @if($cert->loai=='completion') HOÀN THÀNH KHÓA HỌC
            @elseif($cert->loai=='excellence') HOÀN THÀNH XUẤT SẮC
            @else THAM GIA KHÓA HỌC @endif
        </div>

        <div class="cert-presented">Được cấp cho</div>
        <div class="cert-name">{{ $cert->hoten }}</div>
        <div class="cert-masv">MSSV: {{ $cert->masv }}</div>

        <div class="cert-description">
            {{ $cert->title }}
            @if($certificateNote)<br>{{ $certificateNote }}@endif
        </div>

        <div class="cert-footer">
            <div class="cert-footer-item">
                <div class="cert-footer-value">{{ $issueDateFormatted }}</div>
                <div class="cert-footer-line"></div>
                <div class="cert-footer-label">Ngày cấp</div>
            </div>
            <div class="cert-footer-item">
                <div class="cert-footer-value">{{ $cert->ten_chuong_trinh ?? 'Trung tâm đào tạo' }}</div>
                <div class="cert-footer-line"></div>
                <div class="cert-footer-label">Chương trình</div>
            </div>
            <div class="cert-footer-item">
                <div class="cert-footer-value">Ban Giám đốc</div>
                <div class="cert-footer-line"></div>
                <div class="cert-footer-label">Ký tên & đóng dấu</div>
            </div>
        </div>
    </div>

    <div class="cert-no">No. {{ $cert->certificate_no }}</div>
</div>
@endif
<script>
function closeCertificatePrint() {
    var path = window.location.pathname;

    if (path.indexOf('/admincp/center/') === 0) {
        window.location.href = '/admincp/center/chung-chi';
        return;
    }

    if (path.indexOf('/hoc-vien/') === 0) {
        window.location.href = '/hoc-vien/chung-chi';
        return;
    }

    window.location.href = '/sv/center/chung-chi';
}
</script>

@if($hasTemplate)
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            function downloadCertificateAsPng(buttonEl) {
                const target = document.querySelector('.cert-card') || 
                               document.querySelector('.cert') || 
                               document.querySelector('.cert-container') ||
                               document.body;
                               
                if (!target) return;
                
                if (buttonEl) {
                    buttonEl.disabled = true;
                    buttonEl.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang tạo ảnh...';
                }
                
                setTimeout(function() {
                    html2canvas(target, {
                        scale: 2.5,
                        useCORS: true,
                        allowTaint: true,
                        backgroundColor: null,
                        logging: false
                    }).then(canvas => {
                        const link = document.createElement('a');
                        link.download = '{{ $downloadFileName }}';
                        link.href = canvas.toDataURL('image/png');
                        link.click();
                        
                        if (buttonEl) {
                            buttonEl.disabled = false;
                            buttonEl.innerHTML = '<i class="fa fa-download"></i> Tải ảnh PNG';
                        }
                        
                        @if($isDownloadPng)
                            setTimeout(function() {
                                window.close();
                            }, 800);
                        @endif
                    }).catch(err => {
                        console.error('Error rendering PNG:', err);
                        if (buttonEl) {
                            buttonEl.disabled = false;
                            buttonEl.innerHTML = '<i class="fa fa-download"></i> Tải ảnh PNG';
                        }
                    });
                }, 200);
            }
            
            @if($isDownloadPng)
                window.addEventListener('load', function() {
                    downloadCertificateAsPng(null);
                });
            @endif
            
            const downloadBtn = document.getElementById('btnPrintDownloadPng');
            if (downloadBtn) {
                downloadBtn.addEventListener('click', function() {
                    downloadCertificateAsPng(downloadBtn);
                });
            }
        });
    </script>
@endif
</body>
</html>
