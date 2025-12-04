<?php
// sidebar_user.php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user = current_user(); // Get current user
$current_page = $activePage ?? '';
?>

<!-- Sidebar -->
<nav id="sidebar" class="bg-dark text-white vh-100 position-fixed" style="width: 250px;">
    <div class="sidebar-header text-center py-4">
        <h3>CSRMS</h3>
        <strong>CS</strong>
    </div>

    <ul class="list-unstyled components">
        <li class="<?php echo ($current_page == 'dashboard') ? 'active' : ''; ?>">
            <a href="dashboard.php" class="text-white d-flex align-items-center px-3 py-2">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="../../logout.php" class="text-white d-flex align-items-center px-3 py-2">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </a>
        </li>
    </ul>
</nav>

<!-- Adjust page content to leave space for sidebar -->
<div style="margin-left: 250px;">
