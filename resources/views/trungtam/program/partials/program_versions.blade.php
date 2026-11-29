<style>
    .pvh-history { overflow-x: auto; overflow-y: hidden; max-width: 100%; -webkit-overflow-scrolling: touch; }
    .pvh-history table { width: 100%; min-width: 1040px; border-collapse: collapse; }
    .pvh-history th, .pvh-history td { padding: 13px 16px; border-bottom: 1px solid #e9eef5; text-align: left; }
    .pvh-history th { background: #f8fafc; color: #64748b; font-size: 12px; font-weight: 700; }
    .pvh-history td { color: #334155; font-size: 13px; white-space: nowrap; }
    .pvh-history tr.is-selected { background: #fff7f5; }
    .pvh-history .pvh-current { color: var(--primary-color, #1E3A8A); font-weight: 700; }
    .pvh-history .pvh-latest { color: #1d4ed8; font-weight: 700; }
    .pvh-actions { display: flex; align-items: center; gap: 8px; white-space: nowrap; }
    .pvh-actions form { margin: 0; }
    .pvh-open { display: inline-flex; align-items: center; gap: 6px; margin: 0; padding: 7px 11px; border: 1px solid #e0bcb8; border-radius: 8px; color: var(--primary-color, #1E3A8A); font-size: 12px; font-weight: 700; text-decoration: none; white-space: nowrap; }
    .pvh-open:hover { background: #fff0ed; color: var(--primary-dark, #172554); text-decoration: none; }
    .pvh-restore { background: var(--primary-color, #1E3A8A); color: #fff; cursor: pointer; }
    .pvh-restore:hover { background: var(--primary-dark, #172554); color: #fff; }
</style>

<div class="cpd-card" style="padding: 0; overflow: hidden;">
    <div style="padding: 18px 22px; border-bottom: 1px solid #e9eef5;">
        <h4 style="margin: 0; font-size: 15px; font-weight: 800; color: #1e293b;"><i class="fa fa-history" aria-hidden="true"></i> Lịch sử phiên bản chương trình</h4>
        <p style="margin: 5px 0 0; color: #64748b; font-size: 12px;">Chọn “Xem cấu trúc” để mở bản lưu trên trang riêng, không thay đổi chương trình hiện tại.</p>
    </div>
    @if($programRevisionRows)
        <div class="pvh-history">
            <table>
                <thead><tr><th>Phiên bản</th><th>Tên chương trình lúc lưu</th><th>Ngày lưu</th><th>Người lưu</th><th>Thao tác</th></tr></thead>
                <tbody>
                    @foreach($programRevisionRows as $row)
                        <tr class="{{ $row['isSelected'] ? 'is-selected' : '' }}">
                            <td>
                                <strong>v{{ $row['number'] }}</strong>
                                @if($row['isCurrent'])<span class="pvh-current">· Đang sử dụng</span>@endif
                                @if($row['isLatest'])<span class="pvh-latest">· Phiên bản mới nhất</span>@endif
                            </td>
                            <td>{{ $row['title'] }}</td>
                            <td>{{ $row['savedAt'] }}</td>
                            <td>{{ $row['savedBy'] }}</td>
                            <td>
                                <div class="pvh-actions">
                                    <a class="pvh-open" href="{{ route('ad.center.program_version.show_revision', ['programId' => $program->id, 'revisionId' => $row['id']]) }}"><i class="fa fa-eye" aria-hidden="true"></i> Xem cấu trúc</a>
                                    @if($row['isCurrent'])
                                        <a class="pvh-open" href="{{ route('ad.center.program_version.synchronize', ['programId' => $program->id, 'revisionId' => $row['id']]) }}"><i class="fa fa-refresh" aria-hidden="true"></i> Đồng bộ lớp</a>
                                    @else
                                        <form method="POST" action="{{ route('ad.center.program_version.restore', ['programId' => $program->id, 'revisionId' => $row['id']]) }}" class="pvh-restore-form">
                                            @csrf
                                            <input type="hidden" name="expected_current_revision_id" value="{{ $program->current_revision_id }}">
                                            <button type="button" class="pvh-open pvh-restore" data-revision-number="{{ $row['number'] }}"><i class="fa fa-history" aria-hidden="true"></i> Áp dụng</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="pvh-empty" style="padding: 30px; text-align: center; color: #64748b;">Chưa có phiên bản. Với chương trình cũ, lần lưu tiếp theo sẽ tạo phiên bản v1.</div>
    @endif
</div>

@if($programRevisionPagination->hasPages())
    <x-center.pagination :paginator="$programRevisionPagination" :query="request()->query()" item-label="phiên bản" />
@endif

<x-center.confirm-modal
    id="programRevisionRestoreFromDetailModal"
    type="warning"
    title="Áp dụng phiên bản cũ"
    message="Chương trình sẽ quay về phiên bản đã chọn. Các lớp chưa thay đổi cho đến khi bạn đồng bộ."
    confirmText="Áp dụng phiên bản"
    cancelText="Hủy"
/>

<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.pvh-restore').forEach((button) => {
        button.addEventListener('click', () => {
            const form = button.closest('.pvh-restore-form');
            const revisionNumber = button.dataset.revisionNumber;

            window.centerConfirmModal('programRevisionRestoreFromDetailModal', {
                message: `Chuyển chương trình về v${revisionNumber}? Các lớp chỉ thay đổi sau khi được chọn và đồng bộ.`,
            }).then((confirmed) => {
                if (confirmed) {
                    form?.submit();
                }
            });
        });
    });
});
</script>
