<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ env('CDN_URL') }}/vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            background: #f8fafc;
            padding: 24px;
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: #334155;
            line-height: 1.6;
        }

        /* Card sections */
        .stats-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,.06), 0 4px 12px rgba(0,0,0,.04);
            margin-bottom: 24px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }
        .stats-card-header {
            padding: 16px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid #f1f5f9;
        }
        .stats-card-header .icon-circle {
            width: 40px; height: 40px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; color: #fff;
            flex-shrink: 0;
        }
        .icon-danger { background: linear-gradient(135deg, #ef4444, #dc2626); }
        .icon-warning { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .icon-info { background: linear-gradient(135deg, #3b82f6, #2563eb); }
        .stats-card-header h3 {
            margin: 0; font-size: 15px; font-weight: 700; color: #1e293b;
        }
        .stats-card-header .badge-count {
            margin-left: auto;
            background: #f1f5f9; color: #64748b;
            padding: 4px 12px; border-radius: 20px;
            font-size: 12px; font-weight: 600;
        }
        .stats-card-body { padding: 0; }

        /* Modern Table */
        .tbl-modern {
            width: 100%; border-collapse: collapse;
            font-size: 13px;
        }
        .tbl-modern thead th {
            background: #1e293b;
            color: #e2e8f0;
            font-weight: 600;
            padding: 10px 14px;
            text-align: center;
            white-space: nowrap;
            border: 1px solid #334155;
            font-size: 12px;
            letter-spacing: 0.02em;
        }
        .tbl-modern thead tr:first-child th {
            background: linear-gradient(135deg, #1e3a5f 0%, #1e40af 100%);
            font-size: 13px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }
        .tbl-modern thead th.year-header {
            background: #1e3a5f;
            border-bottom: 2px solid #3b82f6;
        }
        .tbl-modern thead th.hk-header {
            background: #334155;
            font-size: 11px;
        }
        .tbl-modern tbody td {
            padding: 10px 14px;
            border-bottom: 1px solid #f1f5f9;
            text-align: center;
            vertical-align: middle;
        }
        .tbl-modern tbody td:nth-child(2),
        .tbl-modern tbody td:nth-child(3) { text-align: left; }
        .tbl-modern tbody tr:hover { background: #f0f7ff; }
        .tbl-modern tbody tr:nth-child(even) { background: #fafbfc; }
        .tbl-modern tbody tr:nth-child(even):hover { background: #eef4ff; }
        .tbl-modern tbody td:first-child {
            font-weight: 600; color: #94a3b8; width: 40px;
        }
        .tbl-modern tbody .empty-row td {
            text-align: center; color: #94a3b8; padding: 20px;
            font-style: italic;
        }

        /* Responsive */
        .table-wrapper { overflow-x: auto; }

        /* Footer note */
        .stats-footer {
            text-align: center; color: #94a3b8; font-size: 11px;
            padding: 16px; border-top: 1px solid #f1f5f9;
        }
    </style>
</head>
<body>
    @yield('content')
</body>
</html>
