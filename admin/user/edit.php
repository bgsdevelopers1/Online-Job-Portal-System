<?php
require_admin(['Administrator']);
$USERID = trim((string)($_GET['id'] ?? ''));
if ($USERID === '') {
    redirect('index.php');
}
$user = new User();
$singleuser = $user->single_user($USERID);
if (!$singleuser) {
    echo '<div class="alert alert-warning">User not found. <a href="index.php">Back</a></div>';
    return;
}
?>
<form class="form-horizontal span6" action="controller.php?action=edit" method="POST">
  <fieldset>
    <legend>Update User Account</legend>
    <input id="USERID" name="USERID" type="hidden" value="<?php echo e($singleuser->USERID); ?>">
    <div class="form-group">
      <div class="col-md-8">
        <label class="col-md-4 control-label" for="U_NAME">Name:</label>
        <div class="col-md-8">
          <input class="form-control input-sm" id="U_NAME" name="U_NAME" type="text" value="<?php echo e($singleuser->FULLNAME); ?>" required>
        </div>
      </div>
    </div>
    <div class="form-group">
      <div class="col-md-8">
        <label class="col-md-4 control-label" for="U_USERNAME">Username:</label>
        <div class="col-md-8">
          <input class="form-control input-sm" id="U_USERNAME" name="U_USERNAME" type="text" value="<?php echo e($singleuser->USERNAME); ?>" required>
        </div>
      </div>
    </div>
    <div class="form-group">
      <div class="col-md-8">
        <label class="col-md-4 control-label" for="U_PASS">New Password:</label>
        <div class="col-md-8">
          <input class="form-control input-sm" id="U_PASS" name="U_PASS" placeholder="Leave blank to keep current password" type="password">
        </div>
      </div>
    </div>
    <div class="form-group">
      <div class="col-md-8">
        <label class="col-md-4 control-label" for="U_ROLE">Role:</label>
        <div class="col-md-8">
          <select class="form-control input-sm" name="U_ROLE" id="U_ROLE">
            <option value="Administrator" <?php echo ($singleuser->ROLE === 'Administrator') ? 'selected' : ''; ?>>Administrator</option>
            <option value="Staff" <?php echo ($singleuser->ROLE === 'Staff') ? 'selected' : ''; ?>>Staff</option>
            <option value="Employee" <?php echo ($singleuser->ROLE === 'Employee') ? 'selected' : ''; ?>>Employee</option>
          </select>
        </div>
      </div>
    </div>
    <div class="form-group">
      <div class="col-md-8">
        <div class="col-md-offset-4 col-md-8">
          <button class="btn btn-primary" name="save" type="submit"><span class="fa fa-save fw-fa"></span> Save</button>
          <a href="index.php" class="btn btn-default">Back</a>
        </div>
      </div>
    </div>
  </fieldset>
</form>
