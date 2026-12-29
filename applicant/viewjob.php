<?php
$red_id = (int)($_GET['id'] ?? 0);
$mydb->setQuery(
    'SELECT jr.*, j.OCCUPATIONTITLE, j.REQ_NO_EMPLOYEES, j.SALARIES, j.DURATION_EMPLOYEMENT, j.PREFEREDSEX, j.SECTOR_VACANCY, j.JOBDESCRIPTION, j.QUALIFICATION_WORKEXPERIENCE, c.COMPANYNAME, c.COMPANYADDRESS FROM tbljobregistration jr INNER JOIN tbljob j ON jr.JOBID = j.JOBID INNER JOIN tblcompany c ON jr.COMPANYID = c.COMPANYID WHERE jr.REGISTRATIONID = ? AND jr.APPLICANTID = ? LIMIT 1',
    [$red_id, $_SESSION['APPLICANTID']]
);
$jobreg = $mydb->loadSingleResult();

$attachmentfile = null;
if ($jobreg && (int)$jobreg->FILEID > 0) {
    $mydb->setQuery('SELECT * FROM tblattachmentfile WHERE FILEID = ? LIMIT 1', [(int)$jobreg->FILEID]);
    $attachmentfile = $mydb->loadSingleResult();
}
?>
<div class="col-md-12">
  <?php if (!$jobreg): ?>
    <div class="alert alert-warning">Application details not found. <a href="index.php?view=appliedjobs">Back to Applied Jobs</a></div>
  <?php else: ?>
    <h3 class="mb-3"><?php echo e($jobreg->OCCUPATIONTITLE); ?></h3>
    <div class="row mb-3">
      <div class="col-sm-6">
        <ul>
          <li>Required No. of Employees: <strong><?php echo (int)$jobreg->REQ_NO_EMPLOYEES; ?></strong></li>
          <li>Salary: <strong><?php echo number_format((float)$jobreg->SALARIES, 2); ?></strong></li>
          <li>Duration: <strong><?php echo e($jobreg->DURATION_EMPLOYEMENT); ?></strong></li>
        </ul>
      </div>
      <div class="col-sm-6">
        <ul>
          <li>Preferred Sex: <strong><?php echo e($jobreg->PREFEREDSEX); ?></strong></li>
          <li>Sector: <strong><?php echo e($jobreg->SECTOR_VACANCY); ?></strong></li>
        </ul>
      </div>
    </div>
    <p><strong>Job Description:</strong><br><?php echo nl2br(e($jobreg->JOBDESCRIPTION)); ?></p>
    <p><strong>Qualification / Work Experience:</strong><br><?php echo nl2br(e($jobreg->QUALIFICATION_WORKEXPERIENCE)); ?></p>
    <p><strong>Employer:</strong> <?php echo e($jobreg->COMPANYNAME); ?> (<?php echo e($jobreg->COMPANYADDRESS); ?>)</p>
    <hr>
    <?php if ($attachmentfile): ?>
      <p><strong>Attachment:</strong> <a href="<?php echo e(web_root . 'applicant/' . $attachmentfile->FILE_LOCATION); ?>" target="_blank" rel="noopener">Download Uploaded Resume</a></p>
    <?php endif; ?>
    <p><strong>Feedback / Status:</strong> <?php echo e($jobreg->REMARKS); ?></p>
    <a href="index.php?view=appliedjobs" class="btn btn-primary btn-sm"><i class="fa fa-arrow-left"></i> Back</a>
  <?php endif; ?>
</div>
