<?php
require_admin();
$user = new User();
$singleuser = $user->single_user($_SESSION['ADMIN_USERID']);
$picPath = ($singleuser && !empty($singleuser->PICLOCATION) && is_file(SITE_ROOT . DS . 'admin' . DS . 'user' . DS . $singleuser->PICLOCATION))
    ? 'admin/user/' . $singleuser->PICLOCATION
    : 'admin/user/photos/077db70b-ab84-46c4-bbaa-a5dd6b7332a4_200x200.png';
$fullName = $singleuser ? $singleuser->FULLNAME : ($_SESSION['ADMIN_FULLNAME'] ?? 'Admin');
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title><?php echo isset($title) ? e($title) . ' | JobPortal Admin' : 'JobPortal Admin'; ?></title>
        <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
        <link rel="stylesheet" href="<?php echo e(web_root); ?>bootstrap/css/bootstrap.min.css">
        <link rel="stylesheet" href="<?php echo e(web_root); ?>plugins/font-awesome/css/font-awesome.min.css">
        <link rel="stylesheet" href="<?php echo e(web_root); ?>dist/css/AdminLTE.min.css">
        <link rel="stylesheet" href="<?php echo e(web_root); ?>dist/css/skins/_all-skins.min.css">
        <link rel="stylesheet" href="<?php echo e(web_root); ?>plugins/iCheck/flat/blue.css">
        <link rel="stylesheet" href="<?php echo e(web_root); ?>plugins/datepicker/bootstrap-datetimepicker.min.css" media="screen">
        <link rel="stylesheet" href="<?php echo e(web_root); ?>plugins/datatables/jquery.dataTables.min.css">
        <link rel="stylesheet" href="<?php echo e(web_root); ?>plugins/datatables/dataTables.bootstrap.css">
    </head>

 <body class="hold-transition skin-blue fixed sidebar-mini">
<div class="wrapper">

  <header class="main-header">
    <a href="<?php echo e(web_root); ?>admin/" class="logo">
      <span class="logo-mini"><b>JP</b></span>
      <span class="logo-lg"><b>Job Portal</b></span>
    </a>
    <nav class="navbar navbar-static-top" role="navigation">
      <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
        <span class="sr-only">Toggle navigation</span>
      </a>

      <div class="navbar-custom-menu">
        <ul class="nav navbar-nav">
          <li><a href="<?php echo e(web_root); ?>index.php" target="_blank" rel="noopener"><i class="fa fa-external-link"></i> View Site</a></li>
          <li class="dropdown user user-menu" style="padding-right: 15px;">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <img src="<?php echo e(web_root . $picPath); ?>" class="user-image" alt="User Image">
              <span class="hidden-xs"><?php echo e($fullName); ?></span>
            </a>
            <ul class="dropdown-menu">
              <li class="user-header">
                <img data-target="#menuModal" data-toggle="modal" src="<?php echo e(web_root . $picPath); ?>" class="img-circle" alt="User Image" style="cursor:pointer;" />
                <p><?php echo e($fullName); ?><small><?php echo e($_SESSION['ADMIN_ROLE'] ?? ''); ?></small></p>
              </li>
              <li class="user-footer">
                <div class="pull-left">
                  <a href="<?php echo e(web_root . 'admin/user/index.php?view=view&id=' . urlencode((string)$_SESSION['ADMIN_USERID'])); ?>" class="btn btn-default btn-flat">Profile</a>
                </div>
                <div class="pull-right">
                  <a href="<?php echo e(web_root); ?>admin/logout.php" class="btn btn-default btn-flat">Sign out</a>
                </div>
              </li>
            </ul>
          </li>
        </ul>
      </div>
    </nav>
  </header>

  <div class="modal fade" id="menuModal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button class="close" data-dismiss="modal" type="button">&times;</button>
          <h4 class="modal-title">Update Profile Photo</h4>
        </div>
        <form action="<?php echo e(web_root); ?>admin/user/controller.php?action=photos" enctype="multipart/form-data" method="post">
          <div class="modal-body">
            <div class="form-group">
              <label for="adminPhoto">Select Image (JPG, PNG, GIF, WEBP - max 3 MB)</label>
              <input id="adminPhoto" name="photo" type="file" required>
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

  <aside class="main-sidebar">
    <section class="sidebar">
      <ul class="sidebar-menu">
        <li class="<?php echo (currentpage() === 'index.php' || currentpage() === 'admin') ? 'active' : ''; ?>">
          <a href="<?php echo e(web_root); ?>admin/"><i class="fa fa-dashboard"></i> <span>Dashboard</span></a>
        </li>
        <li class="<?php echo (currentpage() === 'company') ? 'active' : ''; ?>">
          <a href="<?php echo e(web_root); ?>admin/company/"><i class="fa fa-building"></i> <span>Company</span></a>
        </li>
        <li class="<?php echo (currentpage() === 'vacancy') ? 'active' : ''; ?>">
          <a href="<?php echo e(web_root); ?>admin/vacancy/"><i class="fa fa-suitcase"></i> <span>Vacancy</span></a>
        </li>
        <li class="<?php echo (currentpage() === 'employee') ? 'active' : ''; ?>">
          <a href="<?php echo e(web_root); ?>admin/employee/"><i class="fa fa-users"></i> <span>Employee</span></a>
        </li>
        <li class="<?php echo (currentpage() === 'applicants') ? 'active' : ''; ?>">
          <a href="<?php echo e(web_root); ?>admin/applicants/">
            <i class="fa fa-file-text"></i> <span>Applicants</span>
            <span class="label label-primary pull-right">
              <?php
                $mydb->setQuery('SELECT COUNT(*) AS APPL FROM tbljobregistration WHERE PENDINGAPPLICATION = 1');
                $pending = $mydb->loadSingleResult();
                echo (int)($pending->APPL ?? 0);
              ?>
            </span>
          </a>
        </li>
        <li class="<?php echo (currentpage() === 'category') ? 'active' : ''; ?>">
          <a href="<?php echo e(web_root); ?>admin/category/"><i class="fa fa-list"></i> <span>Category</span></a>
        </li>
        <?php if (($_SESSION['ADMIN_ROLE'] ?? '') === 'Administrator'): ?>
        <li class="<?php echo (currentpage() === 'user') ? 'active' : ''; ?>">
          <a href="<?php echo e(web_root); ?>admin/user/"><i class="fa fa-user"></i> <span>Manage Users</span></a>
        </li>
        <?php endif; ?>
      </ul>
    </section>
  </aside>

  <div class="content-wrapper">
    <section class="content-header">
      <h1><?php echo isset($title) ? e($title) : ''; ?></h1>
      <ol class="breadcrumb">
        <?php
          if (($title ?? '') !== 'Home') {
              echo '<li><a href="' . e(web_root) . 'admin/"><i class="fa fa-dashboard"></i> Home</a></li>';
              if (isset($_GET['view'])) {
                  echo '<li><a href="index.php">' . e($title) . '</a></li>';
                  echo '<li class="active">' . e($_GET['view']) . '</li>';
              } else {
                  echo '<li class="active">' . e($title) . '</li>';
              }
          }
        ?>
      </ol>
    </section>
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-body">
              <?php
                check_message();
                require_once($content);
              ?>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

  <footer class="main-footer">
    <div class="pull-right hidden-xs"><b>JobPortal</b> Admin</div>
    <strong>Copyright &copy; <?php echo date('Y'); ?> Online Job Portal System.</strong> All rights reserved.
  </footer>
</div>

<script type="text/javascript" src="<?php echo e(web_root); ?>plugins/jQuery/jQuery-2.1.4.min.js"></script>
<script type="text/javascript" src="<?php echo e(web_root); ?>bootstrap/js/bootstrap.min.js"></script>
<script src="<?php echo e(web_root); ?>dist/js/app.min.js"></script>
<script type="text/javascript" src="<?php echo e(web_root); ?>plugins/datepicker/bootstrap-datepicker.js"></script>
<script type="text/javascript" src="<?php echo e(web_root); ?>plugins/datepicker/bootstrap-datetimepicker.js" charset="UTF-8"></script>
<script src="<?php echo e(web_root); ?>plugins/datatables/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="<?php echo e(web_root); ?>plugins/datatables/dataTables.bootstrap.min.js"></script>
<script src="<?php echo e(web_root); ?>plugins/slimScroll/jquery.slimscroll.min.js"></script>
<script type="text/javascript" src="<?php echo e(web_root); ?>plugins/input-mask/jquery.inputmask.js"></script>
<script type="text/javascript" src="<?php echo e(web_root); ?>plugins/input-mask/jquery.inputmask.date.extensions.js"></script>
<script type="text/javascript" src="<?php echo e(web_root); ?>plugins/input-mask/jquery.inputmask.extensions.js"></script>
<script>
  $(function () {
    if ($.fn.DataTable && $('#dash-table').length) {
      $('#dash-table').DataTable();
    }
    if ($.fn.datetimepicker && $('.date_picker').length) {
      $('.date_picker').datetimepicker({
        format: 'mm/dd/yyyy',
        startDate: '01/01/1950',
        language: 'en',
        weekStart: 1,
        todayBtn: 1,
        autoclose: 1,
        todayHighlight: 1,
        startView: 2,
        minView: 2,
        forceParse: 0
      });
    }
  });
</script>
</body>
</html>
