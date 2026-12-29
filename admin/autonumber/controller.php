<?php
require_once('../../include/initialize.php');
require_admin(['Administrator']);

$action = (isset($_GET['action']) && $_GET['action'] !== '') ? (string)$_GET['action'] : '';

switch ($action) {
    case 'add':
        doInsert();
        break;
    case 'edit':
        doEdit();
        break;
    case 'delete':
        doDelete();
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

    if (trim((string)($_POST['AUTOSTART'] ?? '')) === '' || trim((string)($_POST['AUTOKEY'] ?? '')) === '') {
        message('All fields are required!', 'error');
        redirect('index.php?view=add');
    }

    $autonumber = new Autonumber();
    $autonumber->AUTOSTART = trim((string)$_POST['AUTOSTART']);
    $autonumber->AUTOINC = (int)($_POST['AUTOINC'] ?? 1);
    $autonumber->AUTOEND = (int)($_POST['AUTOEND'] ?? 1);
    $autonumber->AUTOKEY = trim((string)$_POST['AUTOKEY']);
    $autonumber->create();

    message('New Autonumber created successfully!', 'success');
    redirect('index.php');
}

function doEdit(): void
{
    if (!isset($_POST['save'])) {
        redirect('index.php');
    }

    $autonumber = new Autonumber();
    $autonumber->AUTOSTART = trim((string)$_POST['AUTOSTART']);
    $autonumber->AUTOINC = (int)($_POST['AUTOINC'] ?? 1);
    $autonumber->AUTOEND = (int)($_POST['AUTOEND'] ?? 1);
    $autonumber->AUTOKEY = trim((string)$_POST['AUTOKEY']);
    $autonumber->update((int)($_POST['AUTOID'] ?? 0));

    message('Autonumber has been updated!', 'success');
    redirect('index.php');
}

function doDelete(): void
{
    $id = trim((string)($_GET['id'] ?? ''));
    if ($id !== '') {
        $autonumber = new Autonumber();
        $autonumber->delete($id);
        message('Autonumber deleted!', 'info');
    }
    redirect('index.php');
}
