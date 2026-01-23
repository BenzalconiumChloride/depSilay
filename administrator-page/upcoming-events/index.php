<?php
require_once '../../global-library/database.php';

if (isset($_GET['upcoming-events'])) {
    $view = 'upcoming';
} else {
    $view = '';
}

$currentPage = 'upcoming-events';

switch ($view) {
    case 'upcoming':
        $content   = 'upcoming-events.php';
        $pageTitle = 'Upcoming Events';
        break;

    default:
        $content   = 'upcoming.php';
        $pageTitle = 'Upcoming Events';
        break;
}

require_once '../include/template.php';
?>