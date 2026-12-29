<?php
$jobid = (int)($_GET['search'] ?? $_GET['job'] ?? 0);
$result = null;
if ($jobid > 0) {
    $mydb->setQuery('SELECT j.*, c.COMPANYNAME, c.COMPANYADDRESS, c.COMPANYCONTACTNO FROM tblcompany c INNER JOIN tbljob j ON c.COMPANYID = j.COMPANYID WHERE j.JOBID = ? LIMIT 1', [$jobid]);
    $result = $mydb->loadSingleResult();
}
?>
<div class="hero-wrap js-fullheight" style="background-image: url('<?php echo e(web_root); ?>plugins/jobportal/images/bg_2.jpg');" data-stellar-background-ratio="0.5">
  <div class="overlay"></div>
  <div class="container">
    <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start" data-scrollax-parent="true">
      <div class="col-md-8 ftco-animate text-center text-md-left mb-5">
        <p class="breadcrumbs"><span class="mr-3"><a href="<?php echo e(web_root); ?>index.php">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Job Details</span></p>
        <h1 class="mb-3 bread"><?php echo $result ? e($result->OCCUPATIONTITLE) : 'Job Details'; ?></h1>
      </div>
    </div>
  </div>
</div>

<section class="ftco-section bg-light">
  <div class="container">
    <?php if (!$result): ?>
      <div class="alert alert-warning">Job vacancy not found. <a href="<?php echo e(web_root); ?>index.php?q=hiring">Browse available jobs</a>.</div>
    <?php else: ?>
      <div class="bg-white p-5 shadow-sm">
        <p class="text-muted mb-2">Date Posted: <?php echo e(date('M d, Y', strtotime((string)$result->DATEPOSTED))); ?></p>
        <h2 class="mb-3"><?php echo e($result->OCCUPATIONTITLE); ?> <span class="badge badge-primary ml-2"><?php echo e($result->CATEGORY); ?></span></h2>
        <div class="row mb-4">
          <div class="col-md-6">
            <ul>
              <li>Required No. of Employees: <strong><?php echo (int)$result->REQ_NO_EMPLOYEES; ?></strong></li>
              <li>Salary: <strong><?php echo number_format((float)$result->SALARIES, 2); ?></strong></li>
              <li>Duration of Employment: <strong><?php echo e($result->DURATION_EMPLOYEMENT); ?></strong></li>
            </ul>
          </div>
          <div class="col-md-6">
            <ul>
              <li>Preferred Sex: <strong><?php echo e($result->PREFEREDSEX); ?></strong></li>
              <li>Sector of Vacancy: <strong><?php echo e($result->SECTOR_VACANCY); ?></strong></li>
              <li>Status: <strong><?php echo e($result->JOBSTATUS ?: 'Open'); ?></strong></li>
            </ul>
          </div>
        </div>
        <h5>Qualification / Work Experience</h5>
        <p><?php echo nl2br(e($result->QUALIFICATION_WORKEXPERIENCE)); ?></p>
        <h5>Job Description</h5>
        <p><?php echo nl2br(e($result->JOBDESCRIPTION)); ?></p>
        <h5>Employer</h5>
        <p><?php echo e($result->COMPANYNAME); ?> &mdash; <?php echo e($result->COMPANYADDRESS); ?></p>
        <a href="<?php echo e(web_root . 'index.php?q=apply&job=' . (int)$result->JOBID . '&view=personalinfo'); ?>" class="btn btn-primary py-2 px-4 mt-2">Apply Now</a>
      </div>
    <?php endif; ?>
  </div>
</section>
