@extends("trungtam.center_sv_master")
@section("page_title", "Làm khảo sát")
@section("content")
<style>
:root {--primary: #4f46e5;--primary-light: #818cf8;--primary-dark: #4338ca;--text-main: #1e293b;--text-muted: #64748b;}
.ks-form-wrap { max-width: 860px; margin: 0 auto; }
.hero-banner {background: linear-gradient(135deg, var(--primary), #4338ca);border-radius: 20px;padding: 28px 32px;color: #fff;margin-bottom: 24px;box-shadow: 0 10px 25px rgba(79, 70, 229, 0.2);}
.hero-title { font-size: 22px; font-weight: 800; margin: 0 0 6px; }
.hero-subtitle { font-size: 13px; opacity: 0.85; margin: 0; }
.ks-card { background: #fff; border-radius: 16px; border: 1px solid #e2e8f0; padding: 20px 22px; margin-bottom: 14px; }
.ks-q-num { font-size: 11px; font-weight: 800; color: var(--primary); text-transform: uppercase; letter-spacing: .4px; }
.ks-q-text { font-size: 15px; font-weight: 700; color: var(--text-main); margin: 4px 0 12px; }
.ks-required { color: #e11d48; margin-left: 4px; }
.ks-option-row { display: flex; align-items: center; gap: 10px; padding: 8px 10px; border-radius: 10px; transition: background .15s; }
.ks-option-row:hover { background: #f8fafc; }
.ks-option-row input { accent-color: var(--primary); width: 16px; height: 16px; cursor: pointer; }
.ks-option-row label { font-size: 13px; color: var(--text-main); cursor: pointer; flex: 1; }
.ks-textarea { width: 100%; border: 1.5px solid #e2e8f0; border-radius: 10px; padding: 10px 14px; font-size: 13px; font-family: inherit; min-height: 90px; resize: vertical; }
.ks-textarea:focus { outline: none; border-color: #64748b; box-shadow: 0 0 0 3px rgba(100,116,139,.15); }
.ks-rating { display: flex; gap: 10px; font-size: 26px; color: #e2e8f0; }
.ks-rating i { cursor: pointer; transition: color .15s; }
.ks-rating i.active, .ks-rating i:hover, .ks-rating i:hover ~ i { color: #f59e0b; }
.ks-footer { display: flex; justify-content: space-between; align-items: center; margin-top: 20px; }
.btn-back { color: #fff; text-decoration: none; font-size: 13px; display: inline-flex; align-items: center; gap: 6px; opacity: .9; }
.btn-back:hover { color: #fff; opacity: 1; text-decoration: none; }
.btn-submit { background: var(--primary); color: #fff; border: none; border-radius: 12px; padding: 12px 28px; font-weight: 700; font-size: 14px; cursor: pointer; transition: all .2s; }
.btn-submit:hover { background: var(--primary-dark); transform: translateY(-1px); }
.ks-toast{position:fixed;bottom:28px;right:28px;display:flex;align-items:center;gap:10px;background:#fff;color:#1e293b;padding:12px 18px;border-radius:10px;border:1px solid #e2e8f0;border-left:4px solid #e11d48;font-size:13px;font-weight:600;box-shadow:0 8px 24px rgba(15,23,42,.12);z-index:9999;transform:translateY(60px);opacity:0;transition:all .3s;}
.ks-toast.show{transform:translateY(0);opacity:1;}
</style>

<div class="ks-form-wrap">
    <div class="hero-banner">
        <a href="{{ $hvBase }}/khao-sat" class="btn-back"><i class="fa fa-arrow-left"></i> Danh sách khảo sát</a>
        <h1 class="hero-title" style="margin-top:12px">{{ $survey->ten }}</h1>
        @if($survey->mo_ta)
            <p class="hero-subtitle">{{ $survey->mo_ta }}</p>
        @endif
    </div>

    <form id="ks-form" method="POST" action="{{ $hvBase }}/khao-sat/{{ $survey->id }}/nop">
        @csrf

        @foreach($questions as $idx => $q)
            <div class="ks-card">
                <div class="ks-q-num">Câu {{ $idx + 1 }}</div>
                <div class="ks-q-text">{{ $q->noi_dung }}@if($q->required)<span class="ks-required">*</span>@endif</div>

                @if($q->frontend_type === 'single_choice')
                    @foreach($q->options_parsed ?? [] as $oi => $opt)
                        <div class="ks-option-row">
                            <input type="radio" id="q{{ $q->id }}_{{ $oi }}" name="answers[{{ $q->id }}]" value="{{ $opt }}" @if($q->required) required @endif>
                            <label for="q{{ $q->id }}_{{ $oi }}">{{ $opt }}</label>
                        </div>
                    @endforeach
                @elseif($q->frontend_type === 'multiple_choice')
                    @foreach($q->options_parsed ?? [] as $oi => $opt)
                        <div class="ks-option-row">
                            <input type="checkbox" id="q{{ $q->id }}_{{ $oi }}" name="answers[{{ $q->id }}][]" value="{{ $opt }}">
                            <label for="q{{ $q->id }}_{{ $oi }}">{{ $opt }}</label>
                        </div>
                    @endforeach
                @elseif($q->frontend_type === 'rating')
                    <div class="ks-rating" data-rating-group="{{ $q->id }}" @if($q->required) data-required="1" @endif>
                        @for($star = 1; $star <= 5; $star++)
                            <i class="fa fa-star" data-star="{{ $star }}"></i>
                        @endfor
                    </div>
                    <input type="hidden" name="answers[{{ $q->id }}]" id="rating-input-{{ $q->id }}">
                @else
                    <textarea class="ks-textarea" name="answers[{{ $q->id }}]" placeholder="Nhập câu trả lời của bạn..." @if($q->required) required @endif></textarea>
                @endif
            </div>
        @endforeach

        <div class="ks-footer">
            <span style="font-size:12px;color:#94a3b8"><span class="ks-required">*</span> Câu hỏi bắt buộc</span>
            <button type="submit" class="btn-submit"><i class="fa fa-paper-plane"></i> Gửi phản hồi</button>
        </div>
    </form>
</div>

<div class="ks-toast" id="ks-toast"></div>
@endsection

@section('scripts')
<script>
    document.querySelectorAll('.ks-rating').forEach((group) => {
        const stars = group.querySelectorAll('i');
        const groupId = group.dataset.ratingGroup;
        const input = document.getElementById('rating-input-' + groupId);

        stars.forEach((star) => {
            star.addEventListener('click', () => {
                const value = star.dataset.star;
                input.value = value;
                stars.forEach((s) => s.classList.toggle('active', s.dataset.star <= value));
            });
        });
    });

    document.getElementById('ks-form')?.addEventListener('submit', function (e) {
        const firstInvalid = this.querySelector(':invalid');
        let firstMissingRating = null;

        document.querySelectorAll('.ks-rating[data-required="1"]').forEach((group) => {
            const groupId = group.dataset.ratingGroup;
            const input = document.getElementById('rating-input-' + groupId);

            if (!input.value && !firstMissingRating) {
                firstMissingRating = group;
            }
        });

        if (firstInvalid || firstMissingRating) {
            e.preventDefault();
            const toast = document.getElementById('ks-toast');
            toast.textContent = 'Vui lòng trả lời đầy đủ các câu hỏi bắt buộc.';
            toast.classList.add('show');
            setTimeout(() => toast.classList.remove('show'), 3000);
            (firstInvalid || firstMissingRating).closest('.ks-card')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });
</script>
@endsection
