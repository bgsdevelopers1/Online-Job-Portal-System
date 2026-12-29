<?php require_admin(['Administrator']); ?>
<div class="col-lg-12">
  <h1 class="page-header">List of Users <a href="index.php?view=add" class="btn btn-primary btn-xs"><i class="fa fa-plus-circle fw-fa"></i> Add User</a></h1>
</div>
<div class="col-lg-12 table-responsive">
  <table id="dash-table" class="table table-bordered table-hover" style="font-size:12px;" cellspacing="0">
    <thead>
      <tr>
        <th>Account ID</th>
        <th>Account Name</th>
        <th>Username</th>
        <th>Role</th>
        <th width="12%">Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $mydb->setQuery('SELECT USERID, FULLNAME, USERNAME, ROLE FROM tblusers ORDER BY USERID ASC');
      foreach ($mydb->loadResultList() as $result) {
          echo '<tr>';
          echo '<td>' . e($result->USERID) . '</td>';
          echo '<td>' . e($result->FULLNAME) . '</td>';
          echo '<td>' . e($result->USERNAME) . '</td>';
          echo '<td>' . e($result->ROLE) . '</td>';
          echo '<td align="center">';
          echo '<a title="Edit" href="index.php?view=edit&id=' . urlencode((string)$result->USERID) . '" class="btn btn-primary btn-xs"><span class="fa fa-edit fw-fa"></span></a> ';
          if ($result->USERID !== $_SESSION['ADMIN_USERID'] && $result->ROLE !== 'Administrator') {
              echo '<a title="Delete" href="controller.php?action=delete&id=' . urlencode((string)$result->USERID) . '" onclick="return confirm(\'Delete this user?\');" class="btn btn-danger btn-xs"><span class="fa fa-trash-o fw-fa"></span></a>';
          }
          echo '</td>';
          echo '</tr>';
      }
      ?>
    </tbody>
  </table>
</div>
