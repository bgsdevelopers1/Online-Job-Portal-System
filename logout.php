<?php
require_once('include/initialize.php');

unset($_SESSION['APPLICANTID'], $_SESSION['USERNAME']);
if (session_status() === PHP_SESSION_ACTIVE) {
    session_regenerate_id(true);
}
redirect(web_root . 'index.php');
