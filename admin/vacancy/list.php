<?php require_admin(); ?>
<div class="row">
  <div class="col-lg-12">
    <h1 class="page-header">List of Vacancies <a href="index.php?view=add" class="btn btn-primary btn-xs"><i class="fa fa-plus-circle fw-fa"></i> Add Job Vacancy</a></h1>
  </div>
</div>

<div class="table-responsive">
  <table id="dash-table" class="table table-striped table-bordered table-hover" style="font-size:12px" cellspacing="0">
    <thead>
      <tr>
        <th>Company Name</th>
        <th>Occupation Title</th>
        <th>Required Employees</th>
        <th>Salary</th>
        <th>Duration</th>
        <th>Qualification</th>
        <th>Job Description</th>
        <th>Preferred Sex</th>
        <th>Sector</th>
        <th>Status</th>
        <th width="10%" align="center">Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $mydb->setQuery('SELECT j.*, c.COMPANYNAME FROM tbljob j INNER JOIN tblcompany c ON j.COMPANYID = c.COMPANYID ORDER BY j.JOBID DESC');
      foreach ($mydb->loadResultList() as $result) {
          echo '<tr>';
          echo '<td>' . e($result->COMPANYNAME) . '</td>';
          echo '<td>' . e($result->OCCUPATIONTITLE) . '</td>';
          echo '<td>' . (int)$result->REQ_NO_EMPLOYEES . '</td>';
          echo '<td>' . number_format((float)$result->SALARIES, 2) . '</td>';
          echo '<td>' . e($result->DURATION_EMPLOYEMENT) . '</td>';
          echo '<td>' . e($result->QUALIFICATION_WORKEXPERIENCE) . '</td>';
          echo '<td>' . e($result->JOBDESCRIPTION) . '</td>';
          echo '<td>' . e($result->PREFEREDSEX) . '</td>';
          echo '<td>' . e($result->SECTOR_VACANCY) . '</td>';
          echo '<td>' . e($result->JOBSTATUS ?: 'Open') . '</td>';
          echo '<td align="center">';
          echo '<a title="Edit" href="index.php?view=edit&id=' . (int)$result->JOBID . '" class="btn btn-primary btn-xs"><span class="fa fa-edit fw-fa"></span></a> ';
          echo '<a title="Delete" href="controller.php?action=delete&id=' . (int)$result->JOBID . '" onclick="return confirm(\'Delete this job vacancy?\');" class="btn btn-danger btn-xs"><span class="fa fa-trash-o fw-fa"></span></a>';
          echo '</td>';
          echo '</tr>';
      }
      ?>
    </tbody>
  </table>
</div>
