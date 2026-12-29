<?php require_admin(['Administrator']); ?>
<div class="row">
  <div class="col-lg-12">
    <h1 class="page-header">Autonumbers <a href="index.php?view=add" class="btn btn-primary btn-xs"><i class="fa fa-plus-circle fw-fa"></i> New</a></h1>
  </div>
</div>
<div class="table-responsive">
  <table id="dash-table" class="table table-striped table-bordered table-hover" style="font-size:12px" cellspacing="0">
    <thead>
      <tr>
        <th>Autonumber</th>
        <th>Key</th>
        <th width="10%" align="center">Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $mydb->setQuery('SELECT * FROM tblautonumbers ORDER BY AUTOID ASC');
      foreach ($mydb->loadResultList() as $result) {
          echo '<tr>';
          echo '<td>' . e($result->AUTOSTART . $result->AUTOEND) . '</td>';
          echo '<td>' . e($result->AUTOKEY) . '</td>';
          echo '<td align="center">';
          echo '<a title="Edit" href="index.php?view=edit&id=' . (int)$result->AUTOID . '" class="btn btn-info btn-xs"><span class="fa fa-edit fw-fa"></span></a> ';
          echo '<a title="Delete" href="controller.php?action=delete&id=' . urlencode((string)$result->AUTOKEY) . '" onclick="return confirm(\'Delete this autonumber?\');" class="btn btn-danger btn-xs"><span class="fa fa-trash-o fw-fa"></span></a>';
          echo '</td>';
          echo '</tr>';
      }
      ?>
    </tbody>
  </table>
</div>
