<?php
require_once('include/initialize.php');

$action = (isset($_GET['action']) && $_GET['action'] !== '') ? (string)$_GET['action'] : '';

switch ($action) {
    case 'submitapplication':
        doSubmitApplication();
        break;
    case 'register':
        doRegister();
        break;
    case 'login':
        doLogin();
        break;
    case 'contact':
        doContact();
        break;
    case 'newsletter':
        doNewsletter();
        break;
    default:
        redirect(web_root . 'index.php');
        break;
}

function doSubmitApplication(): void
{
    global $mydb;

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect(web_root . 'index.php?q=hiring');
    }

    $jobid = (int)($_GET['JOBID'] ?? $_POST['JOBID'] ?? 0);
    if ($jobid <= 0) {
        message('Invalid job selected.', 'error');
        redirect(web_root . 'index.php?q=hiring');
    }

    $mydb->setQuery('SELECT j.*, c.COMPANYID, c.COMPANYNAME FROM tbljob j INNER JOIN tblcompany c ON c.COMPANYID = j.COMPANYID WHERE j.JOBID = ? LIMIT 1', [$jobid]);
    $jobResult = $mydb->loadSingleResult();
    if (!$jobResult) {
        message('The selected job vacancy was not found.', 'error');
        redirect(web_root . 'index.php?q=hiring');
    }

    $upload = handle_safe_upload(
        $_FILES['picture'] ?? [],
        SITE_ROOT . DS . 'applicant' . DS . 'photos',
        ['pdf', 'doc', 'docx', 'txt', 'jpg', 'jpeg', 'png'],
        [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'text/plain',
            'image/jpeg',
            'image/png',
        ],
        5242880
    );

    if (!$upload['ok']) {
        message($upload['error'] ?? 'Resume upload failed.', 'error');
        redirect(web_root . 'index.php?q=apply&job=' . $jobid . '&view=personalinfo');
    }

    $location = 'photos/' . $upload['filename'];

    if (isset($_SESSION['APPLICANTID'])) {
        $applicantId = (int)$_SESSION['APPLICANTID'];
        $applicant = new Applicants();
        $appl = $applicant->single_applicant($applicantId);
        if (!$appl) {
            message('Applicant account not found.', 'error');
            redirect(web_root . 'index.php');
        }

        $mydb->setQuery(
            'INSERT INTO tblattachmentfile (JOBID, FILE_NAME, FILE_LOCATION, USERATTACHMENTID) VALUES (?, ?, ?, ?)',
            [$jobid, 'Resume', $location, $applicantId]
        );
        $fileId = (int)$mydb->insert_id();

        $jobreg = new JobRegistration();
        $jobreg->COMPANYID = (int)$jobResult->COMPANYID;
        $jobreg->JOBID = (int)$jobResult->JOBID;
        $jobreg->APPLICANTID = $applicantId;
        $jobreg->APPLICANT = trim($appl->FNAME . ' ' . $appl->LNAME);
        $jobreg->REGISTRATIONDATE = date('Y-m-d');
        $jobreg->FILEID = $fileId;
        $jobreg->REMARKS = 'Pending';
        $jobreg->PENDINGAPPLICATION = 1;
        $jobreg->HVIEW = 0;
        $jobreg->DATETIMEAPPROVED = date('Y-m-d H:i:s');
        $jobreg->create();

        message('Your application has been submitted. Please wait for company confirmation.', 'success');
        redirect(web_root . 'index.php?q=success&job=' . (int)$jobResult->JOBID);
    }

    // Guest applicant submitting registration + application together
    $fname = trim((string)($_POST['FNAME'] ?? ''));
    $lname = trim((string)($_POST['LNAME'] ?? ''));
    $mname = trim((string)($_POST['MNAME'] ?? ''));
    $address = trim((string)($_POST['ADDRESS'] ?? ''));
    $sex = (string)($_POST['optionsRadios'] ?? 'Male');
    if (!in_array($sex, ['Male', 'Female', 'Other'], true)) {
        $sex = 'Male';
    }
    $civilStatus = trim((string)($_POST['CIVILSTATUS'] ?? 'Single'));
    if ($civilStatus === '' || $civilStatus === 'none') {
        $civilStatus = 'Single';
    }
    $birthplace = trim((string)($_POST['BIRTHPLACE'] ?? ''));
    $email = trim((string)($_POST['EMAILADDRESS'] ?? ''));
    $contact = trim((string)($_POST['TELNO'] ?? ''));
    $degree = trim((string)($_POST['DEGREE'] ?? ''));
    $username = trim((string)($_POST['USERNAME'] ?? ''));
    $plainPass = (string)($_POST['PASS'] ?? '');

    $month = (int)($_POST['month'] ?? 0);
    $day = (int)($_POST['day'] ?? 0);
    $year = (int)($_POST['year'] ?? 0);

    if ($fname === '' || $lname === '' || $username === '' || $plainPass === '' || $email === '' || !checkdate($month, $day, $year)) {
        @unlink(SITE_ROOT . DS . 'applicant' . DS . $location);
        message('Please complete all required personal details, valid birth date, username, and password.', 'error');
        redirect(web_root . 'index.php?q=apply&view=personalinfo&job=' . $jobid);
    }

    $birthdate = sprintf('%04d-%02d-%02d', $year, $month, $day);
    $age = date_diff(date_create($birthdate), date_create('today'))->y;
    if ($age < 18) {
        @unlink(SITE_ROOT . DS . 'applicant' . DS . $location);
        message('Invalid age. Applicants must be at least 18 years old.', 'error');
        redirect(web_root . 'index.php?q=apply&view=personalinfo&job=' . $jobid);
    }

    $mydb->setQuery('SELECT COUNT(*) AS cnt FROM tblapplicants WHERE USERNAME = ?', [$username]);
    if ((int)($mydb->loadSingleResult()->cnt ?? 0) > 0) {
        @unlink(SITE_ROOT . DS . 'applicant' . DS . $location);
        message('Username is already taken. Please log in or choose another username.', 'error');
        redirect(web_root . 'index.php?q=apply&view=personalinfo&job=' . $jobid);
    }

    $applicant = new Applicants();
    $applicant->FNAME = $fname;
    $applicant->LNAME = $lname;
    $applicant->MNAME = $mname;
    $applicant->ADDRESS = $address;
    $applicant->SEX = $sex;
    $applicant->CIVILSTATUS = $civilStatus;
    $applicant->BIRTHDATE = $birthdate;
    $applicant->BIRTHPLACE = $birthplace;
    $applicant->AGE = $age;
    $applicant->USERNAME = $username;
    $applicant->PASS = password_hash($plainPass, PASSWORD_BCRYPT);
    $applicant->EMAILADDRESS = $email;
    $applicant->CONTACTNO = $contact;
    $applicant->DEGREE = $degree;
    $applicant->APPLICANTPHOTO = '';
    $applicant->NATIONALID = '';
    $applicant->CREATED_AT = date('Y-m-d H:i:s');
    $applicant->create();
    $newApplicantId = (int)$applicant->id;

    $mydb->setQuery(
        'INSERT INTO tblattachmentfile (JOBID, FILE_NAME, FILE_LOCATION, USERATTACHMENTID) VALUES (?, ?, ?, ?)',
        [$jobid, 'Resume', $location, $newApplicantId]
    );
    $fileId = (int)$mydb->insert_id();

    $jobreg = new JobRegistration();
    $jobreg->COMPANYID = (int)$jobResult->COMPANYID;
    $jobreg->JOBID = (int)$jobResult->JOBID;
    $jobreg->APPLICANTID = $newApplicantId;
    $jobreg->APPLICANT = trim($fname . ' ' . $lname);
    $jobreg->REGISTRATIONDATE = date('Y-m-d');
    $jobreg->FILEID = $fileId;
    $jobreg->REMARKS = 'Pending';
    $jobreg->PENDINGAPPLICATION = 1;
    $jobreg->HVIEW = 0;
    $jobreg->DATETIMEAPPROVED = date('Y-m-d H:i:s');
    $jobreg->create();

    message('Your application has been submitted. Please wait for company confirmation.', 'success');
    redirect(web_root . 'index.php?q=success&job=' . (int)$jobResult->JOBID);
}

function doRegister(): void
{
    global $mydb;
    if (!isset($_POST['btnRegister'])) {
        redirect(web_root . 'index.php?q=register');
    }

    $fname = trim((string)($_POST['FNAME'] ?? ''));
    $lname = trim((string)($_POST['LNAME'] ?? ''));
    $mname = trim((string)($_POST['MNAME'] ?? ''));
    $address = trim((string)($_POST['ADDRESS'] ?? ''));
    $sex = (string)($_POST['optionsRadios'] ?? 'Male');
    if (!in_array($sex, ['Male', 'Female', 'Other'], true)) {
        $sex = 'Male';
    }
    $civilStatus = trim((string)($_POST['CIVILSTATUS'] ?? 'Single'));
    if ($civilStatus === '' || $civilStatus === 'none') {
        $civilStatus = 'Single';
    }
    $birthplace = trim((string)($_POST['BIRTHPLACE'] ?? ''));
    $email = trim((string)($_POST['EMAILADDRESS'] ?? ''));
    $contact = trim((string)($_POST['TELNO'] ?? ''));
    $degree = trim((string)($_POST['DEGREE'] ?? ''));
    $username = trim((string)($_POST['USERNAME'] ?? ''));
    $plainPass = (string)($_POST['PASS'] ?? '');

    $month = (int)($_POST['month'] ?? 0);
    $day = (int)($_POST['day'] ?? 0);
    $year = (int)($_POST['year'] ?? 0);

    if ($fname === '' || $lname === '' || $username === '' || $plainPass === '' || $email === '' || !checkdate($month, $day, $year)) {
        message('All required fields and a valid birth date must be provided.', 'error');
        redirect(web_root . 'index.php?q=register');
    }

    $birthdate = sprintf('%04d-%02d-%02d', $year, $month, $day);
    $age = date_diff(date_create($birthdate), date_create('today'))->y;
    if ($age < 18) {
        message('Invalid age. Applicants must be 18 years old or above.', 'error');
        redirect(web_root . 'index.php?q=register');
    }

    $mydb->setQuery('SELECT COUNT(*) AS cnt FROM tblapplicants WHERE USERNAME = ?', [$username]);
    if ((int)($mydb->loadSingleResult()->cnt ?? 0) > 0) {
        message('Username already exists. Please choose another username.', 'error');
        redirect(web_root . 'index.php?q=register');
    }

    $applicant = new Applicants();
    $applicant->FNAME = $fname;
    $applicant->LNAME = $lname;
    $applicant->MNAME = $mname;
    $applicant->ADDRESS = $address;
    $applicant->SEX = $sex;
    $applicant->CIVILSTATUS = $civilStatus;
    $applicant->BIRTHDATE = $birthdate;
    $applicant->BIRTHPLACE = $birthplace;
    $applicant->AGE = $age;
    $applicant->USERNAME = $username;
    $applicant->PASS = password_hash($plainPass, PASSWORD_BCRYPT);
    $applicant->EMAILADDRESS = $email;
    $applicant->CONTACTNO = $contact;
    $applicant->DEGREE = $degree;
    $applicant->APPLICANTPHOTO = '';
    $applicant->NATIONALID = '';
    $applicant->CREATED_AT = date('Y-m-d H:i:s');
    $applicant->create();

    message('You are successfully registered to the site. You can login now!', 'success');
    redirect(web_root . 'index.php?q=success');
}

function doLogin(): void
{
    $username = trim((string)($_POST['USERNAME'] ?? ''));
    $upass = trim((string)($_POST['PASS'] ?? ''));

    if ($username === '' || $upass === '') {
        if (is_ajax_request()) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['ok' => false, 'message' => 'Please enter both username and password.']);
            exit;
        }
        echo 'Please enter both username and password.';
        return;
    }

    $applicant = new Applicants();
    $res = $applicant->applicantAuthentication($username, $upass);
    if ($res === true) {
        message('You are now logged in!', 'success');
        if (is_ajax_request()) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['ok' => true, 'redirect' => web_root . 'applicant/']);
            exit;
        }
        redirect(web_root . 'applicant/');
    }

    // Also allow Admin / Staff / Employee credentials entered in the site login modal
    $user = new User();
    $adminRes = $user->userAuthentication($username, $upass);
    if ($adminRes === true && in_array($_SESSION['ROLE'] ?? '', ['Administrator', 'Staff', 'Employee'], true)) {
        $_SESSION['ADMIN_USERID'] = $_SESSION['USERID'];
        $_SESSION['ADMIN_FULLNAME'] = $_SESSION['FULLNAME'];
        $_SESSION['ADMIN_USERNAME'] = $_SESSION['USERNAME'];
        $_SESSION['ADMIN_ROLE'] = $_SESSION['ROLE'];
        $_SESSION['ADMIN_PICLOCATION'] = $_SESSION['PICLOCATION'];
        unset($_SESSION['USERID'], $_SESSION['FULLNAME'], $_SESSION['USERNAME'], $_SESSION['ROLE'], $_SESSION['PICLOCATION']);

        message('Logged in as ' . $_SESSION['ADMIN_ROLE'] . '.', 'success');
        if (is_ajax_request()) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['ok' => true, 'redirect' => web_root . 'admin/index.php']);
            exit;
        }
        redirect(web_root . 'admin/index.php');
    }

    if (is_ajax_request()) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'message' => 'Invalid username or password.']);
        exit;
    }
    echo 'Invalid username or password.';
}

function doContact(): void
{
    global $mydb;
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect(web_root . 'index.php?q=Contact');
    }

    $name = trim((string)($_POST['NAME'] ?? ''));
    $email = trim((string)($_POST['EMAIL'] ?? ''));
    $subject = trim((string)($_POST['SUBJECT'] ?? ''));
    $msg = trim((string)($_POST['MESSAGE'] ?? ''));

    if ($name === '' || $email === '' || $subject === '' || $msg === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        message('Please provide your name, a valid email, subject, and message.', 'error');
        redirect(web_root . 'index.php?q=Contact');
    }

    $mydb->setQuery(
        'INSERT INTO tblcontactmessages (SENDER_NAME, SENDER_EMAIL, SUBJECT, MESSAGE, CREATED_AT) VALUES (?, ?, ?, ?, ?)',
        [$name, $email, $subject, $msg, date('Y-m-d H:i:s')]
    );

    message('Thank you for reaching out! Your message has been received.', 'success');
    redirect(web_root . 'index.php?q=success');
}

function doNewsletter(): void
{
    global $mydb;
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirect(web_root . 'index.php');
    }

    $email = trim((string)($_POST['EMAIL'] ?? ''));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        message('Please enter a valid email address.', 'error');
        redirect(web_root . 'index.php');
    }

    $mydb->setQuery('INSERT OR IGNORE INTO tblnewsletter (EMAIL, CREATED_AT) VALUES (?, ?)', [$email, date('Y-m-d H:i:s')]);
    message('Subscribed to job alerts successfully!', 'success');
    redirect(web_root . 'index.php?q=success');
}
