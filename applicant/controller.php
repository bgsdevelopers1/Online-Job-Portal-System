<?php
require_once('../include/initialize.php');
require_applicant();

$action = (isset($_GET['action']) && $_GET['action'] !== '') ? (string)$_GET['action'] : '';

switch ($action) {
    case 'edit':
        doEdit();
        break;
    case 'photos':
        doupdateimage();
        break;
    default:
        redirect(web_root . 'applicant/index.php');
        break;
}

function doEdit(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect('index.php?view=accounts');
    }

    $rawDate = trim((string)($_POST['BIRTHDATE'] ?? ''));
    $dt = date_create($rawDate);
    if (!$dt) {
        message('Invalid birth date format.', 'error');
        redirect('index.php?view=accounts');
    }

    $birthdate = date_format($dt, 'Y-m-d');
    $age = date_diff(date_create($birthdate), date_create('today'))->y;
    if ($age < 18) {
        message('Invalid age. 18 years old and above is allowed.', 'error');
        redirect('index.php?view=accounts');
    }

    $sex = (string)($_POST['optionsRadios'] ?? 'Male');
    if (!in_array($sex, ['Male', 'Female', 'Other'], true)) {
        $sex = 'Male';
    }

    $applicant = new Applicants();
    $applicant->FNAME = trim((string)($_POST['FNAME'] ?? ''));
    $applicant->LNAME = trim((string)($_POST['LNAME'] ?? ''));
    $applicant->MNAME = trim((string)($_POST['MNAME'] ?? ''));
    $applicant->ADDRESS = trim((string)($_POST['ADDRESS'] ?? ''));
    $applicant->SEX = $sex;
    $applicant->CIVILSTATUS = trim((string)($_POST['CIVILSTATUS'] ?? 'Single'));
    $applicant->BIRTHDATE = $birthdate;
    $applicant->BIRTHPLACE = trim((string)($_POST['BIRTHPLACE'] ?? ''));
    $applicant->AGE = $age;
    $applicant->EMAILADDRESS = trim((string)($_POST['EMAILADDRESS'] ?? ''));
    $applicant->CONTACTNO = trim((string)($_POST['TELNO'] ?? ''));
    $applicant->DEGREE = trim((string)($_POST['DEGREE'] ?? ''));
    $applicant->update($_SESSION['APPLICANTID']);

    message('Account has been updated!', 'success');
    redirect('index.php?view=accounts');
}

function doupdateimage(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect(web_root . 'applicant/');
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
        redirect(web_root . 'applicant/');
    }

    $applicant = new Applicants();
    $applicant->APPLICANTPHOTO = 'photos/' . $upload['filename'];
    $applicant->update($_SESSION['APPLICANTID']);

    message('Profile photo updated successfully!', 'success');
    redirect(web_root . 'applicant/');
}
