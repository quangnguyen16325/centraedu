@if(count($sinhvien) > 0)
    @foreach($sinhvien as $key => $item)
        <tr>
            <td><input type="checkbox" name="table_records"></td>
            <td>{{$key+1 + ($sinhvien->currentPage() - 1) * $sinhvien->perPage()}}</td>
            <td>
                <div class="sv-info">
                    <div class="sv-avatar">
                        <img src="{{ \App\Helpers\AvatarHelper::getSvAvatar($item) }}" onerror="this.src='{{ asset('images/avatar_neutral.svg') }}'">
                    </div>
                    <div>
                        <div class="sv-name">{{$item->hodem . ' ' . $item->ten}}</div>
                        <div class="sv-masv">{{$item->masv}}</div>
                    </div>
                </div>
            </td>
            <td>
                @if($item->gioitinh == 1)
                    <span class="sv-badge sv-badge-nu">Nữ</span>
                @else
                    <span class="sv-badge sv-badge-nam">Nam</span>
                @endif
            </td>
            <td>
                <div class="sv-lop">{{$item->tenlop}}</div>
                <div class="sv-nganh">{{$item->tennganh ?? "Chưa cập nhật"}}</div>
            </td>
            <td>
                @if($item->email)
                    <div class="sv-contact-row" title="{{$item->email}}">
                        <i class="fa fa-envelope-o text-primary"></i>{{$item->email}}
                    </div>
                @elseif(isset($item->email_canhan) && $item->email_canhan)
                    <div class="sv-contact-row" title="{{$item->email_canhan}}">
                        <i class="fa fa-envelope-o"></i>{{$item->email_canhan}}
                    </div>
                @else
                    <div class="sv-contact-row sv-muted">Chưa có email</div>
                @endif

                @if($item->dienthoai)
                    <div class="sv-contact-row" title="{{$item->dienthoai}}">
                        <i class="fa fa-phone text-success"></i>{{$item->dienthoai}}
                    </div>
                @elseif(isset($item->dienthoai2) && $item->dienthoai2)
                    <div class="sv-contact-row" title="{{$item->dienthoai2}}">
                        <i class="fa fa-phone text-success"></i>{{$item->dienthoai2}}
                    </div>
                @else
                    <div class="sv-contact-row sv-muted">Chưa có SĐT</div>
                @endif
            </td>
            <td style="text-align:center">
                <div class="btn-group">
                    <button type="button" class="sv-action-btn dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Thao tác <span class="caret"></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-right">
                        <li><a href="{{route('ad.chitietsv', ['masv' => $item->masv])}}"><i class="fa fa-eye"></i> Xem chi tiết</a></li>
                        <li><a href="{{route('ad.suasinhvien.canhan', ['masv' => $item->masv])}}"><i class="fa fa-pencil"></i> Cập nhật thông tin</a></li>
                        <li><a href="{{route('ctsv.xuatlylich', ['masv' => $item->masv])}}"><i class="fa fa-file-text-o"></i> Xuất lý lịch</a></li>
                        <li role="separator" class="divider"></li>
                        <li><a href="/admincp/lich-hoc?masv={{$item->masv}}" target="_blank"><i class="fa fa-calendar"></i> Xem TKB</a></li>
                        <li><a href="/admincp/tkb?masv={{$item->masv}}" target="_blank"><i class="fa fa-list-alt"></i> Lịch học chi tiết</a></li>
                        <li><a href="/admincp/diem/1?masv={{$item->masv}}" target="_blank"><i class="fa fa-bar-chart"></i> Xem điểm</a></li>
                        <li><a href="/admincp/xac-nhan-hoc?masv={{$item->masv}}" target="_blank"><i class="fa fa-book"></i> Khối lượng</a></li>
                        <li><a href="/chunhiem/tim-gvcn?masv={{$item->masv}}" target="_blank"><i class="fa fa-check-square-o"></i> Chuyên cần - HP</a></li>
                        <li><a href="/admincp/phuhuynh?masv={{$item->masv}}" target="_blank"><i class="fa fa-users"></i> Phụ huynh</a></li>
                        <li role="separator" class="divider"></li>
                        <li><a href="/admincp/nhapvai?masv={{$item->masv}}" target="_blank" style="color: #dc2626; font-weight: 600;"><i class="fa fa-user-secret"></i> Nhập vai SV</a></li>
                        <li><a href="/admincp/nhapvaidangky?masv={{$item->masv}}" target="_blank" style="color: #dc2626;"><i class="fa fa-pencil-square-o"></i> Nhập vai ĐKTC</a></li>
                    </ul>
                </div>
            </td>
        </tr>
    @endforeach
    <tr>
        <td colspan="7">
            <div class="sv-pagination">
                {!! $sinhvien->links() !!}
            </div>
        </td>
    </tr>
@else
    <tr>
        <td colspan="7" style="text-align:center; padding: 50px 20px; color: #94a3b8;">
            <i class="fa fa-search" style="font-size: 36px; color: #e2e8f0; margin-bottom: 12px; display: block;"></i>
            Không tìm thấy sinh viên nào phù hợp.
        </td>
    </tr>
@endif
