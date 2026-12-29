<?php
init_secure_session();

function logged_in()
{
    return isset($_SESSION['USERID']);
}

function confirm_logged_in()
{
    if (!logged_in()) {
        redirect((defined('web_root') ? web_root : '/') . 'admin/login.php');
    }
}

function admin_confirm_logged_in()
{
    require_admin();
}

function studlogged_in()
{
    return isset($_SESSION['CUSID']);
}

function studconfirm_logged_in()
{
    if (!studlogged_in()) {
        redirect((defined('web_root') ? web_root : '/') . 'index.php');
    }
}

function message($msg = '', $msgtype = '')
{
    if (!empty($msg)) {
        $_SESSION['message'] = (string)$msg;
        $_SESSION['msgtype'] = (string)$msgtype;
    } else {
        return $_SESSION['message'] ?? '';
    }
}

function check_message()
{
    if (isset($_SESSION['message']) && isset($_SESSION['msgtype'])) {
        $safeMsg = e($_SESSION['message']);
        $type = $_SESSION['msgtype'];
        if ($type === 'info') {
            echo '<div class="alert alert-info" style="text-align:center;padding:8px 12px;margin-bottom:15px;">' . $safeMsg . '</div>';
        } elseif ($type === 'error') {
            echo '<div class="alert alert-danger" style="text-align:center;padding:8px 12px;margin-bottom:15px;">' . $safeMsg . '</div>';
        } elseif ($type === 'success') {
            echo '<div class="alert alert-success" style="text-align:center;padding:8px 12px;margin-bottom:15px;">' . $safeMsg . '</div>';
        }
        unset($_SESSION['message'], $_SESSION['msgtype']);
    }
}

function cusmsg($num = 0)
{
    if (!empty($num)) {
        $_SESSION['gcNotify'] = $num;
    } else {
        return $_SESSION['gcNotify'] ?? 0;
    }
}

function notifycheck()
{
    echo e($_SESSION['gcNotify'] ?? 0);
    unset($_SESSION['gcNotify']);
}

function keyactive($key = '')
{
    if (!empty($key)) {
        $_SESSION['active'] = $key;
    } else {
        return $_SESSION['active'] ?? '';
    }
}

function check_active()
{
    if (isset($_SESSION['active'])) {
        switch ($_SESSION['active']) {
            case 'basicInfo':
                $_SESSION['basicInfo'] = 'active';
                break;
            case 'otherInfo':
                $_SESSION['otherInfo'] = 'active';
                break;
            case 'work':
                $_SESSION['work'] = 'active';
                break;
        }
    } else {
        $active = (isset($_GET['active']) && $_GET['active'] !== '') ? $_GET['active'] : '';
        switch ($active) {
            case 'otherInfo':
                $_SESSION['otherInfo'] = 'active';
                break;
            case 'work':
                $_SESSION['work'] = 'active';
                break;
            default:
                $_SESSION['basicInfo'] = 'active';
                break;
        }
    }
}
