<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SIMORA</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('image/simora-icon.svg') }}">

    <link rel="stylesheet" type="text/css" href="{{ asset('backend/extra-libs/multicheck/multicheck.css') }}">
    <link href="{{ asset('backend/libs/datatables.net-bs4/css/dataTables.bootstrap4.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/dist/css/style.min.css') }}" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --primary: #dc2626;
            --primary-dark: #991b1b;
            --primary-soft: #fee2e2;
            --dark: #111827;
            --text: #111827;
            --muted: #8b93a7;
            --bg: #f6f7fb;
            --white: #ffffff;
            --line: #eceff5;
            --shadow: 0 20px 45px rgba(17, 24, 39, 0.08);
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            min-height: 100%;
            margin: 0;
            background: var(--bg);
            font-family: 'Inter', 'Poppins', 'Segoe UI', Arial, sans-serif;
            color: var(--text);
            overflow-x: hidden;
        }

        a {
            text-decoration: none !important;
        }

        button {
            font-family: inherit;
        }

        .preloader {
            background: var(--bg);
        }

        .lds-ripple .lds-pos {
            border-color: var(--primary);
        }

        .app-wrapper {
            min-height: 100vh;
            position: relative;
            overflow: visible !important;
            background:
                radial-gradient(circle at 18% 12%, rgba(220, 38, 38, 0.08), transparent 24%),
                radial-gradient(circle at 86% 18%, rgba(220, 38, 38, 0.05), transparent 25%),
                linear-gradient(135deg, #f8fafc 0%, #f4f6fa 48%, #f9fafb 100%);
        }

        .app-wrapper::before {
            content: "";
            position: fixed;
            top: -180px;
            right: -160px;
            width: 440px;
            height: 440px;
            background: radial-gradient(circle, rgba(220, 38, 38, 0.10), transparent 66%);
            z-index: 0;
            pointer-events: none;
        }

        .app-wrapper::after {
            content: "";
            position: fixed;
            left: 22%;
            bottom: -260px;
            width: 560px;
            height: 560px;
            background: radial-gradient(circle, rgba(15, 23, 42, 0.04), transparent 68%);
            z-index: 0;
            pointer-events: none;
        }

        /* SIDEBAR */
        .mini-sidebar {
            position: fixed;
            top: 24px;
            left: 26px;
            width: 78px;
            height: calc(100vh - 48px);
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(18px);
            border-radius: 28px;
            box-shadow: 0 24px 55px rgba(15, 23, 42, 0.12);
            z-index: 10000;
            padding: 16px 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            overflow-y: auto;
            scrollbar-width: none;
            -ms-overflow-style: none;
            transition: width .28s ease, border-radius .28s ease, padding .28s ease, align-items .28s ease;
        }

        .mini-sidebar::-webkit-scrollbar {
            display: none;
            width: 0;
            height: 0;
        }

        .admin-brand-full {
            width: 46px;
            min-height: 46px;
            padding: 0;
            margin: 0 auto 18px;
            border-radius: 14px;
            background: transparent;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            transition: .28s ease;
        }

        .admin-brand-wordmark {
            display: none;
            height: 34px;
            width: auto;
            object-fit: contain;
        }

        .admin-brand-mark {
            display: block;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            object-fit: contain;
        }

        .app-wrapper.sidebar-expanded .admin-brand-full {
            width: 100%;
            min-height: 62px;
            padding: 8px 10px 14px;
            margin: 0 0 14px;
            border-radius: 0;
            background: transparent;
            border: none;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            justify-content: flex-start;
            overflow: visible;
        }

        .app-wrapper.sidebar-expanded .admin-brand-wordmark {
            display: block;
        }

        .app-wrapper.sidebar-expanded .admin-brand-mark {
            display: none;
        }

        .icon-menu {
            list-style: none;
            padding: 0;
            margin: 0;
            width: 100%;
        }

        .icon-menu li {
            margin-bottom: 9px;
            position: relative;
        }

        .icon-menu a {
            width: 46px;
            height: 44px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #4b5563;
            font-size: 16px;
            transition: .2s ease;
            position: relative;
            margin: 0 auto;
        }

        .sidebar-badge {
            margin-left: auto;
            background: #dc2626;
            color: #ffffff;
            font-size: 11px;
            font-weight: 800;
            padding: 2px 7px;
            border-radius: 999px;
            line-height: 1.3;
        }

        .icon-menu a.active .sidebar-badge {
            background: #ffffff;
            color: #dc2626;
        }

        .app-wrapper:not(.sidebar-expanded) .sidebar-badge {
            display: none;
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(17, 24, 39, 0.55);
            z-index: 9998;
            backdrop-filter: blur(2px);
        }

        .sidebar-backdrop.show {
            display: block;
        }

        .notif-dropdown-wrap {
            position: relative;
        }

        .notif-count-dot {
            position: absolute;
            top: -4px;
            right: -4px;
            min-width: 19px;
            height: 19px;
            padding: 0 5px;
            border-radius: 999px;
            background: #dc2626;
            color: #ffffff;
            font-size: 10.5px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #ffffff;
        }

        .notif-dropdown-menu {
            display: none;
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            width: 280px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            box-shadow: 0 18px 40px rgba(17, 24, 39, 0.16);
            padding: 12px;
            z-index: 12000;
        }

        .notif-dropdown-wrap.open .notif-dropdown-menu {
            display: block;
        }

        .notif-item-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 12px;
            color: #111827;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
        }

        .notif-item-link:hover {
            background: #f9fafb;
            color: #dc2626;
        }

        .icon-menu a:hover {
            background: #f6f7fb;
            color: var(--primary);
        }

        .icon-menu a.active {
            background: var(--primary);
            color: #ffffff;
            box-shadow: 0 14px 28px rgba(220, 38, 38, .28);
        }

        .icon-menu a.active::before {
            content: "";
            position: absolute;
            left: -10px;
            width: 4px;
            height: 24px;
            background: var(--primary);
            border-radius: 999px;
        }

        .icon-menu a span {
            position: absolute;
            left: 68px;
            background: var(--dark);
            color: #ffffff;
            font-size: 12px;
            font-weight: 700;
            padding: 8px 11px;
            border-radius: 10px;
            white-space: nowrap;
            opacity: 0;
            transform: translateX(-6px);
            pointer-events: none;
            transition: .2s ease;
            z-index: 12000;
        }

        .icon-menu a:hover span {
            opacity: 1;
            transform: translateX(0);
        }

        .sidebar-divider {
            width: 34px;
            height: 1px;
            background: #e7ebf3;
            margin: 10px auto 16px;
            transition: .28s ease;
        }

        .menu-section-title {
            display: none;
        }

        .app-wrapper.sidebar-expanded .menu-section-title {
            display: block;
            margin: 8px 0 8px;
            padding: 0 16px;
        }

        .app-wrapper.sidebar-expanded .menu-section-title span {
            font-size: 11px;
            font-weight: 900;
            letter-spacing: .08em;
            color: #a0a8b8;
            text-transform: uppercase;
        }

        .app-wrapper.sidebar-expanded .mini-sidebar {
            width: 250px;
            align-items: stretch;
            padding: 18px 14px;
        }

        .app-wrapper.sidebar-expanded .icon-menu a {
            width: 100%;
            justify-content: flex-start;
            padding: 0 16px;
            gap: 13px;
        }

        .app-wrapper.sidebar-expanded .icon-menu a span {
            position: static;
            opacity: 1;
            transform: none;
            pointer-events: auto;
            background: transparent;
            color: inherit;
            padding: 0;
            font-size: 14px;
            font-weight: 700;
        }

        .app-wrapper.sidebar-expanded .icon-menu a:hover span {
            opacity: 1;
            transform: none;
        }

        .app-wrapper.sidebar-expanded .icon-menu a.active::before {
            left: -14px;
        }

        .app-wrapper.sidebar-expanded .sidebar-divider {
            width: 100%;
        }

        .app-wrapper.sidebar-expanded .main-area {
            margin-left: 290px;
        }

        .app-wrapper.sidebar-expanded .topbar-clean {
            left: 290px !important;
        }

        /* MAIN AREA */
        .main-area {
            position: relative;
            z-index: 5;
            margin-left: 130px;
            padding: 24px 28px 28px 10px;
            min-height: 100vh;
            transition: margin-left .28s ease;
            overflow: visible !important;
        }

        .topbar-clean {
            position: fixed !important;
            top: 18px !important;
            left: 130px !important;
            right: 28px !important;
            z-index: 9999 !important;
            min-height: 76px !important;
            height: auto !important;
            padding: 10px 18px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 18px !important;
            border-radius: 28px !important;
            background: #f8fafc !important;
            border: 1px solid #eef1f6 !important;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08) !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
        }

        .topbar-left {
            display: flex !important;
            align-items: center !important;
            gap: 12px !important;
            flex: 1 !important;
            min-width: 0 !important;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-shrink: 0;
        }

        .sidebar-toggle-btn {
            width: 44px !important;
            height: 44px !important;
            min-width: 44px !important;
            border-radius: 15px !important;
            border: 1px solid #e5e7eb !important;
            outline: none !important;
            background: #ffffff !important;
            color: var(--primary) !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 0 !important;
            cursor: pointer !important;
            box-shadow: none !important;
            appearance: none !important;
            -webkit-appearance: none !important;
            transition: .25s ease !important;
        }

        .sidebar-toggle-btn i {
            font-size: 17px !important;
            line-height: 1 !important;
            display: block !important;
            pointer-events: none !important;
        }

        .sidebar-toggle-btn:hover {
            background: var(--primary) !important;
            color: #ffffff !important;
            border-color: var(--primary) !important;
        }

        .sidebar-toggle-btn:focus,
        .sidebar-toggle-btn:active,
        .sidebar-toggle-btn:focus-visible {
            outline: none !important;
            border-color: #e5e7eb !important;
            box-shadow: 0 0 0 4px rgba(220, 38, 38, 0.10) !important;
        }

        .topbar-search {
            position: relative;
            flex: 1;
            max-width: 680px;
            min-width: 0;
            height: 46px;
            background: transparent !important;
            border: none !important;
            border-radius: 0 !important;
            padding: 0 !important;
            margin: 0 !important;
            display: flex;
            align-items: center;
            box-shadow: none !important;
        }

        .topbar-search i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 16px;
            pointer-events: none;
            z-index: 2;
        }

        .topbar-search-input {
            width: 100% !important;
            height: 100% !important;
            border: none !important;
            outline: none !important;
            background: transparent !important;
            box-shadow: none !important;
            border-radius: 0 !important;
            padding: 0 14px 0 46px !important;
            font-size: 15px !important;
            font-weight: 400 !important;
            color: var(--text) !important;
            min-width: 0;
        }

        .topbar-search-input::placeholder {
            color: #9ca3af;
            font-weight: 400;
        }

        .topbar-search-input:focus,
        .topbar-search-input:active {
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            background: transparent !important;
        }

        .notif-btn {
            width: 44px;
            height: 44px;
            min-width: 44px;
            border-radius: 50%;
            border: 1px solid #e5e7eb !important;
            background: #ffffff !important;
            color: #7f8aa3;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: none !important;
            transition: .23s ease;
        }

        .notif-btn:hover {
            background: var(--primary) !important;
            color: #fff;
            border-color: var(--primary) !important;
        }

        .profile-dropdown {
            position: relative;
        }

        .profile-box {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #ffffff !important;
            border: 1px solid #e5e7eb !important;
            border-radius: 20px;
            padding: 8px 14px 8px 8px;
            box-shadow: none !important;
            position: relative;
            cursor: pointer;
        }

        .profile-box img {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            object-fit: cover;
        }

        .profile-name {
            font-size: 14px;
            font-weight: 800;
            color: var(--text);
            line-height: 1.2;
            max-width: 160px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .profile-email {
            font-size: 12px;
            color: var(--muted);
            max-width: 160px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .dropdown-menu-clean {
            position: absolute;
            right: 0;
            top: 62px;
            width: 220px;
            background: #ffffff;
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 8px;
            box-shadow: 0 22px 48px rgba(15, 23, 42, .12);
            display: none;
            z-index: 12000;
        }

        .profile-dropdown:hover .dropdown-menu-clean {
            display: block;
        }

        .dropdown-menu-clean a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 13px;
            border-radius: 12px;
            color: var(--text);
            font-size: 14px;
            font-weight: 700;
        }

        .dropdown-menu-clean a:hover {
            background: #f9fafb;
            color: var(--primary);
        }

        .content-panel {
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid #eef1f6;
            border-radius: 30px;
            min-height: calc(100vh - 118px);
            padding: 28px;
            box-shadow: 0 18px 45px rgba(17, 24, 39, 0.06);
            margin-top: 112px !important;
            position: relative;
            z-index: 1;
        }

        .card,
        .card-ui {
            background: #ffffff;
            border: 1px solid var(--line);
            border-radius: 24px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .card-header {
            background: #ffffff;
            border-bottom: 1px solid var(--line);
            font-weight: 800;
            color: var(--text);
            padding: 18px 22px;
        }

        .card-body {
            padding: 22px;
        }

        .page-title {
            font-size: 26px;
            font-weight: 900;
            color: var(--text);
            margin-bottom: 5px;
        }

        .page-subtitle {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 24px;
        }

        .btn {
            border-radius: 13px !important;
            font-weight: 700 !important;
            padding: 9px 15px !important;
            border: none !important;
        }

        .btn-primary {
            background: var(--primary) !important;
            border-color: var(--primary) !important;
        }

        .btn-primary:hover {
            background: var(--primary-dark) !important;
        }

        .btn-danger {
            background: #dc2626 !important;
        }

        .btn-success {
            background: #10b981 !important;
        }

        .btn-warning {
            background: #f59e0b !important;
            color: #fff !important;
        }

        .btn-secondary {
            background: #64748b !important;
        }

        .btn-info {
            background: #0ea5e9 !important;
        }

        label {
            font-size: 14px;
            color: var(--text);
            font-weight: 700;
        }

        .form-control,
        .custom-select,
        select,
        textarea,
        input[type="text"],
        input[type="number"],
        input[type="email"],
        input[type="password"],
        input[type="date"] {
            border: 1px solid var(--line) !important;
            border-radius: 14px !important;
            box-shadow: none !important;
            color: var(--text) !important;
        }

        .form-control:focus,
        .custom-select:focus,
        select:focus,
        textarea:focus,
        input:focus {
            border-color: var(--primary) !important;
            box-shadow: 0 0 0 4px rgba(220, 38, 38, .10) !important;
        }

        .topbar-search .topbar-search-input,
        .topbar-search .topbar-search-input:focus,
        .topbar-search .topbar-search-input:active {
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            background: transparent !important;
            border-radius: 0 !important;
        }

        .table {
            color: var(--text);
        }

        .table thead th {
            background: #f9fafb;
            border-bottom: 1px solid var(--line);
            color: #4b5563;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .5px;
            padding: 14px;
        }

        .table td {
            border-color: #edf1f7;
            vertical-align: middle;
            padding: 14px;
            font-size: 14px;
        }

        .table tbody tr:hover {
            background: #fafafa;
        }

        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            border: 1px solid var(--line) !important;
            border-radius: 13px !important;
            padding: 8px 12px !important;
            outline: none !important;
            box-shadow: none !important;
        }

        .dataTables_wrapper .dataTables_filter input:focus,
        .dataTables_wrapper .dataTables_length select:focus {
            border-color: var(--primary) !important;
            box-shadow: 0 0 0 4px rgba(220, 38, 38, .10) !important;
        }

        .page-link {
            color: var(--primary);
            border: 1px solid var(--line);
            border-radius: 10px !important;
            margin: 0 3px;
        }

        .page-item.active .page-link {
            background: var(--primary);
            border-color: var(--primary);
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 22px;
        }

        .left-column,
        .right-column {
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        .stats-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }

        .stat-card {
            padding: 18px;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 24px;
            box-shadow: var(--shadow);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
        }

        .icon-wrap {
            width: 46px;
            height: 46px;
            border-radius: 16px;
            background: #fef2f2;
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .stat-change {
            background: #ecfdf5;
            color: #10b981;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
        }

        .stat-label {
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .stat-value {
            font-size: 25px;
            color: var(--text);
            font-weight: 900;
            margin-bottom: 6px;
        }

        .stat-desc {
            font-size: 12px;
            color: var(--muted);
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 22px 0;
        }

        .panel-title {
            font-size: 18px;
            font-weight: 900;
            color: var(--text);
        }

        .panel-subtitle {
            font-size: 13px;
            color: var(--muted);
            margin-top: 4px;
        }

        .chart-body {
            padding: 18px 22px 22px;
        }

        .chart-placeholder {
            height: 320px;
            border-radius: 20px;
            background:
                linear-gradient(180deg, rgba(220, 38, 38, .08), rgba(220, 38, 38, 0)),
                linear-gradient(90deg, rgba(17, 24, 39, .04) 1px, transparent 1px),
                linear-gradient(180deg, rgba(17, 24, 39, .04) 1px, transparent 1px);
            background-size: 100% 100%, 60px 100%, 100% 60px;
            position: relative;
            overflow: hidden;
            border: 1px solid #edf1f7;
        }

        .fake-line {
            position: absolute;
            inset: 0;
        }

        .quick-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .mini-card,
        .info-card,
        .table-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 24px;
            box-shadow: var(--shadow);
        }

        .mini-card {
            padding: 18px;
        }

        .mini-card h4 {
            color: var(--muted);
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .mini-card .big {
            font-size: 23px;
            font-weight: 900;
            color: var(--text);
        }

        .info-card {
            padding: 20px;
        }

        .info-list {
            list-style: none;
            padding: 0;
            margin: 18px 0 0;
        }

        .info-list li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #edf1f7;
            font-size: 14px;
        }

        .info-list li:last-child {
            border-bottom: none;
        }

        .info-list span {
            color: var(--muted);
        }

        .info-list strong {
            color: var(--text);
        }

        .table-card {
            padding: 8px 0 0;
        }

        .table-wrap {
            padding: 8px 22px 22px;
            overflow-x: auto;
        }

        .table-modern {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
        }

        .table-modern thead th {
            font-size: 12px;
            color: var(--muted);
            font-weight: 800;
            text-transform: uppercase;
            padding: 0 14px 8px;
        }

        .table-modern tbody tr {
            background: #f9fafb;
        }

        .table-modern tbody td {
            padding: 16px 14px;
            font-size: 14px;
            vertical-align: middle;
        }

        .table-modern tbody tr td:first-child {
            border-radius: 15px 0 0 15px;
        }

        .table-modern tbody tr td:last-child {
            border-radius: 0 15px 15px 0;
        }

        .badge-soft {
            display: inline-flex;
            padding: 7px 11px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
        }

        .badge-success {
            background: #ecfdf5;
            color: #059669;
        }

        .badge-warning {
            background: #fffbeb;
            color: #d97706;
        }

        .badge-danger {
            background: #fef2f2;
            color: #dc2626;
        }

        .btn-soft,
        .btn-soft-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 14px;
            border-radius: 14px;
            font-size: 13px;
            font-weight: 800;
            transition: .23s ease;
        }

        .btn-soft {
            background: var(--primary);
            color: #fff !important;
        }

        .btn-soft:hover {
            background: var(--primary-dark);
            color: #fff !important;
        }

        .btn-soft-outline {
            background: #fff;
            color: var(--text) !important;
            border: 1px solid var(--line);
        }

        .btn-soft-outline:hover {
            background: #f9fafb;
            color: var(--primary) !important;
        }

        .footer-note {
            color: var(--muted);
            line-height: 1.6;
            font-size: 13px;
            margin-top: 16px;
        }

        .swal2-popup {
            border-radius: 22px !important;
        }

        .swal2-confirm,
        .swal2-cancel {
            border-radius: 12px !important;
            font-weight: 700 !important;
            padding: 10px 18px !important;
        }

        @media (max-width: 1200px) {
            .stats-row {
                grid-template-columns: repeat(2, 1fr);
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 900px) {
            .app-wrapper::before {
                display: none;
            }

            .mini-sidebar,
            .app-wrapper.sidebar-expanded .mini-sidebar {
                position: fixed !important;
                top: 0 !important;
                left: 0 !important;
                bottom: 0 !important;
                width: 268px !important;
                height: 100vh !important;
                border-radius: 0 22px 22px 0 !important;
                flex-direction: column !important;
                align-items: stretch !important;
                padding: 18px 14px !important;
                overflow-y: auto !important;
                transform: translateX(-105%);
                transition: transform 0.25s ease;
                z-index: 9999 !important;
            }

            .app-wrapper.mobile-drawer-open .mini-sidebar {
                transform: translateX(0);
            }

            .mini-sidebar .admin-brand-full {
                display: flex !important;
            }

            .mini-sidebar .menu-section-title {
                display: block !important;
                margin: 8px 0 6px;
                padding: 0 14px;
            }

            .mini-sidebar .menu-section-title span {
                font-size: 11px;
                font-weight: 900;
                letter-spacing: .08em;
                color: #9ca3af;
                text-transform: uppercase;
            }

            .mini-sidebar .icon-menu a {
                width: 100% !important;
                justify-content: flex-start !important;
                padding: 0 14px !important;
                gap: 12px !important;
            }

            .mini-sidebar .icon-menu a span {
                position: static !important;
                opacity: 1 !important;
                transform: none !important;
                background: transparent !important;
                color: inherit !important;
                padding: 0 !important;
                font-size: 13.5px !important;
                font-weight: 700 !important;
                display: inline !important;
            }

            .mini-sidebar .sidebar-badge {
                display: inline-block !important;
            }

            .main-area,
            .app-wrapper.sidebar-expanded .main-area {
                margin-left: 0 !important;
                padding: 14px !important;
                padding-bottom: 32px !important;
            }

            .topbar-clean,
            .app-wrapper.sidebar-expanded .topbar-clean {
                position: sticky !important;
                top: 10px !important;
                left: auto !important;
                right: auto !important;
                width: 100% !important;
                height: auto !important;
                min-height: auto !important;
                flex-direction: row !important;
                flex-wrap: wrap !important;
                gap: 10px !important;
                padding: 10px 12px !important;
                border-radius: 18px !important;
                margin-bottom: 16px !important;
            }

            .topbar-left {
                flex: 1;
                min-width: 180px;
            }

            .sidebar-toggle-btn {
                display: inline-flex !important;
            }

            .topbar-search {
                flex: 1;
                max-width: 100%;
            }

            .content-panel {
                margin-top: 0 !important;
                padding: 16px;
                border-radius: 20px;
            }
        }

        @media (max-width: 640px) {
            .stats-row,
            .quick-stats {
                grid-template-columns: 1fr;
            }

            .profile-email {
                display: none;
            }

            .profile-name {
                max-width: 100px;
            }
        }
        @media print {
            .mini-sidebar,
            .topbar-clean,
            .sidebar-backdrop,
            .no-print {
                display: none !important;
            }
            .main-area,
            .app-wrapper.sidebar-expanded .main-area {
                margin-left: 0 !important;
                padding: 0 !important;
            }
            .content-panel {
                margin-top: 0 !important;
                box-shadow: none !important;
                border: none !important;
            }
        }

        /* =====================================================================
           SIMORA ADMIN — DARK LUXURY AUTOMOTIVE THEME
           ===================================================================== */
        :root {
            --primary: #e11d2e;
            --primary-dark: #be123c;
            --primary-soft: rgba(225, 29, 46, 0.16);
            --dark: #0a0a0c;
            --text: #ffffff;
            --muted: #9ca3af;
            --bg: #0a0a0c;
            --white: #141418;
            --line: rgba(255, 255, 255, 0.08);
            --shadow: 0 18px 42px rgba(0, 0, 0, 0.45);
        }

        html, body, .app-wrapper, .main-panel, .content-area {
            background: #0a0a0c !important;
            color: #e5e7eb !important;
        }
        .app-wrapper::before {
            background: radial-gradient(circle, rgba(225, 29, 46, 0.12), transparent 66%) !important;
        }
        .app-wrapper::after {
            background: radial-gradient(circle, rgba(225, 29, 46, 0.05), transparent 68%) !important;
        }

        /* Sidebar */
        .mini-sidebar {
            background: #0f0f13 !important;
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
            box-shadow: 0 20px 48px rgba(0, 0, 0, 0.6) !important;
        }
        .app-wrapper.sidebar-expanded .admin-brand-full {
            border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
        }
        .admin-brand-title { color: #ffffff !important; }
        .admin-brand-subtitle { color: #9ca3af !important; }
        .sidebar-divider { background: rgba(255, 255, 255, 0.08) !important; }
        .app-wrapper.sidebar-expanded .menu-section-title span { color: #71717a !important; }
        .icon-menu a { color: #cbd5e1 !important; }
        .icon-menu a:hover { background: rgba(255, 255, 255, 0.06) !important; color: #ffffff !important; }
        .icon-menu a.active {
            background: #e11d2e !important;
            color: #ffffff !important;
            box-shadow: 0 12px 26px rgba(225, 29, 46, 0.34) !important;
        }

        /* Topbar */
        .topbar-clean, .admin-topbar {
            background: #111115 !important;
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
            box-shadow: 0 16px 38px rgba(0, 0, 0, 0.45) !important;
            color: #ffffff !important;
        }
        .sidebar-toggle-btn {
            background: #1a1a22 !important;
            border: 1px solid rgba(255, 255, 255, 0.10) !important;
            color: #ffffff !important;
        }
        .sidebar-toggle-btn:hover {
            background: #e11d2e !important;
            border-color: #e11d2e !important;
            color: #ffffff !important;
        }
        .topbar-search {
            background: #0b0b0f !important;
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
            border-radius: 14px !important;
        }
        .topbar-search-input {
            background: transparent !important;
            color: #ffffff !important;
            border: none !important;
        }
        .topbar-search-input::placeholder { color: #71717a !important; }
        .notif-btn {
            background: #1a1a22 !important;
            border: 1px solid rgba(255, 255, 255, 0.10) !important;
            color: #e5e7eb !important;
        }
        .notif-btn:hover {
            background: #e11d2e !important;
            border-color: #e11d2e !important;
            color: #ffffff !important;
        }
        .notif-count-dot { border-color: #111115 !important; }
        .notif-dropdown-menu,
        .dropdown-menu-clean {
            background: #141418 !important;
            border: 1px solid rgba(255, 255, 255, 0.10) !important;
            box-shadow: 0 20px 44px rgba(0, 0, 0, 0.65) !important;
            color: #e5e7eb !important;
        }
        .notif-item-link,
        .dropdown-menu-clean a {
            color: #e5e7eb !important;
        }
        .notif-item-link:hover,
        .dropdown-menu-clean a:hover {
            background: rgba(255, 255, 255, 0.06) !important;
            color: #ffffff !important;
        }
        .profile-box {
            background: #1a1a22 !important;
            border: 1px solid rgba(255, 255, 255, 0.10) !important;
        }
        .profile-name { color: #ffffff !important; }
        .profile-email { color: #9ca3af !important; }

        /* Main Content Panel */
        .content-panel {
            background: #0f0f13 !important;
            border: 1px solid rgba(255, 255, 255, 0.07) !important;
            box-shadow: 0 18px 45px rgba(0, 0, 0, 0.45) !important;
            color: #e5e7eb !important;
        }

        /* Cards & Panels */
        .card, .card-ui, .card-header, .card-body,
        .user-card, .user-form-panel, .user-form-card,
        .stat-card, .panel-box, .modal-content {
            background: #16161c !important;
            border-color: rgba(255, 255, 255, 0.08) !important;
            color: #e5e7eb !important;
        }
        .card-header, .modal-header, .modal-footer {
            border-color: rgba(255, 255, 255, 0.08) !important;
        }

        /* Typography */
        .content-panel h1, .content-panel h2, .content-panel h3, .content-panel h4, .content-panel h5, .content-panel h6,
        .card h1, .card h2, .card h3, .card h4, .card h5, .card strong,
        .page-title, .page-title h4, .user-card-title h5, .panel-title, .section-title,
        label, .text-dark {
            color: #ffffff !important;
        }
        .text-muted, .page-subtitle, .page-title p, .user-card-title p, .panel-subtitle {
            color: #9ca3af !important;
        }

        /* Tables & DataTables */
        .table, table { color: #e5e7eb !important; border-color: rgba(255, 255, 255, 0.08) !important; }
        .table thead th, .table th {
            background: #101014 !important;
            color: #9ca3af !important;
            border-color: rgba(255, 255, 255, 0.08) !important;
        }
        .table td {
            background: transparent !important;
            color: #e5e7eb !important;
            border-color: rgba(255, 255, 255, 0.07) !important;
        }
        .table-striped tbody tr:nth-of-type(odd),
        .table-hover tbody tr:hover {
            background-color: rgba(255, 255, 255, 0.03) !important;
        }
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_paginate {
            color: #9ca3af !important;
        }
        .page-item .page-link {
            background: #16161c !important;
            border-color: rgba(255, 255, 255, 0.10) !important;
            color: #e5e7eb !important;
        }
        .page-item.active .page-link {
            background: #e11d2e !important;
            border-color: #e11d2e !important;
            color: #ffffff !important;
        }
        .page-item.disabled .page-link {
            background: #101014 !important;
            color: #52525b !important;
        }

        /* Forms */
        .form-control, .form-select, .custom-select, .select-modern,
        .content-panel input:not([type="checkbox"]):not([type="radio"]):not([type="submit"]):not([type="button"]),
        .content-panel select,
        .content-panel textarea {
            background-color: #101014 !important;
            color: #ffffff !important;
            border: 1px solid rgba(255, 255, 255, 0.14) !important;
        }
        .form-control:focus, .form-select:focus, .content-panel input:focus, .content-panel select:focus, .content-panel textarea:focus {
            border-color: #e11d2e !important;
            box-shadow: 0 0 0 3px rgba(225, 29, 46, 0.2) !important;
        }
        .form-control::placeholder, .content-panel input::placeholder, .content-panel textarea::placeholder {
            color: #71717a !important;
        }

        /* Utilities & Buttons */
        .bg-white, .bg-light { background-color: #16161c !important; color: #e5e7eb !important; }
        .border, .border-top, .border-bottom { border-color: rgba(255, 255, 255, 0.08) !important; }
        .btn-light, .btn-outline-dark, .btn-outline-secondary {
            background: rgba(255, 255, 255, 0.06) !important;
            color: #ffffff !important;
            border: 1px solid rgba(255, 255, 255, 0.14) !important;
        }
        .btn-light:hover, .btn-outline-dark:hover, .btn-outline-secondary:hover {
            background: #e11d2e !important;
            border-color: #e11d2e !important;
            color: #ffffff !important;
        }
        .btn-danger, .btn-primary {
            background: #e11d2e !important;
            border-color: #e11d2e !important;
            color: #ffffff !important;
        }
        .btn-danger:hover, .btn-primary:hover {
            background: #be123c !important;
            border-color: #be123c !important;
        }

        /* SweetAlert2 Dark */
        .swal2-popup {
            background: #16161c !important;
            color: #ffffff !important;
            border: 1px solid rgba(255, 255, 255, 0.10) !important;
        }
        .swal2-title { color: #ffffff !important; }
        .swal2-html-container { color: #cbd5e1 !important; }
    </style>
</head>

<body>

    <div class="preloader">
        <div class="lds-ripple">
            <div class="lds-pos"></div>
            <div class="lds-pos"></div>
        </div>
    </div>

    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>
    <div class="app-wrapper sidebar-expanded">

        <aside class="mini-sidebar">

            <a href="{{ route('backend.beranda') }}" class="admin-brand-full" title="SIMORA Admin">
                <img src="{{ asset('image/simora-logo-dark.svg') }}" alt="SIMORA" class="admin-brand-wordmark">
                <img src="{{ asset('image/simora-icon.svg') }}" alt="SIMORA" class="admin-brand-mark">
            </a>

            <ul class="icon-menu">
                <li class="menu-section-title">
                    <span>Menu Utama</span>
                </li>

                <li>
                    <a href="{{ route('backend.beranda') }}"
                        class="{{ request()->routeIs('backend.beranda') ? 'active' : '' }}">
                        <i class="fas fa-house"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('backend.user.index') }}"
                        class="{{ request()->routeIs('backend.user.*') ? 'active' : '' }}">
                        <i class="fas fa-user-check"></i>
                        <span>Pengguna &amp; Showroom</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('backend.review.index') }}"
                        class="{{ request()->routeIs('backend.review.*') || request()->routeIs('backend.produk.*') ? 'active' : '' }}">
                        <i class="fas fa-clipboard-check"></i>
                        <span>Review Iklan</span>
                        @if (($backendPendingReviewCount ?? 0) > 0)
                            <b class="sidebar-badge">{{ $backendPendingReviewCount }}</b>
                        @endif
                    </a>
                </li>

                <li>
                    <a href="{{ route('backend.merk.index') }}"
                        class="{{ request()->routeIs('backend.merk.*') ? 'active' : '' }}">
                        <i class="fas fa-tags"></i>
                        <span>Merk Motor</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('backend.pesanan.index') }}"
                        class="{{ request()->routeIs('backend.pesanan.*') || request()->routeIs('pesanan.*') ? 'active' : '' }}">
                        <i class="fas fa-cart-shopping"></i>
                        <span>Transaksi</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('backend.pencairan.index') }}"
                        class="{{ request()->routeIs('backend.pencairan.*') ? 'active' : '' }}">
                        <i class="fas fa-money-bill-transfer"></i>
                        <span>Pencairan Dana</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('backend.refund.index') }}"
                        class="{{ request()->routeIs('backend.refund.*') ? 'active' : '' }}">
                        <i class="fas fa-rotate-left"></i>
                        <span>Refund</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('backend.laporan_pengguna.index') }}"
                        class="{{ request()->routeIs('backend.laporan_pengguna.*') ? 'active' : '' }}">
                        <i class="fas fa-flag"></i>
                        <span>Laporan &amp; Sengketa</span>
                        @if (($backendLaporanMasukCount ?? 0) > 0)
                            <b class="sidebar-badge">{{ $backendLaporanMasukCount }}</b>
                        @endif
                    </a>
                </li>

                <li>
                    <a href="{{ route('backend.statistik') }}"
                        class="{{ request()->routeIs('backend.statistik') || request()->routeIs('backend.laporan.penjualan') ? 'active' : '' }}">
                        <i class="fas fa-chart-line"></i>
                        <span>Statistik</span>
                    </a>
                </li>
            </ul>

            <div class="sidebar-divider"></div>

            <ul class="icon-menu">
                <li class="menu-section-title">
                    <span>SPK TOPSIS</span>
                </li>

                <li>
                    <a href="{{ route('backend.topsis.kriteria') }}"
                        class="{{ request()->routeIs('backend.topsis.kriteria*') ? 'active' : '' }}">
                        <i class="fas fa-sliders"></i>
                        <span>Kriteria &amp; Bobot</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('backend.topsis.manual') }}"
                        class="{{ request()->routeIs('backend.topsis.manual') || request()->routeIs('backend.topsis.prosesManual') ? 'active' : '' }}">
                        <i class="fas fa-calculator"></i>
                        <span>Hitung Manual</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('backend.topsis.index') }}"
                        class="{{ request()->routeIs('backend.topsis.index') || request()->routeIs('backend.topsis.hasil') || request()->routeIs('backend.topsis.upload') ? 'active' : '' }}">
                        <i class="fas fa-file-excel"></i>
                        <span>Upload Excel &amp; Langkah</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('backend.topsis.tentang') }}"
                        class="{{ request()->routeIs('backend.topsis.tentang') ? 'active' : '' }}">
                        <i class="fas fa-circle-info"></i>
                        <span>Tentang TOPSIS</span>
                    </a>
                </li>
            </ul>

            <div class="sidebar-divider"></div>

            <ul class="icon-menu">
                <li class="menu-section-title">
                    <span>Akun</span>
                </li>

                <li>
                    <a href="{{ route('backend.profil') }}"
                        class="{{ request()->routeIs('backend.profil*') ? 'active' : '' }}">
                        <i class="fas fa-id-card"></i>
                        <span>Profil</span>
                    </a>
                </li>

                <li>
                    <a href="" onclick="event.preventDefault(); document.getElementById('keluar-app').submit();">
                        <i class="fas fa-right-from-bracket"></i>
                        <span>Logout</span>
                    </a>
                </li>
            </ul>

        </aside>

        <main class="main-area">

            <header class="topbar-clean">

                <div class="topbar-left">
                    <button type="button" class="sidebar-toggle-btn" id="sidebarToggle" aria-label="Buka atau tutup sidebar">
                        <i class="fas fa-bars"></i>
                    </button>

                    <form action="{{ route('backend.produk.index') }}" method="GET" class="topbar-search" style="margin:0;">
                        <i class="fas fa-magnifying-glass"></i>
                        <input
                            type="text"
                            name="q"
                            value="{{ request('q') }}"
                            class="topbar-search-input"
                            placeholder="Cari nama motor, kode, merk..."
                            autocomplete="off"
                        >
                    </form>
                </div>

                <div class="topbar-right">

                    <div class="notif-dropdown-wrap" id="adminNotifWrap">
                        <button type="button" class="notif-btn" id="adminNotifBtn" aria-label="Antrean moderasi" style="border:none;position:relative;">
                            <i class="fas fa-bell"></i>
                            @if (($backendTotalAlertCount ?? 0) > 0)
                                <span class="notif-count-dot">{{ $backendTotalAlertCount }}</span>
                            @endif
                        </button>
                        <div class="notif-dropdown-menu">
                            <div style="font-size:12px;font-weight:800;color:#9ca3af;padding:4px 8px 8px;border-bottom:1px solid rgba(255,255,255,0.08);margin-bottom:6px;">
                                Antrean Perlu Tindak Lanjut
                            </div>
                            <a href="{{ route('backend.review.index') }}" class="notif-item-link">
                                <span><i class="fas fa-clipboard-check text-danger me-2"></i>Iklan Menunggu Review</span>
                                <span class="badge bg-danger rounded-pill">{{ $backendPendingReviewCount ?? 0 }}</span>
                            </a>
                            <a href="{{ route('backend.laporan_pengguna.index') }}" class="notif-item-link">
                                <span><i class="fas fa-flag text-warning me-2"></i>Laporan Pengguna Masuk</span>
                                <span class="badge bg-secondary rounded-pill">{{ $backendLaporanMasukCount ?? 0 }}</span>
                            </a>
                        </div>
                    </div>

                    <div class="profile-dropdown">
                        <div class="profile-box">
                            @if (Auth::user()->foto)
                                <img src="{{ asset('storage/img-user/' . Auth::user()->foto) }}" alt="user">
                            @else
                                <img src="{{ asset('storage/img-user/img-default.jpg') }}" alt="user">
                            @endif

                            <div>
                                <div class="profile-name">
                                    {{ Auth::user()->nama ?? Auth::user()->name ?? 'Admin' }}
                                </div>
                                <div class="profile-email">
                                    {{ Auth::user()->email ?? 'Administrator' }}
                                </div>
                            </div>

                            <i class="fas fa-chevron-down" style="font-size: 11px; color: #9ca3af;"></i>
                        </div>

                        <div class="dropdown-menu-clean">
                            <a href="{{ route('backend.profil') }}">
                                <i class="fas fa-user"></i>
                                Profile Saya
                            </a>

                            <a href="" onclick="event.preventDefault(); document.getElementById('keluar-app').submit();">
                                <i class="fas fa-right-from-bracket"></i>
                                Logout
                            </a>
                        </div>
                    </div>

                </div>

            </header>

            <section class="content-panel">
                @yield('content')
            </section>

        </main>

    </div>

    <form id="keluar-app" action="{{ route('backend.logout') }}" method="POST" class="d-none">
        @csrf
    </form>

    <script src="{{ asset('backend/libs/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('backend/libs/popper.js/dist/umd/popper.min.js') }}"></script>
    <script src="{{ asset('backend/libs/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('backend/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js') }}"></script>
    <script src="{{ asset('backend/extra-libs/sparkline/sparkline.js') }}"></script>
    <script src="{{ asset('backend/dist/js/waves.js') }}"></script>
    <script src="{{ asset('backend/dist/js/sidebarmenu.js') }}"></script>
    <script src="{{ asset('backend/dist/js/custom.min.js') }}"></script>

    <script src="{{ asset('backend/extra-libs/multicheck/datatable-checkbox-init.js') }}"></script>
    <script src="{{ asset('backend/extra-libs/multicheck/jquery.multicheck.js') }}"></script>
    <script src="{{ asset('backend/extra-libs/DataTables/datatables.min.js') }}"></script>

    <script src="{{ asset('sweetalert/sweetalert2.all.min.js') }}"></script>

    @stack('scripts')

    <script>
        $(document).ready(function() {
            if ($('#zero_config').length && !$.fn.DataTable.isDataTable('#zero_config')) {
                $('#zero_config').DataTable({
                    language: {
                        search: "Cari:",
                        lengthMenu: "Tampilkan _MENU_ data",
                        info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                        paginate: {
                            previous: "Sebelumnya",
                            next: "Berikutnya"
                        },
                        zeroRecords: "Data tidak ditemukan",
                        infoEmpty: "Tidak ada data tersedia",
                        infoFiltered: "(difilter dari _MAX_ total data)"
                    }
                });
            }
        });
    </script>

    @if (session('success'))
        <script>
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: "{{ session('success') }}",
                    confirmButtonColor: '#dc2626'
                });
            }
        </script>
    @endif

    @if (session('error'))
        <script>
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: "{{ session('error') }}",
                    confirmButtonColor: '#dc2626'
                });
            }
        </script>
    @endif

    <script>
        $(document).on('click', '.show_confirm', function(event) {
            event.preventDefault();
            var form = $(this).closest('form');
            if (!form.length) return;

            var konfdelete = $(this).data('konf-delete') || 'data ini';

            if (typeof Swal === 'undefined') {
                if (window.confirm('Yakin ingin menghapus ' + konfdelete + '?')) {
                    form[0].submit();
                }
                return;
            }

            Swal.fire({
                title: 'Konfirmasi Hapus Data?',
                html: 'Data yang dihapus <strong>' + $('<div>').text(konfdelete).html() + '</strong> tidak dapat dikembalikan!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal'
            }).then(function(result) {
                if (result.isConfirmed || result.value) {
                    form[0].submit();
                }
            });
        });
    </script>

    <script>
        function previewFoto() {
            const foto = document.querySelector('input[name="foto"]');
            const fotoPreview = document.querySelector('.foto-preview');

            if (foto && foto.files && foto.files[0]) {
                fotoPreview.style.display = 'block';

                const fotoReader = new FileReader();
                fotoReader.readAsDataURL(foto.files[0]);

                fotoReader.onload = function(fotoEvent) {
                    fotoPreview.src = fotoEvent.target.result;
                    fotoPreview.style.width = '100%';
                    fotoPreview.style.borderRadius = '16px';
                    fotoPreview.style.objectFit = 'cover';
                }
            }
        }
    </script>

    <script>
        (function() {
            const sidebarToggle = document.getElementById('sidebarToggle');
            const appWrapper = document.querySelector('.app-wrapper');
            const backdrop = document.getElementById('sidebarBackdrop');

            if (sidebarToggle && appWrapper) {
                const toggleIcon = sidebarToggle.querySelector('i');
                const isMobile = () => window.innerWidth <= 900;

                function syncToggleIcon() {
                    if (!toggleIcon) return;
                    const open = isMobile()
                        ? appWrapper.classList.contains('mobile-drawer-open')
                        : appWrapper.classList.contains('sidebar-expanded');
                    toggleIcon.classList.toggle('fa-xmark', open);
                    toggleIcon.classList.toggle('fa-bars', !open);
                }

                syncToggleIcon();

                sidebarToggle.addEventListener('click', function() {
                    if (isMobile()) {
                        const next = !appWrapper.classList.contains('mobile-drawer-open');
                        appWrapper.classList.toggle('mobile-drawer-open', next);
                        if (backdrop) backdrop.classList.toggle('show', next);
                    } else {
                        appWrapper.classList.toggle('sidebar-expanded');
                    }
                    syncToggleIcon();
                });

                if (backdrop) {
                    backdrop.addEventListener('click', function() {
                        appWrapper.classList.remove('mobile-drawer-open');
                        backdrop.classList.remove('show');
                        syncToggleIcon();
                    });
                }

                window.addEventListener('resize', function() {
                    if (!isMobile()) {
                        appWrapper.classList.remove('mobile-drawer-open');
                        if (backdrop) backdrop.classList.remove('show');
                    }
                    syncToggleIcon();
                });
            }

            const notifWrap = document.getElementById('adminNotifWrap');
            const notifBtn = document.getElementById('adminNotifBtn');
            if (notifWrap && notifBtn) {
                notifBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    notifWrap.classList.toggle('open');
                });
                document.addEventListener('click', function(e) {
                    if (!notifWrap.contains(e.target)) {
                        notifWrap.classList.remove('open');
                    }
                });
            }
        })();
    </script>

    <script src="{{ asset('ckeditor/ckeditor.js') }}"></script>
    <script>
        if (document.querySelector('#ckeditor')) {
            ClassicEditor
                .create(document.querySelector('#ckeditor'))
                .catch(error => {
                    console.error(error);
                });
        }
    </script>

    <style id="simora-admin-dark-shield">
        /* Post-content shield so child views with legacy light <style> blocks stay Dark Luxury */
        .content-panel .card,
        .content-panel .card-ui,
        .content-panel .stat-card,
        .content-panel .filter-card,
        .content-panel .table-card,
        .content-panel .info-card,
        .content-panel .form-card,
        .content-panel .detail-card,
        .content-panel .summary-card,
        .content-panel .box-card,
        .content-panel .topsis-card,
        .content-panel .panel-box,
        .content-panel .merk-card,
        .content-panel .user-card,
        .content-panel .user-form-card,
        .content-panel .user-form-panel,
        .content-panel .customer-card,
        .content-panel .profile-panel,
        .content-panel .profile-side,
        .content-panel .admin-panel,
        .content-panel .update-panel,
        .content-panel .content-card,
        .content-panel .ranking-card,
        .content-panel .criteria-card,
        .content-panel .photo-upload-card,
        .content-panel .photo-card,
        .content-panel .receipt-card,
        .content-panel .empty-box,
        .content-panel .empty-user,
        .content-panel .empty-photo {
            background: #16161c !important;
            border-color: rgba(255, 255, 255, 0.08) !important;
            color: #e5e7eb !important;
        }
        .content-panel .topsis-page,
        .content-panel .topsis-upload-page,
        .content-panel .topsis-manual-page,
        .content-panel .topsis-about-page,
        .content-panel .receipt-page {
            background: transparent !important;
            color: #e5e7eb !important;
        }
        .content-panel .info-item,
        .content-panel .address-box,
        .content-panel .detail-header,
        .content-panel .section-card-header,
        .content-panel .update-header,
        .content-panel .sub-tabs,
        .content-panel .calc-tabs,
        .content-panel .search-box-user,
        .content-panel .user-total,
        .content-panel .brand-chip,
        .content-panel .info-pill,
        .content-panel .delivery-box,
        .content-panel .receipt-note,
        .content-panel .receipt-footer,
        .content-panel .receipt-total,
        .content-panel .photo-placeholder,
        .content-panel .photo-preview-wrap,
        .content-panel .main-photo-wrap,
        .content-panel .status-dropdown-menu {
            background: #101014 !important;
            border-color: rgba(255, 255, 255, 0.08) !important;
            color: #e5e7eb !important;
        }
        .content-panel .page-icon,
        .content-panel .summary-icon,
        .content-panel .user-form-icon,
        .content-panel .upload-icon,
        .content-panel .store-icon,
        .content-panel .row-number {
            background: rgba(225, 29, 46, 0.16) !important;
            border: 1px solid rgba(225, 29, 46, 0.30) !important;
            color: #ff5b6b !important;
        }
        .content-panel .btn-back,
        .content-panel .btn-back-user,
        .content-panel .btn-cancel,
        .content-panel .btn-invoice,
        .content-panel .btn-download-excel,
        .content-panel .status-dropdown-btn {
            background: rgba(255, 255, 255, 0.06) !important;
            border: 1px solid rgba(255, 255, 255, 0.14) !important;
            color: #ffffff !important;
        }
        .content-panel .btn-back:hover,
        .content-panel .btn-back-user:hover,
        .content-panel .btn-cancel:hover,
        .content-panel .btn-invoice:hover,
        .content-panel .btn-download-excel:hover {
            background: #e11d2e !important;
            border-color: #e11d2e !important;
            color: #ffffff !important;
        }
        .content-panel .table-input,
        .content-panel .input-control,
        .content-panel .input-modern,
        .content-panel .produk-search-input,
        .content-panel .form-control-file-custom,
        .content-panel .custom-file-input-user {
            background: #101014 !important;
            border-color: rgba(255, 255, 255, 0.14) !important;
            color: #ffffff !important;
        }
        .content-panel [style*="background:#fff"],
        .content-panel [style*="background: #fff"],
        .content-panel [style*="background:#ffffff"],
        .content-panel [style*="background: #ffffff"],
        .content-panel [style*="background-color:#fff"],
        .content-panel [style*="background-color: #fff"],
        .content-panel [style*="background:#f9fafb"],
        .content-panel [style*="background: #f9fafb"],
        .content-panel [style*="background:#f8fafc"],
        .content-panel [style*="background: #f8fafc"],
        .content-panel [style*="background:#f3f4f6"],
        .content-panel [style*="background: #f3f4f6"] {
            background: #16161c !important;
            color: #e5e7eb !important;
            border-color: rgba(255, 255, 255, 0.08) !important;
        }
        .content-panel [style*="color:#111"],
        .content-panel [style*="color: #111"],
        .content-panel [style*="color:#111827"],
        .content-panel [style*="color: #111827"],
        .content-panel [style*="color:#1f2937"],
        .content-panel [style*="color: #1f2937"],
        .content-panel [style*="color:#0f172a"],
        .content-panel [style*="color: #0f172a"],
        .content-panel [style*="color:#000"],
        .content-panel [style*="color: #000"] {
            color: #ffffff !important;
        }
        .content-panel .stat-value,
        .content-panel .kpi-value,
        .content-panel .panel-title,
        .content-panel .section-title,
        .content-panel .page-title,
        .content-panel .card-title,
        .content-panel .trx-code,
        .content-panel .trx-customer,
        .content-panel .trx-nominal,
        .content-panel .topsis-name,
        .content-panel strong,
        .content-panel b {
            color: #ffffff !important;
        }
        .content-panel .stat-label,
        .content-panel .stat-desc,
        .content-panel .page-subtitle,
        .content-panel .panel-subtitle,
        .content-panel .topsis-desc,
        .content-panel .trx-motor,
        .content-panel small,
        .content-panel .text-muted {
            color: #9ca3af !important;
        }
        .content-panel .table-modern thead th,
        .content-panel table thead th {
            background: #101014 !important;
            color: #9ca3af !important;
            border-color: rgba(255, 255, 255, 0.08) !important;
        }
        .content-panel .table-modern tbody td,
        .content-panel table tbody td {
            color: #e5e7eb !important;
            border-color: rgba(255, 255, 255, 0.06) !important;
        }
        .content-panel .table-modern tbody tr:hover,
        .content-panel table tbody tr:hover {
            background: rgba(255, 255, 255, 0.03) !important;
        }
        .content-panel .icon-wrap {
            background: rgba(255, 255, 255, 0.06) !important;
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
            color: #f3f4f6 !important;
        }
        .content-panel .red-card .icon-wrap {
            background: rgba(225, 29, 46, 0.16) !important;
            border-color: rgba(225, 29, 46, 0.35) !important;
            color: #ff4d5e !important;
        }
        .content-panel .btn-soft-outline,
        .content-panel .btn-outline-dark,
        .content-panel .btn-outline-secondary {
            background: rgba(255, 255, 255, 0.05) !important;
            color: #ffffff !important;
            border: 1px solid rgba(255, 255, 255, 0.14) !important;
        }
        .content-panel .btn-soft-outline:hover {
            background: #e11d2e !important;
            border-color: #e11d2e !important;
            color: #ffffff !important;
        }
    </style>
</body>

</html>