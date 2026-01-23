<?php
require_once '../global-library/database.php';
// require_once '../general-library/auth.php'; // Comment out or remove this line
// require_once '../include/config.php';

if (isset($_GET['news'])) {
    $view = 'news';
} else {
    $view = '';
}

$currentPage = 'news';

switch ($view) {
    case 'news':
        $content   = 'news.php';
        $pageTitle = 'News';
        break;

    default:
        $content   = 'news.php';
        $pageTitle = 'news';
        break;
}

require_once '../include/template.php';
?>