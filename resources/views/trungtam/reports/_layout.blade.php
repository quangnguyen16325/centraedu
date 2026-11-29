{{-- Shared report CSS — included via @include('trungtam.reports._layout') --}}
<style>
.rpt-filters{background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:14px 18px;margin-bottom:16px;display:flex;gap:10px;align-items:center;flex-wrap:wrap}
.rpt-filters input,.rpt-filters select{border:1px solid #e2e8f0;border-radius:10px;padding:7px 12px;font-size:12px;background:#f8fafc;outline:none;transition:border .2s}
.rpt-filters input:focus,.rpt-filters select:focus{border-color:#6366f1}
.rpt-filters .rpt-btn{padding:7px 16px;border-radius:10px;font-size:12px;font-weight:600;border:none;cursor:pointer;transition:all .15s}
.rpt-btn-primary{background:linear-gradient(135deg,#6366f1,#8b5cf6);color:#fff}.rpt-btn-primary:hover{opacity:.9;transform:translateY(-1px)}
.rpt-btn-excel{background:#059669;color:#fff}.rpt-btn-excel:hover{background:#047857}
.rpt-btn-pdf{background:#dc2626;color:#fff}.rpt-btn-pdf:hover{background:#b91c1c}
.rpt-stats{display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:12px;margin-bottom:18px}
.rpt-stat{background:#fff;border-radius:14px;padding:18px;border:1px solid #e2e8f0;text-align:center;transition:all .25s}
.rpt-stat:hover{transform:translateY(-3px);box-shadow:0 8px 28px rgba(0,0,0,.06)}
.rpt-section{background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:18px 20px;margin-bottom:20px;box-shadow:0 1px 3px rgba(0,0,0,.05)}
.rpt-section h5{margin:0 0 14px;font-weight:700;font-size:14px;color:#334155}
.rpt-class-total{display:inline-flex;flex-direction:column;align-items:center;min-width:140px;padding:14px 20px;margin-bottom:14px;background:#eff6ff;border:1px solid #bfdbfe;border-radius:12px}
.rpt-class-total-num{font-size:28px;font-weight:800;color:#2563eb;line-height:1}
.rpt-class-total-lbl{font-size:11px;color:#64748b;margin-top:6px;font-weight:600;text-transform:uppercase;letter-spacing:.4px}
.rpt-class-groups{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}
.rpt-class-group-title{font-size:13px;font-weight:700;color:#0f172a;margin-bottom:10px}
.rpt-class-group-boxes{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
.rpt-class-box{text-align:center;padding:14px 10px;border-radius:12px}
.rpt-class-box--one{background:#ecfdf5;border:1px solid #a7f3d0}
.rpt-class-box--group{background:#fff7ed;border:1px solid #fed7aa}
.rpt-class-box-num{font-size:24px;font-weight:800;line-height:1}
.rpt-class-box--one .rpt-class-box-num{color:#059669}
.rpt-class-box--group .rpt-class-box-num{color:#ea580c}
.rpt-class-box-lbl{font-size:11px;color:#64748b;margin-top:6px;font-weight:600;text-transform:uppercase;letter-spacing:.4px}
@media (max-width:767px){.rpt-class-groups{grid-template-columns:1fr}}
.rpt-program-total{display:inline-flex;flex-direction:column;align-items:center;min-width:140px;padding:14px 20px;margin-bottom:14px;background:#f5f3ff;border:1px solid #ddd6fe;border-radius:12px}
.rpt-program-total-num{font-size:28px;font-weight:800;color:#7c3aed;line-height:1}
.rpt-program-total-lbl{font-size:11px;color:#64748b;margin-top:6px;font-weight:600;text-transform:uppercase;letter-spacing:.4px}
.rpt-program-boxes{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px}
.rpt-program-box{text-align:center;padding:14px 10px;border-radius:12px}
.rpt-program-box--active{background:#ecfdf5;border:1px solid #a7f3d0}
.rpt-program-box--draft{background:#f8fafc;border:1px solid #e2e8f0}
.rpt-program-box--archived{background:#fef2f2;border:1px solid #fecaca}
.rpt-program-box-num{font-size:24px;font-weight:800;line-height:1}
.rpt-program-box--active .rpt-program-box-num{color:#059669}
.rpt-program-box--draft .rpt-program-box-num{color:#64748b}
.rpt-program-box--archived .rpt-program-box-num{color:#dc2626}
.rpt-program-box-lbl{font-size:11px;color:#64748b;margin-top:6px;font-weight:600;text-transform:uppercase;letter-spacing:.4px}
@media (max-width:767px){.rpt-program-boxes{grid-template-columns:1fr}}
.rpt-revenue-total{display:inline-flex;flex-direction:column;align-items:center;min-width:180px;padding:14px 20px;margin-bottom:14px;background:#ecfdf5;border:1px solid #a7f3d0;border-radius:12px}
.rpt-revenue-total-num{font-size:24px;font-weight:800;color:#059669;line-height:1.2}
.rpt-revenue-total-lbl{font-size:11px;color:#64748b;margin-top:6px;font-weight:600;text-transform:uppercase;letter-spacing:.4px}
.rpt-revenue-total-meta{font-size:11px;color:#94a3b8;margin-top:4px;font-weight:600}
.rpt-revenue-boxes{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
.rpt-revenue-box{text-align:center;padding:14px 10px;border-radius:12px}
.rpt-revenue-box--renewal{background:#eff6ff;border:1px solid #bfdbfe}
.rpt-revenue-box--new{background:#fff7ed;border:1px solid #fed7aa}
.rpt-revenue-box-num{font-size:20px;font-weight:800;line-height:1.2}
.rpt-revenue-box--renewal .rpt-revenue-box-num{color:#2563eb}
.rpt-revenue-box--new .rpt-revenue-box-num{color:#ea580c}
.rpt-revenue-box-lbl{font-size:11px;color:#64748b;margin-top:6px;font-weight:600;text-transform:uppercase;letter-spacing:.4px}
.rpt-revenue-box-meta{font-size:11px;color:#94a3b8;margin-top:4px;font-weight:600}
@media (max-width:767px){.rpt-revenue-boxes{grid-template-columns:1fr}}
.rpt-num{font-size:28px;font-weight:800;line-height:1.1}.rpt-lbl{font-size:10px;color:#94a3b8;margin-top:5px;text-transform:uppercase;letter-spacing:.6px;font-weight:600}
.rpt-chart-box{background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:20px;margin-bottom:18px}
.rpt-table-wrap{background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:16px;overflow-x:auto}
.rpt-table{width:100%;border-collapse:collapse;font-size:12px}
.rpt-table th{text-align:left;padding:10px 12px;font-size:10px;color:#64748b;text-transform:uppercase;letter-spacing:.5px;border-bottom:2px solid #f1f5f9;font-weight:700;white-space:nowrap}
.rpt-table td{padding:10px 12px;border-bottom:1px solid #f1f5f9;color:#334155}
.rpt-table tr:hover td{background:#f8fafc}
.rpt-badge{display:inline-block;padding:3px 10px;border-radius:8px;font-size:10px;font-weight:600;letter-spacing:.3px}
.rpt-badge-green{background:#d1fae5;color:#065f46}.rpt-badge-yellow{background:#fef3c7;color:#92400e}
.rpt-badge-red{background:#fee2e2;color:#991b1b}.rpt-badge-blue{background:#dbeafe;color:#1e40af}
.rpt-badge-purple{background:#ede9fe;color:#5b21b6}
.rpt-progress{height:8px;background:#f1f5f9;border-radius:8px;overflow:hidden;min-width:80px}
.rpt-progress-bar{height:100%;border-radius:8px;transition:width .4s}
.rpt-empty{text-align:center;padding:48px;color:#94a3b8;font-size:13px}
.rpt-empty i{font-size:32px;display:block;margin-bottom:12px;opacity:.5}
/* DataTables overrides for report theme */
.dataTables_wrapper .dataTables_filter input{border:1px solid #e2e8f0;border-radius:10px;padding:6px 12px;font-size:12px;background:#f8fafc;outline:none;transition:border .2s}
.dataTables_wrapper .dataTables_filter input:focus{border-color:#6366f1}
.dataTables_wrapper .dataTables_length select{border:1px solid #e2e8f0;border-radius:8px;padding:4px 8px;font-size:12px}
.dataTables_wrapper .dataTables_info{font-size:11px;color:#94a3b8;padding-top:12px}
.dataTables_wrapper .dataTables_paginate{padding-top:12px}
.dataTables_wrapper .dataTables_paginate .paginate_button{padding:4px 10px !important;border-radius:6px !important;font-size:11px !important;margin:0 2px !important}
.dataTables_wrapper .dataTables_paginate .paginate_button.current{background:linear-gradient(135deg,#6366f1,#8b5cf6) !important;color:#fff !important;border:none !important}
.dataTables_wrapper .dataTables_paginate .paginate_button:hover{background:#f1f5f9 !important;color:#334155 !important}

.rpt-dash{display:flex;flex-direction:column;gap:16px}
.rpt-dash a:hover,.rpt-dash a:focus{text-decoration:none}
.rpt-dash-hero{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap}
.rpt-dash-hero h3{margin:0;font-size:22px;font-weight:800;color:#0f172a}
.rpt-dash-hero p{margin:4px 0 0;font-size:13px;color:#64748b}
.rpt-dash-period{background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:8px 12px;font-size:12px;font-weight:600;color:#334155}
.rpt-dash-period span{color:#64748b;font-weight:600;margin-right:6px}
.rpt-dash-toolbar{background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:14px 16px;display:flex;flex-direction:column;gap:12px}
.rpt-dash-toolbar-row{display:flex;flex-wrap:nowrap;align-items:center;gap:12px;width:100%}
.rpt-dash-seg{display:inline-flex;flex-shrink:0;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:3px}
.rpt-dash-seg label{margin:0}
.rpt-dash-seg input{position:absolute;opacity:0;pointer-events:none}
.rpt-dash-seg span{display:inline-flex;align-items:center;height:38px;padding:0 12px;border-radius:8px;font-size:12px;font-weight:700;color:#64748b;cursor:pointer;white-space:nowrap}
.rpt-dash-seg input:checked + span{background:#fff;color:#0f172a;box-shadow:0 1px 2px rgba(15,23,42,.08)}
.rpt-dash-fields{display:flex;flex:1;flex-wrap:nowrap;align-items:center;gap:12px;min-width:0}
.rpt-dash-field{display:inline-flex;flex-direction:row;align-items:center;gap:8px;flex-shrink:0}
.rpt-dash-field label{font-size:13px;font-weight:600;color:#64748b;margin:0;white-space:nowrap}
.rpt-dash-field input,.rpt-dash-field select{width:auto;min-width:140px;height:38px;border:1px solid #e2e8f0;border-radius:10px;padding:0 12px;font-size:13px;background:#f8fafc;color:#0f172a}
.rpt-dash-field select{min-width:100px}
.rpt-dash-field input:focus,.rpt-dash-field select:focus{outline:none;border-color:rgba(var(--primary-rgb,30, 58, 138),.45);background:#fff}
.rpt-dash-btn{flex-shrink:0;height:38px;border:0;border-radius:10px;padding:0 16px;font-size:13px;font-weight:700;color:#fff;background:linear-gradient(135deg,var(--primary-dark,#172554),var(--primary-color,#1E3A8A));display:inline-flex;align-items:center;gap:6px;cursor:pointer;white-space:nowrap}
.rpt-dash-kpis{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px}
.rpt-dash-kpi{background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:16px 18px}
.rpt-dash-kpi-lbl{font-size:12px;font-weight:700;color:#64748b;margin:0 0 8px}
.rpt-dash-kpi-val{font-size:28px;font-weight:800;color:#0f172a;line-height:1.1}
.rpt-dash-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
.rpt-dash-card{background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:18px}
.rpt-dash-card-head{display:flex;flex-direction:row;justify-content:space-between;align-items:center;gap:8px;margin-bottom:14px;width:100%}
.rpt-dash-card-head--with-note,.rpt-dash-card-head:has(.rpt-dash-note){flex-direction:column !important;align-items:flex-start !important;gap:4px !important}
.rpt-dash-card-head h5{margin:0;font-size:14px;font-weight:800;color:#0f172a;white-space:nowrap;flex-shrink:0}
.rpt-dash-note{font-size:11.5px;color:#64748b;font-style:italic;text-align:left;line-height:1.35;width:100%;word-break:break-word;overflow-wrap:break-word}
.rpt-dash-link{font-size:12px;font-weight:700;color:var(--primary-color,#1E3A8A);text-decoration:none;white-space:nowrap;flex-shrink:0}
.rpt-dash-link:hover,.rpt-dash-link:focus{text-decoration:none;color:var(--primary-color,#1E3A8A)}
.rpt-dash-metrics{display:grid;grid-template-columns:repeat(auto-fit,minmax(120px,1fr));gap:10px}
.rpt-dash-metric{display:block;text-decoration:none;border:1px solid #e2e8f0;border-radius:12px;padding:12px;background:#f8fafc;color:inherit}
.rpt-dash-metric:hover,.rpt-dash-metric:focus{text-decoration:none;border-color:#cbd5e1;background:#fff;color:inherit}
.rpt-dash-metric-val{font-size:clamp(14px,4.2vw,22px);font-weight:800;color:#0f172a;line-height:1.2;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;letter-spacing:-0.5px}
.rpt-dash-metric-lbl{font-size:11px;font-weight:700;color:#64748b;margin-top:6px;line-height:1.3;word-break:keep-all;overflow-wrap:break-word;text-wrap:balance}
.rpt-dash-metric-hint{font-size:10px;color:#94a3b8;margin-top:3px;line-height:1.2}

.rpt-dash-class-card{display:flex;flex-direction:column;gap:12px}
.rpt-dash-class-summary{display:flex;align-items:center;gap:16px;background:#eff6ff;border:1px solid #bfdbfe;border-radius:12px;padding:12px 18px}
.rpt-dash-class-total-val{font-size:28px;font-weight:800;color:#2563eb;line-height:1}
.rpt-dash-class-total-lbl{font-size:11.5px;font-weight:700;color:#1e40af;text-transform:uppercase;letter-spacing:.4px}
.rpt-dash-class-matrix{background:#fff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;font-size:12px}
.rpt-dash-class-matrix-head,.rpt-dash-class-matrix-row{display:grid;grid-template-columns:2.2fr 1fr 1fr 1fr;align-items:center;padding:8px 14px}
.rpt-dash-class-matrix-head{background:#f8fafc;border-bottom:1px solid #e2e8f0;font-weight:700;color:#64748b;font-size:11px;text-transform:uppercase}
.rpt-dash-class-matrix-row{border-bottom:1px solid #f1f5f9;color:#334155}
.rpt-dash-class-matrix-row:last-child{border-bottom:none}
.rpt-dash-class-matrix-row .col-name{font-weight:600;color:#0f172a;display:flex;align-items:center;gap:6px}
.rpt-dash-class-matrix-row .col-name i{color:var(--primary-color,#1E3A8A);font-size:12px}
.rpt-dash-class-matrix-row .col-val{text-align:center;font-weight:600}
.rpt-dash-class-matrix-row .col-total{text-align:right;font-weight:800;color:#2563eb}
.rpt-dash-class-matrix-head .col-val{text-align:center}
.rpt-dash-class-matrix-head .col-total{text-align:right}

.rpt-dash-section-title{margin:8px 0 0;font-size:13px;font-weight:800;color:#0f172a;letter-spacing:.02em;text-transform:uppercase}
.rpt-dash-links{display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:10px}
.rpt-dash-chip{display:flex;align-items:center;justify-content:center;gap:8px;height:40px;padding:0 12px;border:1px solid #e2e8f0;border-radius:10px;background:#f8fafc;color:#475569;font-size:12.5px;font-weight:600;text-decoration:none;transition:all .15s ease;width:100%;white-space:nowrap}
.rpt-dash-chip-icon{font-size:14px;color:#64748b;flex-shrink:0}
.rpt-dash-chip:hover,.rpt-dash-chip:focus{border-color:#cbd5e1;background:#f1f5f9;color:#0f172a;text-decoration:none}
.rpt-dash-error{background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;padding:12px 16px;border-radius:10px;font-size:13px;font-weight:600}
.rpt-chart-box{background:#fff;border-radius:16px;border:1px solid #e2e8f0;padding:24px;margin-bottom:20px;box-shadow:0 4px 20px rgba(15,23,42,.03)}
.rpt-chart-grid{display:grid;grid-template-columns:1fr;gap:24px}
.rpt-chart-item{display:flex;flex-direction:column;min-width:0}
.rpt-chart-canvas-wrap{position:relative;width:100%;height:360px}
@media (min-width:992px){.rpt-chart-grid{grid-template-columns:3fr 2fr}}
@media (max-width:992px){.rpt-dash-kpis,.rpt-dash-grid{grid-template-columns:1fr}.rpt-dash-toolbar-row{flex-wrap:wrap}}
@media (max-width:575px){.rpt-dash-metrics--revenue{grid-template-columns:1fr !important}}
</style>

@section('scripts')
@parent
<script>
$(document).ready(function(){
    if($.fn.DataTable && $('.rpt-table').length){
        $('.rpt-table').each(function(){
            if($(this).closest('#homeworkReportContent').length || $(this).data('skipDatatables')){
                return;
            }

            if(!$.fn.DataTable.isDataTable(this)){
                $(this).DataTable({
                    pageLength: 25,
                    lengthMenu: [[25, 50, 100, -1], [25, 50, 100, "Tất cả"]],
                    order: [],
                    language: {
                        lengthMenu: "Hiển thị _MENU_ dòng",
                        info: "Hiển thị _START_ đến _END_ của _TOTAL_ bản ghi",
                        infoEmpty: "Không có bản ghi",
                        infoFiltered: "(lọc từ _MAX_ bản ghi)",
                        paginate: {first:"«",previous:"‹",next:"›",last:"»"},
                        zeroRecords: "Không tìm thấy kết quả",
                        emptyTable: "Không có dữ liệu"
                    },
                    searching: false,
                    dom: '<"row"<"col-sm-12"l>>rtip'
                });
            }
        });
    }
});
</script>
@endsection
