<div class="dn-summary">
    <div>
        <strong>Danh sách doanh nghiệp</strong><br>
        <span>Tìm thấy {{ number_format($companies->total()) }} doanh nghiệp theo bộ lọc</span>
    </div>
    <span>
        Hiển thị {{ number_format($companies->firstItem() ?? 0) }}–{{ number_format($companies->lastItem() ?? 0) }}
        / {{ number_format($companies->total()) }}
    </span>
</div>

@if($companies->isEmpty())
    <div class="dn-empty">
        <i class="fa fa-building-o"></i>
        <strong>Không tìm thấy doanh nghiệp</strong>
        <span>{{ $emptyMessage }}</span>
    </div>
@else
    <div class="dn-grid">
        @foreach($companies as $company)
            <article class="dn-card">
                <h3 class="dn-card-name">{{ $company->ten }}</h3>

                @if($company->ma_dn)
                    <div><span class="dn-card-code">{{ $company->ma_dn }}</span></div>
                @endif

                @if($company->linh_vuc)
                    <div><span class="dn-sector"><i class="fa fa-tag"></i>{{ $company->linh_vuc }}</span></div>
                @endif

                <div class="dn-info">
                    @if($company->dia_chi)
                        <div class="dn-info-row"><i class="fa fa-map-marker"></i><span>{{ $company->dia_chi }}</span></div>
                    @endif
                    @if($company->nguoi_lien_he)
                        <div class="dn-info-row"><i class="fa fa-user"></i><span>{{ $company->nguoi_lien_he }}</span></div>
                    @endif
                    @if($company->email)
                        <div class="dn-info-row"><i class="fa fa-envelope"></i><a href="mailto:{{ $company->email }}">{{ $company->email }}</a></div>
                    @endif
                    @if($company->sdt)
                        <div class="dn-info-row"><i class="fa fa-phone"></i><a href="tel:{{ $company->sdt }}">{{ $company->sdt }}</a></div>
                    @endif
                </div>

                @if($company->mo_ta)
                    <div class="dn-description">{{ \Illuminate\Support\Str::limit($company->mo_ta, 180) }}</div>
                @endif

                <div class="dn-card-actions">
                    <button type="button" class="pg-act-btn pg-act-btn-edit" data-edit-company="{{ $company->id }}" title="Sửa" aria-label="Sửa doanh nghiệp {{ $company->ten }}">
                        <i class="fa fa-pencil" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="pg-act-btn pg-act-btn-del" data-delete-company="{{ $company->id }}" title="Xóa" aria-label="Xóa doanh nghiệp {{ $company->ten }}">
                        <i class="fa fa-trash-o" aria-hidden="true"></i>
                    </button>
                </div>
            </article>
        @endforeach
    </div>

    <div>
        @include('center.partials.center_pagination', [
            'paginator' => $companies,
            'query' => array_filter([
                'search' => $filters['search'] ?? null,
                'linh_vuc' => $filters['linh_vuc'] ?? null,
            ], static fn ($value) => null !== $value && '' !== $value),
            'itemLabel' => 'doanh nghiệp',
        ])
    </div>
@endif
