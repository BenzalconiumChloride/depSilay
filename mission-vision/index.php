<?php
require_once '../global-library/database.php';
// require_once '../general-library/auth.php'; // Comment out or remove this line
// require_once '../include/config.php';

if (isset($_GET['mission-vision'])) {
    $view = 'mission-vision';
} else {
    $view = '';
}

$currentPage = 'mission-vision';

switch ($view) {
    case 'mission-vision':
        $content   = 'mission-vision.php';
        $pageTitle = 'Mission & Vision';
        break;

    default:
        $content   = 'mission-vision.php';
        $pageTitle = 'Mission & Vision';
        break;
}

require_once '../include/template.php';
?>