<x-center.form-modal id="bbbPublicModal" title="Link khách · BigBlueButton" icon="fa-link" description="Khách nhập tên và kiểm tra thiết bị, không cần đăng nhập LMS." onClose="closeBbbPublicAccess">
    <div class="bbb-public-body">
        <label class="bbb-public-label" for="bbbPublicUrl">Link chia sẻ của buổi học</label>
        <div class="bbb-public-link">
            <input id="bbbPublicUrl" type="text" readonly dir="ltr" aria-describedby="bbbPublicStatus" placeholder="Link khách chưa khả dụng">
            <x-center.form-button id="bbbPublicCopy" variant="primary" disabled>
                <i class="fa fa-copy" aria-hidden="true"></i> Sao chép
            </x-center.form-button>
        </div>
        <div class="bbb-public-notice">
            <i class="fa fa-info-circle" aria-hidden="true"></i>
            <p id="bbbPublicStatus" role="status" aria-live="polite"></p>
        </div>
    </div>
    <div class="bbb-public-footer">
        <x-center.form-button :href="route('ad.center.lhp.edit', $lhp->id)">
            <i class="fa fa-cog" aria-hidden="true"></i> Thiết lập lớp
        </x-center.form-button>
        <x-center.form-button onclick="closeBbbPublicAccess()">Đóng</x-center.form-button>
    </div>
</x-center.form-modal>
<style>
    #bbbPublicModal .center-form-modal-card {
        max-width: 560px;
    }

    #bbbPublicModal .bbb-public-body {
        min-height: 0;
        overflow-y: auto;
        padding: 18px 20px;
    }

    #bbbPublicModal .bbb-public-label {
        display: block;
        margin: 0 0 8px;
        color: #334155;
        font-size: 13px;
        font-weight: 600;
    }

    #bbbPublicModal .bbb-public-link {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        gap: 8px;
    }

    #bbbPublicUrl {
        box-sizing: border-box;
        width: 100%;
        min-width: 0;
        min-height: 40px;
        padding: 0 12px;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        background: #f8fafc;
        color: #334155;
        font: inherit;
        font-size: 13px;
    }

    #bbbPublicUrl:not(:focus) {
        text-overflow: ellipsis;
    }

    #bbbPublicModal .bbb-public-notice {
        display: flex;
        align-items: baseline;
        gap: 8px;
        margin-top: 12px;
        padding: 9px 12px;
        border-radius: 9px;
        background: #f1f5f9;
        color: #475569;
        font-size: 12px;
        line-height: 1.5;
    }

    #bbbPublicStatus {
        margin: 0;
        overflow-wrap: anywhere;
    }

    #bbbPublicModal .bbb-public-footer {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px;
        padding: 12px 20px;
        border-top: 1px solid #eef2f7;
        background: #fbfdff;
    }

    @media (max-width: 767px) {
        #bbbPublicModal .bbb-public-body,
        #bbbPublicModal .bbb-public-footer {
            padding-inline: 16px;
        }
    }

    @media (max-width: 440px) {
        #bbbPublicModal .bbb-public-link {
            grid-template-columns: minmax(0, 1fr);
        }
    }
</style>
<script>
(() => {
    const modal = document.getElementById('bbbPublicModal');
    const url = document.getElementById('bbbPublicUrl');
    const status = document.getElementById('bbbPublicStatus');
    const copy = document.getElementById('bbbPublicCopy');
    let opener = null;
    let activeRequest = null;
    window.closeBbbPublicAccess = () => {
        activeRequest?.abort();
        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
        opener?.focus();
    };
    document.addEventListener('click', async (event) => {
        const button = event.target.closest('.js-bbb-public-access');
        if (!button) return;
        activeRequest?.abort();
        const controller = new AbortController();
        activeRequest = controller;
        const timeout = setTimeout(() => controller.abort(), 30000);
        opener = button;
        url.value = ''; copy.disabled = true;
        status.textContent = 'Đang lấy link khách…';
        modal.classList.add('show'); modal.setAttribute('aria-hidden', 'false');
        modal.querySelector('[role=dialog]').focus();
        try {
            const response = await fetch(button.dataset.settingsUrl, {
                credentials:'same-origin', cache:'no-store', signal:controller.signal,
                headers:{'Accept':'application/json'}
            });
            const data = await response.json().catch(() => ({}));
            if (!response.ok) throw new Error(data.message || 'Không lấy được link. Vui lòng thử lại.');
            if (activeRequest !== controller) return;
            url.value = data.closed ? '' : data.url || '';
            copy.disabled = !url.value;
            status.textContent = data.closed ? 'Buổi học đã kết thúc.' : !data.enabled
                ? 'Bật cho phép khách trong phần cấu hình BBB khi sửa lớp để lấy link.'
                : data.guest_policy === 'ASK_MODERATOR' ? 'Khách chờ giảng viên duyệt. Link đóng khi hết giờ học.' : 'Khách vào ngay, không cần duyệt. Link đóng khi hết giờ học.';
        } catch (error) {
            if (activeRequest === controller && modal.classList.contains('show')) status.textContent = error.name === 'AbortError' ? 'Kết nối quá lâu. Vui lòng thử lại.' : error.message;
        } finally { clearTimeout(timeout); }
    });
    copy.addEventListener('click', async () => {
        if (!url.value) return;
        try { await navigator.clipboard.writeText(url.value); status.textContent = 'Đã sao chép link.'; }
        catch (_) { url.focus(); url.select(); status.textContent = 'Chọn và sao chép link trong ô trên.'; }
    });
    modal.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') window.closeBbbPublicAccess();
        if (event.key !== 'Tab') return;
        const controls = [...modal.querySelectorAll('button, input, a[href]')].filter(el => !el.disabled && el.getClientRects().length);
        const first = controls[0], last = controls[controls.length - 1];
        if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
        else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
    });
})();
</script>
