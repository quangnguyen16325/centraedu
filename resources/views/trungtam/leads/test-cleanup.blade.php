@extends('trungtam.center_admin_master')
@section('title', 'Dọn hồ sơ thi thử test')

@section('content')
    <div class="container-fluid py-3">
        <section class="card">
            <div class="card-body">
                <h1 class="h4">Dọn hồ sơ thi thử test</h1>
                @error('test_cleanup')
                    <p class="alert alert-warning" role="alert">{{ $message }}</p>
                @enderror
                @if($blockedLeads)
                    <div class="alert alert-warning">
                        <strong>{{ count($blockedLeads) }} hồ sơ được bỏ qua</strong>
                        <ul class="mb-0">
                            @foreach($blockedLeads as $leadId => $reason)
                                <li>#{{ $leadId }} · {{ $reason }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @if($leadCount > 0)
                    <p>{{ $leadCount }} hồ sơ đủ điều kiện · {{ $attemptCount }} lượt thi thử</p>
                    <p>Chọn hồ sơ cần dọn. Hệ thống sẽ sao lưu các hồ sơ và lượt thi đã chọn trước khi xóa.</p>
                    @error('lead_ids')
                        <p class="alert alert-warning" role="alert">{{ $message }}</p>
                    @enderror
                    <form method="post" action="{{ route('center.leads.test_cleanup.execute') }}" id="testLeadCleanupForm">
                        @csrf
                        <input type="hidden" name="preview_fingerprint" value="{{ $previewFingerprint }}">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th scope="col">
                                            <label class="mb-0">
                                                <input type="checkbox" id="testLeadSelectAll"> Chọn tất cả
                                            </label>
                                        </th>
                                        <th scope="col">Lead ID</th>
                                        <th scope="col">Họ tên</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Lượt thi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($leads as $lead)
                                        <tr>
                                            <td>
                                                <input type="checkbox" name="lead_ids[]" value="{{ $lead->id }}"
                                                    data-attempt-count="{{ $attemptCounts->get($lead->id, 0) }}"
                                                    aria-label="Chọn hồ sơ {{ $lead->id }} {{ $lead->ho_ten }}">
                                            </td>
                                            <td>{{ $lead->id }}</td>
                                            <td>{{ $lead->ho_ten }}</td>
                                            <td>{{ $lead->email }}</td>
                                            <td>{{ $attemptCounts->get($lead->id, 0) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <p id="testLeadSelectionStatus" role="status">Chưa chọn hồ sơ nào.</p>
                        <a href="{{ $cleanupBackUrl }}" class="btn btn-default">Quay lại</a>
                        <button type="submit" class="btn btn-danger" disabled>Xóa tài khoản đã chọn</button>
                    </form>
                @else
                    <p>Không còn hồ sơ nào đủ điều kiện xóa trong danh sách này.</p>
                    <a href="{{ $cleanupBackUrl }}" class="btn btn-default">Quay lại</a>
                @endif
            </div>
        </section>
    </div>
    @if($leadCount > 0)
        <x-center.confirm-modal id="testLeadCleanupConfirm" title="Xác nhận dọn dữ liệu test"
            confirm-text="Xác nhận xóa" />
        <script>
            (() => {
                const form = document.getElementById('testLeadCleanupForm');
                const selectAll = document.getElementById('testLeadSelectAll');
                const status = document.getElementById('testLeadSelectionStatus');
                const submit = form.querySelector('button[type="submit"]');
                const rows = Array.from(form.querySelectorAll('input[name="lead_ids[]"]'));
                const selectedRows = () => rows.filter(row => row.checked);
                const totalAttempts = selected => selected.reduce((total, row) => total + Number(row.dataset.attemptCount), 0);
                let confirming = false;

                const sync = () => {
                    const selected = selectedRows();
                    selectAll.checked = selected.length === rows.length;
                    selectAll.indeterminate = selected.length > 0 && !selectAll.checked;
                    submit.disabled = confirming || selected.length === 0;
                    status.textContent = selected.length
                        ? `Đã chọn ${selected.length} hồ sơ · ${totalAttempts(selected)} lượt thi thử`
                        : 'Chưa chọn hồ sơ nào.';
                };

                form.addEventListener('change', event => {
                    if (event.target === selectAll) {
                        rows.forEach(row => { row.checked = selectAll.checked; });
                    }
                    sync();
                });

                form.addEventListener('submit', async event => {
                    event.preventDefault();
                    const selected = selectedRows();
                    if (confirming || !selected.length) {
                        return;
                    }

                    confirming = true;
                    sync();
                    const confirmed = await window.centerConfirmModal('testLeadCleanupConfirm', {
                        message: `Xóa vĩnh viễn ${selected.length} hồ sơ và ${totalAttempts(selected)} lượt thi thử đã chọn trên Kotora?`,
                    });
                    const current = selectedRows();
                    if (confirmed && current.length === selected.length && selected.every(row => row.checked)) {
                        form.submit();
                        return;
                    }

                    confirming = false;
                    sync();
                });
                sync();
            })();
        </script>
    @endif
@endsection
