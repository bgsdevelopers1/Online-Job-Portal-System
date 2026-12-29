<?php
$jobid = (int)($_GET['job'] ?? $_GET['search'] ?? 0);
$result = null;
if ($jobid > 0) {
    $mydb->setQuery('SELECT j.*, c.COMPANYNAME, c.COMPANYADDRESS FROM tblcompany c INNER JOIN tbljob j ON c.COMPANYID = j.COMPANYID WHERE j.JOBID = ? LIMIT 1', [$jobid]);
    $result = $mydb->loadSingleResult();
}
?>
    <div class="hero-wrap js-fullheight" style="background-image: url('<?php echo e(web_root); ?>plugins/jobportal/images/bg_2.jpg');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start" data-scrollax-parent="true">
          <div class="col-md-8 ftco-animate text-center text-md-left mb-5" data-scrollax=" properties: { translateY: '70%' }">
            <p class="breadcrumbs" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }"><span class="mr-3"><a href="<?php echo e(web_root); ?>index.php">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Apply Now</span></p>
            <h1 class="mb-3 bread" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">Apply Now</h1>
          </div>
        </div>
      </div>
    </div>

<section class="ftco-section contact-section bg-light">
  <div class="container">
    <?php check_message(); ?>
    <?php if (!$result): ?>
      <div class="alert alert-warning">
        <h4>Job vacancy not found</h4>
        <p>Please select an open position from our <a href="<?php echo e(web_root); ?>index.php?q=hiring">Hiring Now</a> page.</p>
      </div>
    <?php else: ?>
      <div class="row d-flex mb-4 contact-info">
        <div class="col-md-12">
          <h2 class="page-header">Job Details &amp; Application</h2>
        </div>
      </div>
      <div class="row block-9">
        <div class="col-md-6 order-md-last d-flex">
          <form class="bg-white p-4 w-100" action="<?php echo e(web_root . 'process.php?action=submitapplication&JOBID=' . (int)$result->JOBID); ?>" enctype="multipart/form-data" method="POST" autocomplete="off">
            <?php require_once('applicantform.php'); ?>
          </form>
        </div>
        <div class="col-md-6 d-flex">
          <div class="panel bg-white p-4 w-100" style="border:1px solid #e9ecef;">
            <div class="panel-header">
              <div style="border-bottom: 1px solid #ddd;padding: 10px 0;font-size: 24px;font-weight: bold;color: #000;margin-bottom: 15px;">
                <a href="<?php echo e(web_root . 'index.php?q=viewjob&search=' . (int)$result->JOBID); ?>"><?php echo e($result->OCCUPATIONTITLE); ?></a>
              </div>
            </div>
            <div class="panel-body">
              <div class="row contentbody">
                <div class="col-md-6">
                  <ul>
                    <li>Required No. of Employees: <strong><?php echo (int)$result->REQ_NO_EMPLOYEES; ?></strong></li>
                    <li>Salary: <strong><?php echo number_format((float)$result->SALARIES, 2); ?></strong></li>
                    <li>Duration: <strong><?php echo e($result->DURATION_EMPLOYEMENT); ?></strong></li>
                  </ul>
                </div>
                <div class="col-md-6">
                  <ul>
                    <li>Preferred Sex: <strong><?php echo e($result->PREFEREDSEX); ?></strong></li>
                    <li>Sector: <strong><?php echo e($result->SECTOR_VACANCY); ?></strong></li>
                  </ul>
                </div>
                <div class="col-md-12 mt-2">
                  <p><strong>Qualification / Work Experience:</strong></p>
                  <p><?php echo nl2br(e($result->QUALIFICATION_WORKEXPERIENCE)); ?></p>
                </div>
                <div class="col-md-12">
                  <p><strong>Job Description:</strong></p>
                  <p><?php echo nl2br(e($result->JOBDESCRIPTION)); ?></p>
                </div>
                <div class="col-md-12">
                  <p><strong>Employer:</strong> <?php echo e($result->COMPANYNAME); ?></p>
                  <p><strong>Location:</strong> <?php echo e($result->COMPANYADDRESS); ?></p>
                </div>
              </div>
            </div>
            <div class="panel-footer text-muted">
              Date Posted: <?php echo e(date('M d, Y', strtotime((string)$result->DATEPOSTED))); ?>
            </div>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>
