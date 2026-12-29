<?php require_admin(); ?>
<div class="row">
  <div class="col-lg-12">
    <h1 class="page-header">List of Applicants</h1>
  </div>
</div>

<div class="table-responsive">
  <table id="dash-table" class="table table-striped table-hover" style="font-size:12px" cellspacing="0">
    <thead>
      <tr>
        <th>Applicant</th>
        <th>Job Title</th>
        <th>Company</th>
        <th>Applied Date</th>
        <th>Remarks</th>
        <th width="14%">Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $mydb->setQuery(
          'SELECT jr.REGISTRATIONID, jr.APPLICANT, jr.REGISTRATIONDATE, jr.REMARKS, j.OCCUPATIONTITLE, c.COMPANYNAME FROM tblcompany c INNER JOIN tbljobregistration jr ON c.COMPANYID = jr.COMPANYID INNER JOIN tbljob j ON jr.JOBID = j.JOBID INNER JOIN tblapplicants a ON jr.APPLICANTID = a.APPLICANTID ORDER BY jr.REGISTRATIONID DESC'
      );
      $cur = $mydb->loadResultList();
      foreach ($cur as $result) {
          echo '<tr>';
          echo '<td>' . e($result->APPLICANT) . '</td>';
          echo '<td>' . e($result->OCCUPATIONTITLE) . '</td>';
          echo '<td>' . e($result->COMPANYNAME) . '</td>';
          echo '<td>' . e($result->REGISTRATIONDATE) . '</td>';
          echo '<td>' . e($result->REMARKS) . '</td>';
          echo '<td align="center">';
          echo '<a title="View" href="index.php?view=view&id=' . (int)$result->REGISTRATIONID . '" class="btn btn-info btn-xs"><span class="fa fa-info fw-fa"></span> View</a> ';
          echo '<a title="Remove" href="controller.php?action=delete&id=' . (int)$result->REGISTRATIONID . '" onclick="return confirm(\'Remove this application?\');" class="btn btn-danger btn-xs"><span class="fa fa-trash-o fw-fa"></span> Remove</a>';
          echo '</td>';
          echo '</tr>';
      }
      ?>
    </tbody>
  </table>
</div>
