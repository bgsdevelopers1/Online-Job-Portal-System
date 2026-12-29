<?php require_admin(); ?>
<div class="row">
  <div class="col-lg-12">
    <h1 class="page-header">List of Employees <a href="index.php?view=add" class="btn btn-primary btn-xs"><i class="fa fa-plus-circle fw-fa"></i> Add New Employee</a></h1>
  </div>
</div>

<div class="table-responsive">
  <table id="dash-table" class="table table-striped table-hover" style="font-size:12px" cellspacing="0">
    <thead>
      <tr>
        <th width="10%">Employee No</th>
        <th>Name</th>
        <th>Address</th>
        <th>Sex</th>
        <th>Age</th>
        <th>Contact No</th>
        <th>Position</th>
        <th width="14%">Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $mydb->setQuery('SELECT * FROM tblemployees ORDER BY INCID DESC');
      foreach ($mydb->loadResultList() as $result) {
          echo '<tr>';
          echo '<td>' . e($result->EMPLOYEEID) . '</td>';
          echo '<td>' . e($result->LNAME . ', ' . $result->FNAME) . '</td>';
          echo '<td>' . e($result->ADDRESS) . '</td>';
          echo '<td>' . e($result->SEX) . '</td>';
          echo '<td>' . (int)$result->AGE . '</td>';
          echo '<td>' . e($result->TELNO) . '</td>';
          echo '<td>' . e($result->POSITION) . '</td>';
          echo '<td align="center">';
          echo '<a title="Edit" href="index.php?view=edit&id=' . urlencode((string)$result->EMPLOYEEID) . '" class="btn btn-info btn-xs"><span class="fa fa-edit fw-fa"></span></a> ';
          echo '<a title="Delete" href="controller.php?action=delete&id=' . urlencode((string)$result->EMPLOYEEID) . '" onclick="return confirm(\'Delete this employee?\');" class="btn btn-danger btn-xs"><span class="fa fa-trash-o fw-fa"></span></a>';
          echo '</td>';
          echo '</tr>';
      }
      ?>
    </tbody>
  </table>
</div>
