<style>
    .cpd-faq-card{padding:20px}
    .cpd-faq-heading{margin:0 0 16px;font-size:16px;font-weight:800;color:#0f172a;display:flex;align-items:center;gap:8px}
    .cpd-faq-search-wrap{margin-bottom:16px}
    .cpd-faq-search{width:100%;padding:12px 16px 12px 42px;border:1.5px solid #e2e8f0;border-radius:12px;font-size:14px;color:#0f172a;background:#fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%2364748b' viewBox='0 0 16 16'%3E%3Cpath d='M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85zm-5.242 1.156a5 5 0 1 1 0-10 5 5 0 0 1 0 10z'/%3E%3C/svg%3E") no-repeat 14px center;transition:border-color .2s,box-shadow .2s;box-sizing:border-box}
    .cpd-faq-search:focus{outline:none;border-color:#3b82f6;box-shadow:0 0 0 3px rgba(59,130,246,.12)}
    .cpd-faq-item{margin-bottom:12px;border:1.5px solid #e2e8f0;border-radius:14px;overflow:hidden;background:#fff;transition:border-color .2s,box-shadow .2s}
    .cpd-faq-item:hover{border-color:#cbd5e1;box-shadow:0 4px 14px rgba(15,23,42,.03)}
    .cpd-faq-item.{{ $faqOpenClass }}{border-color:#3b82f6;box-shadow:0 4px 16px rgba(59,130,246,.08)}
    .cpd-faq-header{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:16px 20px;background:#f8fafc;cursor:pointer;user-select:none;transition:background .15s}
    .cpd-faq-header:hover{background:#f1f5f9}
    .cpd-faq-item.{{ $faqOpenClass }} .cpd-faq-header{background:#eff6ff}
    .cpd-faq-question{font-size:15px;font-weight:700;color:#0f172a;line-height:1.5}
    .cpd-faq-arrow{width:24px;height:24px;border-radius:50%;background:#dbeafe;display:flex;align-items:center;justify-content:center;font-size:12px;color:#2563eb;flex-shrink:0;transition:transform .25s,background .2s,color .2s}
    .cpd-faq-item.{{ $faqOpenClass }} .cpd-faq-arrow{transform:rotate(180deg);background:#2563eb;color:#fff}
    .cpd-faq-body{display:grid;grid-template-rows:0fr;transition:grid-template-rows .3s ease}
    .cpd-faq-item.{{ $faqOpenClass }} .cpd-faq-body{grid-template-rows:1fr}
    .cpd-faq-body-inner{overflow:hidden}
    .cpd-faq-answer{padding:0 20px 20px;color:#334155;font-size:14px;line-height:1.75;font-weight:500;border-top:1px solid #e2e8f0}
    .cpd-faq-item.{{ $faqOpenClass }} .cpd-faq-answer{padding-top:16px}
    .cpd-faq-empty,.cpd-faq-search-empty{text-align:center;padding:32px 16px;color:#64748b;font-size:14px}
    .cpd-faq-search-empty{display:none}
    .cpd-faq-search-empty.{{ $faqSearchEmptyShowClass }}{display:block}
</style>

<div class="cpd-card cpd-faq-card">
    <h4 class="cpd-faq-heading">{{ $faqTabIcon }} {{ $faqTitle }}</h4>

    @if($faqHasItems)
        <div class="cpd-faq-search-wrap">
            <input
                type="search"
                id="cpdFaqSearch"
                class="cpd-faq-search"
                placeholder="{{ $faqSearchPlaceholder }}"
                autocomplete="off"
            >
        </div>

        <div id="cpdFaqList">
            @foreach($faqItems as $faqItem)
                <div
                    class="cpd-faq-item"
                    data-faq-id="{{ $faqItem['id'] }}"
                    data-faq-search="{{ $faqItem['searchText'] }}"
                >
                    <div class="cpd-faq-header" onclick="this.parentElement.classList.toggle('{{ $faqOpenClass }}')">
                        <div class="cpd-faq-question">{{ $faqItem['question'] }}</div>
                        <div class="cpd-faq-arrow"><i class="fa fa-chevron-down"></i></div>
                    </div>
                    <div class="cpd-faq-body">
                        <div class="cpd-faq-body-inner">
                            <div class="cpd-faq-answer">{!! $faqItem['answerHtml'] !!}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div id="cpdFaqSearchEmpty" class="cpd-faq-search-empty">{{ $faqSearchEmptyMessage }}</div>
    @else
        <div class="cpd-faq-empty">{{ $faqEmptyMessage }}</div>
    @endif
</div>

@if($faqHasItems)
    <script>
        (function () {
            const searchInput = document.getElementById('cpdFaqSearch');
            const faqItems = document.querySelectorAll('#cpdFaqList .cpd-faq-item');
            const searchEmpty = document.getElementById('cpdFaqSearchEmpty');
            const openClass = @json($faqOpenClass);
            const showClass = @json($faqSearchEmptyShowClass);

            if (!searchInput || !faqItems.length || !searchEmpty) {
                return;
            }

            searchInput.addEventListener('input', function () {
                const keyword = searchInput.value.trim().toLowerCase();
                let visibleCount = 0;

                faqItems.forEach(function (item) {
                    const searchText = item.getAttribute('data-faq-search') || '';
                    const matched = keyword === '' || searchText.indexOf(keyword) !== -1;

                    item.style.display = matched ? '' : 'none';

                    if (!matched) {
                        item.classList.remove(openClass);
                    }

                    if (matched) {
                        visibleCount++;
                    }
                });

                searchEmpty.classList.toggle(showClass, keyword !== '' && visibleCount === 0);
            });
        })();
    </script>
@endif
