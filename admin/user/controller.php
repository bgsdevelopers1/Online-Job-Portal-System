<?php
require_once('../../include/initialize.php');
require_admin();

$action = (isset($_GET['action']) && $_GET['action'] !== '') ? (string)$_GET['action'] : '';

switch ($action) {
    case 'add':
        require_admin(['Administrator']);
        doInsert();
        break;
    case 'edit':
        doEdit();
        break;
    case 'delete':
        require_admin(['Administrator']);
        doDelete();
        break;
    case 'photos':
        doupdateimage();
        break;
    default:
        redirect('index.php');
        break;
}

function doInsert(): void
{
    if (!isset($_POST['save'])) {
        redirect('index.php');
    }

    $userId = trim((string)($_POST['user_id'] ?? ''));
    $fullname = trim((string)($_POST['U_NAME'] ?? ''));
    $username = trim((string)($_POST['U_USERNAME'] ?? ''));
    $plainPass = (string)($_POST['U_PASS'] ?? '');
    $role = (string)($_POST['U_ROLE'] ?? 'Staff');

    if (!in_array($role, ['Administrator', 'Staff', 'Employee'], true)) {
        $role = 'Staff';
    }

    if ($userId === '' || $fullname === '' || $username === '' || $plainPass === '') {
        message('All fields are required!', 'error');
        redirect('index.php?view=add');
    }

    $user = new User();
    if ($user->find_user($userId, $username) > 0) {
        message('User ID or Username already exists!', 'error');
        redirect('index.php?view=add');
    }

    $user->USERID = $userId;
    $user->FULLNAME = $fullname;
    $user->USERNAME = $username;
    $user->PASS = password_hash($plainPass, PASSWORD_BCRYPT);
    $user->ROLE = $role;
    $user->PICLOCATION = '';
    $user->create();

    $autonum = new Autonumber();
    $autonum->auto_update('userid');

    message('The account [' . $fullname . '] was created successfully!', 'success');
    redirect('index.php');
}

function doEdit(): void
{
    if (!isset($_POST['save'])) {
        redirect('index.php');
    }

    $targetId = trim((string)($_POST['USERID'] ?? ''));
    $isSelf = ($targetId === $_SESSION['ADMIN_USERID']);
    if (!$isSelf && ($_SESSION['ADMIN_ROLE'] ?? '') !== 'Administrator') {
        require_admin(['Administrator']);
    }

    $user = new User();
    $existing = $user->single_user($targetId);
    if (!$existing) {
        message('User not found.', 'error');
        redirect('index.php');
    }

    $user->FULLNAME = trim((string)($_POST['U_NAME'] ?? $existing->FULLNAME));
    $user->USERNAME = trim((string)($_POST['U_USERNAME'] ?? $existing->USERNAME));

    $newPass = trim((string)($_POST['U_PASS'] ?? ''));
    if ($newPass !== '') {
        $user->PASS = password_hash($newPass, PASSWORD_BCRYPT);
    }

    if (($_SESSION['ADMIN_ROLE'] ?? '') === 'Administrator' && isset($_POST['U_ROLE']) && in_array($_POST['U_ROLE'], ['Administrator', 'Staff', 'Employee'], true)) {
        $user->ROLE = $_POST['U_ROLE'];
    }

    $user->update($targetId);

    if ($isSelf) {
        $_SESSION['ADMIN_FULLNAME'] = $user->FULLNAME;
    }

    if (isset($_GET['view'])) {
        message('Profile has been updated!', 'success');
        redirect('index.php?view=view');
    }

    message('[' . $user->FULLNAME . '] has been updated!', 'success');
    redirect('index.php');
}

function doDelete(): void
{
    $id = trim((string)($_GET['id'] ?? ''));
    if ($id !== '' && $id !== $_SESSION['ADMIN_USERID']) {
        $user = new User();
        $user->delete($id);
        message('User has been deleted!', 'info');
    }
    redirect('index.php');
}

function doupdateimage(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('index.php?view=view');
    }

    $upload = handle_safe_upload(
        $_FILES['photo'] ?? [],
        __DIR__ . DS . 'photos',
        ['jpg', 'jpeg', 'png', 'gif', 'webp'],
        ['image/jpeg', 'image/png', 'image/gif', 'image/webp'],
        3145728
    );

    if (!$upload['ok']) {
        message($upload['error'] ?? 'Image upload failed.', 'error');
        redirect('index.php?view=view');
    }

    $location = 'photos/' . $upload['filename'];
    $user = new User();
    $user->PICLOCATION = $location;
    $user->update($_SESSION['ADMIN_USERID']);
    $_SESSION['ADMIN_PICLOCATION'] = $location;

    message('Profile photo updated!', 'success');
    redirect('index.php?view=view');
}
