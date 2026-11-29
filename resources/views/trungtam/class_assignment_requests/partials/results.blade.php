<div id="carResultsContainer">
    @if($requests->isEmpty())
        <x-center.empty-state
            id="noResultFound"
            icon="fa-inbox"
            title="Không có yêu cầu xếp lớp nào phù hợp"
            description="Thử thay đổi điều kiện lọc hoặc nhấn 'Đồng bộ yêu cầu' để quét từ các đơn hàng mới."
            style="display:block;"
        />
    @else
        <div class="center-data-table-panel">
            <div class="center-data-table-panel-head">
                <div>
                    <strong class="center-data-table-panel-title">Danh sách yêu cầu chờ xếp lớp</strong>
                    <span class="center-data-table-panel-meta">Hiển thị {{ number_format($requests->total()) }} yêu cầu theo bộ lọc</span>
                </div>
            </div>

            <div class="center-data-table-scroll-hint" id="carScrollHint">
                <i class="fa fa-arrows-h" aria-hidden="true"></i> Cuộn ngang để xem toàn bộ thông tin bảng
            </div>

            <x-center.data-table min-width="1500" layout="auto" label="Danh sách yêu cầu xếp lớp" table-class="car-table">
                <x-slot:head>
                    <tr>
                        <th style="width:50px;text-align:center;white-space:nowrap">#</th>
                        <th style="width:200px;min-width:170px">Học viên</th>
                        <th style="width:210px;min-width:170px">Khóa học</th>
                        <th style="width:140px;min-width:120px;text-align:center">Mã đơn/đăng ký</th>
                        <th style="width:120px;min-width:110px;text-align:center">Trạng thái</th>
                        <th style="width:420px;min-width:420px">Ghi chú</th>
                        <th style="width:120px;min-width:105px;text-align:center;white-space:nowrap">Ngày tạo</th>
                        <th style="width:300px;min-width:260px;text-align:center">Thao tác</th>
                    </tr>
                </x-slot:head>

                @foreach($requests as $index => $requestItem)
                    <tr id="car-row-{{ $requestItem->id }}" data-row-id="{{ $requestItem->id }}">
                        <td style="text-align:center;color:#64748b;font-weight:600;white-space:nowrap">
                            {{ $requests->firstItem() + $index }}
                        </td>
                        <td class="car-student-cell">
                            <div class="car-student-name">{{ $requestItem->student_name ?: $requestItem->masv }}</div>
                            <div class="center-data-inline" style="margin-top:3px">
                                <x-center.student-code :code="$requestItem->masv" />
                            </div>
                            @if($requestItem->email || $requestItem->phone)
                                <div style="margin-top:4px;display:flex;flex-direction:column;gap:2px">
                                    @if($requestItem->email)
                                        <div class="center-data-cell-sub" style="margin-top:0" title="Email">
                                            <i class="fa fa-envelope-o" aria-hidden="true"></i> {{ $requestItem->email }}
                                        </div>
                                    @endif
                                    @if($requestItem->phone)
                                        <div class="center-data-cell-sub" style="margin-top:0" title="Số điện thoại">
                                            <i class="fa fa-phone" aria-hidden="true"></i> {{ $requestItem->phone }}
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </td>
                        <td class="car-course-cell">
                            <div class="car-course-name">{{ $requestItem->course_name ?: ('Khóa học #' . $requestItem->khoa_hoc_id) }}</div>
                        </td>
                        <td style="text-align:center">
                            @if($requestItem->order_code || $requestItem->order_code_from_order)
                                <x-center.student-code :code="$requestItem->order_code ?: $requestItem->order_code_from_order" />
                            @else
                                <span class="text-muted" style="font-size:12px">Miễn phí</span>
                            @endif
                        </td>
                        <td style="text-align:center">
                            <span class="rpt-badge {{ $requestItem->status_badge_class }}" id="badge-{{ $requestItem->id }}">
                                @if($requestItem->status_code === 'assigned')
                                    <i class="fa fa-check-circle" aria-hidden="true"></i>
                                @elseif($requestItem->status_code === 'processing')
                                    <i class="fa fa-spinner fa-spin" aria-hidden="true"></i>
                                @elseif($requestItem->status_code === 'cancelled')
                                    <i class="fa fa-times-circle" aria-hidden="true"></i>
                                @else
                                    <i class="fa fa-clock-o" aria-hidden="true"></i>
                                @endif
                                {{ $requestItem->status_label }}
                            </span>
                        </td>
                        <td class="car-note-cell">
                            {{ $requestItem->note ?: '—' }}
                        </td>
                        <td style="text-align:center;font-size:12px;color:#64748b;white-space:nowrap">
                            <i class="fa fa-calendar-o" aria-hidden="true" style="color:#94a3b8"></i> {{ $requestItem->created_at }}
                        </td>
                        <td style="text-align:center">
                            <div id="action-box-{{ $requestItem->id }}" class="car-action-box">
                                @if($requestItem->can_assign)
                                    @if($requestItem->available_classes->isNotEmpty())
                                        <form class="car-assign-form" method="POST" action="{{ route('ad.center.class_assignment_requests.assign_existing', $requestItem->id) }}">
                                            @csrf
                                            <div class="car-assign-controls">
                                                <x-center.form-select
                                                    id="center_lhp_select_{{ $requestItem->id }}"
                                                    name="center_lhp_id"
                                                    :options="$requestItem->class_select_options"
                                                    selected=""
                                                    placeholder="-- Chọn lớp hiện có --"
                                                    class="car-form-select"
                                                    required
                                                />
                                                <div class="car-assign-buttons">
                                                    <a href="{{ route('ad.center.lhp.create', ['assignment_request_id' => $requestItem->id]) }}" class="car-btn-create" title="Tạo lớp mới cho học viên này">
                                                        <i class="fa fa-plus" aria-hidden="true"></i> Tạo lớp mới
                                                    </a>
                                                    <button type="submit" class="car-btn-assign" title="Xếp học viên vào lớp đã chọn">
                                                        <i class="fa fa-check" aria-hidden="true"></i> Xếp
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    @else
                                        <div class="car-assign-controls">
                                            <span style="font-size:11.5px;color:#94a3b8;font-style:italic;text-align:center">Chưa có lớp khả dụng</span>
                                            <a href="{{ route('ad.center.lhp.create', ['assignment_request_id' => $requestItem->id]) }}" class="car-btn-create car-btn-create--primary" title="Tạo lớp mới cho học viên này">
                                                <i class="fa fa-plus" aria-hidden="true"></i> Tạo lớp mới
                                            </a>
                                        </div>
                                    @endif
                                @elseif($requestItem->assigned_class_id)
                                    <span class="rpt-badge rpt-badge-green">Lớp #{{ $requestItem->assigned_class_id }}</span>
                                @else
                                    <span class="text-muted" style="font-size:12px">Không có thao tác</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-center.data-table>
        </div>

        <x-center.pagination
            :paginator="$requests"
            :query="collect(request()->query())->except('ajax')->all()"
            item-label="yêu cầu"
        />
    @endif
</div>
