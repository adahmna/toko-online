<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link class="rounded-circle" rel="icon" type="image/png" sizes="16x16"
        href="{{ asset('image/icon_univ_bsi.png') }}">
    <title>tokoonline</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('backend/extra-libs/multicheck/multicheck.css') }}">
    <link href="{{ asset('backend/libs/datatables.net-bs4/css/dataTables.bootstrap4.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/dist/css/style.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    .notif-bell-wrapper {
        position: relative;
        display: inline-block;
    }

    .notif-badge {
        position: absolute;
        top: -4px;
        right: -6px;
        background: #ef5350;
        color: #fff;
        font-size: 10px;
        font-weight: 700;
        border-radius: 50%;
        width: 18px;
        height: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
    }

    .notif-badge.d-none {
        display: none !important;
    }

    .notif-dropdown {
        display: none;
        position: absolute;
        right: 0;
        top: 48px;
        width: 320px;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        z-index: 9999;
        overflow: hidden;
    }

    .notif-dropdown.show {
        display: block;
    }

    .notif-header {
        background: #1e2a3a;
        color: #fff;
        padding: 12px 16px;
        font-size: 14px;
        font-weight: 600;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .notif-header span.mark-read {
        font-size: 11px;
        font-weight: 400;
        cursor: pointer;
        color: #90caf9;
        text-decoration: underline;
    }

    .notif-tabs {
        display: flex;
        border-bottom: 1px solid #e0e0e0;
    }

    .notif-tab {
        flex: 1;
        text-align: center;
        padding: 8px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        color: #666;
        border-bottom: 2px solid transparent;
        transition: all 0.2s;
    }

    .notif-tab.active {
        color: #1976d2;
        border-bottom: 2px solid #1976d2;
    }

    .notif-tab.full-width {
        width: 100%;
    }

    .notif-body {
        max-height: 280px;
        overflow-y: auto;
    }

    .notif-item {
        padding: 10px 14px;
        border-bottom: 1px solid #f0f0f0;
        font-size: 12px;
        line-height: 1.5;
    }

    .notif-item:last-child {
        border-bottom: none;
    }

    .notif-item .notif-title {
        font-weight: 600;
        color: #1a237e;
        margin-bottom: 2px;
    }

    .notif-item .notif-sub {
        color: #555;
    }

    .notif-item .notif-time {
        color: #aaa;
        font-size: 11px;
        margin-top: 2px;
    }

    .notif-empty {
        text-align: center;
        padding: 20px;
        color: #aaa;
        font-size: 12px;
    }

    .notif-footer {
        text-align: center;
        padding: 10px;
        border-top: 1px solid #f0f0f0;
    }

    .notif-footer a {
        font-size: 12px;
        color: #1976d2;
        text-decoration: none;
    }

    .tab-content-notif {
        display: none;
    }

    .tab-content-notif.active {
        display: block;
    }

    /* ===== BANNER KONTAK ===== */
    .banner-kontak {
        border-left: 5px solid #25d366;
        background: #f0fff4;
        border-radius: 6px;
        padding: 10px 16px;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }

    .banner-kontak .banner-icon {
        font-size: 26px;
    }

    .banner-kontak .banner-text h6 {
        margin: 0 0 2px;
        font-weight: 700;
        font-size: 13px;
        color: #1a3c2a;
    }

    .banner-kontak .banner-text p {
        margin: 0;
        font-size: 12px;
        color: #555;
    }

    .banner-kontak .banner-actions {
        margin-left: auto;
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .banner-kontak .btn-wa {
        background: #25d366;
        color: #fff;
        border: none;
        border-radius: 20px;
        padding: 5px 14px;
        font-size: 12px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .banner-kontak .btn-wa:hover {
        background: #1ebe5d;
        color: #fff;
    }

    .banner-kontak .btn-email {
        background: #fff;
        color: #555;
        border: 1px solid #ccc;
        border-radius: 20px;
        padding: 5px 14px;
        font-size: 12px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .banner-kontak .btn-email:hover {
        background: #f5f5f5;
        color: #333;
    }

    /* ===== END BANNER KONTAK ===== */

    /* ===== HAMBURGER ANIMATION ===== */
    .hamburger-btn {
        background: none;
        border: none;
        cursor: pointer;
        padding: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        transition: background 0.2s;
    }

    .hamburger-btn:hover {
        background: rgba(255, 255, 255, 0.1);
    }

    .hamburger-box {
        width: 24px;
        height: 18px;
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .hamburger-line {
        display: block;
        width: 100%;
        height: 2px;
        background: #fff;
        border-radius: 2px;
        transition: all 0.35s cubic-bezier(0.645, 0.045, 0.355, 1.000);
        transform-origin: center;
    }

    /* Animasi saat aktif (sidebar mini) */
    .hamburger-btn.is-active .hamburger-line:nth-child(1) {
        transform: translateY(8px) rotate(45deg);
    }

    .hamburger-btn.is-active .hamburger-line:nth-child(2) {
        opacity: 0;
        transform: scaleX(0);
    }

    .hamburger-btn.is-active .hamburger-line:nth-child(3) {
        transform: translateY(-8px) rotate(-45deg);
    }

    /* ===== END HAMBURGER ANIMATION ===== */
    </style>
    <link href="{{ asset('css/admin-mobile.css') }}" rel="stylesheet">
    <style>
    @media (max-width: 767px) {
        .notif-bell-wrapper {
            position: static !important;
        }

        #notifDropdown.notif-dropdown {
            position: fixed !important;
            top: 70px !important;
            left: 10px !important;
            right: 10px !important;
            width: auto !important;
            min-width: 0 !important;
            max-width: none !important;
            margin: 0 !important;
            transform: none !important;
        }

        #notifDropdown .notif-body {
            max-height: 55vh;
            overflow-y: auto;
        }
    }
    </style>
    <style>
    @media (max-width: 767px) {
        .card-body {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .card-body table {
            font-size: 12px;
        }

        .card-body table th,
        .card-body table td {
            padding: 6px 8px !important;
        }
    }
    </style>
    <style>
    @media (max-width: 767px) {
        .produk-thumb {
            width: 38px !important;
            height: 38px !important;
            object-fit: cover;
        }

        .produk-meta {
            font-size: 11px !important;
            line-height: 1.3 !important;
            margin: 0 !important;
        }

        .card-body table {
            width: 100%;
            font-size: 12px;
        }

        .card-body table th,
        .card-body table td {
            padding: 6px 4px !important;
        }

        .card-body table td.text-right,
        .card-body table td.text-center,
        .card-body table th.text-right,
        .card-body table th.text-center {
            white-space: nowrap;
        }

        .card-body table td>div[style*="display:flex"] {
            gap: 6px !important;
            min-width: 110px;
        }

        .ringkasan-table {
            width: 100% !important;
        }

        .ringkasan-table td {
            white-space: nowrap;
        }
    }
    </style>
    <style>
    @media (max-width: 767px) {
        .info-row {
            display: block !important;
        }

        .info-block,
        .info-block.text-right {
            text-align: left !important;
            width: 100% !important;
            margin-bottom: 14px;
        }
    }
    </style>
    <style>
    @media (max-width: 767px) {
        .detail-pesanan-card {
            padding: 16px 12px !important;
            overflow-x: auto;
        }

        .produk-table {
            width: 100% !important;
            font-size: 11.5px !important;
        }

        .produk-table th,
        .produk-table td {
            padding: 8px 4px !important;
            vertical-align: middle;
        }

        .produk-table td.text-right,
        .produk-table td.text-center,
        .produk-table th.text-right,
        .produk-table th.text-center {
            white-space: nowrap !important;
        }

        .produk-table .produk-thumb {
            width: 32px !important;
            height: 32px !important;
        }

        .produk-table .produk-meta {
            display: none !important;
        }

        .produk-table td>div[style*="display:flex"] {
            gap: 6px !important;
        }
    }
    </style>
    <style>
    .topbar,
    header.topbar,
    #main-wrapper>header {
        position: -webkit-sticky !important;
        position: sticky !important;
        top: 0 !important;
        z-index: 1030 !important;
        width: 100% !important;
    }
    </style>
    <style>
    header.topbar {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        width: 100% !important;
        z-index: 1030 !important;
    }

    @media (max-width: 767px) {
        .page-wrapper {
            margin-left: 0 !important;
        }
    }
    </style>
    <style>
    header.topbar {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        width: 100% !important;
        z-index: 1030 !important;
    }

    .page-wrapper {
        padding-top: var(--topbar-h, 64px) !important;
        margin-top: 0 !important;
    }
    </style>
    <style>
    :root {
        --kurang: 40px;
    }

    .page-wrapper {
        padding-top: calc(var(--topbar-h, 64px) - var(--kurang)) !important;
    }

    @media (max-width: 767px) {
        .left-sidebar {
            position: fixed !important;
            top: var(--topbar-h, 64px) !important;
            bottom: 0 !important;
            height: auto !important;
            padding-top: 0 !important;
            overflow-y: auto !important;
            z-index: 1020 !important;
        }

        .left-sidebar .scroll-sidebar {
            height: auto !important;
            padding-top: 0 !important;
        }
    }
    </style>
    <style>
    /* ===== SIDEBAR HP: latar diam, hanya menu yang bergerak ===== */
    @media (max-width: 767px) {
        .left-sidebar {
            left: 0 !important;
            transform: none !important;
            transition: none !important;
            background: #1f2630 !important;
            visibility: hidden;
            opacity: 0;
        }

        #main-wrapper.show-sidebar .left-sidebar {
            visibility: visible;
            opacity: 1;
        }

        .left-sidebar #sidebarnav>li,
        .left-sidebar .sidebar-nav>ul>li {
            opacity: 0;
            transform: translateX(-28px);
            transition: opacity .35s ease, transform .35s ease;
        }

        #main-wrapper.show-sidebar .left-sidebar #sidebarnav>li,
        #main-wrapper.show-sidebar .left-sidebar .sidebar-nav>ul>li {
            opacity: 1;
            transform: none;
        }

        #main-wrapper.show-sidebar .left-sidebar #sidebarnav>li:nth-child(1) {
            transition-delay: .10s;
        }

        #main-wrapper.show-sidebar .left-sidebar #sidebarnav>li:nth-child(2) {
            transition-delay: .25s;
        }

        #main-wrapper.show-sidebar .left-sidebar #sidebarnav>li:nth-child(3) {
            transition-delay: .40s;
        }

        #main-wrapper.show-sidebar .left-sidebar #sidebarnav>li:nth-child(4) {
            transition-delay: .55s;
        }

        #main-wrapper.show-sidebar .left-sidebar #sidebarnav>li:nth-child(5) {
            transition-delay: .70s;
        }

        #main-wrapper.show-sidebar .left-sidebar #sidebarnav>li:nth-child(6) {
            transition-delay: .85s;
        }

        #main-wrapper.show-sidebar .left-sidebar #sidebarnav>li:nth-child(7) {
            transition-delay: 1.00s;
        }

        #main-wrapper.show-sidebar .left-sidebar #sidebarnav>li:nth-child(8) {
            transition-delay: 1.15s;
        }
    }

    /* ===== LOADING HALAMAN ===== */
    .preloader {
        display: none !important;
    }

    #pageLoader {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(18, 24, 33, .92);
        backdrop-filter: blur(4px);
        opacity: 1;
        visibility: visible;
        transition: opacity .35s ease, visibility .35s ease;
        animation: pl-failsafe 0s linear 10s forwards;
    }

    #pageLoader.pl-hide {
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
    }

    @keyframes pl-failsafe {
        to {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }
    }

    .pl-box {
        text-align: center;
    }

    .pl-ring {
        position: relative;
        width: 84px;
        height: 84px;
        margin: 0 auto 18px;
    }

    .pl-ring::before,
    .pl-ring::after {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: 50%;
        border: 4px solid transparent;
    }

    .pl-ring::before {
        border-top-color: #27a9e3;
        border-right-color: #27a9e3;
        animation: pl-spin 1s linear infinite;
    }

    .pl-ring::after {
        inset: 12px;
        border-bottom-color: #7c5cff;
        border-left-color: #7c5cff;
        animation: pl-spin 1.4s linear infinite reverse;
    }

    .pl-dot {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 14px;
        height: 14px;
        margin: -7px 0 0 -7px;
        border-radius: 50%;
        background: linear-gradient(135deg, #27a9e3, #7c5cff);
        animation: pl-pulse 1s ease-in-out infinite;
    }

    .pl-text {
        color: #e8eef5;
        font-size: 13px;
        letter-spacing: 3px;
        text-transform: uppercase;
        animation: pl-fade 1.4s ease-in-out infinite;
    }

    @keyframes pl-spin {
        to {
            transform: rotate(360deg);
        }
    }

    @keyframes pl-pulse {

        0%,
        100% {
            transform: scale(.7);
            opacity: .7;
        }

        50% {
            transform: scale(1.3);
            opacity: 1;
        }
    }

    @keyframes pl-fade {

        0%,
        100% {
            opacity: .45;
        }

        50% {
            opacity: 1;
        }
    }
    </style>
    <style>
    html,
    body {
        overflow-x: clip !important;
        overflow-y: visible !important;
        height: auto !important;
    }

    header.topbar {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        width: 100% !important;
        z-index: 1030 !important;
    }
    </style>
    <style>
    /* scroll-konten-hp */
    @media (max-width: 767px) {

        html,
        body {
            height: 100% !important;
            overflow: hidden !important;
        }

        body .page-wrapper {
            position: fixed !important;
            top: var(--topbar-h, 64px) !important;
            left: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            margin: 0 !important;
            padding-top: 0 !important;
            overflow-y: auto !important;
            overflow-x: hidden !important;
            -webkit-overflow-scrolling: touch;
        }
    }

    /* ===== LOADING MEWAH (sama dengan customer) ===== */
    #pageLoader {
        flex-direction: column !important;
        background: radial-gradient(circle at 50% 40%, #1f2736 0%, #0b0f17 72%) !important;
        backdrop-filter: none !important;
        transition: opacity .5s ease, visibility .5s ease !important;
    }

    .pl-logo {
        position: relative;
        width: 128px;
        height: 128px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .pl-logo::before {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: 50%;
        background: conic-gradient(from 0deg, transparent 0deg, #F8694A 120deg, #ffd27a 200deg, transparent 300deg);
        -webkit-mask: radial-gradient(farthest-side, transparent calc(100% - 4px), #000 calc(100% - 3px));
        mask: radial-gradient(farthest-side, transparent calc(100% - 4px), #000 calc(100% - 3px));
        animation: plSpin 1.4s linear infinite;
    }

    .pl-logo::after {
        content: "";
        position: absolute;
        inset: 10px;
        border-radius: 50%;
        border: 1px solid rgba(255, 210, 122, .25);
        animation: plSpin 3s linear infinite reverse;
    }

    .pl-logo img {
        width: 74px;
        height: auto;
        border-radius: 12px;
        animation: plGlow 1.8s ease-in-out infinite;
    }

    .pl-brand {
        margin-top: 26px;
        font-size: 15px;
        font-weight: 700;
        letter-spacing: 6px;
        text-transform: uppercase;
        background: linear-gradient(90deg, #b88a3b 0%, #ffe9a8 40%, #F8694A 60%, #b88a3b 100%);
        background-size: 220% auto;
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        color: transparent;
        animation: plShine 2.4s linear infinite;
    }

    .pl-sub {
        margin-top: 8px;
        font-size: 11px;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: rgba(232, 238, 245, .55);
    }

    .pl-bar {
        position: relative;
        width: 150px;
        height: 3px;
        margin-top: 22px;
        border-radius: 3px;
        overflow: hidden;
        background: rgba(255, 255, 255, .1);
    }

    .pl-bar::after {
        content: "";
        position: absolute;
        top: 0;
        left: -45%;
        width: 45%;
        height: 100%;
        border-radius: 3px;
        background: linear-gradient(90deg, transparent, #F8694A, #ffd27a);
        animation: plBar 1.3s ease-in-out infinite;
    }

    @keyframes plSpin {
        to {
            transform: rotate(360deg);
        }
    }

    @keyframes plGlow {

        0%,
        100% {
            filter: drop-shadow(0 0 4px rgba(248, 105, 74, .35));
            transform: scale(.96);
        }

        50% {
            filter: drop-shadow(0 0 16px rgba(255, 210, 122, .8));
            transform: scale(1.04);
        }
    }

    @keyframes plShine {
        to {
            background-position: -220% center;
        }
    }

    @keyframes plBar {
        to {
            left: 100%;
        }
    }
    </style>
    <style>
    /* perbaikan-titik3 */
    @media (max-width: 767px) {
        header.topbar {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            z-index: 1050 !important;
        }

        header.topbar .navbar-collapse,
        header.topbar .navbar-nav,
        header.topbar .topbartoggler {
            position: relative;
            z-index: 1051;
        }

        body .page-wrapper {
            z-index: 1 !important;
        }

        .left-sidebar {
            z-index: 1040 !important;
        }
    }
    </style>
    <style>
    /* titik3-manual */
    @media (max-width: 767px) {
        header.topbar .navbar-collapse {
            display: none !important;
        }

        header.topbar .navbar-collapse.dd-buka {
            display: flex !important;
            position: absolute !important;
            top: 100% !important;
            left: 0 !important;
            right: 0 !important;
            height: auto !important;
            justify-content: flex-end;
            align-items: center;
            padding: 8px 16px !important;
            background: #11161d !important;
            box-shadow: 0 6px 14px rgba(0, 0, 0, .35);
            z-index: 1052 !important;
        }

        header.topbar .topbartoggler {
            position: relative;
            z-index: 1053 !important;
            pointer-events: auto !important;
        }
    }
    </style>
    <style>
    /* titik3-kartu */
    @media (max-width: 767px) {

        header.topbar .topbartoggler,
        header.topbar .topbartoggler:focus,
        header.topbar .topbartoggler:active,
        header.topbar .topbartoggler:hover {
            background: transparent !important;
            box-shadow: none !important;
            outline: none !important;
            color: #fff !important;
        }

        html body header.topbar .navbar-collapse.dd-buka {
            display: flex !important;
            position: fixed !important;
            top: calc(var(--topbar-h, 62px) + 8px) !important;
            right: 10px !important;
            left: auto !important;
            width: auto !important;
            height: auto !important;
            align-items: center !important;
            gap: 16px;
            padding: 8px 16px !important;
            background: #1f2630 !important;
            border: 1px solid rgba(255, 255, 255, .08);
            border-radius: 14px !important;
            box-shadow: 0 10px 28px rgba(0, 0, 0, .45) !important;
            z-index: 1052 !important;
            animation: ddTurun .25s ease both;
        }

        header.topbar .navbar-collapse.dd-buka .navbar-nav {
            flex-direction: row !important;
            align-items: center;
            margin: 0 !important;
        }
    }

    @keyframes ddTurun {
        from {
            opacity: 0;
            transform: translateY(-8px);
        }

        to {
            opacity: 1;
            transform: none;
        }
    }
    </style>
    <style>
    /* notif-lebar-hp */
    @media (max-width: 767px) {
        html body header.topbar .navbar-collapse.dd-buka {
            padding: 6px 12px !important;
            gap: 12px !important;
            border-radius: 12px !important;
        }

        html body header.topbar .notif-bell-wrapper {
            position: static !important;
        }

        html body #notifDropdown.notif-dropdown {
            position: fixed !important;
            top: calc(var(--topbar-h, 62px) + 64px) !important;
            left: 10px !important;
            right: 10px !important;
            width: auto !important;
            min-width: 0 !important;
            max-width: none !important;
            margin: 0 !important;
            transform: none !important;
            z-index: 1060 !important;
            border-radius: 12px !important;
        }

        html body #notifDropdown .notif-body {
            max-height: 55vh !important;
            overflow-y: auto !important;
        }

        html body #notifDropdown .notif-header span.mark-read,
        html body #notifDropdown .notif-header a {
            white-space: nowrap;
        }
    }
    </style>
    <style>
    /* notif-samakan-profil */
    @media (max-width: 767px) {
        html body header.topbar #notifDropdown.notif-dropdown {
            left: auto !important;
            right: 10px !important;
            width: 280px !important;
            max-width: calc(100vw - 20px) !important;
        }
    }

    /* titik3-warna-tetap */
    html body header.topbar .navbar-header a.topbartoggler,
    html body header.topbar .navbar-header a.topbartoggler:hover,
    html body header.topbar .navbar-header a.topbartoggler:focus,
    html body header.topbar .navbar-header a.topbartoggler:focus-visible,
    html body header.topbar .navbar-header a.topbartoggler:active,
    html body header.topbar .navbar-header a.topbartoggler.collapsed,
    html body header.topbar .navbar-header a.topbartoggler[aria-expanded="true"],
    html body header.topbar .navbar-header a.topbartoggler[aria-expanded="false"] {
        background: transparent !important;
        background-color: transparent !important;
        box-shadow: none !important;
        outline: none !important;
        color: #fff !important;
        -webkit-tap-highlight-color: transparent !important;
    }

    html body header.topbar .navbar-header a.topbartoggler i,
    html body header.topbar .navbar-header a.topbartoggler:active i,
    html body header.topbar .navbar-header a.topbartoggler:focus i {
        color: #fff !important;
        background: transparent !important;
    }

    html body header.topbar .navbar-header a.topbartoggler .waves-ripple {
        display: none !important;
    }
    </style>
    <!-- ADMIN-GLOW-CSS-START -->
    <style>
    :root {
        --ag-1: #27a9e3;
        --ag-2: #7c5cff;
        --ag-ease: cubic-bezier(.22, 1, .36, 1);
    }

    @keyframes agUp {
        from {
            opacity: 0;
            transform: translateY(18px);
        }

        to {
            opacity: 1;
            transform: none;
        }
    }

    @keyframes agSlide {
        from {
            opacity: 0;
            transform: translateX(-14px);
        }

        to {
            opacity: 1;
            transform: none;
        }
    }

    @keyframes agPop {
        from {
            opacity: 0;
            transform: translateY(-6px) scale(.98);
        }

        to {
            opacity: 1;
            transform: none;
        }
    }

    @keyframes agFlow {
        to {
            background-position: 200% 0;
        }
    }

    /* ----- latar halaman ----- */
    body,
    .page-wrapper {
        background: linear-gradient(180deg, #eef2f7 0%, #f7f9fc 100%) !important;
    }

    /* ----- topbar: garis gradasi bergerak ----- */
    header.topbar {
        box-shadow: 0 4px 18px rgba(0, 0, 0, .25);
    }

    header.topbar::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: 2px;
        background: linear-gradient(90deg, var(--ag-1), var(--ag-2), var(--ag-1));
        background-size: 200% 100%;
        animation: agFlow 6s linear infinite;
        pointer-events: none;
    }

    /* ----- sidebar ----- */
    @media (min-width: 768px) {
        .left-sidebar {
            background: linear-gradient(180deg, #1b2330 0%, #141a25 100%) !important;
            box-shadow: 4px 0 24px rgba(0, 0, 0, .18);
        }
    }

    .sidebar-nav .sidebar-link {
        transition: background .25s ease, box-shadow .25s ease, padding-left .25s ease;
    }

    .sidebar-nav .sidebar-link i {
        transition: transform .25s ease;
    }

    .sidebar-nav .sidebar-link:hover {
        background: rgba(39, 169, 227, .13) !important;
        box-shadow: inset 3px 0 0 var(--ag-1);
    }

    .sidebar-nav .sidebar-link:hover i {
        transform: scale(1.18);
    }

    .sidebar-nav .sidebar-link.active,
    .sidebar-nav #sidebarnav>.sidebar-item.selected>.sidebar-link {
        background: linear-gradient(90deg, var(--ag-1), #4f8cff) !important;
        box-shadow: 0 6px 16px rgba(39, 169, 227, .35);
    }

    .sidebar-nav .has-arrow::after {
        transition: transform .3s ease;
    }

    /* submenu: item masuk bergantian saat dibuka */
    .sidebar-nav .first-level.in>li,
    .sidebar-nav .first-level.show>li {
        animation: agSlide .35s var(--ag-ease) both;
    }

    .sidebar-nav .first-level.in>li:nth-child(1),
    .sidebar-nav .first-level.show>li:nth-child(1) {
        animation-delay: .04s;
    }

    .sidebar-nav .first-level.in>li:nth-child(2),
    .sidebar-nav .first-level.show>li:nth-child(2) {
        animation-delay: .09s;
    }

    .sidebar-nav .first-level.in>li:nth-child(3),
    .sidebar-nav .first-level.show>li:nth-child(3) {
        animation-delay: .14s;
    }

    .sidebar-nav .first-level.in>li:nth-child(4),
    .sidebar-nav .first-level.show>li:nth-child(4) {
        animation-delay: .19s;
    }

    .sidebar-nav .first-level.in>li:nth-child(5),
    .sidebar-nav .first-level.show>li:nth-child(5) {
        animation-delay: .24s;
    }

    /* ----- judul halaman ----- */
    .page-titles .text-themecolor {
        background: linear-gradient(90deg, var(--ag-1), var(--ag-2));
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        color: transparent !important;
        font-weight: 700;
    }

    /* ----- kartu ----- */
    .page-wrapper .card {
        border-top-width: 0 !important;
        border-right-width: 0 !important;
        border-bottom-width: 0 !important;
        border-radius: 14px !important;
        box-shadow: 0 6px 22px rgba(31, 45, 61, .07) !important;
        transition: transform .3s var(--ag-ease), box-shadow .3s ease;
    }

    .page-wrapper .card:not(:has(table)):not(:has(form)):hover {
        transform: translateY(-5px);
        box-shadow: 0 14px 34px rgba(31, 45, 61, .15) !important;
    }

    .page-wrapper .card-header:first-child {
        border-radius: 14px 14px 0 0 !important;
    }

    .page-wrapper .alert {
        border-radius: 12px !important;
    }

    /* ----- tombol, tabel, input ----- */
    .page-wrapper .btn {
        border-radius: 10px;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .page-wrapper .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(0, 0, 0, .15);
    }

    .page-wrapper .table tbody tr {
        transition: background .2s ease;
    }

    .page-wrapper .table tbody tr:hover {
        background: rgba(39, 169, 227, .07);
    }

    .page-wrapper .form-control {
        border-radius: 10px;
        transition: box-shadow .2s ease, border-color .2s ease;
    }

    .page-wrapper .form-control:focus {
        border-color: var(--ag-1);
        box-shadow: 0 0 0 3px rgba(39, 169, 227, .2);
    }

    /* ----- dropdown notifikasi ----- */
    .notif-dropdown.show {
        animation: agPop .25s var(--ag-ease) both;
    }

    /* ----- konten muncul bertahap saat halaman dibuka ----- */
    .page-wrapper .container-fluid>.page-titles,
    .page-wrapper .container-fluid> :not(.row) {
        animation: agUp .6s var(--ag-ease) both;
    }

    .page-wrapper .container-fluid>.row:not(.page-titles)>[class*="col-"] {
        animation: agUp .6s var(--ag-ease) both;
        animation-delay: calc(var(--i, 0) * 70ms);
    }

    .container-fluid>.row>[class*="col-"]:nth-child(1) {
        --i: 1;
    }

    .container-fluid>.row>[class*="col-"]:nth-child(2) {
        --i: 2;
    }

    .container-fluid>.row>[class*="col-"]:nth-child(3) {
        --i: 3;
    }

    .container-fluid>.row>[class*="col-"]:nth-child(4) {
        --i: 4;
    }

    .container-fluid>.row>[class*="col-"]:nth-child(5) {
        --i: 5;
    }

    .container-fluid>.row>[class*="col-"]:nth-child(6) {
        --i: 6;
    }

    .container-fluid>.row>[class*="col-"]:nth-child(7) {
        --i: 7;
    }

    .container-fluid>.row>[class*="col-"]:nth-child(8) {
        --i: 8;
    }

    .container-fluid>.row>[class*="col-"]:nth-child(9) {
        --i: 9;
    }

    .container-fluid>.row>[class*="col-"]:nth-child(10) {
        --i: 10;
    }

    @media (prefers-reduced-motion: reduce) {

        *,
        *::before,
        *::after {
            animation: none !important;
            transition: none !important;
        }
    }
    </style>
    <!-- ADMIN-GLOW-CSS-END -->
    <!-- ADMIN-MOBILE-FIX-CSS-START -->
    <style>
    /* ===== BERANDA: konten di tengah-tengah (HP + desktop) ===== */
    .is-beranda {
        --jarak: 16px;
    }

    .is-beranda .page-wrapper .container-fluid {
        display: flex !important;
        flex-direction: column;
        min-height: calc(100vh - var(--topbar-h, 64px) - 70px);
        padding-top: 0 !important;
    }

    .is-beranda .page-wrapper .page-titles {
        margin: 0 !important;
        padding-top: 0 !important;
        padding-bottom: 0 !important;
        min-height: 0 !important;
        flex: 0 0 auto;
    }

    .is-beranda .page-wrapper .container-fluid>.page-titles+* {
        margin-top: auto !important;
    }

    .is-beranda .page-wrapper .container-fluid> :last-child {
        margin-bottom: auto !important;
    }

    .is-beranda .page-wrapper .container-fluid>.row:not(.page-titles)>[class*="col-"] {
        margin-bottom: var(--jarak) !important;
    }

    .is-beranda .page-wrapper .container-fluid>.row:not(.page-titles) {
        margin-bottom: 4px;
    }

    @media (max-width: 767px) {
        .is-beranda .page-wrapper .container-fluid {
            min-height: calc(100vh - var(--topbar-h, 64px) - 60px);
        }
    }
    </style>
    <!-- ADMIN-MOBILE-FIX-CSS-END -->
    <!-- SIDEBAR-ANIM-START -->
    <style>
    /* Animasi item sidebar saat hamburger diklik (desktop = sama kayak HP) */
    @keyframes sbItemIn {
        from {
            opacity: 0;
            transform: translateX(-28px);
        }

        to {
            opacity: 1;
            transform: none;
        }
    }

    .sb-anim .left-sidebar #sidebarnav>li {
        animation: sbItemIn .35s ease both;
    }

    .sb-anim .left-sidebar #sidebarnav>li:nth-child(1) {
        animation-delay: .10s;
    }

    .sb-anim .left-sidebar #sidebarnav>li:nth-child(2) {
        animation-delay: .25s;
    }

    .sb-anim .left-sidebar #sidebarnav>li:nth-child(3) {
        animation-delay: .40s;
    }

    .sb-anim .left-sidebar #sidebarnav>li:nth-child(4) {
        animation-delay: .55s;
    }

    .sb-anim .left-sidebar #sidebarnav>li:nth-child(5) {
        animation-delay: .70s;
    }

    .sb-anim .left-sidebar #sidebarnav>li:nth-child(6) {
        animation-delay: .85s;
    }

    .sb-anim .left-sidebar #sidebarnav>li:nth-child(7) {
        animation-delay: 1.00s;
    }

    .sb-anim .left-sidebar #sidebarnav>li:nth-child(8) {
        animation-delay: 1.15s;
    }

    /* latar sidebar diam, nggak ikut bergerak */
    @media (min-width: 768px) {
        .left-sidebar {
            background: #1b2330 !important;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .sb-anim .left-sidebar #sidebarnav>li {
            animation: none !important;
        }
    }
    </style>
    <script>
    (function() {
        var timer;

        function jalan() {
            var w = document.getElementById('main-wrapper');
            if (!w) return;
            w.classList.remove('sb-anim');
            void w.offsetWidth; // restart animasi
            w.classList.add('sb-anim');
            clearTimeout(timer);
            timer = setTimeout(function() {
                w.classList.remove('sb-anim');
            }, 2200);
        }
        document.addEventListener('click', function(e) {
            if (e.target.closest && e.target.closest('#hamburgerToggle, .nav-toggler')) jalan();
        });
    })();
    </script>
    <!-- SIDEBAR-ANIM-END -->
    <!-- HAMBURGER-TENGAH-START -->
    <style>
    /* Hamburger desktop: rata tengah vertikal di header */
    @media (min-width: 768px) {
        html body header.topbar .navbar-collapse {
            align-items: center !important;
        }

        html body header.topbar .navbar-nav.float-left {
            align-items: center !important;
        }

        html body header.topbar .nav-link.sidebartoggler {
            display: flex !important;
            align-items: center !important;
            height: var(--topbar-h, 64px) !important;
            padding-top: 0 !important;
            padding-bottom: 0 !important;
            line-height: 1 !important;
        }

        html body header.topbar .hamburger-btn {
            margin: 0 !important;
        }
    }
    </style>
    <!-- HAMBURGER-TENGAH-END -->
    <link rel="stylesheet" href="{{ asset('css/animasi.css') }}?v={{ filemtime(public_path('css/animasi.css')) }}">
<style id="PROFIL-SMOOTH">
@keyframes profilMasuk {
  from { opacity: 0; translate: 0 -10px; scale: .95; }
  to   { opacity: 1; translate: 0 0;     scale: 1; }
}
.dropdown-menu.user-dd.show {
  transform-origin: top right;
  animation: profilMasuk .28s cubic-bezier(.2,.8,.2,1) both !important;
}
@media (prefers-reduced-motion: reduce) {
  .dropdown-menu.user-dd.show { animation: none !important; }
}
</style>
<style id="profil-radius-v2">
/* kotak profil: sudut membulat seperti kotak notifikasi */
.dropdown-menu.user-dd {
    border-radius: 8px !important;
    overflow: hidden !important;
}

@media (max-width: 767px) {
    .dropdown-menu.user-dd {
        border-radius: 12px !important;
    }
}
</style><style id="notif-hp-pas-v1">
@media (max-width: 767px) {
    /* kartu titik tiga jadi acuan posisi yang pasti untuk kotak notifikasi */
    html body header.topbar .navbar-collapse.dd-buka {
        will-change: transform;
    }

    /* kotak notifikasi: tepat di bawah kartu, rata kanan */
    html body header.topbar .navbar-collapse.dd-buka #notifDropdown.notif-dropdown {
        position: fixed !important;
        top: calc(100% + 8px) !important;
        right: 0 !important;
        left: auto !important;
        width: 280px !important;
        max-width: calc(100vw - 20px) !important;
        margin: 0 !important;
    }

    /* isi dibatasi supaya footer tetap kelihatan di layar pendek */
    html body header.topbar .navbar-collapse.dd-buka #notifDropdown .notif-body {
        max-height: max(120px, calc(100vh - var(--topbar-h, 54px) - 250px)) !important;
        overflow-y: auto !important;
    }
}
</style></head>

<body>
    <div id="pageLoader">
        <div class="pl-logo"><img src="{{ asset('image/logo.png') }}" alt=""></div>
        <div class="pl-brand">BSI Cyber Store</div>
        <div class="pl-sub">Mohon tunggu sebentar</div>
        <div class="pl-bar"></div>
    </div>
    <div class="preloader">
        <div class="lds-ripple">
            <div class="lds-pos"></div>
            <div class="lds-pos"></div>
        </div>
    </div>

    <div id="main-wrapper">

        <header class="topbar" data-navbarbg="skin5">
            <nav class="navbar top-navbar navbar-expand-md navbar-dark">
                <div class="navbar-header" data-logobg="skin5">
                    <a class="nav-toggler waves-effect waves-light d-block d-md-none" href="javascript:void(0)">
                        <i class="ti-menu ti-close"></i>
                    </a>
                    <a class="navbar-brand" href="{{ route('backend.beranda') }}">
                        <b class="logo-icon p-l-10">
                            <img src="{{ asset('image/icon_univ_bsi.png') }}" alt="homepage" class="light-logo" />
                        </b>
                        <span class="logo-text">
                            <img src="{{ asset('image/logo_text.png') }}" alt="homepage" class="light-logo" />
                        </span>
                    </a>
                    <a class="topbartoggler d-block d-md-none waves-effect waves-light" href="javascript:void(0)"
                        data-toggle="collapse" data-target="#navbarSupportedContent">
                        <i class="ti-more"></i>
                    </a>
                </div>

                <div class="navbar-collapse collapse" id="navbarSupportedContent" data-navbarbg="skin5">
                    <ul class="navbar-nav float-left mr-auto">
                        <li class="nav-item d-none d-md-block">
                            {{-- Hamburger dengan animasi --}}
                            <a class="nav-link sidebartoggler waves-effect waves-dark" href="javascript:void(0)"
                                data-sidebartype="mini-sidebar" id="hamburgerToggle">
                                <button class="hamburger-btn" id="hamburgerBtn" tabindex="-1">
                                    <span class="hamburger-box">
                                        <span class="hamburger-line"></span>
                                        <span class="hamburger-line"></span>
                                        <span class="hamburger-line"></span>
                                    </span>
                                </button>
                            </a>
                        </li>
                    </ul>

                    <ul class="navbar-nav float-right">

                        {{-- ===== BELL NOTIFIKASI ===== --}}
                        @php
                        $isCustomer = auth()->user()->role === '2';
                        $tabLabel = $isCustomer ? 'Pesanan Anda' : 'Pesanan Baru';
                        @endphp

                        <li class="nav-item"
                            style="position: relative; margin-right: 10px; display:flex; align-items:center;">
                            <div class="notif-bell-wrapper" id="notifBellWrapper">
                                <a href="javascript:void(0)" id="notifBellBtn" class="nav-link waves-effect waves-dark"
                                    style="padding: 0 8px;">
                                    <i class="fas fa-bell font-20" style="color:#fff; font-size:20px;"></i>
                                    <span class="notif-badge d-none" id="notifCount">0</span>
                                </a>

                                <div class="notif-dropdown" id="notifDropdown">
                                    <div class="notif-header">
                                        <span id="notifHeaderText">Notifikasi (0)</span>
                                        <span class="mark-read" id="markAllRead">Tandai semua dibaca</span>
                                    </div>

                                    <div class="notif-tabs">
                                        <div class="notif-tab active {{ $isCustomer ? 'full-width' : '' }}"
                                            data-tab="pesanan">
                                            <i class="fas fa-shopping-cart"></i> {{ $tabLabel }}
                                        </div>
                                        @if (!$isCustomer)
                                        <div class="notif-tab" data-tab="user">
                                            <i class="fas fa-user"></i> User Baru
                                        </div>
                                        @endif
                                    </div>

                                    <div class="notif-body">
                                        <div class="tab-content-notif active" id="tab-pesanan">
                                            <div class="notif-empty">Memuat...</div>
                                        </div>
                                        @if (!$isCustomer)
                                        <div class="tab-content-notif" id="tab-user">
                                            <div class="notif-empty">Memuat...</div>
                                        </div>
                                        @endif
                                    </div>

                                    <div class="notif-footer">
                                        @if ($isCustomer)
                                        <a href="{{ url('/customer/riwayat-belanja') }}">
                                            <i class="fas fa-shopping-bag"></i> Pusat Riwayat Belanja
                                        </a>
                                        @else
                                        <a href="{{ route('backend.user.index') }}"><i class="fas fa-users"></i> Lihat
                                            Semua User</a>
                                        &nbsp;&nbsp;|&nbsp;&nbsp;
                                        <a href="{{ route('admin.pesanan.index') }}"><i class="fas fa-shopping-bag"></i>
                                            Semua Pesanan</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </li>
                        {{-- ===== END BELL NOTIFIKASI ===== --}}

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-muted waves-effect waves-dark pro-pic" href=""
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                @if (Auth::user()->foto && file_exists(public_path('storage/img-user/' .
                                Auth::user()->foto)))
                                <img src="{{ asset('storage/img-user/' . Auth::user()->foto) }}" alt="user"
                                    class="rounded-circle" width="31" height="31" style="object-fit: cover;">
                                @else
                                <i class="mdi mdi-account-circle font-24"></i>
                                @endif
                            </a>
                            <div class="dropdown-menu dropdown-menu-right user-dd animated">
                                <div class="d-flex no-block align-items-center p-3 bg-dark text-white mb-2">
                                    <div>
                                        @if (Auth::user()->foto && file_exists(public_path('storage/img-user/' .
                                        Auth::user()->foto)))
                                        <img src="{{ asset('storage/img-user/' . Auth::user()->foto) }}" alt="user"
                                            class="rounded-circle" width="50" height="50" style="object-fit: cover;">
                                        @else
                                        <i class="mdi mdi-account-circle" style="font-size: 50px;"></i>
                                        @endif
                                    </div>
                                    <div class="ml-2">
                                        <h4 class="mb-0">{{ Auth::user()->nama }}</h4>
                                        <p class="mb-0">{{ Auth::user()->email }}</p>
                                    </div>
                                </div>
                                <a class="dropdown-item" href="{{ route('backend.profil.edit') }}">
                                    <i class="ti-user m-r-5 m-l-5"></i> Profil Saya
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href=""
                                    onclick="event.preventDefault(); document.getElementById('keluar-app').submit();">
                                    <i class="fa fa-power-off m-r-5 m-l-5"></i> Keluar
                                </a>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>
        </header>

        <aside class="left-sidebar" data-sidebarbg="skin5">
            <div class="scroll-sidebar">
                <nav class="sidebar-nav">
                    <ul id="sidebarnav" class="p-t-0" style="padding-top:0 !important;">

                        <li class="sidebar-item">
                            <a class="sidebar-link waves-effect waves-dark sidebar-link"
                                href="{{ route('backend.beranda') }}" aria-expanded="false">
                                <i class="mdi mdi-view-dashboard"></i>
                                <span class="hide-menu">Beranda</span>
                            </a>
                        </li>

                        
                        @if (!$isCustomer)
                        <li class="sidebar-item">
                            <a class="sidebar-link waves-effect waves-dark sidebar-link"
                                href="{{ route('backend.user.index') }}" aria-expanded="false">
                                <i class="mdi mdi-account"></i>
                                <span class="hide-menu">User</span>
                            </a>
                        </li>
                        @endif

                        <li class="sidebar-item">
                            <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)"
                                aria-expanded="false">
                                <i class="mdi mdi-shopping"></i>
                                <span class="hide-menu">Data Produk</span>
                            </a>
                            <ul aria-expanded="false" class="collapse first-level">
                                @if (!$isCustomer)
                                <li class="sidebar-item">
                                    <a href="{{ route('backend.kategori.index') }}" class="sidebar-link">
                                        <i class="mdi mdi-chevron-right"></i>
                                        <span class="hide-menu"> Kategori </span>
                                    </a>
                                </li>
                                @endif
                                <li class="sidebar-item">
                                    <a href="{{ $isCustomer ? route('customer.produk.index') : route('backend.produk.index') }}"
                                        class="sidebar-link">
                                        <i class="mdi mdi-chevron-right"></i>
                                        <span class="hide-menu"> Produk </span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        @if (!$isCustomer)
                        <li class="sidebar-item">
                            <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)"
                                aria-expanded="false">
                                <i class="fas fa-file-alt"></i>
                                <span class="hide-menu">Data Laporan</span>
                            </a>
                            <ul aria-expanded="false" class="collapse first-level">
                                <li class="sidebar-item">
                                    <a href="{{ route('backend.laporan.formuser') }}" class="sidebar-link">
                                        <i class="mdi mdi-chevron-right"></i>
                                        <span class="hide-menu"> Laporan User </span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a href="{{ route('backend.laporan.formproduk') }}" class="sidebar-link">
                                        <i class="mdi mdi-chevron-right"></i>
                                        <span class="hide-menu"> Laporan Produk </span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)"
                                aria-expanded="false">
                                <i class="fas fa-user-check"></i>
                                <span class="hide-menu">Approval</span>
                            </a>
                            <ul aria-expanded="false" class="collapse first-level">
                                <li class="sidebar-item">
                                    <a href="{{ route('backend.approval.lamaran.index') }}" class="sidebar-link">
                                        <i class="mdi mdi-chevron-right"></i>
                                        <span class="hide-menu"> Lamaran Kerja </span>
                                    </a>
                                </li>
                                <li class="sidebar-item">
                                    <a href="{{ route('backend.approval.admin.index') }}" class="sidebar-link">
                                        <i class="mdi mdi-chevron-right"></i>
                                        <span class="hide-menu"> Akun Admin </span>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link waves-effect waves-dark" href="{{ route('admin.pesanan.index') }}"
                                aria-expanded="false">
                                <i class="fas fa-shopping-cart"></i>
                                <span class="hide-menu">Manajemen Transaksi</span>
                            </a>
                        </li>

                        {{-- ===== MENU LIVE CHAT (ADMIN) ===== --}}
                        <li class="sidebar-item">
                            <a class="sidebar-link waves-effect waves-dark" href="{{ route('backend.livechat') }}"
                                aria-expanded="false">
                                <i class="fas fa-comments"></i>
                                <span class="hide-menu">Live Chat</span>
                                <span id="sidebarChatBadge" class="badge badge-pill badge-danger ml-2"
                                    style="display:none;"></span>
                            </a>
                        </li>
                        {{-- ===== END MENU LIVE CHAT ===== --}}
                        @endif

                        <li class="sidebar-item">
                            <a class="sidebar-link waves-effect waves-dark sidebar-link" href=""
                                onclick="event.preventDefault(); document.getElementById('keluar-app').submit();"
                                aria-expanded="false">
                                <i class="mdi mdi-power"></i>
                                <span class="hide-menu">Keluar</span>
                            </a>
                        </li>

                    </ul>
                </nav>
            </div>
        </aside>

        <div class="page-wrapper">
            <div class="container-fluid">

                <div class="row page-titles">
                    <div class="col-md-5 align-self-center">
                        <h4 class="text-themecolor">@yield('judul')</h4>
                    </div>
                </div>

                @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                    <i class="fas fa-check-circle mr-2"></i>
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
                @endif

                @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
                @endif

                {{-- ===== BANNER KONTAK CUSTOMER ===== --}}
                @if ($isCustomer)
                <div class="banner-kontak">
                    <div class="banner-icon">Ã°Å¸â€ºÅ½Ã¯Â¸Â</div>
                    <div class="banner-text">
                        <h6>Butuh Bantuan Seputar Pesanan?</h6>
                        <p>Tim kami siap membantu! Hubungi admin langsung via WhatsApp atau Email.</p>
                    </div>
                    <div class="banner-actions">
                        <a href="https://wa.me/6281299597075?text=Halo%20Admin%2C%20saya%20ingin%20menanyakan%20perihal%20pesanan%20saya."
                            target="_blank" class="btn-wa">
                            <i class="fab fa-whatsapp"></i> WhatsApp Admin
                        </a>
                        <a href="mailto:adety408@gmail.com?subject=Pertanyaan%20Pesanan%20Toko%20Online"
                            class="btn-email">
                            <i class="fas fa-envelope"></i> Email Admin
                        </a>
                    </div>
                </div>
                @endif
                {{-- ===== END BANNER KONTAK ===== --}}

                @yield('content')

            </div>

            <footer class="footer text-center">
                Web Programming. Studi Kasus Toko Online
                <a href="https://bsi.ac.id/">Kuliah..? BSI Aja !!!</a>
            </footer>
        </div>
    </div>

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

    <script>
    if ($('#zero_config').length) {
        $('#zero_config').DataTable();
    }

    function previewFoto() {
        const foto = document.querySelector('input[name="foto"]');
        const preview = document.querySelector('.foto-preview');
        const file = foto.files[0];
        const reader = new FileReader();
        reader.onloadend = function() {
            preview.src = reader.result;
        }
        if (file) {
            reader.readAsDataURL(file);
        }
    }

    function hanyaAngka(event) {
        return event.charCode >= 48 && event.charCode <= 57 || event.charCode == 46;
    }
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

    <script>
    $(document).ready(function() {

        // ===== HAMBURGER ANIMATION =====
        $('#hamburgerToggle').on('click', function() {
            $('#hamburgerBtn').toggleClass('is-active');
        });
        // ===== END HAMBURGER ANIMATION =====

        // ===== NOTIFIKASI MUNCUL SAAT HOVER =====
        let notifHoverTimeout;
        $('#notifBellWrapper').on('mouseenter', function() {
            clearTimeout(notifHoverTimeout);
            $('#notifDropdown').addClass('show');
        }).on('mouseleave', function() {
            notifHoverTimeout = setTimeout(function() {
                $('#notifDropdown').removeClass('show');
            }, 200);
        });

        // Tetap bisa dibuka via klik (misalnya di layar sentuh)
        $('#notifBellBtn').on('click', function(e) {
            e.stopPropagation();
            $('#notifDropdown').toggleClass('show');

            // kalau masih ada angka di badge -> tandai sudah dibaca
            if (!$('#notifCount').hasClass('d-none')) {
                // angka langsung hilang (isi list tetap ditampilkan biar bisa dibaca)
                $('#notifCount').addClass('d-none').text('0');
                $('#notifHeaderText').text('Notifikasi (0)');

                // simpan ke server supaya nggak muncul lagi pas polling / refresh
                $.ajax({
                    url: '{{ route("backend.notifikasi.dibaca") }}',
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
            }
        });

        $(document).on('click', function(e) {
            if (!$('#notifBellWrapper').is(e.target) && $('#notifBellWrapper').has(e.target).length ===
                0) {
                $('#notifDropdown').removeClass('show');
            }
        });
        // ===== END NOTIFIKASI HOVER =====

        // ===== DROPDOWN PROFIL MUNCUL SAAT HOVER =====
        let profileHoverTimeout;
        $('.nav-item.dropdown').on('mouseenter', function() {
            clearTimeout(profileHoverTimeout);
            $(this).addClass('show');
            $(this).find('.dropdown-menu').addClass('show');
        }).on('mouseleave', function() {
            const $this = $(this);
            profileHoverTimeout = setTimeout(function() {
                $this.removeClass('show');
                $this.find('.dropdown-menu').removeClass('show');
            }, 200);
        });
        // ===== END DROPDOWN PROFIL HOVER =====

        $('.notif-tab').on('click', function() {
            const tab = $(this).data('tab');
            $('.notif-tab').removeClass('active');
            $(this).addClass('active');
            $('.tab-content-notif').removeClass('active');
            $('#tab-' + tab).addClass('active');
        });

        $('#markAllRead').on('click', function() {
            $.ajax({
                url: '{{ route("backend.notifikasi.dibaca") }}',
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function() {
                    $('#notifCount').addClass('d-none').text('0');
                    $('#notifHeaderText').text('Notifikasi (0)');
                    $('#tab-pesanan').html(
                        '<div class="notif-empty">Tidak ada notifikasi baru</div>');
                    if ($('#tab-user').length) {
                        $('#tab-user').html(
                            '<div class="notif-empty">Tidak ada notifikasi baru</div>');
                    }
                }
            });
        });

        function fetchNotifikasi() {
            $.ajax({
                url: '{{ route("backend.notifikasi") }}',
                method: 'GET',
                success: function(data) {
                    const total = data.total_unread;
                    if (total > 0) {
                        $('#notifCount').removeClass('d-none').text(total > 99 ? '99+' : total);
                    } else {
                        $('#notifCount').addClass('d-none').text('0');
                    }
                    $('#notifHeaderText').text('Notifikasi (' + total + ')');

                    let htmlPesanan = '';
                    if (data.orders.length > 0) {
                        data.orders.forEach(function(o) {
                            let nomorPesanan = o.kode_pesanan || 'Baru';
                            let detailCustomer = (o.customer_name === 'Pesanan Anda') ? '' :
                                `<div class="notif-sub">Customer: ${o.customer_name}</div>`;
                            htmlPesanan += `
                                    <div class="notif-item">
                                        <div class="notif-title"><i class="fas fa-shopping-cart"></i> ${o.customer_name === 'Pesanan Anda' ? 'Pesanan Anda' : 'Pesanan'} #${nomorPesanan}</div>
                                        ${detailCustomer}
                                        <div class="notif-sub">Total: ${o.total_format} &nbsp;|&nbsp;
                                            <span class="badge badge-warning">${o.status}</span>
                                        </div>
                                        <div class="notif-time">${o.waktu}</div>
                                    </div>`;
                        });
                    } else {
                        htmlPesanan =
                            '<div class="notif-empty">Tidak ada riwayat transaksi baru</div>';
                    }
                    $('#tab-pesanan').html(htmlPesanan);

                    if ($('#tab-user').length) {
                        let htmlUser = '';
                        if (data.users.length > 0) {
                            data.users.forEach(function(u) {
                                htmlUser += `
                                        <div class="notif-item">
                                            <div class="notif-title"><i class="fas fa-user"></i> ${u.nama}</div>
                                            <div class="notif-sub">Email: ${u.email}</div>
                                            <div class="notif-sub">Role: <span class="badge badge-info">${u.role}</span></div>
                                            <div class="notif-time">${u.waktu}</div>
                                        </div>`;
                            });
                        } else {
                            htmlUser = '<div class="notif-empty">Tidak ada user baru</div>';
                        }
                        $('#tab-user').html(htmlUser);
                    }
                }
            });
        }

        fetchNotifikasi();
        setInterval(fetchNotifikasi, 15000);
    });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

    @if (!$isCustomer)
    {{-- ===== BADGE LIVE CHAT ADMIN (pesan belum dibaca) ===== --}}
    <script>
    (function() {
        const badge = document.getElementById('sidebarChatBadge');
        if (!badge) return;

        async function checkChatUnread() {
            try {
                const res = await fetch("{{ route('backend.livechat.conversations') }}", {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                if (res.ok) {
                    const data = await res.json();
                    badge.style.display = data.total_unread > 0 ? 'inline-block' : 'none';
                    badge.textContent = data.total_unread > 9 ? '9+' : data.total_unread;
                }
            } catch (e) {}
        }

        checkChatUnread();
        setInterval(checkChatUnread, 10000);
    })();
    </script>
    {{-- ===== END BADGE LIVE CHAT ===== --}}
    @endif

    @stack('scripts')

    <form id="keluar-app" action="{{ route('backend.logout') }}" method="POST" class="d-none">
        @csrf
    </form>

    <script>
    (function() {
        var bar = document.querySelector('header.topbar');
        if (!bar) return;

        function ukur() {
            document.documentElement.style.setProperty('--topbar-h', bar.offsetHeight + 'px');
        }
        ukur();
        window.addEventListener('load', ukur);
        window.addEventListener('resize', ukur);
    })();
    </script>
    <script>
    (function() {
        var loader = document.getElementById('pageLoader');
        if (!loader) return;

        function sembunyi() {
            loader.classList.add('pl-hide');
        }

        function tampil() {
            loader.classList.remove('pl-hide');
            loader.style.animation = 'none';
            setTimeout(sembunyi, 15000);
        }
        if (document.readyState === 'complete') {
            sembunyi();
        } else {
            window.addEventListener('load', sembunyi);
        }
        window.addEventListener('pageshow', function(e) {
            if (e.persisted) sembunyi();
        });
        document.addEventListener('click', function(e) {
            var a = e.target.closest ? e.target.closest('a') : null;
            if (!a || e.defaultPrevented || e.ctrlKey || e.metaKey || e.shiftKey || e.button !== 0) return;
            var href = a.getAttribute('href') || '';
            if (!href || href.charAt(0) === '#' || href.indexOf('javascript:') === 0 || a.target ===
                '_blank' || a.hasAttribute('download') || a.hasAttribute('data-toggle')) return;
            if (a.origin && a.origin !== location.origin) return;
            tampil();
        });
        document.addEventListener('submit', function(e) {
            if (!e.defaultPrevented) tampil();
        });
    })();
    </script>
    <script>
    (function() {
        var bar = document.querySelector('header.topbar');
        if (!bar) return;

        function ukur() {
            document.documentElement.style.setProperty('--topbar-h', bar.offsetHeight + 'px');
        }
        ukur();
        window.addEventListener('load', ukur);
        window.addEventListener('resize', ukur);
        if (window.ResizeObserver) {
            new ResizeObserver(ukur).observe(bar);
        }
    })();
    </script>
    <script>
    /* titik3-manual */
    (function() {
        document.addEventListener('click', function(e) {
            var btn = e.target.closest ? e.target.closest('.topbartoggler') : null;
            var box = document.querySelector('header.topbar .navbar-collapse');
            if (!box) return;
            if (btn) {
                e.preventDefault();
                e.stopImmediatePropagation();
                box.classList.toggle('dd-buka');
                return;
            }
            if (box.classList.contains('dd-buka') && !e.target.closest(
                    'header.topbar .navbar-collapse, .notif-dropdown, .dropdown-menu')) {
                box.classList.remove('dd-buka');
            }
        }, true);
    })();
    </script>
    <script>
    /* titik3-final */
    (function() {
        function box() {
            return document.querySelector('header.topbar .navbar-collapse');
        }

        function buka(b) {
            b.classList.add('dd-buka');
        }

        function tutup(b) {
            b.classList.remove('dd-buka');
            ['display', 'position', 'top', 'left', 'right', 'height', 'justify-content', 'align-items', 'padding',
                'background', 'z-index'
            ].forEach(function(p) {
                b.style.removeProperty(p);
            });
        }

        function toggle(e) {
            if (window.innerWidth > 767) return;
            var b = box();
            if (!b) return;
            e.preventDefault();
            e.stopImmediatePropagation();
            if (b.classList.contains('dd-buka')) {
                tutup(b);
            } else {
                buka(b);
            }
        }
        var t = document.querySelector('.topbartoggler');
        if (t) {
            var terakhir = 0;
            var handler = function(e) {
                var now = Date.now();
                if (now - terakhir < 400) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    return;
                }
                terakhir = now;
                toggle(e);
            };
            t.addEventListener('click', handler, true);
            t.addEventListener('touchend', handler, true);
        }
        document.addEventListener('click', function(e) {
            var b = box();
            if (!b || !b.classList.contains('dd-buka')) return;
            if (e.target.closest(
                    'header.topbar .navbar-collapse, .topbartoggler, .notif-dropdown, .dropdown-menu'))
                return;
            tutup(b);
        }, true);
    })();
    </script>
    <!-- ADMIN-GLOW-JS-START -->
    <script>
    (function() {
        if (!/\/backend\/beranda\/?$/.test(location.pathname)) return;
        if (window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        var re = /^(\D*?)(\d{1,3}(?:\.\d{3})+|\d+)(\D*)$/;

        function hitung() {
            document.querySelectorAll('.page-wrapper .card *').forEach(function(el) {
                if (el.children.length || el.closest('table')) return;
                var t = el.textContent.trim();
                if (!t || t.length > 24 || t.indexOf(':') > -1) return;
                var m = t.match(re);
                if (!m) return;
                var pre = m[1],
                    suf = m[3],
                    target = parseInt(m[2].replace(/\./g, ''), 10);
                if (!isFinite(target) || target <= 0) return;

                var dur = 900,
                    start = null;

                function step(ts) {
                    if (start === null) start = ts;
                    var p = Math.min((ts - start) / dur, 1);
                    var e = 1 - Math.pow(1 - p, 3);
                    el.textContent = p < 1 ?
                        pre + Math.round(target * e).toLocaleString('id-ID') + suf :
                        t;
                    if (p < 1) requestAnimationFrame(step);
                }
                el.textContent = pre + '0' + suf;
                requestAnimationFrame(step);
            });
        }

        if (document.readyState === 'complete') {
            setTimeout(hitung, 300);
        } else {
            window.addEventListener('load', function() {
                setTimeout(hitung, 300);
            });
        }
    })();
    </script>
    <!-- ADMIN-GLOW-JS-END -->
    <!-- ADMIN-MOBILE-FIX-JS-START -->
    <script>
    if (/\/backend\/beranda\/?$/.test(location.pathname)) {
        document.body.classList.add('is-beranda');
    }
    </script>
    <!-- ADMIN-MOBILE-FIX-JS-END -->
    <script src="{{ asset('js/scroll-reveal.js') }}"></script>
    <script src="{{ asset('js/animasi.js') }}?v={{ filemtime(public_path('js/animasi.js')) }}"></script>
    @include('partials.flash-toast')
    <script>
    window.A3D_OFF = true;
    </script>
    <!-- ===== ADMIN MENU HP: TAP DI MANA SAJA UNTUK TUTUP + HAMBURGER SMOOTH (admin-menu-hp-smooth-v1) ===== -->
    <style>
    @media (max-width: 767px) {

        html body header.topbar .navbar-header .nav-toggler i,
        html body header.topbar .navbar-header .nav-toggler i.ti-menu,
        html body header.topbar .navbar-header .nav-toggler i.ti-close {
            position: relative;
            display: inline-block !important;
            width: 22px;
            height: 16px;
            font-size: 0 !important;
            line-height: 0 !important;
            vertical-align: middle;
            color: #fff !important;
            animation: none !important;
            background: linear-gradient(currentColor, currentColor) center / 100% 2px no-repeat !important;
            transform: scale(1);
            transition: background-size .3s ease, transform .2s ease !important;
        }

        html body header.topbar .navbar-header .nav-toggler i::before,
        html body header.topbar .navbar-header .nav-toggler i::after {
            content: "" !important;
            position: absolute;
            left: 0;
            width: 100%;
            height: 2px;
            border-radius: 2px;
            background: currentColor;
            font-family: inherit;
            transition: top .3s ease, transform .45s cubic-bezier(.65, 0, .35, 1);
        }

        html body header.topbar .navbar-header .nav-toggler i::before {
            top: 0;
        }

        html body header.topbar .navbar-header .nav-toggler i::after {
            top: 14px;
        }

        /* menu terbuka = X */
        html body #main-wrapper.show-sidebar header.topbar .navbar-header .nav-toggler i {
            background-size: 0 2px !important;
        }

        html body #main-wrapper.show-sidebar header.topbar .navbar-header .nav-toggler i::before {
            top: 7px;
            transform: rotate(45deg);
        }

        html body #main-wrapper.show-sidebar header.topbar .navbar-header .nav-toggler i::after {
            top: 7px;
            transform: rotate(-45deg);
        }

        html body header.topbar .navbar-header .nav-toggler:active i {
            transform: scale(.85);
        }
    }

    @media (prefers-reduced-motion: reduce) {

        html body header.topbar .navbar-header .nav-toggler i,
        html body header.topbar .navbar-header .nav-toggler i::before,
        html body header.topbar .navbar-header .nav-toggler i::after {
            transition: none !important;
        }
    }
    </style>
    <script>
    (function() {
        var wrap = document.getElementById('main-wrapper');
        var tog = document.querySelector('.nav-toggler');
        var side = document.querySelector('.left-sidebar');
        if (!wrap || !tog || !side) return;

        function terbuka() {
            return window.innerWidth <= 767 && wrap.classList.contains('show-sidebar');
        }

        function tutup() {
            if (terbuka()) tog.click();
        }

        // tap di luar panel menu = tutup (tap itu tidak ikut menekan elemen di bawahnya)
        document.addEventListener('click', function(e) {
            if (!terbuka()) return;
            if (side.contains(e.target) || tog.contains(e.target)) return;
            e.preventDefault();
            e.stopPropagation();
            tutup();
        }, true);

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') tutup();
        });
    })();
    </script>
    <!-- ===== END ADMIN MENU HP ===== -->
    <!-- SAFE-MOBILE-MUTUAL-TOGGLE-START -->
    <script>
    (function() {
        function isMobile() {
            return window.innerWidth <= 767;
        }

        function tutupKartuAtasBackend() {
            document.querySelectorAll('header.topbar .navbar-collapse').forEach(function(el) {
                el.classList.remove('dd-buka');
            });
            document.querySelectorAll('#notifDropdown, .notif-dropdown').forEach(function(el) {
                el.classList.remove('show');
            });
        }

        function tutupSidebarBackend() {
            var mw = document.getElementById('main-wrapper');
            if (mw) mw.classList.remove('show-sidebar');
            document.body.classList.remove('show-sidebar');
            document.querySelectorAll('.hamburger-btn').forEach(function(btn) {
                btn.classList.remove('is-active');
            });
        }

        function tutupDropdownCustomer() {
            document.querySelectorAll('#header .header-btns > li.dropdown').forEach(function(li) {
                li.classList.remove('open');
            });
        }

        function tutupNavCustomer() {
            var nav = document.getElementById('responsive-nav');
            if (nav) {
                nav.classList.remove('nav-buka');
                nav.classList.remove('open');
            }
            document.body.classList.remove('nav-buka');
        }

        document.addEventListener('click', function(e) {
            if (!isMobile()) return;

            if (e.target.closest('.hamburger-btn')) {
                tutupKartuAtasBackend();
                return;
            }

            if (e.target.closest(
                    'header.topbar .topbartoggler, .notif-bell-wrapper, [class*="profile-pic"]')) {
                tutupSidebarBackend();
                return;
            }

            if (e.target.closest('.nav-toggle-btn')) {
                tutupDropdownCustomer();
                return;
            }

            if (e.target.closest(
                    '#header .header-btns > li.dropdown .dropdown-toggle, #header .header-btns > li.dropdown > a'
                )) {
                tutupNavCustomer();
            }
        }, true);
    })();
    </script>
    <!-- SAFE-MOBILE-MUTUAL-TOGGLE-END -->
    <style id="FINAL-HEADER-FIX">
    @media (min-width: 768px) {

        html,
        body {
            overflow-x: clip !important;
            overflow-y: auto !important;
            height: auto !important;
        }

        #main-wrapper {
            transform: none !important;
            filter: none !important;
            perspective: none !important;
            contain: none !important;
            overflow: visible !important;
        }

        #main-wrapper>header.topbar,
        header.topbar {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            width: 100% !important;
            z-index: 1050 !important;
        }

        body .page-wrapper {
            padding-top: var(--topbar-h, 96px) !important;
            margin-top: 0 !important;
        }
    }

    @media (max-width: 767px) {
        header.topbar {
            position: fixed !important;
            top: 0 !important;
            z-index: 1050 !important;
        }

        body .page-wrapper {
            padding-top: 0 !important;
        }
    }
    </style>
    <style id="SIDEBAR-FIXED-DESKTOP">
    @media (min-width: 768px) {

        html body .left-sidebar {
            position: fixed !important;
            top: var(--topbar-h, 96px) !important;
            bottom: 0 !important;
            left: 0 !important;
            height: auto !important;
            padding-top: 0 !important;
            margin-top: 0 !important;
            overflow: hidden !important;
            z-index: 1020 !important;
        }

        html body .left-sidebar .scroll-sidebar {
            height: 100% !important;
            max-height: 100% !important;
            padding-top: 0 !important;
            margin-top: 0 !important;
            overflow-x: hidden !important;
            overflow-y: auto !important;
        }

        html body .left-sidebar .sidebar-nav {
            padding-top: 0 !important;
            margin-top: 0 !important;
        }

        html body .left-sidebar #sidebarnav {
            padding-top: 0 !important;
            margin-top: 0 !important;
        }

        html body .left-sidebar #sidebarnav>li:first-child {
            margin-top: 0 !important;
            padding-top: 0 !important;
        }
    }
    </style>



    <!-- FINAL FIX WARNA HAMBURGER DAN X -->
    <style>
    @media (max-width: 767px) {

        /* HAMBURGER NORMAL - TIDAK ORANYE */
        html body #main-wrapper:not(.show-sidebar) header.topbar .navbar-header .nav-toggler,
        html body #main-wrapper:not(.show-sidebar) header.topbar .navbar-header .nav-toggler:hover,
        html body #main-wrapper:not(.show-sidebar) header.topbar .navbar-header .nav-toggler:focus,
        html body #main-wrapper:not(.show-sidebar) header.topbar .navbar-header .nav-toggler:active {
            background-color: transparent !important;
            box-shadow: none !important;
            outline: none !important;
            transform: none !important;
        }

        /* HAMBURGER IKON TETAP NORMAL */
        html body #main-wrapper:not(.show-sidebar) header.topbar .navbar-header .nav-toggler i {
            color: inherit !important;
        }

        /* SAAT MENJADI X - KOTAK ORANYE */
        html body #main-wrapper.show-sidebar header.topbar .navbar-header .nav-toggler,
        html body #main-wrapper.show-sidebar header.topbar .navbar-header .nav-toggler:hover,
        html body #main-wrapper.show-sidebar header.topbar .navbar-header .nav-toggler:focus,
        html body #main-wrapper.show-sidebar header.topbar .navbar-header .nav-toggler:active {
            background: #ff6b3d !important;
            background-color: #ff6b3d !important;
            border: 1px solid #ff6b3d !important;
            border-radius: 8px !important;
            box-shadow: 0 4px 12px rgba(255, 107, 61, .3) !important;
            color: #fff !important;
        }

        /* IKON X PUTIH */
        html body #main-wrapper.show-sidebar header.topbar .navbar-header .nav-toggler i {
            color: #fff !important;
        }
    }
    </style>
    <!-- END FINAL FIX WARNA -->

    <!-- HAMBURGER NORMAL FIX -->
    <style>
    @media (max-width: 767px) {

        html body header.topbar .navbar-header .nav-toggler,
        html body header.topbar .navbar-header .nav-toggler:hover,
        html body header.topbar .navbar-header .nav-toggler:focus,
        html body header.topbar .navbar-header .nav-toggler:active {
            background: transparent !important;
            background-color: transparent !important;
            border-color: transparent !important;
            box-shadow: none !important;
            outline: none !important;
        }

        html body header.topbar .navbar-header .nav-toggler i {
            color: #333 !important;
        }

        html body header.topbar .navbar-header .nav-toggler i::before,
        html body header.topbar .navbar-header .nav-toggler i::after {
            background-color: #333 !important;
        }
    }
    </style>
    <!-- END HAMBURGER NORMAL FIX -->




    <!-- HAMBURGER ALWAYS NORMAL COLOR -->
    <style>
    @media (max-width: 767px) {

        html body header.topbar .navbar-header a.topbartoggler,
        html body header.topbar .navbar-header a.topbartoggler:hover,
        html body header.topbar .navbar-header a.topbartoggler:focus,
        html body header.topbar .navbar-header a.topbartoggler:active {
            background: transparent !important;
            background-color: transparent !important;
            color: #333333 !important;
            border: none !important;
            box-shadow: none !important;
            outline: none !important;
            transform: none !important;
            filter: none !important;
        }

        html body header.topbar .navbar-header a.topbartoggler i,
        html body header.topbar .navbar-header a.topbartoggler:hover i,
        html body header.topbar .navbar-header a.topbartoggler:focus i,
        html body header.topbar .navbar-header a.topbartoggler:active i {
            color: #333333 !important;
            background-color: transparent !important;
            filter: none !important;
        }

        html body header.topbar .navbar-header a.topbartoggler i::before,
        html body header.topbar .navbar-header a.topbartoggler i::after {
            background-color: #333333 !important;
        }
    }
    </style>
    <!-- END HAMBURGER ALWAYS NORMAL COLOR -->
<style id="GANTIAN-PROFIL-LONCENG">
/* Pengaman: saat satu kotak terbuka, yang lain tidak boleh tampil */
header.topbar:has(#notifDropdown.show) .dropdown-menu.user-dd { display: none !important; }
header.topbar:has(.dropdown-menu.user-dd.show) #notifDropdown { display: none !important; }
</style>
<script id="GANTIAN-PROFIL-LONCENG-JS">
(function () {
  var bell = document.getElementById('notifBellWrapper');
  var notif = document.getElementById('notifDropdown');
  if (!bell || !notif) { return; }

  function tutupProfil() {
    document.querySelectorAll('header.topbar .dropdown-menu.show, header.topbar .dropdown.show, header.topbar .nav-item.show').forEach(function (el) {
      if (el === notif || el.contains(bell) || bell.contains(el)) { return; }
      el.classList.remove('show');
    });
    document.querySelectorAll('header.topbar [data-toggle="dropdown"][aria-expanded="true"]').forEach(function (a) {
      if (!bell.contains(a)) { a.setAttribute('aria-expanded', 'false'); }
    });
  }

  // Lonceng dihover atau diklik -> kotak profil tertutup
  bell.addEventListener('mouseenter', tutupProfil);
  bell.addEventListener('click', tutupProfil, true);

  // Profil diklik -> kotak notifikasi tertutup
  document.addEventListener('click', function (e) {
    var t = e.target.closest ? e.target.closest('header.topbar [data-toggle="dropdown"]') : null;
    if (t && !bell.contains(t)) { notif.classList.remove('show'); }
  }, true);
})();
</script>
<style id="KUNCI-TITIK-TIGA">
@media (max-width: 767px) {
  header.topbar .topbartoggler.terkunci { pointer-events: none !important; opacity: .35; }
}
</style>
<script id="KUNCI-TITIK-TIGA-JS">
(function () {
  var mq = window.matchMedia('(max-width: 767px)');
  var toggler = document.querySelector('header.topbar .topbartoggler');
  var panel = document.getElementById('navbarSupportedContent') || document.querySelector('header.topbar .navbar-collapse');
  var wrapper = document.getElementById('main-wrapper');
  var side = document.querySelector('.left-sidebar');
  if (!toggler) { return; }

  function sidebarTerbuka() {
    if (wrapper && wrapper.classList.contains('show-sidebar')) { return true; }
    if (!side) { return false; }
    var r = side.getBoundingClientRect();
    return r.right > 10 && r.width > 0 && getComputedStyle(side).visibility !== 'hidden';
  }

  function sinkron() {
    var kunci = mq.matches && sidebarTerbuka();
    toggler.classList.toggle('terkunci', kunci);
    toggler.setAttribute('aria-disabled', kunci ? 'true' : 'false');
    if (kunci && panel) {
      panel.classList.remove('show');
      toggler.setAttribute('aria-expanded', 'false');
    }
  }

  toggler.addEventListener('click', function (e) {
    if (toggler.classList.contains('terkunci')) { e.preventDefault(); e.stopImmediatePropagation(); }
  }, true);

  [wrapper, side].forEach(function (el) {
    if (el) { new MutationObserver(sinkron).observe(el, { attributes: true, attributeFilter: ['class', 'style'] }); }
  });
  if (side) { side.addEventListener('transitionend', sinkron); }
  document.addEventListener('click', function () { setTimeout(sinkron, 350); }, true);
  if (mq.addEventListener) { mq.addEventListener('change', sinkron); } else { mq.addListener(sinkron); }
  sinkron();
})();
</script>
</body>

</html>