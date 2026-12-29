<?php
require_once('../include/initialize.php');

unset(
    $_SESSION['ADMIN_USERID'],
    $_SESSION['ADMIN_FULLNAME'],
    $_SESSION['ADMIN_USERNAME'],
    $_SESSION['ADMIN_ROLE'],
    $_SESSION['ADMIN_PICLOCATION']
);
if (session_status() === PHP_SESSION_ACTIVE) {
    session_regenerate_id(true);
}
redirect(web_root . 'admin/login.php?logout=1');
