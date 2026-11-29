@extends("trungtam.center_gv_master")
@section("page_title", "Thống kê giờ giảng")
@section("content")
<style>
.gvs-hero{background:linear-gradient(135deg,#059669,#10b981);border-radius:18px;padding:24px 28px;color:#fff;margin-bottom:20px;position:relative;overflow:hidden}
.gvs-hero::after{content:'';position:absolute;right:-30px;top:-30px;width:150px;height:150px;border-radius:50%;background:rgba(255,255,255,.07);pointer-events:none}
.gvs-hero h3{margin:0 0 4px;font-weight:800;font-size:18px;position:relative;z-index:1}
.gvs-hero p{margin:0;opacity:.7;font-size:12px;position:relative;z-index:1}
.gvs-stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px;margin-bottom:18px}
.gvs-stat{background:#fff;border-radius:14px;padding:16px 12px;border:1px solid #e2e8f0;text-align:center;transition:all .25s;min-width:0;overflow:hidden}
.gvs-stat:hover{transform:translateY(-2px);box-shadow:0 8px 28px rgba(0,0,0,.06)}
.gvs-num{font-size:clamp(16px,2.4vw,24px);font-weight:800;line-height:1.2;word-break:break-word;overflow-wrap:anywhere;max-width:100%}
.gvs-lbl{font-size:10px;color:#94a3b8;margin-top:5px;text-transform:uppercase;letter-spacing:.5px;font-weight:600}
.gvs-filters{background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:14px 18px;margin-bottom:16px;display:flex;gap:10px;align-items:center;flex-wrap:wrap}
.gvs-filters input,.gvs-filters select{border:1px solid #e2e8f0;border-radius:10px;padding:7px 12px;font-size:12px;background:#f8fafc;outline:none;transition:border .2s}
.gvs-filters input:focus{border-color:#6ee7b7}
.gvs-filters input.is-invalid{border-color:#fca5a5;background:#fef2f2}
.gvs-filter-actions{display:inline-flex;align-items:center;gap:8px;flex-wrap:wrap}
.gvs-btn{padding:7px 16px;border-radius:10px;font-size:12px;font-weight:600;border:none;cursor:pointer;transition:all .15s;text-decoration:none;display:inline-flex;align-items:center;gap:5px}
.gvs-btn-primary{background:linear-gradient(135deg,#059669,#10b981);color:#fff}
.gvs-btn-primary:hover{opacity:.9;color:#fff;text-decoration:none}
.gvs-btn-primary:disabled{opacity:.65;cursor:wait}
.gvs-btn-reset{background:#f8fafc;color:#475569;border:1px solid #cbd5e1}
.gvs-btn-reset:hover{background:#f1f5f9;color:#334155;text-decoration:none}
.gvs-filter-error{display:none;width:100%;margin-top:4px;padding:10px 12px;border-radius:10px;border:1px solid #fecaca;background:#fef2f2;color:#991b1b;font-size:12px;font-weight:600;align-items:flex-start;gap:8px}
.gvs-filter-error.is-visible{display:flex}
.gvs-filter-error i{margin-top:1px;flex-shrink:0}
.gvs-table-wrap{background:#fff;border-radius:14px;border:1px solid #e2e8f0;overflow:hidden}
.gvs-table{width:100%;border-collapse:collapse;font-size:12px}
.gvs-table thead th{text-align:left;padding:12px;font-size:10px;color:#64748b;text-transform:uppercase;letter-spacing:.5px;border-bottom:2px solid #f1f5f9;font-weight:700;white-space:nowrap;background:#f8fafc}
.gvs-table td{padding:10px 12px;border-bottom:1px solid #f1f5f9;color:#334155}
.gvs-table tr:hover td{background:#f8fafc}
.gvs-table tfoot td{font-weight:700;background:#f1f5f9;border-top:2px solid #e2e8f0}
.gvs-month-card{background:#fff;border-radius:14px;border:1px solid #e2e8f0;margin-bottom:16px;overflow:hidden}
.gvs-month-header{background:linear-gradient(135deg,#059669,#10b981);color:#fff;padding:14px 18px;display:flex;justify-content:space-between;align-items:center;font-weight:700;font-size:14px}
.gvs-month-body{padding:18px}
.gvs-detail-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:10px}
.gvs-detail-item{background:#f8fafc;border-radius:10px;padding:12px;border:1px solid #f1f5f9}
.gvs-detail-item .val{font-size:18px;font-weight:800;color:#1e293b}.gvs-detail-item .lbl{font-size:10px;color:#94a3b8;margin-top:2px}
.gvs-session-list{margin-top:14px}
.gvs-session{display:flex;gap:10px;padding:8px 0;border-bottom:1px solid #f1f5f9;font-size:12px;align-items:center}
.gvs-session:last-child{border-bottom:none}
.gvs-session .date{min-width:80px;font-weight:600;color:#1e293b}.gvs-session .class{flex:1;color:#64748b}.gvs-session .hours{font-weight:700;color:#059669}
</style>

<div class="col-md-12">
<div class="gvs-hero">
    <h3>Thống kê giờ giảng & thu nhập</h3>
    <div id="gvsHeroSub">
        @if(empty($filterError))
            <p>{{ $gvName }} · Từ {{ \Carbon\Carbon::parse($from)->format('d/m/Y') }} đến {{ \Carbon\Carbon::parse($to)->format('d/m/Y') }}</p>
        @else
            <p>{{ $gvName }} · Vui lòng chọn lại khoảng ngày hợp lệ</p>
        @endif
    </div>
    <p style="margin-top:8px;opacity:.85;font-size:11px;position:relative;z-index:1">{{ $hoursMetricNote }}</p>
</div>

<form class="gvs-filters" method="GET" id="gvsFilterForm" action="{{ $filterResetUrl ?? route('center.gv.thongkegio') }}">
    <label style="font-size:12px;color:#64748b;font-weight:600">Từ:</label>
    <input type="date" name="from" id="gvsFrom" value="{{ $from }}" class="{{ !empty($filterError) ? 'is-invalid' : '' }}">
    <label style="font-size:12px;color:#64748b;font-weight:600">Đến:</label>
    <input type="date" name="to" id="gvsTo" value="{{ $to }}" class="{{ !empty($filterError) ? 'is-invalid' : '' }}">
    <label style="font-size:12px;color:#64748b;font-weight:600">Đơn giá/giờ:</label>
    <div style="display:inline-flex;align-items:center;gap:6px">
        <div style="position:relative;display:inline-flex;align-items:center" title="Đơn giá JLPT do PĐT thiết lập">
            <span style="background:#dbeafe;color:#1e40af;font-size:10.5px;font-weight:700;padding:2px 6px;border-radius:4px 0 0 4px;border:1px solid #bfdbfe;border-right:none">JLPT</span>
            <input type="text" value="{{ number_format($rateJlpt ?? $rate) }} đ" readonly disabled style="width:85px;background:#f8fafc;color:#0f766e;font-weight:700;font-size:12px;cursor:not-allowed;padding:4px 20px 4px 6px;border-radius:0 4px 4px 0;border:1px solid #cbd5e1">
            <i class="fa fa-lock" style="position:absolute;right:6px;color:#94a3b8;font-size:10px"></i>
        </div>
        <div style="position:relative;display:inline-flex;align-items:center" title="Đơn giá Kaiwa do PĐT thiết lập">
            <span style="background:#fef3c7;color:#92400e;font-size:10.5px;font-weight:700;padding:2px 6px;border-radius:4px 0 0 4px;border:1px solid #fde68a;border-right:none">Kaiwa</span>
            <input type="text" value="{{ number_format($rateKaiwa ?? $rate) }} đ" readonly disabled style="width:85px;background:#f8fafc;color:#0f766e;font-weight:700;font-size:12px;cursor:not-allowed;padding:4px 20px 4px 6px;border-radius:0 4px 4px 0;border:1px solid #cbd5e1">
            <i class="fa fa-lock" style="position:absolute;right:6px;color:#94a3b8;font-size:10px"></i>
        </div>
    </div>

    <div class="gvs-filter-actions">
        <button type="submit" class="gvs-btn gvs-btn-primary" id="gvsFilterBtn"><i class="fa fa-filter"></i> {{ $filterApplyLabel ?? 'Lọc' }}</button>
        <a href="{{ $filterResetUrl ?? route('center.gv.thongkegio') }}"
           class="gvs-btn gvs-btn-reset"
           id="gvsResetBtn"
           style="display: {{ !empty($showFilterReset) ? 'inline-flex' : 'none' }}">
            <i class="fa fa-refresh"></i> {{ $filterResetLabel ?? 'Đặt lại' }}
        </a>
    </div>
    <div class="gvs-filter-error {{ !empty($filterError) ? 'is-visible' : '' }}" id="gvsFilterError" role="alert">
        <i class="fa fa-exclamation-circle"></i>
        <span id="gvsFilterErrorText">{{ $filterError ?? '' }}</span>
    </div>
</form>

<div id="gvsResults">
@include('trungtam.giangvien.partials.thong_ke_gio_results')
</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('gvsFilterForm');
    const fromInput = document.getElementById('gvsFrom');
    const toInput = document.getElementById('gvsTo');
    const rateInput = document.getElementById('gvsRate');
    const resetBtn = document.getElementById('gvsResetBtn');
    const filterBtn = document.getElementById('gvsFilterBtn');
    const errorBox = document.getElementById('gvsFilterError');
    const errorText = document.getElementById('gvsFilterErrorText');
    const resultsBox = document.getElementById('gvsResults');
    const heroSub = document.getElementById('gvsHeroSub');
    const invalidMessage = @json(\App\Constants\CenterTeacherDashboardConstants::FILTER_DATE_RANGE_INVALID);
    let isLoading = false;

    if (!form || !fromInput || !toInput || !resultsBox) {
        return;
    }

    function updateResetVisibility() {
        if (!resetBtn) {
            return;
        }

        const params = new URLSearchParams(window.location.search);
        let hasFilterQueryParams = false;
        params.forEach(function (value) {
            if (String(value).trim() !== '') {
                hasFilterQueryParams = true;
            }
        });
        resetBtn.style.display = hasFilterQueryParams ? 'inline-flex' : 'none';
    }

    function setInvalid(isInvalid, message) {
        fromInput.classList.toggle('is-invalid', isInvalid);
        toInput.classList.toggle('is-invalid', isInvalid);

        if (!errorBox || !errorText) {
            return;
        }

        if (isInvalid) {
            errorText.textContent = message || invalidMessage;
            errorBox.classList.add('is-visible');
        } else {
            errorBox.classList.remove('is-visible');
            errorText.textContent = '';
        }
    }

    function isDateRangeInvalid() {
        const from = (fromInput.value || '').trim();
        const to = (toInput.value || '').trim();

        if (!from || !to) {
            return false;
        }

        return from >= to;
    }

    function setLoading(loading) {
        isLoading = loading;

        if (filterBtn) {
            filterBtn.disabled = loading;
        }
    }

    function syncFormFromDocument(doc) {
        const nextForm = doc.getElementById('gvsFilterForm');

        if (!nextForm) {
            return;
        }

        const nextFrom = nextForm.querySelector('[name="from"]');
        const nextTo = nextForm.querySelector('[name="to"]');
        const nextRate = nextForm.querySelector('[name="rate"]');
        const nextError = nextForm.querySelector('#gvsFilterError');
        const nextErrorText = nextForm.querySelector('#gvsFilterErrorText');

        if (nextFrom) {
            fromInput.value = nextFrom.value;
            fromInput.classList.toggle('is-invalid', nextFrom.classList.contains('is-invalid'));
        }

        if (nextTo) {
            toInput.value = nextTo.value;
            toInput.classList.toggle('is-invalid', nextTo.classList.contains('is-invalid'));
        }

        if (nextRate && rateInput) {
            rateInput.value = nextRate.value;
        }

        if (errorBox && errorText && nextError) {
            const hasError = nextError.classList.contains('is-visible');
            errorBox.classList.toggle('is-visible', hasError);
            errorText.textContent = hasError && nextErrorText ? nextErrorText.textContent : '';
        }
    }

    async function loadGvsResults(params) {
        if (isLoading) {
            return;
        }

        setLoading(true);

        try {
            const query = new URLSearchParams(params);
            const response = await fetch(form.action + (query.toString() ? '?' + query.toString() : ''), {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });

            if (!response.ok) {
                window.location.assign(response.url);
                return;
            }

            const responseDocument = new DOMParser().parseFromString(await response.text(), 'text/html');
            const nextResults = responseDocument.getElementById('gvsResults');
            const nextHeroSub = responseDocument.getElementById('gvsHeroSub');

            if (!nextResults) {
                window.location.assign(response.url);
                return;
            }

            resultsBox.innerHTML = nextResults.innerHTML;

            if (heroSub && nextHeroSub) {
                heroSub.innerHTML = nextHeroSub.innerHTML;
            }

            syncFormFromDocument(responseDocument);
            window.history.replaceState({}, '', response.url);
            updateResetVisibility();
        } catch (error) {
            window.location.assign(form.action);
        } finally {
            setLoading(false);
        }
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();

        if (isDateRangeInvalid()) {
            setInvalid(true, invalidMessage);
            return;
        }

        setInvalid(false);
        loadGvsResults(new FormData(form));
    });

    document.addEventListener('click', function (event) {
        const resetLink = event.target.closest('#gvsFilterForm .gvs-btn-reset');
        
        if (!resetLink) {
            return;
        }

        event.preventDefault();

        form.querySelectorAll('input[name]').forEach(function (input) {
            input.value = '';
            input.classList.remove('is-invalid');
        });
        setInvalid(false);
        loadGvsResults({});
        updateResetVisibility();
    });

    [fromInput, toInput].forEach(function (input) {
        input.addEventListener('change', function () {
            if (!isDateRangeInvalid()) {
                setInvalid(false);
            }
        });
    });

    updateResetVisibility();
});
</script>
@endsection
