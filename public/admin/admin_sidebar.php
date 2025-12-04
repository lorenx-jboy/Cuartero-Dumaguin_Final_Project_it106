<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$current_page = basename($_SERVER['PHP_SELF']);
?>

<div class="d-flex flex-column flex-shrink-0 p-3 bg-dark text-white"
     style="width: 260px; height: 100vh; position: fixed;">

    <a href="dashboard.php" class="d-flex align-items-center mb-3 mb-md-0 text-white text-decoration-none">
        <span class="fs-4">Admin Panel</span>
    </a>
    <hr>

    <ul class="nav nav-pills flex-column mb-auto">

        <li class="nav-item">
            <a href="dashboard.php"
               class="nav-link text-white <?= $current_page == 'dashboard.php' ? 'active bg-primary' : '' ?>">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>

        <li>
            <a href="create_account.php"
               class="nav-link text-white <?= $current_page == 'create_account.php' ? 'active bg-primary' : '' ?>">
                <i class="bi bi-person-plus-fill me-2"></i>Create Account
            </a>
        </li>
<!-- 
        <li>
            <a href="manage_priests.php"
               class="nav-link text-white <?= $current_page == 'manage_priests.php' ? 'active bg-primary' : '' ?>">
                <i class="bi bi-person-badge-fill me-2"></i>Manage Priests
            </a>
        </li>

        <li>
            <a href="manage_staff.php"
               class="nav-link text-white <?= $current_page == 'manage_staff.php' ? 'active bg-primary' : '' ?>">
                <i class="bi bi-people-fill me-2"></i>Manage Staff
            </a>
        </li>

        <li>
            <a href="pending_records.php"
               class="nav-link text-white <?= $current_page == 'pending_records.php' ? 'active bg-primary' : '' ?>">
                <i class="bi bi-journal-text me-2"></i>Pending Records
            </a>
        </li> -->

        <li>
            <a href="/csrms/public/logout.php"  class="nav-link text-white">
                <i class="bi bi-box-arrow-right me-2"></i>Logout
            </a>
             
        </li>
    </ul>
</div>
