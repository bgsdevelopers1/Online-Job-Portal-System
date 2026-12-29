<div class="bg-white p-4 border rounded">
  <h3 class="mb-3">Latest Job Notifications</h3>
  <div class="table-responsive">
    <table class="table table-hover table-striped">
      <thead>
        <tr>
          <th>Job Title</th>
          <th>Company</th>
          <th>Qualifications</th>
          <th>Date Posted</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $mydb->setQuery('SELECT j.JOBID, j.OCCUPATIONTITLE, j.QUALIFICATION_WORKEXPERIENCE, j.DATEPOSTED, c.COMPANYNAME FROM tbljob j INNER JOIN tblcompany c ON j.COMPANYID = c.COMPANYID ORDER BY j.DATEPOSTED DESC, j.JOBID DESC LIMIT 10');
        $cur = $mydb->loadResultList();
        foreach ($cur as $result) {
            echo '<tr>';
            echo '<td><a href="' . e(web_root . 'index.php?q=viewjob&search=' . (int)$result->JOBID) . '">' . e($result->OCCUPATIONTITLE) . '</a></td>';
            echo '<td>' . e($result->COMPANYNAME) . '</td>';
            echo '<td>' . e($result->QUALIFICATION_WORKEXPERIENCE) . '</td>';
            echo '<td>' . e(date('M d, Y', strtotime((string)$result->DATEPOSTED))) . '</td>';
            echo '</tr>';
        }
        ?>
      </tbody>
    </table>
  </div>
</div>
