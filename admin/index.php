<?php
require_once('../include/initialize.php');
require_admin();

$view = (isset($_GET['page']) && $_GET['page'] !== '') ? (string)$_GET['page'] : '';
$title = 'Home';
$content = 'home.php';

switch ($view) {
    case 'company':
        redirect(web_root . 'admin/company/');
        break;
    case 'vacancy':
        redirect(web_root . 'admin/vacancy/');
        break;
    case 'applicants':
        redirect(web_root . 'admin/applicants/');
        break;
    default:
        $title = 'Home';
        $content = 'home.php';
        break;
}

require_once('theme/templates.php');
