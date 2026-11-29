@extends("trungtam.center_admin_master")
@section("title", "Trợ lý AI & Kho tri thức RAG")
@section("content")
@php
    $statItems = [
        [
            'label' => 'Tài liệu PDF đã lập chỉ mục',
            'count' => $stats['indexed_docs'] . ' / ' . count($documents),
            'icon' => 'fa-file-pdf-o',
            'type' => 'primary',
        ],
        [
            'label' => 'Đoạn tri thức (RAG Chunks)',
            'count' => $stats['total_chunks'],
            'icon' => 'fa-cubes',
            'type' => 'success',
        ],
        [
            'label' => 'Câu hỏi học viên đã hỏi AI',
            'count' => $stats['total_questions'],
            'icon' => 'fa-comments-o',
            'type' => 'info',
        ],
        [
            'label' => 'Bài Quiz đã AI phân tích',
            'count' => $stats['total_quiz_analyses'],
            'icon' => 'fa-magic',
            'type' => 'warning',
        ],
    ];

    $providerOptions = [];
    foreach ($providers as $key => $meta) {
        $providerOptions[] = [
            'value' => $key,
            'label' => $meta['label'] ?? strtoupper($key),
        ];
    }
@endphp

<style>
.ai-adm-page {
    font-family: 'Be Vietnam Pro', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
}
.ai-adm-grid {
    display: grid;
    grid-template-columns: minmax(340px, 420px) minmax(0, 1fr);
    gap: 18px;
    align-items: start;
}
.ai-adm-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
}
.ai-adm-card-head {
    padding: 15px 20px;
    border-bottom: 1px solid #F1F5F9;
    background: #F8FAFC;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
}
.ai-adm-card-head h4 {
    margin: 0;
    font-size: 14.5px;
    font-weight: 700;
    color: #0F172A;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.ai-adm-card-head h4 i {
    color: #1E3A8A;
}
.ai-adm-card-body {
    padding: 18px 20px;
}
.ai-adm-field {
    margin-bottom: 14px;
}
.ai-adm-field label {
    display: block;
    font-size: 12.2px;
    font-weight: 600;
    color: #334155;
    margin-bottom: 6px;
}
.ai-adm-input {
    width: 100%;
    height: 40px;
    padding: 0 12px;
    border: 1px solid #CBD5E1;
    border-radius: 10px;
    background: #FFFFFF;
    color: #0F172A;
    font-size: 13px;
    font-weight: 500;
    outline: none;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
.ai-adm-input:focus {
    border-color: #2563EB;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
}
.ai-adm-help {
    font-size: 11.5px;
    color: #64748B;
    margin-top: 5px;
    line-height: 1.45;
}
.ai-adm-status {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 11px 14px;
    border-radius: 11px;
    margin-bottom: 16px;
    font-size: 12.5px;
    font-weight: 600;
    background: #EFF6FF;
    color: #1E3A8A;
    border: 1px solid #BFDBFE;
}
.ai-adm-status.is-live {
    background: #ECFDF5;
    color: #065F46;
    border-color: #A7F3D0;
}
.ai-adm-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    margin-top: 16px;
}
.ai-adm-actions .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    height: 38px;
    padding: 0 15px;
    line-height: 1;
}
.ai-adm-test-out {
    display: none;
    margin-top: 12px;
    padding: 10px 12px;
    border-radius: 10px;
    font-size: 12.5px;
    line-height: 1.5;
}
.ai-adm-test-out.is-loading {
    display: block;
    background: #EFF6FF;
    color: #1E3A8A;
    border: 1px solid #BFDBFE;
}
.ai-adm-test-out.is-ok {
    display: block;
    background: #ECFDF5;
    color: #065F46;
    border: 1px solid #A7F3D0;
}
.ai-adm-test-out.is-err {
    display: block;
    background: #FEF2F2;
    color: #991B1B;
    border: 1px solid #FECACA;
}
.ai-adm-table {
    width: 100%;
    border-collapse: collapse;
}
.ai-adm-table th {
    padding: 11px 14px;
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    color: #475569;
    background: #F8FAFC;
    border-bottom: 1px solid #E2E8F0;
    text-align: left;
}
.ai-adm-table td {
    padding: 13px 14px;
    font-size: 13px;
    color: #0F172A;
    border-bottom: 1px solid #F1F5F9;
    vertical-align: middle;
}
.ai-adm-table tr:last-child td {
    border-bottom: 0;
}
.ai-adm-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 3px 10px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 700;
    white-space: nowrap;
}
.ai-adm-pill--ok {
    background: #ECFDF5;
    color: #065F46;
    border: 1px solid #A7F3D0;
}
.ai-adm-pill--warn {
    background: #FFFBEB;
    color: #92400E;
    border: 1px solid #FDE68A;
}
.ai-adm-sync-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 32px;
    padding: 0 12px;
    border-radius: 8px;
    border: 1px solid #CBD5E1;
    background: #FFFFFF;
    color: #1E3A8A;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.15s ease;
    white-space: nowrap;
}
.ai-adm-sync-btn:hover {
    background: #EFF6FF;
    border-color: #93C5FD;
}

@media (max-width: 1100px) {
    .ai-adm-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="col-md-12 ai-adm-page">
    <x-center.page-header
        title="Trợ lý AI & Kho tri thức RAG"
        description="Quản lý mô hình LLM (Groq / Gemini / OpenRouter / Ollama) và đồng bộ chỉ mục tài liệu PDF phục vụ AI Tutor & Phân tích lỗi sai Quiz"
        icon="fa-magic"
        :badge="$effectiveConfig['has_api_key'] ? strtoupper($effectiveConfig['provider']) . ' Live' : 'RAG Nội bộ'"
    >
        <x-slot name="actions">
            <form method="POST" action="{{ route('ad.center.ai.reindex') }}" style="margin:0;">
                @csrf
                <button type="submit" class="center-page-header-btn center-page-header-btn--primary">
                    <i class="fa fa-refresh" aria-hidden="true"></i>
                    <span>Đồng bộ toàn bộ PDF</span>
                </button>
            </form>
        </x-slot>
    </x-center.page-header>

    @if(session('success'))
        <div class="alert alert-success" style="border-radius:12px;">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger" style="border-radius:12px;">{{ session('error') }}</div>
    @endif

    <x-center.stat-cards :items="$statItems" />

    <div class="ai-adm-grid">
        {{-- Provider Config Card --}}
        <section class="ai-adm-card">
            <div class="ai-adm-card-head">
                <h4>
                    <img src="{{ asset('images/centra/ai-tutor-avatar-sm.webp') }}" alt="Centra AI" style="width:24px;height:24px;border-radius:50%;object-fit:cover;border:1px solid #BFDBFE;">
                    Cấu hình nhà cung cấp AI
                </h4>
            </div>
            <div class="ai-adm-card-body">
                <div class="ai-adm-status {{ $effectiveConfig['has_api_key'] ? 'is-live' : '' }}">
                    <span>
                        <i class="fa {{ $effectiveConfig['has_api_key'] ? 'fa-check-circle' : 'fa-info-circle' }}" aria-hidden="true"></i>
                        {{ $effectiveConfig['has_api_key'] ? 'Đang kích hoạt LLM: ' . strtoupper($effectiveConfig['provider']) : 'Đang chạy RAG Nội bộ (chưa gắn API Key)' }}
                    </span>
                    <span style="font-size:11.5px;opacity:0.85;">{{ $effectiveConfig['model'] }}</span>
                </div>

                <form method="POST" action="{{ route('ad.center.ai.settings') }}">
                    @csrf
                    <div class="ai-adm-field">
                        <x-center.form-select
                            id="aiProviderSelect"
                            name="provider"
                            label="Nhà cung cấp LLM"
                            :options="$providerOptions"
                            :selected="$effectiveConfig['provider']"
                            :show-placeholder="false"
                        />
                    </div>

                    <div class="ai-adm-field">
                        <label for="aiModelInput">Mô hình (Model ID)</label>
                        <input id="aiModelInput" type="text" name="model" class="ai-adm-input"
                               value="{{ $effectiveConfig['model'] }}"
                               placeholder="vd: openai/gpt-oss-120b, qwen/qwen3.8-27b hoặc gemini-2.0-flash">
                        <div class="ai-adm-help">Để trống sẽ tự dùng mô hình mặc định tối ưu của nhà cung cấp đã chọn.</div>
                    </div>

                    <div class="ai-adm-field">
                        <label for="aiApiKeyInput">API Key {{ $effectiveConfig['has_api_key'] && $effectiveConfig['provider'] !== 'ollama' ? '(Đã lưu — để trống nếu giữ nguyên)' : '' }}</label>
                        <input id="aiApiKeyInput" type="password" name="api_key" class="ai-adm-input"
                               placeholder="{{ $effectiveConfig['has_api_key'] ? '••••••••••••••••••••••••' : 'Dán API Key Groq / Gemini / OpenRouter...' }}"
                               autocomplete="new-password">
                        <div class="ai-adm-help">
                            Gợi ý miễn phí: tạo key tại <strong>console.groq.com</strong> (GPT-OSS 120B / Qwen 3.8) hoặc <strong>aistudio.google.com</strong> (Gemini 2.0 Flash).
                        </div>
                    </div>

                    <div class="ai-adm-field">
                        <label for="aiBaseUrlInput">Base URL tùy chỉnh (tùy chọn)</label>
                        <input id="aiBaseUrlInput" type="text" name="base_url" class="ai-adm-input"
                               value="{{ $effectiveConfig['base_url'] }}"
                               placeholder="https://api.groq.com/openai/v1">
                    </div>

                    @if($effectiveConfig['has_api_key'] && $effectiveConfig['provider'] !== 'ollama')
                    <label style="display:inline-flex;align-items:center;gap:7px;font-size:12.5px;color:#B91C1C;cursor:pointer;margin-bottom:4px;">
                        <input type="checkbox" name="clear_api_key" value="1" style="margin:0;">
                        <span>Xóa API Key đã lưu (quay về chế độ RAG Nội bộ)</span>
                    </label>
                    @endif

                    <div class="ai-adm-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save" aria-hidden="true"></i>
                            <span>Lưu cấu hình</span>
                        </button>
                        <button type="button" id="aiTestBtn" class="btn btn-default">
                            <i class="fa fa-plug" aria-hidden="true"></i>
                            <span>Kiểm tra kết nối</span>
                        </button>
                    </div>

                    <div id="aiTestResult" class="ai-adm-test-out"></div>
                </form>
            </div>
        </section>

        {{-- Knowledge Base PDF Table --}}
        <section class="ai-adm-card">
            <div class="ai-adm-card-head">
                <h4><i class="fa fa-database" aria-hidden="true"></i> Kho tài liệu PDF phục vụ RAG ({{ count($documents) }})</h4>
                <span style="font-size:12px;color:#64748B;">Trích xuất tự động qua <code>pdftotext</code> &amp; chia đoạn ngữ nghĩa</span>
            </div>
            <div style="overflow-x:auto;">
                <table class="ai-adm-table">
                    <thead>
                        <tr>
                            <th>Tài liệu PDF</th>
                            <th>Chương trình</th>
                            <th>Chỉ mục RAG</th>
                            <th style="text-align:right;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($documents as $doc)
                        <tr>
                            <td>
                                <div style="font-weight:700;color:#0F172A;line-height:1.35;">{{ $doc['title'] }}</div>
                                <div style="font-size:11.5px;color:#64748B;margin-top:2px;">
                                    <i class="fa fa-file-pdf-o" style="color:#DC2626;" aria-hidden="true"></i>
                                    {{ $doc['file_name'] ?: basename($doc['file_path']) }}
                                    @if($doc['file_size'] > 0)
                                        · {{ number_format($doc['file_size'] / 1024, 0) }} KB
                                    @endif
                                </div>
                            </td>
                            <td style="color:#475569;font-size:12.5px;">{{ $doc['program_name'] }}</td>
                            <td>
                                @if($doc['chunks'] > 0)
                                    <span class="ai-adm-pill ai-adm-pill--ok">
                                        <i class="fa fa-check-circle" aria-hidden="true"></i>
                                        {{ $doc['chunks'] }} đoạn tri thức
                                    </span>
                                @else
                                    <span class="ai-adm-pill ai-adm-pill--warn">
                                        <i class="fa fa-clock-o" aria-hidden="true"></i>
                                        Chưa lập chỉ mục
                                    </span>
                                @endif
                            </td>
                            <td style="text-align:right;">
                                <form method="POST" action="{{ route('ad.center.ai.reindex') }}" style="margin:0;display:inline;">
                                    @csrf
                                    <input type="hidden" name="tailieu_id" value="{{ $doc['id'] }}">
                                    <button type="submit" class="ai-adm-sync-btn">
                                        <i class="fa fa-refresh" aria-hidden="true"></i>
                                        <span>Đồng bộ</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" style="text-align:center;padding:34px;color:#64748B;">
                                Chưa có tài liệu PDF nào trong thư viện học liệu.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>

<script>
(function () {
    'use strict';

    const providersMeta = @json($providers);
    const providerSelect = document.getElementById('aiProviderSelect');
    const modelInput = document.getElementById('aiModelInput');
    const baseUrlInput = document.getElementById('aiBaseUrlInput');
    const testBtn = document.getElementById('aiTestBtn');
    const testResult = document.getElementById('aiTestResult');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

    providerSelect?.addEventListener('change', () => {
        const meta = providersMeta[providerSelect.value];
        if (!meta) return;
        if (modelInput) modelInput.value = meta.default_model || '';
        if (baseUrlInput) baseUrlInput.value = meta.base_url || '';
    });

    testBtn?.addEventListener('click', async () => {
        const originalHtml = testBtn.innerHTML;
        testBtn.disabled = true;
        testBtn.innerHTML = '<i class="fa fa-spinner fa-spin" aria-hidden="true"></i><span>Đang kiểm tra...</span>';
        testResult.className = 'ai-adm-test-out is-loading';
        testResult.textContent = 'Đang gửi yêu cầu kiểm tra kết nối tới nhà cung cấp AI...';

        try {
            const res = await fetch(@json(route('ad.center.ai.test')), {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
            });
            const json = await res.json();
            if (json.ok) {
                testResult.className = 'ai-adm-test-out is-ok';
                testResult.textContent = 'Kết nối thành công (' + json.provider.toUpperCase() + ' · ' + json.model + ' · ' + json.latency_ms + 'ms): ' + json.content;
            } else {
                testResult.className = 'ai-adm-test-out is-err';
                testResult.textContent = 'Chưa kết nối được LLM (' + (json.error || 'Kiểm tra lại API Key') + '). Hệ thống vẫn hoạt động bình thường ở chế độ RAG Nội bộ.';
            }
        } catch (err) {
            testResult.className = 'ai-adm-test-out is-err';
            testResult.textContent = 'Lỗi kiểm tra kết nối: ' + err.message;
        } finally {
            testBtn.disabled = false;
            testBtn.innerHTML = originalHtml;
        }
    });
})();
</script>
@endsection
