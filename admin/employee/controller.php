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
    global $mydb;
    if (!isset($_POST['save'])) {
        redirect('index.php');
    }

    $empId = trim((string)($_POST['EMPLOYEEID'] ?? ''));
    $fname = trim((string)($_POST['FNAME'] ?? ''));
    $lname = trim((string)($_POST['LNAME'] ?? ''));
    $mname = trim((string)($_POST['MNAME'] ?? ''));
    $address = trim((string)($_POST['ADDRESS'] ?? ''));
    $telno = trim((string)($_POST['TELNO'] ?? ''));
    $companyId = (int)($_POST['COMPANYID'] ?? 0);

    if ($empId === '' || $fname === '' || $lname === '' || $address === '' || $telno === '' || $companyId <= 0) {
        message('All required employee fields must be filled!', 'error');
        redirect('index.php?view=add');
    }

    $birthDt = date_create((string)($_POST['BIRTHDATE'] ?? ''));
    if (!$birthDt) {
        message('Invalid birth date.', 'error');
        redirect('index.php?view=add');
    }
    $birthdate = date_format($birthDt, 'Y-m-d');
    $age = date_diff(date_create($birthdate), date_create('today'))->y;
    if ($age < 18) {
        message('Invalid age. 18 years old and above is allowed.', 'error');
        redirect('index.php?view=add');
    }

    $mydb->setQuery('SELECT COUNT(*) AS cnt FROM tblemployees WHERE EMPLOYEEID = ?', [$empId]);
    if ((int)($mydb->loadSingleResult()->cnt ?? 0) > 0) {
        message('Employee ID already in use!', 'error');
        redirect('index.php?view=add');
    }

    $hiredDt = date_create((string)($_POST['EMP_HIREDDATE'] ?? 'today'));
    $datehired = $hiredDt ? date_format($hiredDt, 'Y-m-d') : date('Y-m-d');
    $sex = (string)($_POST['optionsRadios'] ?? 'Male');
    if (!in_array($sex, ['Male', 'Female', 'Other'], true)) {
        $sex = 'Male';
    }

    $passHash = password_hash($empId, PASSWORD_BCRYPT);

    $emp = new Employee();
    $emp->EMPLOYEEID = $empId;
    $emp->FNAME = $fname;
    $emp->LNAME = $lname;
    $emp->MNAME = $mname;
    $emp->ADDRESS = $address;
    $emp->BIRTHDATE = $birthdate;
    $emp->BIRTHPLACE = trim((string)($_POST['BIRTHPLACE'] ?? ''));
    $emp->AGE = $age;
    $emp->SEX = $sex;
    $emp->TELNO = $telno;
    $emp->CIVILSTATUS = trim((string)($_POST['CIVILSTATUS'] ?? 'Single'));
    $emp->POSITION = trim((string)($_POST['POSITION'] ?? ''));
    $emp->WORKSTATS = 'Regular';
    $emp->EMPPHOTO = '';
    $emp->EMP_EMAILADDRESS = trim((string)($_POST['EMP_EMAILADDRESS'] ?? ''));
    $emp->CELLNO = $telno;
    $emp->EMPUSERNAME = $empId;
    $emp->EMPPASSWORD = $passHash;
    $emp->DATEHIRED = $datehired;
    $emp->COMPANYID = $companyId;
    $emp->create();

    $user = new User();
    if ($user->find_user($empId, $empId) === 0) {
        $user->USERID = $empId;
        $user->FULLNAME = trim($fname . ' ' . $lname);
        $user->USERNAME = $empId;
        $user->PASS = $passHash;
        $user->ROLE = 'Employee';
        $user->PICLOCATION = '';
        $user->create();
    }

    $autonum = new Autonumber();
    $autonum->auto_update('employeeid');

    message('New employee created successfully!', 'success');
    redirect('index.php');
}

function doEdit(): void
{
    if (!isset($_POST['save'])) {
        redirect('index.php');
    }

    $empId = trim((string)($_POST['EMPLOYEEID'] ?? ''));
    $fname = trim((string)($_POST['FNAME'] ?? ''));
    $lname = trim((string)($_POST['LNAME'] ?? ''));
    $mname = trim((string)($_POST['MNAME'] ?? ''));
    $address = trim((string)($_POST['ADDRESS'] ?? ''));
    $telno = trim((string)($_POST['TELNO'] ?? ''));
    $companyId = (int)($_POST['COMPANYID'] ?? 0);

    if ($empId === '' || $fname === '' || $lname === '' || $address === '' || $telno === '' || $companyId <= 0) {
        message('All required fields must be filled!', 'error');
        redirect('index.php?view=edit&id=' . urlencode($empId));
    }

    $birthDt = date_create((string)($_POST['BIRTHDATE'] ?? ''));
    if (!$birthDt) {
        message('Invalid birth date.', 'error');
        redirect('index.php?view=edit&id=' . urlencode($empId));
    }
    $birthdate = date_format($birthDt, 'Y-m-d');
    $age = date_diff(date_create($birthdate), date_create('today'))->y;
    if ($age < 18) {
        message('Invalid age. 18 years old and above is allowed.', 'error');
        redirect('index.php?view=edit&id=' . urlencode($empId));
    }

    $hiredDt = date_create((string)($_POST['EMP_HIREDDATE'] ?? 'today'));
    $datehired = $hiredDt ? date_format($hiredDt, 'Y-m-d') : date('Y-m-d');
    $sex = (string)($_POST['optionsRadios'] ?? 'Male');
    if (!in_array($sex, ['Male', 'Female', 'Other'], true)) {
        $sex = 'Male';
    }

    $emp = new Employee();
    $emp->EMPLOYEEID = $empId;
    $emp->FNAME = $fname;
    $emp->LNAME = $lname;
    $emp->MNAME = $mname;
    $emp->ADDRESS = $address;
    $emp->BIRTHDATE = $birthdate;
    $emp->BIRTHPLACE = trim((string)($_POST['BIRTHPLACE'] ?? ''));
    $emp->AGE = $age;
    $emp->SEX = $sex;
    $emp->TELNO = $telno;
    $emp->CIVILSTATUS = trim((string)($_POST['CIVILSTATUS'] ?? 'Single'));
    $emp->POSITION = trim((string)($_POST['POSITION'] ?? ''));
    $emp->EMP_EMAILADDRESS = trim((string)($_POST['EMP_EMAILADDRESS'] ?? ''));
    $emp->DATEHIRED = $datehired;
    $emp->COMPANYID = $companyId;
    $emp->update($empId);

    $user = new User();
    $u_res = $user->single_user($empId);
    if ($u_res) {
        $user->FULLNAME = trim($fname . ' ' . $lname);
        $user->update($empId);
    }

    message('Employee has been updated!', 'success');
    redirect('index.php?view=edit&id=' . urlencode($empId));
}

function doDelete(): void
{
    $id = trim((string)($_GET['id'] ?? ''));
    if ($id !== '') {
        $emp = new Employee();
        $emp->delete($id);
        $user = new User();
        $user->delete($id);
        message('Employee has been deleted!', 'success');
    }
    redirect('index.php');
}
