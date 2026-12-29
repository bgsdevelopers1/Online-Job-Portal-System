<?php
require_once('../../include/initialize.php');
require_admin();

$action = (isset($_GET['action']) && $_GET['action'] !== '') ? (string)$_GET['action'] : '';

switch ($action) {
    case 'delete':
        doDelete();
        break;
    case 'approve':
        doApproved();
        break;
    default:
        redirect('index.php');
        break;
}

function doDelete(): void
{
    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) {
        $jobreg = new JobRegistration();
        $jobreg->delete($id);
        message('Application has been deleted.', 'success');
    }
    redirect('index.php');
}

function doApproved(): void
{
    global $mydb;
    if (!isset($_POST['submit'])) {
        redirect('index.php');
    }

    $id = (int)($_POST['JOBREGID'] ?? 0);
    $applicantid = (int)($_POST['APPLICANTID'] ?? 0);
    $remarks = trim((string)($_POST['REMARKS'] ?? ''));

    if ($id <= 0 || $applicantid <= 0 || $remarks === '') {
        message('Feedback remarks cannot be empty.', 'error');
        redirect('index.php?view=view&id=' . $id);
    }

    $now = date('Y-m-d H:i:s');
    $ok = $mydb->setQuery(
        'UPDATE tbljobregistration SET REMARKS = ?, PENDINGAPPLICATION = 0, HVIEW = 0, DATETIMEAPPROVED = ? WHERE REGISTRATIONID = ?',
        [$remarks, $now, $id]
    );

    if ($ok) {
        $mydb->setQuery('SELECT FEEDBACKID FROM tblfeedback WHERE REGISTRATIONID = ? LIMIT 1', [$id]);
        $existing = $mydb->loadSingleResult();
        if ($existing) {
            $mydb->setQuery('UPDATE tblfeedback SET FEEDBACK = ?, CREATED_AT = ? WHERE REGISTRATIONID = ?', [$remarks, $now, $id]);
        } else {
            $mydb->setQuery(
                'INSERT INTO tblfeedback (APPLICANTID, REGISTRATIONID, FEEDBACK, CREATED_AT) VALUES (?, ?, ?, ?)',
                [$applicantid, $id, $remarks, $now]
            );
        }
        message('Feedback sent to applicant successfully.', 'success');
    } else {
        message('Unable to save feedback.', 'error');
    }

    redirect('index.php?view=view&id=' . $id);
}
