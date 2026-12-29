<?php
require_admin(['Administrator']);
$AUTOID = (int)($_GET['id'] ?? 0);
$autonumber = new Autonumber();
$singleauto = $autonumber->single_autonumber($AUTOID);
if (!$singleauto) {
    echo '<div class="alert alert-warning">Autonumber not found. <a href="index.php">Back</a></div>';
    return;
}
?>
<form class="form-horizontal span6" action="controller.php?action=edit" method="POST">
  <div class="row">
    <div class="col-lg-12">
      <h1 class="page-header">Update Autonumber</h1>
    </div>
  </div>
  <input type="hidden" name="AUTOID" id="AUTOID" value="<?php echo (int)$singleauto->AUTOID; ?>">
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="AUTOSTART">Start:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="AUTOSTART" name="AUTOSTART" type="text" value="<?php echo e($singleauto->AUTOSTART); ?>" required>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="AUTOINC">INC:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="AUTOINC" name="AUTOINC" type="number" value="<?php echo (int)$singleauto->AUTOINC; ?>" required>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="AUTOEND">End:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="AUTOEND" name="AUTOEND" type="number" value="<?php echo (int)$singleauto->AUTOEND; ?>" required>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="AUTOKEY">Key:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="AUTOKEY" name="AUTOKEY" type="text" value="<?php echo e($singleauto->AUTOKEY); ?>" required>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <div class="col-md-offset-4 col-md-8">
        <button class="btn btn-primary btn-sm" name="save" type="submit"><span class="fa fa-save fw-fa"></span> Save</button>
        <a href="index.php" class="btn btn-default btn-sm">Cancel</a>
      </div>
    </div>
  </div>
</form>
