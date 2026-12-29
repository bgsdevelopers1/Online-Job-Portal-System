<?php
function strip_zeros_from_date($marked_string = '')
{
    $no_zeros = str_replace('*0', '', $marked_string);
    return str_replace('*0', '', $no_zeros);
}

function redirect_to($location = null)
{
    if ($location !== null && $location !== '') {
        header("Location: {$location}");
        exit;
    }
}

function redirect($location = null)
{
    if ($location === null || $location === '') {
        return;
    }
    if (!headers_sent()) {
        header("Location: {$location}");
        exit;
    }
    echo '<script>window.location=' . json_encode($location) . ';</script>';
    exit;
}

function output_message($message = '')
{
    if (!empty($message)) {
        return '<p class="message">' . e($message) . '</p>';
    }
    return '';
}

function date_toText($datetime = '')
{
    $nicetime = strtotime((string)$datetime);
    return $nicetime ? date('F d, Y \a\t h:i A', $nicetime) : '';
}

spl_autoload_register(function ($class_name) {
    $class_name = strtolower($class_name);
    $path = LIB_PATH . DS . "{$class_name}.php";
    if (file_exists($path)) {
        require_once($path);
    }
});

function currentpage_public()
{
    $script = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
    return $script;
}

function currentpage_admin()
{
    $path = trim(str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? ''), '/');
    $bits = explode('/', $path);
    return $bits[count($bits) - 1] ?? '';
}

function currentpage()
{
    $path = trim(str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? ''), '/');
    $bits = explode('/', $path);
    $adminIdx = array_search('admin', $bits, true);
    if ($adminIdx !== false && isset($bits[$adminIdx + 1])) {
        return $bits[$adminIdx + 1];
    }
    return $bits[count($bits) - 2] ?? 'index.php';
}

function publiccurrentpage()
{
    return currentpage_public();
}

function msgBox($msg = '')
{
    echo '<script type="text/javascript">alert(' . json_encode((string)$msg) . ');</script>';
}
