<?php
require_once '../global-library/database.php';
// require_once '../general-library/auth.php'; // Comment out or remove this line
// require_once '../include/config.php';

if (isset($_GET['announcement'])) {
    $view = 'announcement';
} else {
    $view = '';
}

$currentPage = 'announcement';

switch ($view) {
    case 'announcement':
        $content   = 'announcement.php';
        $pageTitle = 'Announcement';
        break;

    default:
        $content   = 'announcement.php';
        $pageTitle = 'Announcement';
        break;
}

require_once '../include/template.php';
?>