<!DOCTYPE html>
<html lang="id" dir="ltr">
<head>
    <meta charset="utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Verifikasi') — FAFGEN Admin</title>
    <link rel="icon" type="image/svg" href="/admin-assets/images/favicon.svg"/>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet"/>
    <link rel="stylesheet" href="/admin-build/assets/app-rprX-FHT.css"/>
    <script src="/admin-assets/js/perfect-scrollbar.min.js"></script>
    <script defer src="/admin-assets/js/popper.min.js"></script>
    <script defer src="/admin-assets/js/alpine.min.js"></script>
    @stack('styles')
    <style>
        body { background: #f1f5f9; font-family: 'Nunito', sans-serif; }
        .verif-page { min-height: 100vh; }
        .verif-header {
            background: linear-gradient(135deg, #a57c36 0%, #765717 100%);
            color: #fff;
            padding: 20px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            position: sticky;
            top: 0;
            z-index: 10;
            box-shadow: 0 2px 12px rgba(165,124,54,0.25);
        }
        .verif-header .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .verif-header .brand-icon {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
        .verif-header .brand-text {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 18px;
            font-weight: 700;
            color: #fff;
        }
        .verif-header .brand-text span {
            font-size: 12px;
            font-weight: 400;
            opacity: 0.8;
        }
        .verif-header .back-btn {
            display: flex;
            align-items: center;
            gap: 6px;
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            padding: 8px 14px;
            border-radius: 8px;
            background: rgba(255,255,255,0.15);
            transition: all 0.2s;
            border: 1px solid rgba(255,255,255,0.25);
        }
        .verif-header .back-btn:hover {
            background: rgba(255,255,255,0.25);
            color: #fff;
        }
        .verif-body {
            padding: 24px 28px;
            max-width: 1200px;
            margin: 0 auto;
        }
        /* Card */
        .verif-card {
            background: #fff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
        }
        .verif-card-header {
            padding: 16px 24px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            background: #fff;
        }
        .verif-card-header h2 {
            font-size: 15px;
            font-weight: 700;
            color: #1e293b;
        }
        .verif-card-body {
            padding: 0;
        }
        /* Stats grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 20px;
        }
        @media (max-width: 768px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .verif-body { padding: 16px; }
        }
        .stat-box {
            background: #fff;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            padding: 18px 16px;
            text-align: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .stat-box:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .stat-num {
            font-size: 30px;
            font-weight: 800;
            font-family: 'Space Grotesk', sans-serif;
            line-height: 1;
            margin-bottom: 4px;
        }
        .stat-label {
            font-size: 12px;
            color: #94a3b8;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        /* Table */
        .verif-table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .verif-table thead th {
            text-align: left;
            padding: 10px 16px;
            background: #f8fafc;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #64748b;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }
        .verif-table tbody td {
            padding: 12px 16px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }
        .verif-table tbody tr:hover td { background: #f8fafc; }
        .verif-table tbody tr:last-child td { border-bottom: none; }
        .verif-table tbody tr.row-verified td { background: #f8f1de; }
        .verif-table tbody tr.row-submitted td { background: #f8f1de; }
        .verif-table tbody tr.row-rejected td { background: #fff5f5; }
        /* User cell */
        .user-cell { display: flex; align-items: center; gap: 10px; }
        .user-avatar {
            width: 34px; height: 34px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 13px; color: #fff; flex-shrink: 0;
            background: linear-gradient(135deg, #a57c36, #d9b56b);
        }
        .user-name { font-weight: 600; color: #1e293b; font-size: 13px; }
        .user-email { font-size: 11px; color: #94a3b8; }
        /* Badges */
        .badge {
            display: inline-flex; align-items: center;
            padding: 4px 10px; border-radius: 20px;
            font-size: 11px; font-weight: 700; white-space: nowrap;
        }
        .badge-pending { background: #fffbeb; color: #92400e; border: 1px solid rgba(245,158,11,0.3); }
        .badge-submitted { background: #f8f1de; color: #1d4ed8; border: 1px solid rgba(165,124,54,0.3); }
        .badge-verified { background: #f8f1de; color: #065f46; border: 1px solid rgba(165,124,54,0.3); }
        .badge-rejected { background: #fff1f2; color: #991b1b; border: 1px solid rgba(239,68,68,0.3); }
        /* Buttons */
        .btn-sm {
            padding: 6px 14px; border-radius: 8px;
            font-size: 12px; font-weight: 600; cursor: pointer;
            transition: all 0.2s; border: none;
        }
        .btn-ghost {
            background: transparent; color: #64748b;
            border: 1.5px solid #e2e8f0;
        }
        .btn-ghost:hover { background: #f1f5f9; }
        .btn-approve {
            background: #a57c36; color: #fff;
            border: none; box-shadow: 0 2px 8px rgba(165,124,54,0.3);
        }
        .btn-approve:hover { background: #765717; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(165,124,54,0.4); }
        .btn-reject {
            background: #fff; color: #ef4444;
            border: 1.5px solid #ef4444;
        }
        .btn-reject:hover { background: #fff1f2; }
        .btn-view {
            background: #fff; color: #a57c36;
            border: 1.5px solid #e2e8f0;
            padding: 6px 10px; border-radius: 8px; font-size: 12px;
            cursor: pointer; display: inline-flex; align-items: center; justify-content: center;
            text-decoration: none; transition: all 0.2s;
        }
        .btn-view:hover { background: #f8f1de; border-color: #a57c36; }
        /* Filter bar */
        .filter-bar {
            display: flex; align-items: center; gap: 8px; flex-wrap: wrap;
        }
        .filter-select {
            padding: 7px 12px; border: 1.5px solid #e2e8f0;
            border-radius: 8px; font-size: 13px; background: #fff;
            color: #374151; cursor: pointer; font-family: inherit;
        }
        .filter-select:focus { outline: none; border-color: #a57c36; box-shadow: 0 0 0 3px rgba(165,124,54,0.1); }
        .search-field {
            padding: 7px 12px; border: 1.5px solid #e2e8f0;
            border-radius: 8px; font-size: 13px; width: 200px;
            font-family: inherit; background: #fff;
        }
        .search-field:focus { outline: none; border-color: #a57c36; box-shadow: 0 0 0 3px rgba(165,124,54,0.1); }
        /* Data pills */
        .data-pill { font-size: 12px; color: #475569; display: flex; align-items: center; gap: 4px; }
        /* Dist tag */
        .dist-tag {
            background: #f8f1de; color: #065f46;
            border: 1px solid rgba(165,124,54,0.3);
            padding: 2px 8px; border-radius: 20px;
            font-size: 11px; font-weight: 600;
        }
        /* Pagination */
        .pagination { padding: 14px 20px; border-top: 1px solid #e2e8f0; display: flex; justify-content: center; }
        .pagination nav div { display: flex; gap: 4px; }
        .pagination nav a, .pagination nav span {
            padding: 6px 12px; border-radius: 8px;
            font-size: 13px; text-decoration: none;
            border: 1px solid #e2e8f0; color: #374151;
            transition: all 0.2s;
        }
        .pagination nav a:hover { background: #f8f1de; border-color: #a57c36; color: #a57c36; }
        .pagination nav span.bg-blue-600 { background: #a57c36; border-color: #a57c36; color: #fff; }
        /* Bulk bar */
        .bulk-bar {
            display: none; padding: 12px 20px;
            background: #f8f1de; border-top: 1px solid #e2e8f0;
            align-items: center; justify-content: space-between;
        }
        .bulk-bar.active { display: flex; }
        /* Section card for show page */
        .section-card {
            background: #fff; border-radius: 14px;
            border: 1px solid #e2e8f0;
            margin-bottom: 16px; overflow: hidden;
        }
        .section-card-header {
            padding: 14px 20px; border-bottom: 1px solid #f1f5f9;
            display: flex; align-items: center; justify-content: space-between;
        }
        .section-card-header h3 {
            font-size: 13px; font-weight: 700; color: #1e293b;
            display: flex; align-items: center; gap: 8px;
        }
        .section-card-body { padding: 16px 20px; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        @media (max-width: 768px) { .info-grid { grid-template-columns: 1fr; } }
        .info-table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .info-table td { padding: 8px 0; border-bottom: 1px solid #f8fafc; vertical-align: top; }
        .info-table td:first-child { color: #94a3b8; width: 36%; padding-right: 16px; font-size: 12px; }
        .info-table td:last-child { color: #1e293b; font-weight: 500; }
        .info-table tr:last-child td { border-bottom: none; }
        /* Commit items */
        .commit-item {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 14px; border-radius: 10px;
            border: 1.5px solid #e2e8f0;
            font-size: 13px; margin-bottom: 8px;
            transition: all 0.2s;
        }
        .commit-item.done { border-color: rgba(165,124,54,0.3); background: #f8f1de; color: #065f46; }
        .commit-item.miss { border-color: #f1f5f9; background: #f8fafc; color: #94a3b8; }
        .commit-check { font-weight: 700; font-size: 14px; }
        .commit-item.done .commit-check { color: #a57c36; }
        .commit-item.miss .commit-check { color: #cbd5e1; text-decoration: line-through; }
        /* Image grid */
        .img-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .img-cell { text-align: center; }
        .img-label { font-size: 12px; font-weight: 700; margin-bottom: 6px; color: #475569; }
        .img-cell img {
            max-width: 100%; max-height: 200px; border-radius: 10px;
            border: 1px solid #e2e8f0; object-fit: cover;
            cursor: pointer; transition: transform 0.2s;
        }
        .img-cell img:hover { transform: scale(1.02); box-shadow: 0 4px 16px rgba(0,0,0,0.12); }
        /* Action bar */
        .action-bar {
            background: #fff; border-radius: 14px;
            border: 1px solid #e2e8f0; padding: 20px; margin-top: 16px;
        }
        .action-bar h4 { font-size: 14px; font-weight: 700; margin-bottom: 12px; }
        .action-btn {
            padding: 10px 20px; border-radius: 10px;
            font-size: 13px; font-weight: 700; cursor: pointer;
            transition: all 0.2s; border: none;
        }
        .action-btn-approve {
            background: #a57c36; color: #fff;
            box-shadow: 0 4px 12px rgba(165,124,54,0.3);
        }
        .action-btn-approve:hover {
            background: #765717; transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(165,124,54,0.4);
        }
        .action-btn-reject {
            background: #fff; color: #ef4444;
            border: 1.5px solid #ef4444;
        }
        .action-btn-reject:hover { background: #fff1f2; }
        /* Reject form */
        .reject-form {
            display: none; background: #fff1f2;
            border: 1px solid rgba(239,68,68,0.3);
            border-radius: 10px; padding: 16px; margin-top: 12px;
        }
        .reject-form textarea {
            width: 100%; padding: 10px; border: 1.5px solid rgba(239,68,68,0.4);
            border-radius: 8px; font-size: 13px;
            font-family: inherit; resize: vertical;
            background: #fff;
        }
        .reject-form textarea:focus { outline: none; border-color: #ef4444; }
        /* Status banner */
        .status-banner {
            border-radius: 12px; padding: 14px 20px; margin-bottom: 16px;
            border: 1.5px solid; display: flex; align-items: center;
            justify-content: space-between; flex-wrap: wrap; gap: 12px;
        }
        .status-banner.verified { background: #f8f1de; border-color: rgba(165,124,54,0.4); }
        .status-banner.submitted { background: #f8f1de; border-color: rgba(165,124,54,0.4); }
        .status-banner.rejected { background: #fff1f2; border-color: rgba(239,68,68,0.4); }
        .status-banner.pending { background: #fffbeb; border-color: rgba(245,158,11,0.4); }
        /* Back link */
        .back-link {
            display: inline-flex; align-items: center; gap: 6px;
            color: rgba(255,255,255,0.85); font-size: 13px;
            font-weight: 600; text-decoration: none;
            padding: 8px 14px; border-radius: 8px;
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.25);
            transition: all 0.2s;
        }
        .back-link:hover { background: rgba(255,255,255,0.25); color: #fff; }
        /* Empty state */
        .empty-state { text-align: center; padding: 48px 20px; color: #94a3b8; }
        .empty-state .icon { font-size: 40px; margin-bottom: 8px; }
        .empty-state p { font-size: 13px; }
        /* Verified already */
        .verified-badge {
            background: #f8f1de; border: 1px solid rgba(165,124,54,0.3);
            border-radius: 12px; padding: 16px 20px;
            text-align: center; color: #065f46; font-weight: 600;
            font-size: 14px; margin-top: 16px;
        }
        /* Alert */
        .alert { margin: 16px 20px; border-radius: 10px; padding: 12px 16px; font-size: 13px; }
        .alert-success { background: #f8f1de; color: #065f46; border: 1px solid rgba(165,124,54,0.3); }
        .alert-danger { background: #fff1f2; color: #991b1b; border: 1px solid rgba(239,68,68,0.3); }
        /* Avatar grid for show page */
        .avatar-md {
            width: 48px; height: 48px; border-radius: 50%;
            background: linear-gradient(135deg, #a57c36, #d9b56b);
            color: #fff; display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 18px; font-family: 'Space Grotesk', sans-serif;
        }
        .profile-info h2 { font-size: 20px; font-weight: 700; color: #1e293b; }
        .profile-meta { font-size: 12px; color: #94a3b8; margin-top: 2px; }
        /* Review page header */
        .review-header {
            padding: 20px 28px;
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            color: #fff;
            display: flex; align-items: center; justify-content: space-between;
            gap: 16px; flex-wrap: wrap;
        }
        .review-header .left { display: flex; align-items: center; gap: 16px; }
        .review-header .title { font-size: 18px; font-weight: 700; color: #fff; }
        .review-header .subtitle { font-size: 12px; color: rgba(255,255,255,0.6); margin-top: 2px; }
        /* Social link */
        .social-link { color: #a57c36; text-decoration: none; font-size: 11px; }
        .social-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="verif-page">
        {{-- Sticky Header --}}
        <div class="verif-header">
            <div class="brand">
                <div class="brand-icon">✓</div>
                <div class="brand-text">
                    Verifikasi Affiliate
                    <span>— FAFGEN Admin</span>
                </div>
            </div>
            @yield('header-actions')
        </div>

        {{-- Flash Messages --}}
        @if(session('success'))
        <div style="padding:12px 28px;max-width:1200px;margin:0 auto;">
            <div class="alert alert-success" style="margin:0;">✅ {{ session('success') }}</div>
        </div>
        @endif
        @if(session('error'))
        <div style="padding:12px 28px;max-width:1200px;margin:0 auto;">
            <div class="alert alert-danger" style="margin:0;">❌ {{ session('error') }}</div>
        </div>
        @endif

        {{-- Main Content --}}
        <div class="verif-body">
            @yield('content')
        </div>
    </div>

    @stack('scripts')
    <script>
    // Checkbox bulk
    function toggleAll(el) {
        document.querySelectorAll('.row-check:not(:disabled)').forEach(cb => cb.checked = el.checked);
        updateBulk();
    }
    document.querySelectorAll('.row-check').forEach(cb => cb.addEventListener('change', updateBulk));
    function updateBulk() {
        const checked = document.querySelectorAll('.row-check:checked').length;
        const el = document.getElementById('selectedCount');
        const bar = document.querySelector('.bulk-bar');
        if (el) el.textContent = checked;
        if (bar) bar.classList.toggle('active', checked > 0);
    }
    // Image modal
    document.querySelectorAll('.img-cell img').forEach(img => {
        img.addEventListener('click', () => window.open(img.src, '_blank'));
    });
    </script>
</body>
</html>
