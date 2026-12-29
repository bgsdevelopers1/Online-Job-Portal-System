<?php
$id = (int)($_GET['id'] ?? 0);

$mydb->setQuery('UPDATE tbljobregistration SET HVIEW = 1 WHERE REGISTRATIONID = ? AND APPLICANTID = ?', [$id, $_SESSION['APPLICANTID']]);
$mydb->setQuery(
    'SELECT jr.*, c.COMPANYNAME, j.OCCUPATIONTITLE FROM tblcompany c INNER JOIN tbljobregistration jr ON c.COMPANYID = jr.COMPANYID INNER JOIN tbljob j ON jr.JOBID = j.JOBID WHERE jr.REGISTRATIONID = ? AND jr.APPLICANTID = ? LIMIT 1',
    [$id, $_SESSION['APPLICANTID']]
);
$res = $mydb->loadSingleResult();

$applObj = new Applicants();
$appl = $applObj->single_applicant($_SESSION['APPLICANTID']);
?>
<div class="bg-white p-4 border rounded">
  <?php if (!$res): ?>
    <div class="alert alert-warning">Message not found. <a href="index.php?view=message">Back to Messages</a></div>
  <?php else: ?>
    <h3 class="mb-2"><?php echo e($res->OCCUPATIONTITLE); ?></h3>
    <p class="text-muted">From: <strong><?php echo e($res->COMPANYNAME); ?></strong> &bull; <?php echo e(date('d M Y h:i A', strtotime((string)$res->DATETIMEAPPROVED))); ?></p>
    <hr>
    <p>Hello <?php echo e($appl->FNAME); ?>,</p>
    <p><?php echo nl2br(e($res->REMARKS)); ?></p>
    <p>Thanks,<br><strong><?php echo e($res->COMPANYNAME); ?></strong></p>
    <hr>
    <a href="index.php?view=message" class="btn btn-secondary btn-sm">Back to Messages</a>
  <?php endif; ?>
</div>
