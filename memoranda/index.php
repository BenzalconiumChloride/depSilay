<?php
require_once '../global-library/database.php';
// require_once '../general-library/auth.php'; // Comment out or remove this line
// require_once '../include/config.php';

if (isset($_GET['memoranda'])) {
    $view = 'memoranda';
} else {
    $view = '';
}

$currentPage = 'memoranda';

switch ($view) {
    case 'memoranda':
        $content   = 'memoranda.php';
        $pageTitle = 'Division of Memoranda';
        break;

    default:
        $content   = 'memoranda.php';
        $pageTitle = 'Division of Memoranda';
        break;
}

require_once '../include/template.php';
?>