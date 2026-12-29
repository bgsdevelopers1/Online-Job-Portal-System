<?php
require_once('../../include/initialize.php');
require_admin();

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

    $name = trim((string)($_POST['COMPANYNAME'] ?? ''));
    $addr = trim((string)($_POST['COMPANYADDRESS'] ?? ''));
    $contact = trim((string)($_POST['COMPANYCONTACTNO'] ?? ''));

    if ($name === '' || $addr === '' || $contact === '') {
        message('All company fields are required!', 'error');
        redirect('index.php?view=add');
    }

    $company = new Company();
    $company->COMPANYNAME = $name;
    $company->COMPANYADDRESS = $addr;
    $company->COMPANYCONTACTNO = $contact;
    $company->COMPANYSTATUS = 'Active';
    $company->COMPANYMISSION = trim((string)($_POST['COMPANYMISSION'] ?? ''));
    $company->create();

    message('New company created successfully!', 'success');
    redirect('index.php');
}

function doEdit(): void
{
    if (!isset($_POST['save'])) {
        redirect('index.php');
    }

    $id = (int)($_POST['COMPANYID'] ?? 0);
    $name = trim((string)($_POST['COMPANYNAME'] ?? ''));
    $addr = trim((string)($_POST['COMPANYADDRESS'] ?? ''));
    $contact = trim((string)($_POST['COMPANYCONTACTNO'] ?? ''));

    if ($id <= 0 || $name === '' || $addr === '' || $contact === '') {
        message('All company fields are required!', 'error');
        redirect('index.php?view=edit&id=' . $id);
    }

    $company = new Company();
    $company->COMPANYNAME = $name;
    $company->COMPANYADDRESS = $addr;
    $company->COMPANYCONTACTNO = $contact;
    $company->COMPANYSTATUS = trim((string)($_POST['COMPANYSTATUS'] ?? 'Active'));
    $company->COMPANYMISSION = trim((string)($_POST['COMPANYMISSION'] ?? ''));
    $company->update($id);

    message('Company has been updated!', 'success');
    redirect('index.php');
}

function doDelete(): void
{
    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) {
        $company = new Company();
        $company->delete($id);
        message('Company has been deleted!', 'info');
    }
    redirect('index.php');
}
