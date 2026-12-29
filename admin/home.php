<?php
$mydb->setQuery('SELECT COUNT(*) AS cnt FROM tbljob');
$totalJobs = (int)($mydb->loadSingleResult()->cnt ?? 0);

$mydb->setQuery('SELECT COUNT(*) AS cnt FROM tblcompany');
$totalCompanies = (int)($mydb->loadSingleResult()->cnt ?? 0);

$mydb->setQuery('SELECT COUNT(*) AS cnt FROM tblapplicants');
$totalApplicants = (int)($mydb->loadSingleResult()->cnt ?? 0);

$mydb->setQuery('SELECT COUNT(*) AS cnt FROM tbljobregistration WHERE PENDINGAPPLICATION = 1');
$pendingApps = (int)($mydb->loadSingleResult()->cnt ?? 0);

$mydb->setQuery(
    'SELECT jr.REGISTRATIONID, jr.APPLICANT, jr.REGISTRATIONDATE, jr.REMARKS, jr.PENDINGAPPLICATION, j.OCCUPATIONTITLE, c.COMPANYNAME FROM tbljobregistration jr INNER JOIN tbljob j ON jr.JOBID = j.JOBID INNER JOIN tblcompany c ON jr.COMPANYID = c.COMPANYID ORDER BY jr.REGISTRATIONID DESC LIMIT 8'
);
$recentApps = $mydb->loadResultList();

$mydb->setQuery('SELECT * FROM tblcontactmessages ORDER BY MESSAGEID DESC LIMIT 5');
$contactMessages = $mydb->loadResultList();
?>

    <section class="content-header">
      <h1>
        Dashboard
        <small>Recruitment Overview</small>
      </h1>
      <ol class="breadcrumb">
        <li><a href="<?php echo e(web_root); ?>admin/"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Dashboard</li>
      </ol>
    </section>

    <section class="content">
      <div class="row">
        <div class="col-lg-3 col-xs-6">
          <div class="small-box bg-aqua">
            <div class="inner">
              <h3><?php echo $totalJobs; ?></h3>
              <p>Job Vacancies</p>
            </div>
            <div class="icon"><i class="fa fa-suitcase"></i></div>
            <a href="<?php echo e(web_root); ?>admin/vacancy/" class="small-box-footer">Manage Vacancies <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <div class="col-lg-3 col-xs-6">
          <div class="small-box bg-green">
            <div class="inner">
              <h3><?php echo $totalCompanies; ?></h3>
              <p>Partner Companies</p>
            </div>
            <div class="icon"><i class="fa fa-building"></i></div>
            <a href="<?php echo e(web_root); ?>admin/company/" class="small-box-footer">Manage Companies <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <div class="col-lg-3 col-xs-6">
          <div class="small-box bg-yellow">
            <div class="inner">
              <h3><?php echo $totalApplicants; ?></h3>
              <p>Registered Applicants</p>
            </div>
            <div class="icon"><i class="fa fa-users"></i></div>
            <a href="<?php echo e(web_root); ?>admin/applicants/" class="small-box-footer">View Applications <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
        <div class="col-lg-3 col-xs-6">
          <div class="small-box bg-red">
            <div class="inner">
              <h3><?php echo $pendingApps; ?></h3>
              <p>Pending Applications</p>
            </div>
            <div class="icon"><i class="fa fa-clock-o"></i></div>
            <a href="<?php echo e(web_root); ?>admin/applicants/" class="small-box-footer">Review Pending <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
      </div>

      <div class="row">
        <section class="col-lg-7">
          <div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Recent Job Applications</h3>
            </div>
            <div class="box-body table-responsive no-padding">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>Applicant</th>
                    <th>Job Title</th>
                    <th>Company</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (empty($recentApps)): ?>
                    <tr><td colspan="6" class="text-center text-muted">No applications submitted yet.</td></tr>
                  <?php else: ?>
                    <?php foreach ($recentApps as $app): ?>
                      <tr>
                        <td><?php echo e($app->APPLICANT); ?></td>
                        <td><?php echo e($app->OCCUPATIONTITLE); ?></td>
                        <td><?php echo e($app->COMPANYNAME); ?></td>
                        <td><?php echo e($app->REGISTRATIONDATE); ?></td>
                        <td>
                          <?php if ((int)$app->PENDINGAPPLICATION === 1): ?>
                            <span class="label label-warning"><?php echo e($app->REMARKS); ?></span>
                          <?php else: ?>
                            <span class="label label-success"><?php echo e($app->REMARKS); ?></span>
                          <?php endif; ?>
                        </td>
                        <td><a href="<?php echo e(web_root . 'admin/applicants/index.php?view=view&id=' . (int)$app->REGISTRATIONID); ?>" class="btn btn-xs btn-info">Review</a></td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </section>

        <section class="col-lg-5">
          <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title">Recent Contact Inquiries</h3>
            </div>
            <div class="box-body">
              <?php if (empty($contactMessages)): ?>
                <p class="text-muted">No contact inquiries received yet.</p>
              <?php else: ?>
                <ul class="list-group">
                  <?php foreach ($contactMessages as $cm): ?>
                    <li class="list-group-item">
                      <strong><?php echo e($cm->SUBJECT); ?></strong>
                      <span class="text-muted pull-right" style="font-size:11px;"><?php echo e($cm->CREATED_AT); ?></span><br>
                      <small><?php echo e($cm->SENDER_NAME); ?> (<?php echo e($cm->SENDER_EMAIL); ?>)</small>
                      <p class="mb-0" style="margin-top:4px;"><?php echo e($cm->MESSAGE); ?></p>
                    </li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>
            </div>
          </div>
        </section>
      </div>
    </section>
