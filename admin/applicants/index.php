<?php
require_once('../../include/initialize.php');
require_admin();

$view = (isset($_GET['view']) && $_GET['view'] !== '') ? (string)$_GET['view'] : '';
$title = 'Applicants';
$content = 'list.php';

switch ($view) {
    case 'list':
        $content = 'list.php';
        break;
    case 'view':
        $content = 'view.php';
        break;
    default:
        $content = 'list.php';
        break;
}

require_once('../theme/templates.php');
