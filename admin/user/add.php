<?php
require_admin(['Administrator']);
$autonum = new Autonumber();
$res = $autonum->set_autonumber('userid');
?>
<div class="col-lg-12">
  <h1 class="page-header">Add New User</h1>
</div>
<form class="form-horizontal span6" action="controller.php?action=add" method="POST">
  <input id="user_id" name="user_id" type="hidden" value="<?php echo e($res->AUTO ?? ('U' . time())); ?>">
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="U_NAME">Name:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="U_NAME" name="U_NAME" placeholder="User Fullname" type="text" required>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="U_USERNAME">Username:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="U_USERNAME" name="U_USERNAME" placeholder="Account Username" type="text" required>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="U_PASS">Password:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="U_PASS" name="U_PASS" placeholder="Account Password" type="password" minlength="6" required>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="U_ROLE">Role:</label>
      <div class="col-md-8">
        <select class="form-control input-sm" name="U_ROLE" id="U_ROLE">
          <option value="Administrator">Administrator</option>
          <option value="Staff">Staff</option>
          <option value="Employee">Employee</option>
        </select>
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
