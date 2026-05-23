<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_id'])) {
header('Location: /siperpu_admin/auth/login.php');
exit;
}
// Tentukan halaman aktif
$current = basename($_SERVER['PHP_SELF']);
$dir     = basename(dirname($_SERVER['PHP_SELF']));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'Admin Perpustakaan' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-w: 260px;
            --primary:   #1a3a5c;
            --primary-d: #0d2137;
            --accent:    #e8a020;
            --sidebar-text: rgba(255,255,255,.78);
        }
        body { background: #f0f2f5; font-family: 'Segoe UI', sans-serif; }

        /* SIDEBAR */
        #sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            background: var(--primary-d);
            position: fixed; top: 0; left: 0; z-index: 1050;
            display: flex; flex-direction: column;
            transition: transform .3s;
        }
        .sidebar-brand {
            padding: 1.4rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,.08);
            display: flex; align-items: center; gap: .75rem;
        }
        .sidebar-brand .icon { font-size: 1.6rem; color: var(--accent); }
        .sidebar-brand span  { font-weight: 700; color: #fff; font-size: 1rem; letter-spacing: .3px; }
        .sidebar-brand small { display: block; color: rgba(255,255,255,.45); font-size: .7rem; }

        .nav-section {
            padding: .5rem 1rem .2rem;
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: rgba(255,255,255,.3);
        }
        .sidebar-nav .nav-link {
            color: var(--sidebar-text);
            border-radius: 8px;
            margin: 2px 10px;
            padding: .55rem .9rem;
            display: flex; align-items: center; gap: .6rem;
            font-size: .88rem;
            transition: background .2s, color .2s;
        }
        .sidebar-nav .nav-link i { font-size: 1rem; width: 18px; text-align: center; }
        .sidebar-nav .nav-link:hover,
        .sidebar-nav .nav-link.active {
            background: rgba(255,255,255,.1);
            color: #fff;
        }
        .sidebar-nav .nav-link.active { border-left: 3px solid var(--accent); }

        .sidebar-footer {
            margin-top: auto;
            padding: 1rem 1.5rem;
            border-top: 1px solid rgba(255,255,255,.08);
        }
        .sidebar-footer .admin-name { color: #fff; font-size: .85rem; font-weight: 600; }
        .sidebar-footer .admin-role { color: rgba(255,255,255,.4); font-size: .72rem; }

        /* TOPBAR */
        #topbar {
            position: fixed; top: 0;
            left: var(--sidebar-w); right: 0;
            height: 60px; z-index: 1040;
            background: #fff;
            border-bottom: 1px solid #e2e5e9;
            display: flex; align-items: center;
            padding: 0 1.5rem;
            box-shadow: 0 1px 4px rgba(0,0,0,.06);
        }
        #topbar .page-title { font-weight: 700; font-size: 1rem; color: #1e293b; }

        /* MAIN */
        #main {
            margin-left: var(--sidebar-w);
            padding: 80px 1.5rem 2rem;
            min-height: 100vh;
        }

        /* CARDS */
        .stat-card {
            border-radius: 12px;
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,.07);
            overflow: hidden;
        }
        .stat-card .card-body { padding: 1.25rem 1.4rem; }
        .stat-icon {
            width: 48px; height: 48px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
        }

        /* TABLE */
        .table thead th { background: var(--primary); color: #fff; font-weight: 600; font-size: .82rem; }
        .card { border-radius: 12px; border: none; box-shadow: 0 2px 8px rgba(0,0,0,.07); }

        /* BADGE */
        .badge-status { font-size: .75rem; padding: .35em .65em; border-radius: 6px; }

        /* Responsive */
        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.show { transform: translateX(0); }
            #topbar, #main { left: 0; margin-left: 0; }
        }
    </style>
</head>
<body>