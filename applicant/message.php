<?php if (!isset($_GET['p'])): ?>
  <div class="bg-white p-4 border rounded">
    <h3 class="mb-3">Messages &amp; Interview Updates</h3>
    <div class="table-responsive">
      <table class="table table-hover table-striped">
        <thead>
          <tr>
            <th>Company</th>
            <th>Update / Remarks</th>
            <th>Updated On</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $mydb->setQuery(
              'SELECT c.COMPANYNAME, j.REGISTRATIONID, j.REMARKS, j.DATETIMEAPPROVED FROM tblcompany c INNER JOIN tbljobregistration j ON c.COMPANYID = j.COMPANYID INNER JOIN tblfeedback f ON j.REGISTRATIONID = f.REGISTRATIONID WHERE j.PENDINGAPPLICATION = 0 AND j.APPLICANTID = ? ORDER BY j.REGISTRATIONID DESC',
              [$_SESSION['APPLICANTID']]
          );
          $cur = $mydb->loadResultList();
          if (empty($cur)) {
              echo '<tr><td colspan="3" class="text-center text-muted">No messages yet.</td></tr>';
          } else {
              foreach ($cur as $result) {
                  echo '<tr>';
                  echo '<td><a href="index.php?view=message&p=readmessage&id=' . (int)$result->REGISTRATIONID . '">' . e($result->COMPANYNAME) . '</a></td>';
                  echo '<td>' . e($result->REMARKS) . '</td>';
                  echo '<td>' . e($result->DATETIMEAPPROVED) . '</td>';
                  echo '</tr>';
              }
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
<?php else: ?>
  <?php require_once('readmessage.php'); ?>
<?php endif; ?>
