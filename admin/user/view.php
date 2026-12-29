<?php
require_admin();
$USERID = (string)$_SESSION['ADMIN_USERID'];
$user = new User();
$singleuser = $user->single_user($USERID);
if (!$singleuser) {
    redirect(web_root . 'admin/logout.php');
}
$picPath = !empty($singleuser->PICLOCATION) && is_file(__DIR__ . '/' . $singleuser->PICLOCATION)
    ? 'admin/user/' . $singleuser->PICLOCATION
    : 'admin/user/photos/077db70b-ab84-46c4-bbaa-a5dd6b7332a4_200x200.png';
?>
<div class="panel-body inf-content">
  <div class="row">
    <div class="col-md-4 text-center">
      <a data-target="#myModal" data-toggle="modal" href="#myModal" title="Click here to Change Image.">
        <img alt="User Photo" style="width:240px; height:240px; object-fit:cover;" class="img-circle img-thumbnail" src="<?php echo e(web_root . $picPath); ?>">
      </a>
      <p class="text-muted" style="margin-top:8px;">Click image to update photo</p>
    </div>
    <div class="col-md-6">
      <h3><strong>User Profile</strong></h3><br>
      <form class="form-horizontal" action="controller.php?action=edit&view=view" method="POST">
        <input id="USERID" name="USERID" type="hidden" value="<?php echo e($singleuser->USERID); ?>">
        <div class="form-group">
          <label class="col-md-4 control-label" for="U_NAME">Name:</label>
          <div class="col-md-8">
            <input class="form-control input-sm" id="U_NAME" name="U_NAME" type="text" value="<?php echo e($singleuser->FULLNAME); ?>" required>
          </div>
        </div>
        <div class="form-group">
          <label class="col-md-4 control-label" for="U_USERNAME">Username:</label>
          <div class="col-md-8">
            <input class="form-control input-sm" id="U_USERNAME" name="U_USERNAME" type="text" value="<?php echo e($singleuser->USERNAME); ?>" required>
          </div>
        </div>
        <div class="form-group">
          <label class="col-md-4 control-label" for="U_PASS">New Password:</label>
          <div class="col-md-8">
            <input class="form-control input-sm" id="U_PASS" name="U_PASS" placeholder="Leave blank to keep current password" type="password">
          </div>
        </div>
        <div class="form-group">
          <div class="col-md-offset-4 col-md-8">
            <button class="btn btn-primary" name="save" type="submit"><span class="fa fa-save fw-fa"></span> Save</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="myModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <button class="close" data-dismiss="modal" type="button">&times;</button>
        <h4 class="modal-title">Choose Profile Image</h4>
      </div>
      <form action="controller.php?action=photos" enctype="multipart/form-data" method="post">
        <div class="modal-body">
          <div class="form-group">
            <input id="photo" name="photo" type="file" required>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-default" data-dismiss="modal" type="button">Close</button>
          <button class="btn btn-primary" name="savephoto" type="submit">Upload Photo</button>
        </div>
      </form>
    </div>
  </div>
</div>
