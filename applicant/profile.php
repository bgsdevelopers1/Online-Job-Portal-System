<?php
$view = isset($_GET['view']) ? (string)$_GET['view'] : '';
$applObj = new Applicants();
$applicant = $applObj->single_applicant($_SESSION['APPLICANTID']);
if (!$applicant) {
    redirect(web_root . 'logout.php');
}
$photoRel = !empty($applicant->APPLICANTPHOTO) && is_file(__DIR__ . '/' . $applicant->APPLICANTPHOTO)
    ? 'applicant/' . $applicant->APPLICANTPHOTO
    : 'applicant/photos/077db70b-ab84-46c4-bbaa-a5dd6b7332a4_200x200.png';
?>
    <div class="hero-wrap js-fullheight" style="background-image: url('<?php echo e(web_root); ?>plugins/jobportal/images/bg_2.jpg');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start" data-scrollax-parent="true">
          <div class="col-md-8 ftco-animate text-center text-md-left mb-5">
            <p class="breadcrumbs"><span class="mr-3"><a href="<?php echo e(web_root); ?>index.php">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Profile</span></p>
            <h1 class="mb-3 bread">Applicant Profile</h1>
          </div>
        </div>
      </div>
    </div>

<style type="text/css">
  .panel-body img { width: 100%; max-height: 220px; object-fit: cover; border-radius: 6px; }
  .panel-body img:hover { cursor: pointer; }
  .applicant-nav p { margin: 0; padding: 8px 12px; border-bottom: 1px solid #eee; }
  .applicant-nav p.active { background: #f1f5ff; font-weight: 600; }
</style>

<div class="container" style="margin-top: 30px; min-height: 550px;">
  <div class="row">
    <div class="col-sm-3 mb-4">
      <div class="panel panel-default bg-white p-3 border rounded">
        <div class="panel-body mb-3">
          <div id="image-container">
            <img title="Click to update profile photo" data-target="#photoModal" data-toggle="modal" src="<?php echo e(web_root . $photoRel); ?>" alt="Profile Photo">
          </div>
        </div>
        <ul class="list-group mb-3">
          <li class="list-group-item text-muted">Applicant</li>
          <li class="list-group-item"><strong><?php echo e(trim($applicant->FNAME . ' ' . $applicant->LNAME)); ?></strong></li>
        </ul>
        <div class="applicant-nav">
          <p class="<?php echo ($view === 'appliedjobs' || $view === '') ? 'active' : ''; ?>"><a href="<?php echo e(web_root); ?>applicant/index.php?view=appliedjobs"><i class="fa fa-list"></i> Applied Jobs</a></p>
          <p class="<?php echo ($view === 'accounts') ? 'active' : ''; ?>"><a href="<?php echo e(web_root); ?>applicant/index.php?view=accounts"><i class="fa fa-user"></i> Account Details</a></p>
          <p class="<?php echo ($view === 'message') ? 'active' : ''; ?>"><a href="<?php echo e(web_root); ?>applicant/index.php?view=message"><i class="fa fa-envelope-o"></i> Messages <span class="badge badge-success float-right"><?php echo (int)($msg ?? 0); ?></span></a></p>
          <p class="<?php echo ($view === 'notification') ? 'active' : ''; ?>"><a href="<?php echo e(web_root); ?>applicant/index.php?view=notification"><i class="fa fa-bell-o"></i> Job Alerts <span class="badge badge-info float-right"><?php echo (int)($notif ?? 0); ?></span></a></p>
          <p><a href="<?php echo e(web_root); ?>logout.php"><i class="fa fa-sign-out"></i> Logout</a></p>
        </div>
      </div>
    </div>

    <div class="col-sm-9">
      <?php
      check_message();
      check_active();

      switch ($view) {
          case 'message':
              require_once('message.php');
              break;
          case 'notification':
              require_once('notification.php');
              break;
          case 'accounts':
              require_once('accountprofile.php');
              break;
          case 'appliedjobs':
          default:
              require_once('appliedjobs.php');
              break;
      }
      ?>
    </div>
  </div>
</div>

<?php unset($_SESSION['appliedjobs'], $_SESSION['accounts'], $_SESSION['notification'], $_SESSION['message_tab']); ?>

<div class="modal fade" id="photoModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Update Profile Photo</h4>
        <button class="close" data-dismiss="modal" type="button">&times;</button>
      </div>
      <form action="<?php echo e(web_root); ?>applicant/controller.php?action=photos" enctype="multipart/form-data" method="post">
        <div class="modal-body">
          <div class="form-group">
            <label for="photo">Choose an image (JPG, PNG, GIF, WEBP - max 3 MB):</label>
            <input id="photo" name="photo" type="file" class="form-control-file" required>
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-dismiss="modal" type="button">Close</button>
          <button class="btn btn-primary" name="savephoto" type="submit">Upload Photo</button>
        </div>
      </form>
    </div>
  </div>
</div>
