<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

include __DIR__ . '/../../includes/priest_sidebar.php';

require_role('priest');

$activePage = 'account';
?>

<main class="p-4">
  <h1>Priest Account Settings</h1>
</main>


