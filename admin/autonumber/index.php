<?php
require_once('../../include/initialize.php');
require_admin(['Administrator']);

$view = (isset($_GET['view']) && $_GET['view'] !== '') ? (string)$_GET['view'] : '';
$title = 'Autonumber';
$content = 'list.php';

switch ($view) {
    case 'list':
        $content = 'list.php';
        break;
    case 'add':
        $content = 'add.php';
        break;
    case 'edit':
        $content = 'edit.php';
        break;
    default:
        $content = 'list.php';
        break;
}

require_once('../theme/templates.php');
