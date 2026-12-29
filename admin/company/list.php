<?php require_admin(); ?>
<div class="row">
  <div class="col-lg-12">
    <h1 class="page-header">List of Companies <a href="index.php?view=add" class="btn btn-primary btn-xs"><i class="fa fa-plus-circle fw-fa"></i> Add Company</a></h1>
  </div>
</div>

<div class="table-responsive">
  <table id="dash-table" class="table table-striped table-bordered table-hover" style="font-size:12px" cellspacing="0">
    <thead>
      <tr>
        <th>Name</th>
        <th>Address</th>
        <th>Contact No.</th>
        <th>Status</th>
        <th width="10%" align="center">Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $mydb->setQuery('SELECT * FROM tblcompany ORDER BY COMPANYNAME ASC');
      foreach ($mydb->loadResultList() as $result) {
          echo '<tr>';
          echo '<td>' . e($result->COMPANYNAME) . '</td>';
          echo '<td>' . e($result->COMPANYADDRESS) . '</td>';
          echo '<td>' . e($result->COMPANYCONTACTNO) . '</td>';
          echo '<td>' . e($result->COMPANYSTATUS ?: 'Active') . '</td>';
          echo '<td align="center">';
          echo '<a title="Edit" href="index.php?view=edit&id=' . (int)$result->COMPANYID . '" class="btn btn-primary btn-xs"><span class="fa fa-edit fw-fa"></span></a> ';
          echo '<a title="Delete" href="controller.php?action=delete&id=' . (int)$result->COMPANYID . '" onclick="return confirm(\'Delete this company?\');" class="btn btn-danger btn-xs"><span class="fa fa-trash-o fw-fa"></span></a>';
          echo '</td>';
          echo '</tr>';
      }
      ?>
    </tbody>
  </table>
</div>
