<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CSRMS - Priest Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/csrms/assets/css/staff.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        /* Sidebar */
        #sidebar-wrapper {
            width: 260px;
            background-color: #f8f9fa;
            min-height: 100vh;
            position: fixed;
        }
        #sidebar-wrapper .list-group-item {
            border: none;
            padding: 15px 20px;
            color: #0d1b3e;
            transition: all 0.2s;
        }
        #sidebar-wrapper .list-group-item:hover {
            background-color: #e0e7ff;
            color: #0d1b3e;
        }
        #sidebar-wrapper .list-group-item.active {
            background-color: #0d1b3e;
            color: #fff;
            font-weight: bold;
        }
        #page-content-wrapper {
            margin-left: 260px;
            width: calc(100% - 260px);
        }
        .sidebar-heading {
            font-size: 1.5rem;
            text-align: center;
            padding: 20px;
            background-color: #0d1b3e;
            color: #fff;
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="d-flex" id="wrapper">
<div class="border-end bg-white" id="sidebar-wrapper">
    <div class="sidebar-heading">
        <img src="/csrms/assets/images/csrcms_logo.png" 
             alt="CSRMS Logo" 
             class="img-fluid mb-2" 
             style="max-height:50px;">
        <strong>CSRMS</strong>
    </div>

    <div class="list-group list-group-flush">

        <!-- Dashboard -->
        <a href="/csrms/public/superadmin/dashboard.php" 
           class="list-group-item list-group-item-action <?= ($activePage == 'dashboard') ? 'active' : 'bg-light' ?>">
            <i class="bi bi-speedometer2 me-2"></i>Dashboard
        </a>
         <!-- View All Records -->
        <a href="/csrms/public/superadmin/view_all_records.php" 
        class="list-group-item list-group-item-action <?= ($activePage == 'records') ? 'active' : 'bg-light' ?>">
            <i class="bi bi-speedometer2 me-2"></i>View All Records
        </a>

        <!-- Manage Accounts -->
        <a href="/csrms/public/superadmin/manage_accounts.php" 
           class="list-group-item list-group-item-action <?= ($activePage == 'accounts') ? 'active' : 'bg-light' ?>">
            <i class="bi bi-people me-2"></i>Manage Accounts
            <br><small class="ms-4 text-muted">Admin, Priest, Staff</small>
        </a>

        <!-- Manage Churches -->
        <a href="/csrms/public/superadmin/manage_churches.php" 
           class="list-group-item list-group-item-action <?= ($activePage == 'churches') ? 'active' : 'bg-light' ?>">
            <i class="bi bi-building me-2"></i>Manage Churches
        </a>

        <!-- Priest Assignment -->
        <a href="/csrms/public/superadmin/assign_priest.php" 
           class="list-group-item list-group-item-action <?= ($activePage == 'assign') ? 'active' : 'bg-light' ?>">
            <i class="bi bi-person-check me-2"></i>Assign Priest to Church
        </a>

        <!-- Logs -->
        <a href="/csrms/public/superadmin/system_logs.php" 
           class="list-group-item list-group-item-action <?= ($activePage == 'logs') ? 'active' : 'bg-light' ?>">
            <i class="bi bi-journal-text me-2"></i>System Logs
        </a>

        <!-- System Settings -->
        <a href="/csrms/public/superadmin/system_settings.php" 
           class="list-group-item list-group-item-action <?= ($activePage == 'settings') ? 'active' : 'bg-light' ?>">
            <i class="bi bi-gear me-2"></i>System Settings
        </a>

        <!-- Account Settings (SuperAdmin Account) -->
        <a href="/csrms/public/superadmin/account_settings.php" 
           class="list-group-item list-group-item-action <?= ($activePage == 'account') ? 'active' : 'bg-light' ?>">
            <i class="bi bi-person-circle me-2"></i>Account Settings
        </a>

    </div>

    <div class="position-absolute bottom-0 mb-3 w-100 text-center">
        <div class="p-2 bg-light">System Owner<br><small>Super Admin</small></div>
        <a href="/csrms/public/logout.php" class="btn btn-outline-dark mt-2 w-75">Logout</a>
    </div>
</div>
