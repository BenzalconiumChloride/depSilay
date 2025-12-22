<?php
require_once '../global-library/database.php';
// require_once '../general-library/auth.php'; // Comment out or remove this line
// require_once '../include/config.php';

if (isset($_GET['school-locator-map'])) {
    $view = 'school-locator-map';
} else if (isset($_GET['detail'])) {
    $view = 'detail';
} else {
    $view = '';
}

$currentPage = 'school-locator-map';

switch ($view) {
    case 'school-locator-map':
        $content   = 'school-locator-map.php';
        $pageTitle = 'School-locator-map';
        break;

    default:
        $content   = 'school-locator-map.php';
        $pageTitle = 'school-locator-map';
        break;
}

require_once '../include/template.php';
?>