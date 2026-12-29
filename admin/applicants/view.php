<?php
require_admin();
$red_id = (int)($_GET['id'] ?? 0);

$jobregistration = new JobRegistration();
$jobreg = $jobregistration->single_jobregistration($red_id);

if (!$jobreg) {
    echo '<div class="alert alert-warning">Application not found. <a href="index.php">Back to list</a></div>';
    return;
}

$applicant = new Applicants();
$appl = $applicant->single_applicant($jobreg->APPLICANTID);

$jobvacancy = new Jobs();
$job = $jobvacancy->single_job($jobreg->JOBID);

$company = new Company();
$comp = $company->single_company($jobreg->COMPANYID);

$attachmentfile = null;
if ((int)$jobreg->FILEID > 0) {
    $mydb->setQuery('SELECT * FROM tblattachmentfile WHERE FILEID = ? LIMIT 1', [(int)$jobreg->FILEID]);
    $attachmentfile = $mydb->loadSingleResult();
}
?>
<form action="controller.php?action=approve" method="POST">
  <div class="row">
    <div class="col-sm-12">
      <h3 class="page-header">Application Details</h3>
      <input type="hidden" name="JOBREGID" value="<?php echo (int)$jobreg->REGISTRATIONID; ?>">
      <input type="hidden" name="APPLICANTID" value="<?php echo (int)($appl->APPLICANTID ?? 0); ?>">
    </div>
    <div class="col-sm-6">
      <h4>Job Details</h4>
      <?php if ($job): ?>
        <p><strong><?php echo e($job->OCCUPATIONTITLE); ?></strong></p>
        <ul>
          <li>Required Employees: <?php echo (int)$job->REQ_NO_EMPLOYEES; ?></li>
          <li>Salary: <?php echo number_format((float)$job->SALARIES, 2); ?></li>
          <li>Duration: <?php echo e($job->DURATION_EMPLOYEMENT); ?></li>
          <li>Preferred Sex: <?php echo e($job->PREFEREDSEX); ?></li>
          <li>Sector: <?php echo e($job->SECTOR_VACANCY); ?></li>
        </ul>
        <p><strong>Description:</strong><br><?php echo nl2br(e($job->JOBDESCRIPTION)); ?></p>
        <p><strong>Qualifications:</strong><br><?php echo nl2br(e($job->QUALIFICATION_WORKEXPERIENCE)); ?></p>
      <?php endif; ?>
      <?php if ($comp): ?>
        <p><strong>Employer:</strong> <?php echo e($comp->COMPANYNAME); ?> (<?php echo e($comp->COMPANYADDRESS); ?>)</p>
      <?php endif; ?>
    </div>
    <div class="col-sm-6">
      <h4>Applicant Information</h4>
      <?php if ($appl): ?>
        <p><strong><?php echo e($appl->LNAME . ', ' . $appl->FNAME . ' ' . $appl->MNAME); ?></strong></p>
        <ul>
          <li>Address: <?php echo e($appl->ADDRESS); ?></li>
          <li>Contact No.: <?php echo e($appl->CONTACTNO); ?></li>
          <li>Email: <?php echo e($appl->EMAILADDRESS); ?></li>
          <li>Sex: <?php echo e($appl->SEX); ?></li>
          <li>Age: <?php echo (int)$appl->AGE; ?></li>
        </ul>
        <p><strong>Educational Attainment:</strong> <?php echo e($appl->DEGREE); ?></p>
      <?php endif; ?>
    </div>
    <div class="col-sm-12">
      <hr>
      <p><i class="fa fa-paperclip"></i> <strong>Attachment:</strong>
        <?php if ($attachmentfile): ?>
          <a href="<?php echo e(web_root . 'applicant/' . $attachmentfile->FILE_LOCATION); ?>" target="_blank" rel="noopener">Download Resume</a>
        <?php else: ?>
          <span class="text-muted">No attachment found.</span>
        <?php endif; ?>
      </p>
      <div class="form-group">
        <label for="REMARKS"><strong>Feedback / Interview Remarks</strong></label>
        <textarea id="REMARKS" class="form-control" rows="4" name="REMARKS" required><?php echo e($jobreg->REMARKS ?? ''); ?></textarea>
      </div>
      <button type="submit" name="submit" class="btn btn-primary">Send Feedback &amp; Approve</button>
      <a href="index.php" class="btn btn-default">Back</a>
    </div>
  </div>
</form>
