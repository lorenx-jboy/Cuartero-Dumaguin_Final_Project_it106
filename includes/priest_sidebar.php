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
    <!-- Sidebar -->
    <div class="border-end bg-white" id="sidebar-wrapper">
        <div class="sidebar-heading">
            <img src="/csrms/assets/images/csrcms_logo.png" alt="CSRMS Logo" class="img-fluid mb-2" style="max-height:50px;">
            <strong>CSRMS</strong>
        </div>
        <div class="list-group list-group-flush">
            <a href="/csrms/public/priest/dashboard.php" class="list-group-item list-group-item-action active">
                <i class="bi bi-speedometer2 me-2"></i>Dashboard
            </a>

            <a href="/csrms/public/priest/priest_requests.php" class="list-group-item list-group-item-action bg-light">
                <i class="bi bi-inbox me-2"></i>Priest Requests
            </a>

            <a href="/csrms/public/priest/church_records.php" class="list-group-item list-group-item-action bg-light">
                <i class="bi bi-journal-text me-2"></i>Church Records
            </a>

            <a href="/csrms/public/priest/priest_history.php" class="list-group-item list-group-item-action bg-light">
                <i class="bi bi-check-circle me-2"></i>Priest History
            </a>

            <a href="/csrms/public/priest/account_settings.php" class="list-group-item list-group-item-action bg-light">
                <i class="bi bi-gear me-2"></i>Account Settings
            </a>
        </div>

        <div class="position-absolute bottom-0 mb-3 w-100 text-center">
            <div class="p-2 bg-light">Priest Member<br><small>Priest</small></div>
            <a href="/csrms/public/logout.php" class="btn btn-outline-dark mt-2 w-75">Logout</a>
        </div>
    </div>

    <!-- Page content -->
    <div id="page-content-wrapper" class="w-100 p-4">
