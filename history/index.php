<?php
require_once '../global-library/database.php';
// require_once '../general-library/auth.php'; // Comment out or remove this line
// require_once '../include/config.php';

if (isset($_GET['history'])) {
    $view = 'history';
} else {
    $view = '';
}

$currentPage = 'history';

switch ($view) {
    case 'history':
        $content   = 'history.php';
        $pageTitle = 'History';
        break;

    default:
        $content   = 'history.php';
        $pageTitle = 'History';
        break;
}

require_once '../include/template.php';
?>