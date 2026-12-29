<?php
require_admin();
$companyid = (int)($_GET['id'] ?? 0);
$company = new Company();
$res = $company->single_company($companyid);
if (!$res) {
    echo '<div class="alert alert-warning">Company not found. <a href="index.php">Back</a></div>';
    return;
}
?>
<form class="form-horizontal span6" action="controller.php?action=edit" method="POST">
  <div class="row">
    <div class="col-lg-12">
      <h1 class="page-header">Update Company</h1>
    </div>
  </div>
  <input type="hidden" name="COMPANYID" value="<?php echo (int)$res->COMPANYID; ?>">
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="COMPANYNAME">Company Name:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="COMPANYNAME" name="COMPANYNAME" type="text" value="<?php echo e($res->COMPANYNAME); ?>" required>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="COMPANYADDRESS">Company Address:</label>
      <div class="col-md-8">
        <textarea class="form-control input-sm" id="COMPANYADDRESS" name="COMPANYADDRESS" required><?php echo e($res->COMPANYADDRESS); ?></textarea>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="COMPANYCONTACTNO">Contact No.:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="COMPANYCONTACTNO" name="COMPANYCONTACTNO" type="text" value="<?php echo e($res->COMPANYCONTACTNO); ?>" required>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="COMPANYMISSION">Mission:</label>
      <div class="col-md-8">
        <textarea class="form-control input-sm" id="COMPANYMISSION" name="COMPANYMISSION"><?php echo e($res->COMPANYMISSION); ?></textarea>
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
