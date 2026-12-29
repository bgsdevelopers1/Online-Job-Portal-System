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

    $companyId = (int)($_POST['COMPANYID'] ?? 0);
    $category = trim((string)($_POST['CATEGORY'] ?? ''));
    $title = trim((string)($_POST['OCCUPATIONTITLE'] ?? ''));

    if ($companyId <= 0 || $category === '' || $category === 'None' || $title === '') {
        message('Company, category, and occupation title are required!', 'error');
        redirect('index.php?view=add');
    }

    $prefSex = (string)($_POST['PREFEREDSEX'] ?? 'Male/Female');
    if (!in_array($prefSex, ['Male', 'Female', 'Male/Female'], true)) {
        $prefSex = 'Male/Female';
    }

    $job = new Jobs();
    $job->COMPANYID = $companyId;
    $job->CATEGORY = $category;
    $job->OCCUPATIONTITLE = $title;
    $job->REQ_NO_EMPLOYEES = max(1, (int)($_POST['REQ_NO_EMPLOYEES'] ?? 1));
    $job->SALARIES = max(0, (float)($_POST['SALARIES'] ?? 0));
    $job->DURATION_EMPLOYEMENT = trim((string)($_POST['DURATION_EMPLOYEMENT'] ?? ''));
    $job->QUALIFICATION_WORKEXPERIENCE = trim((string)($_POST['QUALIFICATION_WORKEXPERIENCE'] ?? ''));
    $job->JOBDESCRIPTION = trim((string)($_POST['JOBDESCRIPTION'] ?? ''));
    $job->PREFEREDSEX = $prefSex;
    $job->SECTOR_VACANCY = trim((string)($_POST['SECTOR_VACANCY'] ?? ''));
    $job->JOBSTATUS = 'Open';
    $job->DATEPOSTED = date('Y-m-d H:i:s');
    $job->create();

    message('New Job Vacancy created successfully!', 'success');
    redirect('index.php');
}

function doEdit(): void
{
    if (!isset($_POST['save'])) {
        redirect('index.php');
    }

    $jobId = (int)($_POST['JOBID'] ?? 0);
    $companyId = (int)($_POST['COMPANYID'] ?? 0);
    $category = trim((string)($_POST['CATEGORY'] ?? ''));
    $title = trim((string)($_POST['OCCUPATIONTITLE'] ?? ''));

    if ($jobId <= 0 || $companyId <= 0 || $category === '' || $category === 'None' || $title === '') {
        message('All required fields must be provided!', 'error');
        redirect('index.php?view=edit&id=' . $jobId);
    }

    $prefSex = (string)($_POST['PREFEREDSEX'] ?? 'Male/Female');
    if (!in_array($prefSex, ['Male', 'Female', 'Male/Female'], true)) {
        $prefSex = 'Male/Female';
    }

    $job = new Jobs();
    $job->COMPANYID = $companyId;
    $job->CATEGORY = $category;
    $job->OCCUPATIONTITLE = $title;
    $job->REQ_NO_EMPLOYEES = max(1, (int)($_POST['REQ_NO_EMPLOYEES'] ?? 1));
    $job->SALARIES = max(0, (float)($_POST['SALARIES'] ?? 0));
    $job->DURATION_EMPLOYEMENT = trim((string)($_POST['DURATION_EMPLOYEMENT'] ?? ''));
    $job->QUALIFICATION_WORKEXPERIENCE = trim((string)($_POST['QUALIFICATION_WORKEXPERIENCE'] ?? ''));
    $job->JOBDESCRIPTION = trim((string)($_POST['JOBDESCRIPTION'] ?? ''));
    $job->PREFEREDSEX = $prefSex;
    $job->SECTOR_VACANCY = trim((string)($_POST['SECTOR_VACANCY'] ?? ''));
    $job->JOBSTATUS = trim((string)($_POST['JOBSTATUS'] ?? 'Open'));
    $job->update($jobId);

    message('Job Vacancy has been updated!', 'success');
    redirect('index.php');
}

function doDelete(): void
{
    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) {
        $job = new Jobs();
        $job->delete($id);
        message('Job Vacancy has been deleted.', 'info');
    }
    redirect('index.php');
}
