@extends(session()->get('emailtv') != "" ? 'admincp.ad_master' : 'gv.master')
@section('content')
<div class="col-md-12">
<style>
    .cache-container {
        max-width: 700px;
        margin: 40px auto;
    }
    .cache-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 24px rgba(0,0,0,.08);
        overflow: hidden;
    }
    .cache-header {
        background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 100%);
        color: #fff;
        padding: 28px 32px;
    }
    .cache-header h2 {
        font-size: 22px;
        font-weight: 700;
        margin: 0 0 6px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .cache-header .subtitle {
        font-size: 15px;
        opacity: .85;
    }
    .cache-body {
        padding: 32px;
    }
    .cache-body .alert {
        font-size: 15px;
        border-radius: 8px;
        padding: 16px 20px;
    }
    .cache-body .alert i {
        margin-right: 8px;
    }
    .btn-cache {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 14px 36px;
        font-size: 17px;
        font-weight: 600;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: all .2s;
    }
    .btn-cache-primary {
        background: linear-gradient(135deg, #2563eb, #1e40af);
        color: #fff;
    }
    .btn-cache-primary:hover {
        background: linear-gradient(135deg, #1d4ed8, #1e3a8a);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(37,99,235,.35);
    }
    .btn-cache-primary:disabled {
        opacity: .65;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }
    .btn-cache-back {
        background: #f1f5f9;
        color: #475569;
    }
    .btn-cache-back:hover {
        background: #e2e8f0;
        color: #334155;
        text-decoration: none;
    }
    .btn-cache-reload {
        background: #f59e0b;
        color: #fff;
    }
    .btn-cache-reload:hover {
        background: #d97706;
        color: #fff;
        text-decoration: none;
    }
    .cache-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 24px;
    }
    .cache-progress {
        display: none;
        margin-top: 20px;
    }
    .cache-progress .progress {
        height: 8px;
        border-radius: 4px;
        background: #e2e8f0;
        overflow: hidden;
    }
    .cache-progress .progress-bar {
        background: linear-gradient(90deg, #2563eb, #60a5fa);
        transition: width .3s;
    }
    .cache-progress .status-text {
        font-size: 14px;
        color: #64748b;
        margin-top: 8px;
    }
    .spinner {
        display: inline-block;
        width: 18px;
        height: 18px;
        border: 3px solid rgba(255,255,255,.3);
        border-top-color: #fff;
        border-radius: 50%;
        animation: spin .6s linear infinite;
    }
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
</style>

<div class="cache-container">
    <div class="cache-card">
        <div class="cache-header">
            <h2><i class="fa fa-database"></i> Nạp Cache Học Phí</h2>
            <div class="subtitle">
                @if(isset($namhoc) && isset($nhHienhanh))
                    @foreach ($namhoc as $item)
                        @if ($item['id'] == ($nhHienhanh->id ?? ''))
                            Học kỳ {{ $nhHienhanh->hocky ?? '' }}, Năm học {{ $item["nambatdau"] }} - {{ $item["namketthuc"] }}
                            @break
                        @endif
                    @endforeach
                @else
                    Chưa xác định học kỳ / năm học
                @endif
            </div>
        </div>
        <div class="cache-body">
            @if (isset($cacheEmpty) && $cacheEmpty)
                <div class="alert alert-warning">
                    <i class="fa fa-exclamation-triangle"></i>
                    <strong>Cache chưa có dữ liệu</strong> cho học kỳ {{ $hocky }}, năm học {{ $namhocId }}.
                    <br>Vui lòng chạy lại cache danh sách sinh viên (dssvlsh) trước.
                </div>
                <div class="cache-actions">
                    <a href="{{ route('ad.thongkeNoHP', ['hocky' => $hocky, 'namhoc' => $namhocId]) }}" class="btn-cache btn-cache-back">
                        <i class="fa fa-arrow-left"></i> Quay lại thống kê
                    </a>
                    <button id="btnLoadCache" class="btn-cache btn-cache-primary" onclick="loadCache()">
                        <i class="fa fa-download"></i> Tải Cache Học Phí
                    </button>
                </div>
            @else
                <div class="alert alert-success">
                    <i class="fa fa-check-circle"></i>
                    <strong>Đã nạp cache xong!</strong> Thêm mới: <strong>{{ $themmoi }}</strong> bản ghi.
                </div>
                <div class="cache-actions">
                    <a href="{{ route('ad.thongkeNoHP', ['hocky' => $hocky, 'namhoc' => $namhocId]) }}" class="btn-cache btn-cache-back">
                        <i class="fa fa-arrow-left"></i> Quay lại thống kê
                    </a>
                    <button id="btnLoadCache" class="btn-cache btn-cache-reload" onclick="loadCache()">
                        <i class="fa fa-refresh"></i> Nạp Lại Cache
                    </button>
                </div>
            @endif

            <div class="cache-progress" id="cacheProgress">
                <div class="progress">
                    <div class="progress-bar" id="progressBar" style="width: 0%"></div>
                </div>
                <div class="status-text" id="statusText">Đang nạp cache...</div>
            </div>
        </div>
    </div>
</div>

<script>
function loadCache() {
    var btn = document.getElementById('btnLoadCache');
    var progress = document.getElementById('cacheProgress');
    var progressBar = document.getElementById('progressBar');
    var statusText = document.getElementById('statusText');

    // Disable button, show spinner
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner"></span> Đang tải...';
    progress.style.display = 'block';
    progressBar.style.width = '10%';
    statusText.textContent = 'Đang gửi yêu cầu tải cache...';

    // Simulate progress while waiting
    var pct = 10;
    var interval = setInterval(function() {
        if (pct < 90) {
            pct += Math.random() * 5;
            progressBar.style.width = Math.min(pct, 90) + '%';
        }
    }, 500);

    var url = '{{ route("ad.luu_cache_hocphi", ["hocky" => $hocky ?? "", "namhoc" => $namhocId ?? ""]) }}';

    var xhr = new XMLHttpRequest();
    xhr.open('GET', url, true);
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4) {
            clearInterval(interval);
            if (xhr.status === 200) {
                progressBar.style.width = '100%';
                statusText.textContent = 'Hoàn tất! Đang tải lại trang...';
                setTimeout(function() {
                    window.location.reload();
                }, 800);
            } else {
                progressBar.style.background = '#ef4444';
                progressBar.style.width = '100%';
                statusText.textContent = 'Lỗi khi tải cache. Vui lòng thử lại.';
                btn.disabled = false;
                btn.innerHTML = '<i class="fa fa-refresh"></i> Thử lại';
            }
        }
    };
    xhr.send();
}
</script>
</div>
@endsection
