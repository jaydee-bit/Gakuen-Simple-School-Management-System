<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EduSystem')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary:   #4f46e5;
            --primary-hover: #4338ca;
            --success:   #10b981;
            --danger:    #ef4444;
            --warning:   #f59e0b;
            --light-bg:  #f8fafc;
            --card-bg:   #ffffff;
            --border:    #e2e8f0;
            --text:      #1e293b;
            --muted:     #64748b;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--light-bg);
            color: var(--text);
            min-height: 100vh;
        }

        /* ── Navbar ── */
        .navbar {
            background: #1e1b4b !important;
            padding: 0.75rem 0;
            box-shadow: 0 1px 3px rgba(0,0,0,.2);
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.15rem;
            color: #fff !important;
            display: flex;
            align-items: center;
            gap: .5rem;
        }
        .navbar-brand .brand-icon {
            width: 32px; height: 32px;
            background: var(--primary);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: .9rem;
        }
        .nav-link {
            color: rgba(255,255,255,.75) !important;
            font-size: .875rem;
            font-weight: 500;
            padding: .5rem .85rem !important;
            border-radius: 6px;
            transition: all .15s;
        }
        .nav-link:hover, .nav-link.active {
            color: #fff !important;
            background: rgba(255,255,255,.1);
        }

        /* ── Role badges ── */
        .role-badge {
            font-size: .7rem;
            font-weight: 600;
            padding: .25rem .6rem;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: .04em;
        }
        .role-admin   { background:#ede9fe; color:#5b21b6; }
        .role-faculty { background:#dbeafe; color:#1e40af; }
        .role-student { background:#d1fae5; color:#065f46; }

        /* ── Cards ── */
        .card {
            border: 1px solid var(--border);
            border-radius: 12px;
            background: var(--card-bg);
            box-shadow: 0 1px 3px rgba(0,0,0,.05);
        }

        /* ── Tables ── */
        .table-card { border-radius: 12px; overflow: hidden; }
        .table { margin-bottom: 0; }
        .table thead th {
            background: #f1f5f9;
            color: var(--muted);
            font-size: .75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .06em;
            border-bottom: 1px solid var(--border);
            padding: .85rem 1rem;
        }
        .table tbody td {
            padding: .9rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            font-size: .875rem;
        }
        .table tbody tr:last-child td { border-bottom: none; }
        .table tbody tr:hover { background: #f8fafc; }

        /* ── Buttons ── */
        .btn { font-size: .8rem; font-weight: 500; border-radius: 8px; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-hover); border-color: var(--primary-hover); }
        .btn-icon { width: 32px; height: 32px; padding: 0; display:inline-flex; align-items:center; justify-content:center; border-radius: 8px; }

        /* ── Forms ── */
        .form-control, .form-select {
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: .875rem;
            padding: .6rem .85rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79,70,229,.1);
        }
        .form-label { font-size: .8rem; font-weight: 600; color: var(--muted); text-transform: uppercase; letter-spacing: .05em; margin-bottom: .4rem; }

        /* ── Page header ── */
        .page-header { margin-bottom: 1.5rem; }
        .page-title { font-size: 1.4rem; font-weight: 700; color: var(--text); margin: 0; }
        .page-subtitle { font-size: .85rem; color: var(--muted); margin-top: .2rem; }

        /* ── Alerts ── */
        .alert { border: none; border-radius: 10px; font-size: .875rem; }
        .alert-success { background: #f0fdf4; color: #166534; }
        .alert-danger  { background: #fef2f2; color: #991b1b; }

        /* ── Tabs ── */
        .nav-tabs { border-bottom: 2px solid var(--border); margin-bottom: 1.25rem; }
        .nav-tabs .nav-link {
            color: var(--muted) !important;
            background: none;
            border: none;
            border-bottom: 2px solid transparent;
            margin-bottom: -2px;
            border-radius: 0;
            padding: .65rem 1rem !important;
            font-size: .875rem;
        }
        .nav-tabs .nav-link.active {
            color: var(--primary) !important;
            border-bottom-color: var(--primary);
            background: none;
        }

        /* ── Avatar ── */
        .avatar {
            width: 34px; height: 34px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: .8rem;
            flex-shrink: 0;
        }

        /* ── Empty state ── */
        .empty-state { padding: 3rem 1rem; text-align: center; color: var(--muted); }
        .empty-state i { font-size: 2.5rem; opacity: .3; display: block; margin-bottom: .75rem; }

        /* ── Subject grid cards ── */
        .subject-card {
            border: 1px solid var(--border);
            border-radius: 12px;
            background: var(--card-bg);
            padding: 1.25rem;
            transition: box-shadow .2s, transform .15s;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .subject-card:hover {
            box-shadow: 0 4px 16px rgba(0,0,0,.08);
            transform: translateY(-2px);
        }
        .subject-card-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: .75rem;
        }
        .subject-icon {
            width: 40px; height: 40px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }
        .subject-card h6 { font-weight: 700; font-size: .95rem; margin-bottom: .1rem; color: var(--text); }
        .subject-meta { font-size: .78rem; color: var(--muted); display: flex; align-items: center; gap: .3rem; margin-top: .3rem; }
        .subject-card-footer {
            margin-top: auto;
            padding-top: .85rem;
            border-top: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* subject color accents */
        .accent-0 { background:#ede9fe; color:#5b21b6; }
        .accent-1 { background:#dbeafe; color:#1e40af; }
        .accent-2 { background:#d1fae5; color:#065f46; }
        .accent-3 { background:#fef3c7; color:#92400e; }
        .accent-4 { background:#fce7f3; color:#9d174d; }
        .accent-5 { background:#e0f2fe; color:#075985; }
        .accent-6 { background:#f0fdf4; color:#166534; }
        .accent-7 { background:#fff7ed; color:#9a3412; }
        .accent-8 { background:#f5f3ff; color:#4c1d95; }
        .accent-9 { background:#ecfdf5; color:#064e3b; }
    </style>
</head>
<body>

    @include('includes.nav')

    <div class="container py-4">

        @if (session('success'))
            <div class="alert alert-success d-flex align-items-center gap-2 mb-3" role="alert">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger d-flex align-items-center gap-2 mb-3" role="alert">
                <i class="bi bi-exclamation-circle-fill"></i>
                {{ session('error') }}
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
