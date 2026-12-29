<?php
require_once('../include/initialize.php');

if (isset($_SESSION['ADMIN_USERID']) && in_array($_SESSION['ADMIN_ROLE'] ?? '', ['Administrator', 'Staff', 'Employee'], true)) {
    redirect(web_root . 'admin/index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string)($_POST['user_email'] ?? ''));
    $upass = trim((string)($_POST['user_pass'] ?? ''));

    if ($email === '' || $upass === '') {
        message('Invalid Username and Password!', 'error');
        redirect(web_root . 'admin/login.php');
    }

    $user = new User();
    $res = $user->userAuthentication($email, $upass);
    if ($res === true && in_array($_SESSION['ROLE'] ?? '', ['Administrator', 'Staff', 'Employee'], true)) {
        $_SESSION['ADMIN_USERID'] = $_SESSION['USERID'];
        $_SESSION['ADMIN_FULLNAME'] = $_SESSION['FULLNAME'];
        $_SESSION['ADMIN_USERNAME'] = $_SESSION['USERNAME'];
        $_SESSION['ADMIN_ROLE'] = $_SESSION['ROLE'];
        $_SESSION['ADMIN_PICLOCATION'] = $_SESSION['PICLOCATION'];

        unset($_SESSION['USERID'], $_SESSION['FULLNAME'], $_SESSION['USERNAME'], $_SESSION['ROLE'], $_SESSION['PICLOCATION']);
        message('Logged in as ' . $_SESSION['ADMIN_ROLE'] . '.', 'success');
        redirect(web_root . 'admin/index.php');
    }

    message('Account does not exist or invalid credentials.', 'error');
    redirect(web_root . 'admin/login.php');
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>JobPortal Admin | Log in</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link rel="stylesheet" href="<?php echo e(web_root); ?>bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo e(web_root); ?>plugins/font-awesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="<?php echo e(web_root); ?>dist/css/AdminLTE.min.css">
  <link rel="stylesheet" href="<?php echo e(web_root); ?>plugins/iCheck/square/blue.css">
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-box-body" style="min-height: 360px;">
    <h1 class="login-box-msg" style="font-size:24px;">JobPortal Admin Login</h1>
    <hr/>
    <?php check_message(); ?>

    <form action="" method="post">
      <div class="form-group has-feedback">
        <input type="text" class="form-control" placeholder="Username" name="user_email" required autocomplete="username">
        <span class="glyphicon glyphicon-user form-control-feedback"></span>
      </div>
      <div class="form-group has-feedback">
        <input type="password" class="form-control" placeholder="Password" name="user_pass" required autocomplete="current-password">
        <span class="glyphicon glyphicon-lock form-control-feedback"></span>
      </div>
      <div class="row">
        <div class="col-xs-6">
          <a href="<?php echo e(web_root); ?>index.php" class="btn btn-default btn-flat">Back to Site</a>
        </div>
        <div class="col-xs-6 text-right">
          <button type="submit" name="btnLogin" class="btn btn-primary btn-block btn-flat">Sign In</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script src="<?php echo e(web_root); ?>plugins/jQuery/jQuery-2.1.4.min.js"></script>
<script src="<?php echo e(web_root); ?>bootstrap/js/bootstrap.min.js"></script>
<script src="<?php echo e(web_root); ?>plugins/iCheck/icheck.min.js"></script>
<script>
  $(function () {
    $('input').iCheck({
      checkboxClass: 'icheckbox_square-blue',
      radioClass: 'iradio_square-blue',
      increaseArea: '20%'
    });
  });
</script>
</body>
</html>
