<div class="content-wrapper bg-white p-4 border rounded">
  <section class="content">
    <div class="row">
      <?php if (!isset($_GET['p'])): ?>
        <div class="col-md-12">
          <h3 class="mb-3">Applied Jobs</h3>
          <div class="table-responsive">
            <table id="dash-table" class="table table-hover table-striped">
              <thead>
                <tr>
                  <th>Job Title</th>
                  <th>Company</th>
                  <th>Location</th>
                  <th>Applied Date</th>
                  <th>Status / Remarks</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $mydb->setQuery(
                    'SELECT r.REGISTRATIONID, r.REGISTRATIONDATE, r.REMARKS, j.OCCUPATIONTITLE, c.COMPANYNAME, c.COMPANYADDRESS FROM tbljobregistration r INNER JOIN tblcompany c ON c.COMPANYID = r.COMPANYID INNER JOIN tbljob j ON j.JOBID = r.JOBID WHERE r.APPLICANTID = ? ORDER BY r.REGISTRATIONID DESC',
                    [$_SESSION['APPLICANTID']]
                );
                $cur = $mydb->loadResultList();
                if (empty($cur)) {
                    echo '<tr><td colspan="5" class="text-center text-muted">You have not applied to any jobs yet. <a href="' . e(web_root) . 'index.php?q=hiring">Browse open jobs</a>.</td></tr>';
                } else {
                    foreach ($cur as $result) {
                        echo '<tr>';
                        echo '<td><a href="index.php?view=appliedjobs&p=job&id=' . (int)$result->REGISTRATIONID . '">' . e($result->OCCUPATIONTITLE) . '</a></td>';
                        echo '<td>' . e($result->COMPANYNAME) . '</td>';
                        echo '<td>' . e($result->COMPANYADDRESS) . '</td>';
                        echo '<td>' . e($result->REGISTRATIONDATE) . '</td>';
                        echo '<td>' . e($result->REMARKS) . '</td>';
                        echo '</tr>';
                    }
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      <?php else: ?>
        <?php require_once('viewjob.php'); ?>
      <?php endif; ?>
    </div>
  </section>
</div>
