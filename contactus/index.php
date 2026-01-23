<?php
require_once '../global-library/database.php';
// require_once '../general-library/auth.php'; // Comment out or remove this line
// require_once '../include/config.php';

if (isset($_GET['contactus'])) {
    $view = 'contactus';
} else {
    $view = '';
}

$currentPage = 'contactus';

switch ($view) {
    case 'contactus':
        $content   = 'contactus.php';
        $pageTitle = 'Contact Us';
        break;

    default:
        $content   = 'contactus.php';
        $pageTitle = 'Contact Us';
        break;
}

require_once '../include/template.php';
?>