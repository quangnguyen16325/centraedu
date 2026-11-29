@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
    @php
        use Illuminate\Support\Str;
    @endphp
    <style>
        .ex-wrap {
            padding: 10px 0 40px;
            width: 100%;
            max-width: 100%;
            min-width: 0;
            box-sizing: border-box;
            overflow-x: clip;
        }
        .ex-tabs-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }
        .ex-tabs-group {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .ex-tab-pill {
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #64748b;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            outline: none;
        }
        .ex-tab-pill:hover {
            border-color: var(--primary-color, #1E3A8A);
            color: var(--primary-color, #1E3A8A);
            background: #ffffff;
        }
        .ex-tab-pill.active {
            background: var(--primary-color, #1E3A8A);
            color: #ffffff;
            border-color: var(--primary-color, #1E3A8A);
            box-shadow: 0 4px 14px rgba(var(--primary-rgb, 30, 58, 138), 0.25);
        }
        .ex-view-mode-toggle {
            display: inline-flex;
            align-items: center;
            background: #ffffff;
            padding: 3px;
            border-radius: 10px;
            gap: 3px;
            border: 1.5px solid #e2e8f0;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
            height: 40px;
            width: fit-content !important;
            flex: 0 0 auto !important;
            box-sizing: border-box;
        }
        .ex-vbtn {
            width: 32px;
            height: 32px;
            border: none;
            background: transparent;
            border-radius: 7px;
            color: #64748b;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 14px;
            line-height: 1;
            padding: 0;
            margin: 0;
            box-sizing: border-box;
            outline: none;
        }
        .ex-vbtn:hover {
            color: var(--primary-color, #1E3A8A);
            background: #f8fafc;
        }
        .ex-vbtn.active {
            background: var(--primary-color, #1E3A8A);
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(var(--primary-rgb, 30, 58, 138), 0.25);
        }
        .card-actions, .list-actions-group {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .act-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none !important;
            box-sizing: border-box;
            outline: none;
            border: 1px solid transparent;
        }
        .act-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
        }
        .btn-view {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #64748b !important;
        }
        .btn-view:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
            color: #334155 !important;
        }
        .btn-edit {
            background: #fff7ed;
            border-color: #fed7aa;
            color: #ea580c !important;
        }
        .btn-edit:hover {
            background: #ffedd5;
            border-color: #fb923c;
            color: #c2410c !important;
        }
        .btn-del {
            background: #fef2f2;
            border-color: #fecaca;
            color: #ef4444 !important;
        }
        .btn-del:hover {
            background: #fee2e2;
            border-color: #fca5a5;
            color: #b91c1c !important;
        }
        .ex-card-tags, .ex-list-tags {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            margin-bottom: 12px;
        }
        .ex-card-tag {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 9px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            line-height: 1.3;
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
        }
        .ex-card-tag i {
            color: #64748b;
        }
        .tag-cat {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
        }
        .ex-card-type-badge {
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            padding: 3px 8px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #f8fafc;
            color: #475569;
            border: 1px solid #e2e8f0;
        }
        .ex-card-type-badge i {
            color: var(--primary-color, #1E3A8A);
        }
        .ex-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(min(360px, 100%), 1fr));
            gap: 20px;
        }
        .ex-card {
            background: #ffffff;
            border-radius: 18px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
            transition: all 0.25s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.02);
        }
        .ex-card:hover {
            transform: translateY(-3px);
            border-color: var(--primary-color, #1E3A8A);
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.08);
        }
        .ex-card-top {
            padding: 20px 20px 14px;
        }
        .ex-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .ex-card-title {
            font-size: 17px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.35;
            margin-bottom: 8px;
            display: block;
            text-decoration: none !important;
            transition: color 0.2s ease;
        }

        .ex-card-title:hover {
            color: var(--primary-color, #1E3A8A);
        }

        .ex-card-desc {
            margin: 0 0 12px;
            color: #64748b;
            font-size: 13px;
            line-height: 1.55;
            min-height: 40px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .ex-card-desc.is-empty {
            color: #94a3b8;
            font-style: italic;
        }

        .ex-card-meta {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 14px;
            font-size: 12px;
            color: #64748b;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 5px;
            font-weight: 500;
        }
        .ex-card-metrics {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 0;
            background: #f8fafc;
            padding: 12px 8px;
            border-radius: 14px;
            margin-top: 12px;
            border: 1px solid #f1f5f9;
        }

        .metric-box {
            text-align: center;
            min-width: 0;
        }

        .metric-box:not(:last-child) {
            border-right: 1px solid #e2e8f0;
        }

        .metric-val {
            font-size: 16px;
            font-weight: 800;
            display: block;
            line-height: 1.2;
        }

        .metric-lbl {
            font-size: 9px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            margin-top: 2px;
            letter-spacing: 0.3px;
        }

        .ex-pass-rate {
            margin-top: 14px;
        }

        .ex-pass-rate-label {
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 5px;
        }

        .ex-pass-rate-value {
            color: #10b981;
            font-weight: 700;
        }

        .ex-pass-rate-track {
            height: 7px;
            background: #e2e8f0;
            border-radius: 999px;
            overflow: hidden;
        }

        .ex-pass-rate-fill {
            height: 100%;
            background: linear-gradient(90deg, #10b981, #34d399);
            border-radius: 999px;
            transition: width 0.4s ease;
        }

        .ex-card-footer {
            padding: 14px 20px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #f1f5f9;
            background: #ffffff;
        }

        .ex-card-status {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 700;
        }

        .status-published { color: #10b981; }
        .status-draft { color: #f59e0b; }

        .ex-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .ex-list-item {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 18px 24px;
            display: grid;
            grid-template-columns: 50px minmax(0, 1fr) 240px 170px;
            align-items: center;
            gap: 20px;
            transition: all 0.25s ease;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.02);
        }

        .ex-list-item:hover {
            border-color: var(--primary-color, #1E3A8A);
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
        }

        .ex-list-icon-box {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
        }

        .ex-list-content {
            min-width: 0;
        }

        .ex-list-title-row {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 4px;
        }

        .ex-list-title {
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
            text-decoration: none !important;
            line-height: 1.3;
            word-break: break-word;
            overflow-wrap: anywhere;
        }

        .ex-list-title:hover {
            color: var(--primary-color, #1E3A8A);
        }

        .ex-list-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px 14px;
            font-size: 12px;
            color: #64748b;
            margin-top: 4px;
        }

        .ex-list-meta-item {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            white-space: nowrap;
        }

        .ex-list-desc {
            margin-top: 6px;
            font-size: 12.5px;
            color: #64748b;
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            word-break: break-word;
            overflow-wrap: anywhere;
        }

        .ex-list-metrics {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 6px;
            text-align: center;
            background: #f8fafc;
            padding: 10px 6px;
            border-radius: 12px;
            border: 1px solid #f1f5f9;
        }

        .ex-list-actions-col {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            justify-content: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .ex-date-range {
            display: flex;
            gap: 8px;
            position: relative;
        }

        .ex-date-range-field {
            flex: 1 1 0;
            min-width: 0;
        }

        .ex-date-range.has-error .center-form-date-visible {
            border-color: #dc2626 !important;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, .1) !important;
        }

        .ex-date-range-error {
            color: #dc2626;
            font-size: 11px;
            font-weight: 600;
            left: 0;
            line-height: 1.35;
            position: absolute;
            top: calc(100% + 4px);
            white-space: nowrap;
        }

        .ex-date-range-error[hidden] {
            display: none;
        }

        #examFilterForm .center-filter-content {
            padding-bottom: 30px !important;
        }

        @media (min-width: 769px) {
            .ex-wrap .center-filter-fields > .ex-date-range {
                flex: 0 0 308px !important;
                min-width: 308px !important;
                max-width: 308px !important;
            }
        }

        @media (max-width: 1200px) {
            .ex-list-item {
                grid-template-columns: 48px minmax(0, 1fr) 200px 160px;
                gap: 14px;
                padding: 16px 20px;
            }
        }

        @media (max-width: 992px) {
            .ex-grid {
                grid-template-columns: repeat(auto-fill, minmax(min(300px, 100%), 1fr));
                gap: 16px;
            }
            .ex-list-item {
                grid-template-columns: 48px minmax(0, 1fr);
                gap: 14px;
            }
            .ex-list-metrics, .ex-list-actions-col {
                grid-column: 1 / -1;
                width: 100%;
            }
            .ex-list-actions-col {
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
                border-top: 1px solid #f1f5f9;
                padding-top: 10px;
            }
        }

        @media (max-width: 768px) {
            .ex-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .ex-card-metrics,
            .ex-list-metrics {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .ex-tabs-bar {
                flex-direction: column;
                align-items: stretch;
            }

            .ex-tabs-group {
                width: 100%;
            }

            .ex-view-mode-toggle {
                align-self: flex-end;
            }

            .ex-card-footer {
                flex-wrap: wrap;
                gap: 10px;
            }

            .ex-wrap .center-filter-fields > *,
            .ex-wrap .center-filter-search-box {
                flex: 1 1 100% !important;
                min-width: 0 !important;
                max-width: 100% !important;
            }

            .ex-date-range {
                margin-bottom: 18px;
            }
        }

        @media (max-width: 576px) {
            .ex-grid {
                grid-template-columns: 1fr;
            }
            .ex-list-item {
                grid-template-columns: minmax(0, 1fr) !important;
                padding: 14px;
            }
            .ex-list-icon-box {
                display: none !important;
            }
            .ex-list-meta-item {
                white-space: normal;
                word-break: break-word;
            }
            .ex-card-tag {
                max-width: 100%;
                white-space: normal;
                word-break: break-word;
            }
            .ex-tabs-bar {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            .ex-tabs-group {
                width: 100%;
                justify-content: flex-start;
            }
            .ex-tab-pill {
                padding: 7px 12px;
                font-size: 12px;
            }
            .ex-view-mode-toggle {
                align-self: flex-end;
            }
        }

        @media (max-width: 420px) {
            .ex-date-range {
                flex-direction: column;
            }

            .ex-date-range-error {
                white-space: normal;
            }
        }
    </style>

    <div class="ex-wrap">
        <x-center.page-header
            title="QUẢN LÝ ĐỀ THI"
            description="Nơi kiến tạo và quản lý ngân hàng đề thi chuyên nghiệp cho học viện của bạn"
            icon="fa-graduation-cap"
            action-url="/admincp/center/thi/them"
            action-label="TẠO ĐỀ THI MỚI"
            action-icon="fa-plus-circle"
        />


        <x-center.stat-cards :items="[
            [
                'label' => 'Tổng số đề',
                'count' => $totalExams,
                'icon' => 'book',
                'type' => 'primary'
            ],
            [
                'label' => 'Đã phát hành',
                'count' => $publishedExams,
                'icon' => 'cloud-upload',
                'type' => 'success'
            ],
            [
                'label' => 'Đang soạn / nháp',
                'count' => $draftExams,
                'icon' => 'pencil-square',
                'type' => 'warning'
            ]
        ]" />

        <div class="ex-tabs-bar">
            <div class="ex-tabs-group" id="typeTabs">
                <button type="button" class="ex-tab-pill {{ request('tab_type', 'all') === 'all' ? 'active' : '' }}" onclick="setTab('all', this)">Tất cả ({{ $totalExams }})</button>
                <button type="button" class="ex-tab-pill {{ request('tab_type') === 'multiple_choice' ? 'active' : '' }}" onclick="setTab('multiple_choice', this)"><i class="fa fa-list-ol"></i> Trắc nghiệm</button>
                <button type="button" class="ex-tab-pill {{ request('tab_type') === 'essay' ? 'active' : '' }}" onclick="setTab('essay', this)"><i class="fa fa-pencil-square-o"></i> Tự luận</button>
                <button type="button" class="ex-tab-pill {{ request('tab_type') === 'mixed' ? 'active' : '' }}" onclick="setTab('mixed', this)"><i class="fa fa-cubes"></i> Hỗn hợp</button>
                <button type="button" class="ex-tab-pill {{ request('tab_type') === 'published' ? 'active' : '' }}" onclick="setTab('published', this)"><i class="fa fa-check-circle-o"></i> Đã phát hành</button>
            </div>

            <div class="ex-view-mode-toggle">
                <button type="button" class="ex-vbtn {{ request('view_mode', 'card') === 'card' ? 'active' : '' }}" id="modeCard" onclick="switchMode('card')" title="Chế độ thẻ (Grid)"><i class="fa fa-th-large"></i></button>
                <button type="button" class="ex-vbtn {{ request('view_mode') === 'list' ? 'active' : '' }}" id="modeList" onclick="switchMode('list')" title="Chế độ danh sách (List)"><i class="fa fa-list"></i></button>
            </div>
        </div>

        <x-center.filter-bar
            action="/admincp/center/thi"
            id="examFilterForm"
            title="Bộ lọc đề thi"
            :collapsible="true"
            :defaultCollapsed="false"
            searchName="q"
            searchLabel="Tìm kiếm"
            searchValue="{{ request('q') }}"
            searchPlaceholder="Tìm tên đề, lớp hoặc nội dung..."
            resetUrl="/admincp/center/thi"
        >
            <x-slot name="fields">
                <input type="hidden" name="tab_type" id="tabTypeInput" value="{{ request('tab_type', 'all') }}">
                <input type="hidden" name="view_mode" id="viewModeInput" value="{{ request('view_mode', 'card') }}">

                <div class="ch-filter-field">
                    <x-center.form-select
                        id="catFilter"
                        name="category_id"
                        :options="$examFilterSelectOptions['categories']"
                        :selected="request('category_id')"
                        placeholder="Tất cả danh mục"
                        label="Danh mục"
                    />
                </div>

                <div class="ch-filter-field">
                    <x-center.form-select
                        id="kindFilter"
                        name="kind"
                        :options="$examFilterSelectOptions['kinds']"
                        :selected="request('kind')"
                        placeholder="Tất cả loại bài"
                        label="Loại bài thi"
                    />
                </div>

                <div class="ch-filter-field">
                    <x-center.form-select
                        id="doingFilter"
                        name="doing_status"
                        :options="$examFilterSelectOptions['doingStatuses']"
                        :selected="request('doing_status')"
                        placeholder="Tất cả thời điểm"
                        label="Thời điểm làm"
                    />
                </div>

                <div class="ch-filter-field">
                    <x-center.form-select
                        id="statusFilter"
                        name="status"
                        :options="$examFilterSelectOptions['statuses']"
                        :selected="request('status')"
                        placeholder="Tất cả trạng thái"
                        label="Trạng thái"
                    />
                </div>

                <div class="ch-filter-field">
                    <x-center.form-select
                        id="sortFilter"
                        name="sort"
                        :options="$examFilterSelectOptions['sorts']"
                        :selected="request('sort', 'desc')"
                        placeholder="Cách sắp xếp"
                        label="Sắp xếp"
                    />
                </div>

                <div class="ch-filter-field ch-filter-date-group ex-date-range" id="examDateRange">
                    <div class="ex-date-range-field">
                        <label class="center-filter-label" for="dateFrom_visible">Từ ngày</label>
                        <x-center.form-date id="dateFrom" name="date_from" :value="request('date_from')" label="Từ ngày" />
                    </div>
                    <div class="ex-date-range-field">
                        <label class="center-filter-label" for="dateTo_visible">Đến ngày</label>
                        <x-center.form-date id="dateTo" name="date_to" :value="request('date_to')" label="Đến ngày" />
                    </div>
                    <div class="ex-date-range-error" id="examDateRangeError" role="alert" aria-live="polite" hidden>
                        Đến ngày không được nhỏ hơn Từ ngày.
                    </div>
                </div>
            </x-slot>
        </x-center.filter-bar>

        <div id="resultsContent">
            <div class="ex-grid" id="cardContainer" style="display: {{ request('view_mode', 'card') === 'card' ? 'grid' : 'none' }}">
                @forelse($exams as $e)

                    @php
                        $typeCls = $e->exam_type ?? 'multiple_choice';
                        $typeInfo = match($typeCls) {
                            'multiple_choice' => [
                                'label' => 'Trắc nghiệm',
                                'icon' => 'fa-list-ol',
                            ],
                            'essay' => [
                                'label' => 'Tự luận',
                                'icon' => 'fa-pencil-square-o',
                            ],
                            'mixed' => [
                                'label' => 'Tự luận + TN',
                                'icon' => 'fa-cubes',
                            ],
                            default => [
                                'label' => 'Khác',
                                'icon' => 'fa-graduation-cap',
                            ],
                        };

                        $shortDescription = trim((string) ($e->description ?? ''));
                        $examKindLabel = match($e->exam_kind ?? 'test') {
                            'practice' => 'Thực hành',
                            'mock_test' => 'Thi thử - test kiến thức',
                            default => 'Kiểm tra',
                        };
                        $audienceLabel = match($e->audience_mode ?? 'student_only') {
                            'guest_allowed' => 'Khách vãng lai (gồm sinh viên)',
                            default => 'Sinh viên đã đăng ký',
                        };
                    @endphp

                    <div class="ex-card">
                        <div class="ex-card-top">
                            <div class="ex-card-header">
                                <span class="ex-card-type-badge">
                                    <i class="fa {{ $typeInfo['icon'] }}"></i> {{ $typeInfo['label'] }}
                                </span>
                                @if($e->category_name)
                                    <span class="tag-cat"><i class="fa fa-folder-open-o"></i> {{ $e->category_name }}</span>
                                @endif
                            </div>

                            <a href="/admincp/center/thi/{{ $e->id }}" class="ex-card-title">{{ $e->title }}</a>
                            <p class="ex-card-desc {{ $shortDescription === '' ? 'is-empty' : '' }}">
                                {{ $shortDescription !== '' ? Str::limit($shortDescription, 140) : 'Chưa có mô tả ngắn cho đề thi này.' }}
                            </p>
                            <div class="ex-card-tags">
                                <span class="ex-card-tag"><i class="fa fa-tag"></i> {{ $examKindLabel }}</span>
                                <span class="ex-card-tag"><i class="fa fa-users"></i> {{ $audienceLabel }}</span>
                                <span class="ex-card-tag"><i class="fa fa-signal"></i> {{ $e->difficulty_label ?? 'Trung bình' }}</span>
                                <span class="ex-card-tag"><i class="fa fa-puzzle-piece"></i> {{ $e->section_count ?? 0 }} phần</span>
                                @if(!empty($e->program_names))
                                    <span class="ex-card-tag" title="{{ $e->program_names }}"><i class="fa fa-sitemap"></i> {{ Str::limit($e->program_names, 30) }}</span>
                                @endif
                            </div>

                            <div class="ex-card-meta">
                                @if(!empty($e->exam_code))
                                    <div class="meta-item"><i class="fa fa-qrcode" style="color:#ef4444"></i> <span style="font-family:monospace;font-weight:700">{{ $e->exam_code }}</span></div>
                                @endif
                                <div class="meta-item"><i class="fa fa-university"></i> {{ $e->ma_lop ? $e->ma_lop.' - ':'' }}{{ $e->ten_lop }}</div>
                                @if($e->created_by)
                                    <div class="meta-item"><i class="fa fa-user-o"></i> {{ $e->created_by }}</div>
                                @endif
                            </div>

                            <div class="ex-card-metrics">
                                <div class="metric-box">
                                    <span class="metric-val" style="color:var(--primary-color, #1E3A8A)">{{ $e->duration_minutes ?? 60 }}'</span>
                                    <span class="metric-lbl">Thời gian</span>
                                </div>
                                <div class="metric-box">
                                    <span class="metric-val" style="color:var(--primary-color, #1E3A8A)">{{ ($e->mc_count ?? 0) + ($e->essay_count ?? 0) }}</span>
                                    <span class="metric-lbl">Số câu</span>
                                </div>
                                <div class="metric-box">
                                    <span class="metric-val" style="color:#f59e0b">{{ empty($e->max_attempts) ? '∞' : $e->max_attempts }}</span>
                                    <span class="metric-lbl">Lần thi</span>
                                </div>
                                <div class="metric-box">
                                    <span class="metric-val" style="color:#10b981">{{ $e->pass_score ?? 50 }}%</span>
                                    <span class="metric-lbl">Điểm đạt</span>
                                </div>
                            </div>

                            <div class="ex-pass-rate">
                                <div class="ex-pass-rate-label">
                                    <span><i class="fa fa-line-chart"></i> Tỷ lệ thi đạt</span>
                                    <span class="ex-pass-rate-value">{{ $e->passed_participants ?? 0 }}/{{ $e->total_participants ?? 0 }} ({{ $e->pass_rate_percent ?? 0 }}%)</span>
                                </div>
                                <div class="ex-pass-rate-track">
                                    <div class="ex-pass-rate-fill" style="width: {{ $e->pass_rate_percent ?? 0 }}%"></div>
                                </div>
                            </div>
                        </div>

                        <div class="ex-card-footer">
                            <div style="display:flex; flex-direction:column; gap:3px">
                                <div class="ex-card-status">

                                    @if($e->status === 'published')
                                        <i class="fa fa-check-circle status-published"></i> <span class="status-published">PHÁT HÀNH</span>
                                    @else
                                        <i class="fa fa-clock-o status-draft"></i> <span class="status-draft">ĐANG SOẠN</span>
                                    @endif

                                </div>
                                <div style="font-size:10px; color:#94a3b8; font-weight:600">
                                    @if($e->status === 'published')
                                        <i class="fa fa-calendar"></i> Công bố: {{ $e->start_time ? \Carbon\Carbon::parse($e->start_time)->format('H:i d/m/Y') : 'Không giới hạn' }}
                                    @else
                                        <i class="fa fa-refresh"></i> Sửa lúc: {{ \Carbon\Carbon::parse($e->updated_at)->format('H:i d/m/Y') }}
                                    @endif
                                </div>
                            </div>
                            <div class="card-actions">
                                <a href="/admincp/center/thi/{{ $e->id }}" class="act-btn btn-view"
                                    title="{{ $e->status === 'draft' ? 'Tiếp tục soạn đề' : 'Xem / Quản lý đề thi' }}"
                                    @if($e->status === 'draft') style="width:auto;padding:0 10px;gap:6px" @endif>
                                    <i class="fa {{ $e->status === 'draft' ? 'fa-pencil' : 'fa-eye' }}"></i>
                                    @if($e->status === 'draft')<span>Soạn tiếp</span>@endif
                                </a>
                                <a href="/admincp/center/thi/{{ $e->id }}/sua" class="act-btn btn-edit" title="Chỉnh sửa thông tin đề thi" target="_blank"><i class="fa fa-pencil"></i></a>
                                <form action="/admincp/center/thi/{{ $e->id }}/xoa" method="POST" data-exam-delete-form style="display:inline">
                                    @csrf
                                    <button type="submit" class="act-btn btn-del" title="Xóa đề thi"><i class="fa fa-trash"></i></button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div style="grid-column: 1 / -1; padding: 60px 0; text-align: center; color: #94a3b8;">
                        <i class="fa fa-folder-open-o" style="font-size: 64px; margin-bottom: 16px; opacity: 0.5;"></i>
                        <p style="font-size: 16px; font-weight: 700; color: #475569; margin-bottom: 16px;">CHƯA CÓ ĐỀ THI NÀO TRONG HỆ THỐNG</p>
                        <a href="/admincp/center/thi/them" class="btn btn-primary" style="border-radius: 10px; padding: 8px 20px;">Tạo ngay</a>
                    </div>
                @endforelse
            </div>

            <div class="ex-list" id="listContainer" style="display: {{ request('view_mode') === 'list' ? 'flex' : 'none' }}">
                @foreach($exams as $e)
                    @php
                        $typeCls2 = $e->exam_type ?? 'multiple_choice';
                        $typeInfo2 = match($typeCls2) {
                            'multiple_choice' => [
                                'label' => 'Trắc nghiệm',
                                'icon' => 'fa-list-ol',
                            ],
                            'essay' => [
                                'label' => 'Tự luận',
                                'icon' => 'fa-pencil-square-o',
                            ],
                            'mixed' => [
                                'label' => 'Tự luận + TN',
                                'icon' => 'fa-cubes',
                            ],
                            default => [
                                'label' => 'Khác',
                                'icon' => 'fa-graduation-cap',
                            ],
                        };

                        $shortDescription = trim((string) ($e->description ?? ''));
                        $examKindLabel = match($e->exam_kind ?? 'test') {
                            'practice' => 'Thực hành',
                            'mock_test' => 'Thi thử - test kiến thức',
                            default => 'Kiểm tra',
                        };
                        $audienceLabel = match($e->audience_mode ?? 'student_only') {
                            'guest_allowed' => 'Khách vãng lai (gồm sinh viên)',
                            default => 'Sinh viên đã đăng ký',
                        };
                    @endphp

                    <div class="ex-list-item">
                        <div class="ex-list-icon-box" title="{{ $typeInfo2['label'] }}">
                            <i class="fa {{ $typeInfo2['icon'] }}"></i>
                        </div>

                        <div class="ex-list-content">
                            <div class="ex-list-title-row">
                                <a href="/admincp/center/thi/{{ $e->id }}" class="ex-list-title">{{ $e->title }}</a>
                                <span class="ex-card-type-badge">
                                    <i class="fa {{ $typeInfo2['icon'] }}"></i> {{ $typeInfo2['label'] }}
                                </span>

                                @if($e->status === 'published')
                                    <span style="font-size: 10px; font-weight: 800; color: #10b981; background: #ecfdf5; padding: 2px 8px; border-radius: 6px;"><i class="fa fa-check-circle"></i> PHÁT HÀNH</span>
                                @else
                                    <span style="font-size: 10px; font-weight: 800; color: #f59e0b; background: #fffbeb; padding: 2px 8px; border-radius: 6px;"><i class="fa fa-clock-o"></i> ĐANG SOẠN</span>
                                @endif
                            </div>

                            <div class="ex-list-meta">
                                @if(!empty($e->exam_code))
                                    <span class="ex-list-meta-item" style="color:#ef4444; font-family:monospace; font-weight:700"><i class="fa fa-qrcode"></i> {{ $e->exam_code }}</span>
                                @endif
                                <span class="ex-list-meta-item"><i class="fa fa-university"></i> {{ $e->ma_lop ? $e->ma_lop.' - ':'' }}{{ $e->ten_lop }}</span>
                                @if(!empty($e->category_name))
                                    <span class="ex-list-meta-item"><i class="fa fa-folder-open-o"></i> {{ $e->category_name }}</span>
                                @endif
                                @if(!empty($e->created_by))
                                    <span class="ex-list-meta-item"><i class="fa fa-user-o"></i> {{ $e->created_by }}</span>
                                @endif
                            </div>

                            <div class="ex-list-desc {{ $shortDescription === '' ? 'is-empty' : '' }}">
                                {{ $shortDescription !== '' ? Str::limit($shortDescription, 160) : 'Chưa có mô tả ngắn cho đề thi này.' }}
                            </div>

                            <div class="ex-list-tags" style="margin-top: 8px;">
                                <span class="ex-card-tag"><i class="fa fa-tag"></i> {{ $examKindLabel }}</span>
                                <span class="ex-card-tag"><i class="fa fa-users"></i> {{ $audienceLabel }}</span>
                                <span class="ex-card-tag"><i class="fa fa-signal"></i> {{ $e->difficulty_label ?? 'Trung bình' }}</span>
                                <span class="ex-card-tag"><i class="fa fa-puzzle-piece"></i> {{ $e->section_count ?? 0 }} phần</span>
                                @if(!empty($e->program_names))
                                    <span class="ex-card-tag" title="{{ $e->program_names }}"><i class="fa fa-sitemap"></i> {{ Str::limit($e->program_names, 35) }}</span>
                                @endif
                            </div>

                            <div class="ex-pass-rate" style="margin-top: 8px;">
                                <div class="ex-pass-rate-label">
                                    <span><i class="fa fa-line-chart"></i> Tỷ lệ thi đạt</span>
                                    <span class="ex-pass-rate-value">{{ $e->passed_participants ?? 0 }}/{{ $e->total_participants ?? 0 }} ({{ $e->pass_rate_percent ?? 0 }}%)</span>
                                </div>
                                <div class="ex-pass-rate-track">
                                    <div class="ex-pass-rate-fill" style="width: {{ $e->pass_rate_percent ?? 0 }}%"></div>
                                </div>
                            </div>
                        </div>

                        <div class="ex-list-metrics">
                            <div>
                                <b style="display:block; font-size:15px; color:var(--primary-color, #1E3A8A)">{{ $e->duration_minutes ?? 60 }}'</b>
                                <small style="color:#64748b; font-size:9px; font-weight:700">THỜI GIAN</small>
                            </div>
                            <div>
                                <b style="display:block; font-size:15px; color:var(--primary-color, #1E3A8A)">{{ ($e->mc_count ?? 0) + ($e->essay_count ?? 0) }}</b>
                                <small style="color:#64748b; font-size:9px; font-weight:700">SỐ CÂU</small>
                            </div>
                            <div>
                                <b style="display:block; font-size:15px; color:#f59e0b">{{ empty($e->max_attempts) ? '∞' : $e->max_attempts }}</b>
                                <small style="color:#64748b; font-size:9px; font-weight:700">LẦN THI</small>
                            </div>
                            <div>
                                <b style="display:block; font-size:15px; color:#10b981">{{ $e->pass_score ?? 50 }}%</b>
                                <small style="color:#64748b; font-size:9px; font-weight:700">ĐIỂM ĐẠT</small>
                            </div>
                        </div>

                        <div class="ex-list-actions-col">
                            <div style="font-size:10.5px; color:#94a3b8; font-weight:600; white-space:nowrap;">
                                @if($e->status === 'published')
                                    <i class="fa fa-calendar"></i> Công bố: {{ $e->start_time ? \Carbon\Carbon::parse($e->start_time)->format('H:i d/m/Y') : 'Không giới hạn' }}
                                @else
                                    <i class="fa fa-refresh"></i> Sửa lúc: {{ \Carbon\Carbon::parse($e->updated_at)->format('H:i d/m/Y') }}
                                @endif
                            </div>
                            <div class="list-actions-group">
                                <a href="/admincp/center/thi/{{ $e->id }}" class="act-btn btn-view"
                                    title="{{ $e->status === 'draft' ? 'Tiếp tục soạn đề' : 'Xem / Quản lý đề thi' }}"
                                    @if($e->status === 'draft') style="width:auto;padding:0 10px;gap:6px" @endif>
                                    <i class="fa {{ $e->status === 'draft' ? 'fa-pencil' : 'fa-eye' }}"></i>
                                    @if($e->status === 'draft')<span>Soạn tiếp</span>@endif
                                </a>
                                <a href="/admincp/center/thi/{{ $e->id }}/sua" class="act-btn btn-edit" title="Chỉnh sửa thông tin đề thi" target="_blank"><i class="fa fa-pencil"></i></a>
                                <form action="/admincp/center/thi/{{ $e->id }}/xoa" method="POST" data-exam-delete-form style="display:inline">
                                    @csrf
                                    <button type="submit" class="act-btn btn-del" title="Xóa đề thi"><i class="fa fa-trash"></i></button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <x-center.pagination :paginator="$exams" :query="request()->query()" item-label="đề thi" />
        </div>
    </div>

    @include('center.partials.center_confirm_modal', [
        'modalId' => 'examDeleteModal',
        'titleId' => 'examDeleteModalTitle',
        'contentId' => 'examDeleteModalMessage',
        'cancelId' => 'examDeleteModalCancel',
        'confirmId' => 'examDeleteModalConfirm',
        'type' => 'danger',
        'icon' => 'fa-trash',
        'title' => 'Xóa đề thi',
        'message' => 'Bạn có chắc chắn muốn xóa đề thi này không? Thao tác này không thể hoàn tác.',
        'confirmText' => 'Xóa đề thi',
        'cancelText' => 'Hủy'
    ])

    <script>
        (function(){
            let currentMode = '{{ request('view_mode', 'card') }}';
            const filterForm = document.getElementById('examFilterForm');
            const resultSelector = '#resultsContent';
            const dateFromInput = document.getElementById('dateFrom');
            const dateToInput = document.getElementById('dateTo');
            const dateRange = document.getElementById('examDateRange');
            const dateRangeError = document.getElementById('examDateRangeError');

            const validateDateRange = function() {
                const isInvalid = Boolean(
                    dateFromInput
                    && dateToInput
                    && dateFromInput.value
                    && dateToInput.value
                    && dateToInput.value < dateFromInput.value
                );

                if (dateRange) {
                    dateRange.classList.toggle('has-error', isInvalid);
                }

                if (dateRangeError) {
                    dateRangeError.hidden = !isInvalid;
                }

                [dateFromInput, dateToInput].forEach(function(input) {
                    const visibleInput = input ? document.getElementById(`${input.id}_visible`) : null;

                    if (visibleInput) {
                        visibleInput.setAttribute('aria-invalid', String(isInvalid));
                        visibleInput.setAttribute('aria-describedby', 'examDateRangeError');
                    }
                });

                return !isInvalid;
            };

            let pendingDeleteForm = null;
            const deleteModal = document.getElementById('examDeleteModal');
            const deleteModalCancel = document.getElementById('examDeleteModalCancel');
            const deleteModalConfirm = document.getElementById('examDeleteModalConfirm');

            const closeDeleteModal = function() {
                if (deleteModal) {
                    deleteModal.classList.remove('is-visible');
                    deleteModal.setAttribute('aria-hidden', 'true');
                }
                pendingDeleteForm = null;
            };

            document.addEventListener('submit', function(event) {
                const deleteForm = event.target.closest('[data-exam-delete-form]');
                if (!deleteForm) return;

                event.preventDefault();
                pendingDeleteForm = deleteForm;

                if (deleteModal) {
                    deleteModal.classList.add('is-visible');
                    deleteModal.setAttribute('aria-hidden', 'false');
                    if (deleteModalConfirm) deleteModalConfirm.focus();
                }
            });

            if (deleteModalCancel) {
                deleteModalCancel.addEventListener('click', closeDeleteModal);
            }

            if (deleteModal) {
                deleteModal.addEventListener('click', function(event) {
                    if (event.target === deleteModal) {
                        closeDeleteModal();
                    }
                });
            }

            if (deleteModalConfirm) {
                deleteModalConfirm.addEventListener('click', function() {
                    const formToSubmit = pendingDeleteForm;
                    closeDeleteModal();
                    if (formToSubmit) {
                        formToSubmit.submit();
                    }
                });
            }

            const applyViewMode = function(mode) {
                currentMode = mode;
                document.querySelectorAll('.ex-vbtn').forEach(btn => btn.classList.remove('active'));
                const activeBtn = document.getElementById('mode' + mode.charAt(0).toUpperCase() + mode.slice(1));
                if (activeBtn) activeBtn.classList.add('active');

                const cardContainer = document.getElementById('cardContainer');
                const listContainer = document.getElementById('listContainer');

                if (cardContainer && listContainer) {
                    cardContainer.style.display = mode === 'card' ? 'grid' : 'none';
                    listContainer.style.display = mode === 'list' ? 'flex' : 'none';
                }
            };

            const fetchExamResults = async function(url) {
                const resultsContent = document.querySelector(resultSelector);

                if (!resultsContent) {
                    window.location.assign(url);
                    return;
                }

                resultsContent.setAttribute('aria-busy', 'true');

                try {
                    const response = await fetch(url, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    });

                    if (!response.ok) {
                        throw new Error('Unable to load exam results.');
                    }

                    const documentResponse = new DOMParser().parseFromString(await response.text(), 'text/html');
                    const nextResultsContent = documentResponse.querySelector(resultSelector);

                    if (!nextResultsContent) {
                        throw new Error('Exam results are unavailable.');
                    }

                    resultsContent.replaceWith(nextResultsContent);
                    window.history.replaceState({}, '', url);
                    applyViewMode(currentMode);
                } catch (error) {
                    window.location.assign(url);
                }
            };

            const loadExamResults = function(pageUrl) {
                const url = pageUrl ? new URL(pageUrl, window.location.origin) : new URL(filterForm.action, window.location.origin);

                if (!pageUrl && filterForm) {
                    const formData = new FormData(filterForm);
                    url.search = new URLSearchParams(formData).toString();
                }

                fetchExamResults(url.toString());
            };

            window.setTab = function(type, btn) {
                const tabInput = document.getElementById('tabTypeInput');
                if (tabInput) tabInput.value = type;
                document.querySelectorAll('.ex-tab-pill').forEach(tab => tab.classList.remove('active'));
                btn.classList.add('active');
                loadExamResults();
            };

            window.switchMode = function(mode) {
                const modeInput = document.getElementById('viewModeInput');
                if (modeInput) modeInput.value = mode;
                const url = new URL(window.location);
                url.searchParams.set('view_mode', mode);
                window.history.pushState({}, '', url);
                applyViewMode(mode);
            };

            if (filterForm) {
                filterForm.addEventListener('submit', function(event) {
                    event.preventDefault();

                    if (!validateDateRange()) {
                        return;
                    }

                    loadExamResults();
                });
            }

            [dateFromInput, dateToInput].forEach(function(input) {
                input?.addEventListener('change', validateDateRange);
            });

            validateDateRange();

            document.addEventListener('click', function(event) {
                const paginationLink = event.target.closest(`${resultSelector} .center-pagination a`);
                if (!paginationLink) return;
                event.preventDefault();
                loadExamResults(paginationLink.href);
            });

            applyViewMode(currentMode);

            (function() {
                if (window.BroadcastChannel) {
                    const bc = new BroadcastChannel('vku_data_updates');
                    bc.onmessage = function() { loadExamResults(); };
                }

                window.addEventListener('storage', function(e) {
                    if (e.key === 'vku_item_updated') loadExamResults();
                });
                window.addEventListener('focus', function() {
                    const lastUpdated = localStorage.getItem('vku_item_updated');
                    
                    if (lastUpdated && (!window._lastHandledUpdate || parseInt(lastUpdated) > window._lastHandledUpdate)) {
                        window._lastHandledUpdate = parseInt(lastUpdated);
                        loadExamResults();
                    }
                });
            })();
        })();
    </script>
@stop
