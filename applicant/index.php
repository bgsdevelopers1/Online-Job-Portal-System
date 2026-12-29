<?php
require_once('../include/initialize.php');
require_applicant();

$view = (isset($_GET['view']) && $_GET['view'] !== '') ? (string)$_GET['view'] : '';
$title = 'Profile';
$content = 'profile.php';

switch ($view) {
    case 'appliedjobs':
        $_SESSION['appliedjobs'] = 'active';
        break;
    case 'notification':
        $_SESSION['notification'] = 'active';
        break;
    case 'message':
        $_SESSION['message_tab'] = 'active';
        break;
    case 'accounts':
        $_SESSION['accounts'] = 'active';
        break;
    default:
        $_SESSION['appliedjobs'] = 'active';
        break;
}

require_once('../theme/templates.php');
