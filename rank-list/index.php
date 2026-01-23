<?php
require_once '../global-library/database.php';
// require_once '../general-library/auth.php'; // Comment out or remove this line
// require_once '../include/config.php';

if (isset($_GET['rank-list'])) {
    $view = 'rank-list';
} else {
    $view = '';
}

$currentPage = 'rank-list';

switch ($view) {
    case 'rank-list':
        $content   = 'rank-list.php';
        $pageTitle = 'Rank List';
        break;

    default:
        $content   = 'rank-list.php';
        $pageTitle = 'Rank List';
        break;
}

require_once '../include/template.php';
?>