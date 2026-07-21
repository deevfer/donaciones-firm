<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Donaciones') | Donaciones Firm</title>
    <link rel="icon" href="/assets/donaciones/favicon-32.png" sizes="32x32">
    <link rel="icon" href="/assets/donaciones/favicon-192.png" sizes="192x192">
    <style>
        @font-face {
            font-family: "Audrey Text";
            src: url("/assets/donaciones/AudreyText-RegularWEB.woff2") format("woff2");
            font-weight: 400;
            font-style: normal;
            font-display: swap;
        }

        @font-face {
            font-family: "Audrey Text";
            src: url("/assets/donaciones/AudreyText-BoldWEB.woff2") format("woff2");
            font-weight: 700;
            font-style: normal;
            font-display: swap;
        }

        @font-face {
            font-family: "Audrey Display";
            src: url("/assets/donaciones/AudreyDisplay-BoldWEB.woff2") format("woff2");
            font-weight: 700;
            font-style: normal;
            font-display: swap;
        }

        :root {
            --cream: #fffde9;
            --red: #ed1c29;
            --red-dark: #c9101b;
            --ink: #111;
            --muted: #6c6c6c;
            --line: #e6e3d3;
            --panel: #fffef6;
            --soft: #f7f5e7;
            --beige: #f2ead4;
            --page-bg: #f8f3e4;
            --font-text: "Audrey Text", Arial, sans-serif;
            --font-display: "Audrey Display", "Audrey Text", Arial, sans-serif;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            background:
                linear-gradient(180deg, var(--beige) 0 300px, var(--page-bg) 300px 100%);
            color: var(--ink);
            font-family: var(--font-text);
            letter-spacing: 0;
        }

        a { color: inherit; text-decoration: none; }
        button, input, select, textarea { font: inherit; }
        img { max-width: 100%; display: block; }

        .cms-frame {
            width: 95%;
            min-height: calc(100vh - 88px);
            margin: 44px auto;
            display: grid;
            grid-template-columns: 230px minmax(0, 1fr);
            background: #fffef9;
            border: 1px solid rgba(0, 0, 0, .04);
            box-shadow: 0 28px 68px rgba(88, 68, 40, .12);
            overflow: hidden;
        }

        .sidebar {
            border-right: 1px solid var(--line);
            background: rgba(255, 255, 255, .72);
            padding: 24px 18px;
            display: flex;
            flex-direction: column;
            gap: 26px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 56px;
        }

        .brand img {
            width: 74px;
        }

        .brand-text {
            font-family: var(--font-display);
            font-size: 18px;
            line-height: 1.05em;
        }

        .nav {
            display: grid;
            gap: 6px;
        }

        .nav a {
            min-height: 42px;
            border-radius: 8px;
            padding: 0 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #545454;
            font-size: 14px;
            font-weight: 700;
        }

        .nav a:hover,
        .nav a.is-active {
            background: rgba(237, 28, 41, .09);
            color: var(--red);
        }

        .nav-icon {
            width: 18px;
            height: 18px;
            flex: 0 0 18px;
            color: currentColor;
        }

        .user-card {
            margin-top: auto;
            padding: 14px;
            border-radius: 10px;
            background: var(--soft);
            display: grid;
            gap: 4px;
            font-size: 13px;
            min-width: 0;
            overflow: hidden;
        }

        .user-card strong {
            font-size: 14px;
        }

        .user-card span {
            min-width: 0;
            overflow-wrap: anywhere;
        }

        .user-card form {
            min-width: 0;
        }

        .logout-button {
            margin-top: 10px;
            width: 100%;
            min-height: 38px;
            border: 0;
            border-radius: 7px;
            padding: 0 12px;
            background: var(--red);
            color: #fff;
            font-weight: 700;
            cursor: pointer;
            font-size: 13px;
        }

        .logout-button:hover,
        .button:hover {
            background: var(--red-dark);
        }

        .main {
            min-width: 0;
            display: grid;
            grid-template-rows: auto 1fr;
        }

        .topbar {
            min-height: 72px;
            border-bottom: 1px solid var(--line);
            padding: 16px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .search {
            max-width: 420px;
            flex: 1;
        }

        .search input {
            width: 100%;
            min-height: 40px;
            border: 1px solid var(--line);
            border-radius: 999px;
            background: #fff;
            padding: 0 16px;
            outline: 0;
            color: var(--ink);
            font-size: 14px;
        }

        .role-pill {
            border-radius: 999px;
            padding: 8px 12px;
            background: rgba(237, 28, 41, .09);
            color: var(--red);
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .content {
            min-width: 0;
            padding: 26px;
            overflow: hidden;
        }

        .page-head {
            margin-bottom: 22px;
            display: flex;
            justify-content: space-between;
            gap: 18px;
            align-items: start;
        }

        .eyebrow {
            margin: 0 0 6px;
            color: var(--red);
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }

        h1 {
            margin: 0;
            font-family: var(--font-display);
            font-size: clamp(28px, 3vw, 42px);
            line-height: 1em;
        }

        .page-copy {
            margin: 8px 0 0;
            color: var(--muted);
            font-size: 14px;
            line-height: 1.45em;
        }

        .button,
        .ghost-button {
            min-height: 42px;
            border-radius: 8px;
            padding: 0 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 0;
            background: var(--red);
            color: #fff;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
        }

        .ghost-button {
            border: 1px solid var(--line);
            background: #fff;
            color: var(--ink);
        }

        .ghost-button:hover {
            border-color: var(--red);
            color: var(--red);
        }

        .card {
            min-width: 0;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: var(--panel);
            box-shadow: 0 12px 28px rgba(88, 68, 40, .05);
        }

        .card-pad {
            padding: 20px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 16px;
        }

        .stat {
            position: relative;
            padding: 18px 18px 18px 24px;
            display: grid;
            align-content: center;
            gap: 7px;
        }

        .stat::before {
            content: "";
            position: absolute;
            left: 14px;
            top: 18px;
            bottom: 18px;
            width: 4px;
            border-radius: 999px;
            background: var(--red);
        }

        .stat-head {
            display: grid;
            gap: 7px;
        }

        .stat span {
            display: block;
            color: var(--muted);
            font-size: 12px;
            font-weight: 700;
        }

        .stat strong {
            display: block;
            font-size: 26px;
            line-height: 1.1em;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 310px;
            gap: 16px;
            align-items: stretch;
        }

        .dashboard-grid > *,
        .split-grid > * {
            min-width: 0;
        }

        .chart-panel {
            display: grid;
            gap: 16px;
        }

        .panel-title {
            margin: 0 0 16px;
            font-family: var(--font-display);
            font-size: 20px;
            line-height: 1.1em;
        }

        .panel-title.with-icon {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .panel-title .title-icon {
            width: 26px;
            height: 26px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(237, 28, 41, .08);
            color: var(--red);
            flex: 0 0 26px;
        }

        .panel-title .title-icon svg {
            width: 15px;
            height: 15px;
        }

        .chart-card-head {
            margin-bottom: 14px;
            display: flex;
            align-items: start;
            justify-content: space-between;
            gap: 16px;
        }

        .chart-filter {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .chart-filter select {
            min-height: 36px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: #fff;
            padding: 0 34px 0 10px;
            color: var(--ink);
            font-size: 12px;
            font-weight: 700;
            outline: 0;
        }

        .chart-total {
            margin: -4px 0 0;
            display: flex;
            align-items: baseline;
            gap: 10px;
        }

        .chart-total strong {
            font-size: 30px;
            line-height: 1em;
        }

        .chart-total span {
            color: var(--red);
            font-size: 12px;
            font-weight: 700;
        }

        .chart-wrap {
            min-width: 0;
            height: 250px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background:
                linear-gradient(#fff 0, #fff 34%, #f8f8f2 34%, #f8f8f2 35%, #fff 35%, #fff 67%, #f8f8f2 67%, #f8f8f2 68%, #fff 68%);
            padding: 18px 18px 12px;
        }

        .bar-chart {
            width: 100%;
            height: 176px;
            position: relative;
            display: flex;
            align-items: end;
            gap: 8px;
            border-bottom: 1px solid var(--line);
        }

        .average-line {
            position: absolute;
            left: 0;
            right: 0;
            bottom: var(--average-height, 50%);
            border-top: 1px dashed rgba(17, 17, 17, .26);
            pointer-events: none;
        }

        .bar-col {
            min-width: 0;
            flex: 1;
            height: 100%;
            display: flex;
            align-items: end;
            justify-content: center;
            position: relative;
        }

        .bar {
            width: min(100%, 34px);
            min-height: 4px;
            border-radius: 7px 7px 0 0;
            background: linear-gradient(180deg, #eeeeea 0%, #dedbd1 100%);
            transition: background .18s ease, transform .18s ease;
        }

        .bar-col:hover .bar,
        .bar.is-peak {
            background: linear-gradient(180deg, var(--red) 0%, var(--red-dark) 100%);
            transform: translateY(-2px);
        }

        .bar-tooltip {
            position: absolute;
            left: 50%;
            bottom: calc(var(--bar-height) + 10px);
            transform: translateX(-50%);
            border-radius: 6px;
            background: #1f2b3a;
            color: #fff;
            padding: 6px 8px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: opacity .18s ease;
            z-index: 2;
        }

        .bar-col:hover .bar-tooltip,
        .bar.is-peak + .bar-tooltip {
            opacity: 1;
        }

        .chart-labels {
            display: grid;
            grid-template-columns: repeat(var(--chart-label-count), 1fr);
            gap: 6px;
            margin-top: 10px;
            color: var(--muted);
            font-size: 11px;
        }

        .split-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .table-wrap {
            min-width: 0;
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 720px;
        }

        th,
        td {
            padding: 13px 12px;
            border-bottom: 1px solid var(--line);
            text-align: left;
            font-size: 13px;
            vertical-align: top;
        }

        th {
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .status {
            display: inline-flex;
            min-height: 24px;
            align-items: center;
            border-radius: 999px;
            padding: 0 9px;
            background: #eee;
            color: #555;
            font-size: 11px;
            font-weight: 700;
        }

        .status.paid,
        .status.approved {
            background: rgba(50, 180, 120, .14);
            color: #167749;
        }

        .status.pending_bank_transfer,
        .status.pending {
            background: rgba(245, 171, 53, .16);
            color: #9a5b00;
        }

        .status.payment_failed,
        .status.failed {
            background: rgba(237, 28, 41, .12);
            color: var(--red);
        }

        .activity-list,
        .mini-list {
            display: grid;
            gap: 12px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .summary-list li,
        .donor-list li {
            display: grid;
            grid-template-columns: 22px minmax(0, 1fr);
            gap: 9px;
            align-items: start;
        }

        .mini-icon {
            width: 22px;
            height: 22px;
            border-radius: 7px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(237, 28, 41, .08);
            color: var(--red);
            margin-top: 1px;
        }

        .mini-icon svg {
            width: 13px;
            height: 13px;
        }

        .table-icon-text {
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .row-icon {
            width: 22px;
            height: 22px;
            border-radius: 7px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(237, 28, 41, .08);
            color: var(--red);
            flex: 0 0 22px;
        }

        .row-icon svg {
            width: 13px;
            height: 13px;
        }

        .recent-activity-card {
            height: 0;
            min-height: 100%;
            align-self: stretch;
            display: grid;
            grid-template-rows: auto minmax(0, 1fr);
            overflow: hidden;
        }

        .recent-activity-card .activity-list {
            min-height: 0;
            align-content: start;
            overflow-y: auto;
            padding-right: 6px;
        }

        .latest-donations-card {
            grid-column: 1 / -1;
        }

        .recent-activity-card .activity-list::-webkit-scrollbar {
            width: 8px;
        }

        .recent-activity-card .activity-list::-webkit-scrollbar-thumb {
            background: rgba(237, 28, 41, .35);
            border-radius: 999px;
        }

        .activity-item {
            display: grid;
            grid-template-columns: 34px minmax(0, 1fr);
            gap: 10px;
            align-items: start;
            align-self: start;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--line);
            font-size: 13px;
        }

        .activity-icon {
            width: 34px;
            height: 34px;
            border: 1px solid var(--line);
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #fff;
            color: var(--red);
        }

        .activity-icon svg {
            width: 17px;
            height: 17px;
        }

        .activity-content {
            min-width: 0;
            display: grid;
            gap: 4px;
            align-content: start;
        }

        .activity-item small,
        .muted {
            color: var(--muted);
            font-size: 12px;
        }

        .filters,
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .filters {
            grid-template-columns: minmax(220px, 1fr) 220px auto;
            margin-bottom: 16px;
        }

        .field {
            display: grid;
            gap: 6px;
        }

        .field label {
            font-size: 12px;
            font-weight: 700;
        }

        .field input,
        .field select,
        .field textarea {
            width: 100%;
            min-height: 44px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: #fff;
            padding: 9px 11px;
            outline: 0;
            font-size: 14px;
        }

        .field textarea {
            min-height: 92px;
            resize: vertical;
        }

        .field input:focus,
        .field select:focus,
        .field textarea:focus {
            border-color: var(--red);
            box-shadow: 0 0 0 3px rgba(237, 28, 41, .1);
        }

        .full { grid-column: 1 / -1; }

        .form-actions {
            margin-top: 18px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .status-form {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
        }

        .status-select {
            min-height: 36px;
            max-width: 190px;
            border: 1px solid var(--line);
            border-radius: 7px;
            background: #fff;
            padding: 0 9px;
            font-size: 13px;
            outline: 0;
        }

        .status-save {
            min-height: 36px;
            border: 0;
            border-radius: 7px;
            background: var(--red);
            color: #fff;
            padding: 0 12px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .status-save:hover {
            background: var(--red-dark);
        }

        .notice,
        .errors {
            margin: 0 0 16px;
            border-radius: 8px;
            padding: 12px 14px;
            font-size: 14px;
            font-weight: 700;
        }

        .notice {
            background: rgba(50, 180, 120, .14);
            color: #167749;
        }

        .errors {
            background: rgba(237, 28, 41, .1);
            color: var(--red);
        }

        .pagination {
            margin-top: 18px;
            font-size: 13px;
        }

        .cms-pagination {
            align-items: center;
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            justify-content: flex-end;
        }

        .cms-page {
            align-items: center;
            border: 1px solid var(--line);
            border-radius: 6px;
            color: var(--black);
            display: inline-flex;
            font-size: 12px;
            font-weight: 700;
            justify-content: center;
            line-height: 1;
            min-height: 30px;
            min-width: 30px;
            padding: 6px 9px;
            text-decoration: none;
        }

        .cms-page.is-active {
            background: var(--red);
            border-color: var(--red);
            color: #fff;
        }

        .cms-page.is-disabled {
            color: var(--muted);
            opacity: .48;
        }

        .pagination-summary {
            margin: 16px 0 0;
            color: var(--muted);
            font-size: 12px;
            font-weight: 700;
        }

        .danger {
            background: #fff;
            color: var(--red);
            border: 1px solid rgba(237, 28, 41, .35);
        }

        .danger:hover {
            background: rgba(237, 28, 41, .08);
        }

        .section-stack {
            display: grid;
            gap: 16px;
        }

        @media (max-width: 1120px) {
            .cms-frame {
                grid-template-columns: 1fr;
                width: min(100% - 28px, 960px);
                margin: 14px auto;
            }

            .sidebar {
                border-right: 0;
                border-bottom: 1px solid var(--line);
            }

            .nav {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }

            .user-card {
                margin-top: 0;
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }

            .latest-donations-card {
                grid-column: auto;
            }

            .chart-panel {
                height: auto;
            }
        }

        @media (max-width: 760px) {
            body {
                background: var(--page-bg);
            }

            .cms-frame {
                width: 100%;
                min-height: 100vh;
                margin: 0;
                border: 0;
            }

            .sidebar,
            .content,
            .topbar {
                padding: 18px;
            }

            .brand {
                justify-content: space-between;
            }

            .nav {
                grid-template-columns: 1fr 1fr;
            }

            .nav a {
                min-width: 0;
                padding: 0 9px;
                font-size: 12px;
            }

            .topbar,
            .page-head {
                align-items: stretch;
                flex-direction: column;
            }

            .stats-grid,
            .split-grid,
            .filters,
            .form-grid {
                grid-template-columns: 1fr;
            }

            .status-form {
                align-items: stretch;
                flex-direction: column;
            }

            .status-select {
                max-width: none;
                width: 100%;
            }

            .chart-wrap {
                height: 210px;
                padding: 10px;
            }

            .chart-card-head {
                flex-direction: column;
                align-items: stretch;
            }

            .chart-filter select {
                width: 100%;
            }

            .bar-chart {
                height: 140px;
                gap: 4px;
            }

            .recent-activity-card {
                height: auto;
                min-height: 0;
                max-height: 430px;
            }

            .recent-activity-card .activity-list {
                max-height: 342px;
            }

            h1 {
                font-size: 30px;
            }
        }
    </style>
</head>
<body>
    <div class="cms-frame">
        <aside class="sidebar">
            <a class="brand" href="{{ route('cms.dashboard') }}">
                <img src="/assets/donaciones/logo-guatemala.png" alt="Firm">
                <span class="brand-text">Donaciones</span>
            </a>

            <nav class="nav" aria-label="Navegación de Donaciones">
                <a class="@if(request()->routeIs('cms.dashboard')) is-active @endif" href="{{ route('cms.dashboard') }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
                        <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
                        <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
                        <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
                    </svg>
                    Dashboard
                </a>
                <a class="@if(request()->routeIs('cms.donations*')) is-active @endif" href="{{ route('cms.donations') }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M20.8 8.7c0 5.1-8.8 10.2-8.8 10.2S3.2 13.8 3.2 8.7A4.7 4.7 0 0 1 12 6.3a4.7 4.7 0 0 1 8.8 2.4Z"></path>
                    </svg>
                    Donaciones
                </a>
                <a class="@if(request()->routeIs('cms.custom-donations*')) is-active @endif" href="{{ route('cms.custom-donations') }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"></path>
                        <path d="M14 3v5h5"></path>
                        <path d="M9 14h3"></path>
                        <path d="M9 18h2"></path>
                        <path d="m14 17 5.5-5.5a1.8 1.8 0 0 1 2.5 2.5L16.5 19.5 14 20l.5-3Z"></path>
                    </svg>
                    Personalizadas
                </a>
                <a class="@if(request()->routeIs('cms.amount-options*')) is-active @endif" href="{{ route('cms.amount-options') }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M4 7h10"></path>
                        <path d="M4 12h8"></path>
                        <path d="M4 17h6"></path>
                        <circle cx="17" cy="15" r="4"></circle>
                        <path d="M17 12.8v4.4"></path>
                        <path d="M15.4 14h2.3a1.2 1.2 0 0 1 0 2.4h-1.9"></path>
                    </svg>
                    Montos
                </a>
                <a class="@if(request()->routeIs('cms.recurrences*')) is-active @endif" href="{{ route('cms.recurrences') }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M17 2l4 4-4 4"></path>
                        <path d="M3 11V9a3 3 0 0 1 3-3h15"></path>
                        <path d="M7 22l-4-4 4-4"></path>
                        <path d="M21 13v2a3 3 0 0 1-3 3H3"></path>
                    </svg>
                    Recurrencias
                </a>
                @if(auth()->user()->isAdmin())
                    <a class="@if(request()->routeIs('cms.emails*')) is-active @endif" href="{{ route('cms.emails') }}">
                        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                            <path d="m3 7 9 6 9-6"></path>
                        </svg>
                        Emails
                    </a>
                    <a class="@if(request()->routeIs('cms.users*')) is-active @endif" href="{{ route('cms.users') }}">
                        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9.5" cy="7" r="4"></circle>
                            <path d="M22 21v-2a4 4 0 0 0-3-3.9"></path>
                            <path d="M16 3.1a4 4 0 0 1 0 7.8"></path>
                        </svg>
                        Usuarios
                    </a>
                @endif
                <a class="@if(request()->routeIs('cms.settings')) is-active @endif" href="{{ route('cms.settings') }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M12 15.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Z"></path>
                        <path d="M19.4 15a1.8 1.8 0 0 0 .4 2l.1.1a2.1 2.1 0 0 1-3 3l-.1-.1a1.8 1.8 0 0 0-2-.4 1.8 1.8 0 0 0-1 1.7V21a2.1 2.1 0 0 1-4.2 0v-.2a1.8 1.8 0 0 0-1-1.7 1.8 1.8 0 0 0-2 .4l-.1.1a2.1 2.1 0 0 1-3-3l.1-.1a1.8 1.8 0 0 0 .4-2 1.8 1.8 0 0 0-1.7-1H3a2.1 2.1 0 0 1 0-4.2h.2a1.8 1.8 0 0 0 1.7-1 1.8 1.8 0 0 0-.4-2l-.1-.1a2.1 2.1 0 0 1 3-3l.1.1a1.8 1.8 0 0 0 2 .4 1.8 1.8 0 0 0 1-1.7V3a2.1 2.1 0 0 1 4.2 0v.2a1.8 1.8 0 0 0 1 1.7 1.8 1.8 0 0 0 2-.4l.1-.1a2.1 2.1 0 0 1 3 3l-.1.1a1.8 1.8 0 0 0-.4 2 1.8 1.8 0 0 0 1.7 1h.2a2.1 2.1 0 0 1 0 4.2H22a1.8 1.8 0 0 0-1.7 1Z"></path>
                    </svg>
                    Configuración
                </a>
            </nav>

            <div class="user-card">
                <strong>Usuario</strong>
                <span>{{ auth()->user()->email }}</span>
                <span class="muted">{{ auth()->user()->role === 'admin' ? 'Administrador' : 'Operador' }}</span>
                <form method="post" action="{{ route('cms.logout') }}">
                    @csrf
                    <button class="logout-button" type="submit">Cerrar sesión</button>
                </form>
            </div>
        </aside>

        <section class="main">
            <header class="topbar">
                <form class="search" action="{{ route('cms.donations') }}" method="get">
                    <input type="search" name="buscar" placeholder="Buscar donantes, correo, NIT..." value="{{ request('buscar') }}">
                </form>
                <span class="role-pill">{{ auth()->user()->name }}</span>
            </header>

            <main class="content">
                @if(session('cms_notice'))
                    <p class="notice">{{ session('cms_notice') }}</p>
                @endif

                @if($errors->any())
                    <div class="errors">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                @yield('content')
            </main>
        </section>
    </div>
</body>
</html>
