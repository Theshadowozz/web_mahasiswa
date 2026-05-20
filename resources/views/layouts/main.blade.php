<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Akademik')</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            color: #1f2937;
            background: #f3f4f6;
        }

        .navbar {
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
        }

        .nav-inner {
            width: min(1180px, calc(100% - 32px));
            min-height: 64px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .brand {
            color: #111827;
            font-size: 18px;
            font-weight: 800;
            text-decoration: none;
        }

        .nav-menu {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .nav-link {
            display: inline-flex;
            align-items: center;
            min-height: 38px;
            border-radius: 6px;
            padding: 8px 12px;
            color: #374151;
            font-weight: 700;
            text-decoration: none;
        }

        .nav-link.active,
        .nav-link:hover {
            color: #ffffff;
            background: #2563eb;
        }

        .page {
            width: min(1180px, calc(100% - 32px));
            margin: 32px auto;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        h1 {
            margin: 0 0 6px;
            font-size: 28px;
        }

        p {
            margin: 0;
            color: #4b5563;
        }

        .panel {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 24px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        }

        .table-wrap {
            overflow-x: auto;
        }

        .table-tools {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 16px;
            margin-bottom: 16px;
            flex-wrap: wrap;
        }

        .search-form {
            display: flex;
            gap: 8px;
            align-items: flex-end;
            flex-wrap: wrap;
        }

        .search-form .field {
            min-width: min(320px, 100%);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th,
        td {
            padding: 12px 10px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
            vertical-align: top;
        }

        th {
            color: #4b5563;
            font-size: 12px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .sort-link {
            color: inherit;
            text-decoration: none;
        }

        .sort-link:hover {
            color: #2563eb;
        }

        .sort-indicator {
            margin-left: 4px;
            color: #2563eb;
            font-size: 11px;
        }

        .button {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            min-height: 42px;
            border: 0;
            border-radius: 6px;
            padding: 10px 16px;
            font: inherit;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .button.primary {
            color: #ffffff;
            background: #2563eb;
        }

        .button.secondary,
        .button.neutral {
            color: #1f2937;
            background: #e5e7eb;
        }

        .button.success {
            color: #ffffff;
            background: #16a34a;
        }

        .button.danger {
            color: #ffffff;
            background: #dc2626;
        }

        .button.small {
            min-height: 34px;
            padding: 8px 12px;
            font-size: 13px;
        }

        .row-actions,
        .page-actions,
        .form-actions {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .row-actions form {
            margin: 0;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .field.full {
            grid-column: 1 / -1;
        }

        label {
            font-size: 14px;
            font-weight: 700;
        }

        input,
        select,
        textarea {
            width: 100%;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            padding: 11px 12px;
            font: inherit;
            background: #ffffff;
        }

        textarea {
            min-height: 112px;
            resize: vertical;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: 3px solid #bfdbfe;
            border-color: #2563eb;
        }

        .form-actions {
            margin-top: 20px;
        }

        .alert {
            margin-bottom: 16px;
            padding: 12px 14px;
            border-radius: 6px;
            color: #166534;
            background: #dcfce7;
            border: 1px solid #86efac;
        }

        .error {
            color: #b91c1c;
            font-size: 13px;
        }

        .empty {
            color: #6b7280;
        }

        .detail-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            margin: 0;
        }

        .detail-list div {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 14px;
            background: #f9fafb;
        }

        .detail-list dt {
            margin-bottom: 6px;
            color: #6b7280;
            font-size: 13px;
            font-weight: 700;
        }

        .detail-list dd {
            margin: 0;
            color: #111827;
        }

        .pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-top: 18px;
            color: #4b5563;
            font-size: 14px;
            flex-wrap: wrap;
        }

        .pagination-links {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .pagination-current {
            color: #111827;
            font-weight: 700;
        }

        @media (max-width: 760px) {
            .form-grid,
            .detail-list {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-inner">
            <a class="brand" href="{{ route('mahasiswa.index') }}">Akademik</a>
            <div class="nav-menu">
                <a class="nav-link @if(request()->routeIs('mahasiswa.*')) active @endif" href="{{ route('mahasiswa.index') }}">Mahasiswa</a>
                <a class="nav-link @if(request()->routeIs('dosen.*')) active @endif" href="{{ route('dosen.index') }}">Dosen</a>
                <a class="nav-link @if(request()->routeIs('prodi.*')) active @endif" href="{{ route('prodi.index') }}">Prodi</a>
            </div>
        </div>
    </nav>

    <main class="page">
        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>
