<?php
require_once '../global-library/database.php';
// require_once '../general-library/auth.php'; // Comment out or remove this line
// require_once '../include/config.php';

if (isset($_GET['calendar'])) {
    $view = 'calendar';
} else {
    $view = '';
}

$currentPage = 'calendar';

switch ($view) {
    case 'calendar':
        $content   = 'calendar.php';
        $pageTitle = 'Calendar of Activities';
        break;

    default:
        $content   = 'calendar.php';
        $pageTitle = 'Calendar of Activities';
        break;
}

require_once '../include/template.php';
?>