<!DOCTYPE html>
<html lang="en">
  <head>
    <title><?php echo isset($title) ? e($title) . ' | JobPortal' : 'JobPortal'; ?></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css?family=Nunito+Sans:200,300,400,600,700,800,900&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css?family=Nunito+Sans:200,300,400,600,700,800,900&display=swap" rel="stylesheet"></noscript>

    <link rel="stylesheet" href="<?php echo e(web_root); ?>plugins/jobportal/css/open-iconic-bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo e(web_root); ?>plugins/jobportal/css/animate.css">
    <link rel="stylesheet" href="<?php echo e(web_root); ?>plugins/jobportal/css/owl.carousel.min.css">
    <link rel="stylesheet" href="<?php echo e(web_root); ?>plugins/jobportal/css/owl.theme.default.min.css">
    <link rel="stylesheet" href="<?php echo e(web_root); ?>plugins/jobportal/css/magnific-popup.css">
    <link rel="stylesheet" href="<?php echo e(web_root); ?>plugins/jobportal/css/aos.css">
    <link rel="stylesheet" href="<?php echo e(web_root); ?>plugins/jobportal/css/ionicons.min.css">
    <link rel="stylesheet" href="<?php echo e(web_root); ?>plugins/jobportal/css/bootstrap-datepicker.css">
    <link rel="stylesheet" href="<?php echo e(web_root); ?>plugins/jobportal/css/jquery.timepicker.css">
    <link rel="stylesheet" href="<?php echo e(web_root); ?>plugins/jobportal/css/flaticon.css">
    <link rel="stylesheet" href="<?php echo e(web_root); ?>plugins/jobportal/css/icomoon.css">
    <link rel="stylesheet" href="<?php echo e(web_root); ?>plugins/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?php echo e(web_root); ?>plugins/jobportal/css/style.css">

    <?php
    $notif = 0;
    $msg = 0;
    $appl = null;
    if (isset($_SESSION['APPLICANTID'])) {
        $mydb->setQuery('SELECT COUNT(*) AS COUNTNOTIF FROM tbljob');
        $showNotif = $mydb->loadSingleResult();
        $notif = (int)($showNotif->COUNTNOTIF ?? 0);

        $applicantObj = new Applicants();
        $appl = $applicantObj->single_applicant($_SESSION['APPLICANTID']);

        if ($appl) {
            $mydb->setQuery('SELECT COUNT(*) AS COUNT FROM tbljobregistration WHERE PENDINGAPPLICATION = 0 AND HVIEW = 0 AND APPLICANTID = ?', [$appl->APPLICANTID]);
            $showMsg = $mydb->loadSingleResult();
            $msg = (int)($showMsg->COUNT ?? 0);
        }
    }
    ?>
  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
      <div class="container">
        <a class="navbar-brand" href="<?php echo e(web_root); ?>index.php">Job Portal</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="oi oi-menu"></span> Menu
        </button>

        <div class="collapse navbar-collapse" id="ftco-nav">
          <ul class="navbar-nav ml-auto">
            <li class="nav-item <?php echo !isset($_GET['q']) ? 'active' : ''; ?>"><a href="<?php echo e(web_root); ?>index.php" class="nav-link">Home</a></li>
            <li class="nav-item <?php echo (($_GET['q'] ?? '') === 'company') ? 'active' : ''; ?>"><a class="nav-link" href="<?php echo e(web_root); ?>index.php?q=company">Company</a></li>
            <li class="nav-item <?php echo (($_GET['q'] ?? '') === 'hiring') ? 'active' : ''; ?>"><a class="nav-link" href="<?php echo e(web_root); ?>index.php?q=hiring">Hiring Now</a></li>
            <li class="nav-item <?php echo (($_GET['q'] ?? '') === 'About') ? 'active' : ''; ?>"><a class="nav-link" href="<?php echo e(web_root); ?>index.php?q=About">About Us</a></li>
            <li class="nav-item <?php echo (($_GET['q'] ?? '') === 'Contact') ? 'active' : ''; ?>"><a class="nav-link" href="<?php echo e(web_root); ?>index.php?q=Contact">Contact</a></li>
            <?php if (!isset($_SESSION['APPLICANTID']) || !$appl): ?>
              <li class="nav-item login"><a class="nav-link" data-target="#myModal" data-toggle="modal" href="#myModal"><i class="fa fa-lock"></i> Login</a></li>
              <li class="nav-item <?php echo (($_GET['q'] ?? '') === 'register') ? 'active' : ''; ?>"><a class="nav-link" href="<?php echo e(web_root); ?>index.php?q=register">Register</a></li>
              <li class="nav-item cta mr-md-2"><a href="<?php echo e(web_root); ?>admin/" class="nav-link">Post a Job</a></li>
            <?php else: ?>
              <li class="nav-item"><a class="nav-link" href="<?php echo e(web_root); ?>applicant/"><i class="fa fa-user"></i> Howdy, <?php echo e($appl->FNAME . ' ' . $appl->LNAME); ?></a></li>
              <li class="nav-item"><a class="nav-link" href="<?php echo e(web_root); ?>logout.php"><i class="fa fa-sign-out"></i> Logout</a></li>
            <?php endif; ?>
            <li class="nav-item cta cta-colored"><a href="<?php echo e(web_root); ?>index.php?q=advancesearch" class="nav-link">Want a Job</a></li>
          </ul>
        </div>
      </div>
    </nav>

    <?php
    if (!isset($_SESSION['APPLICANTID'])) {
        include(SITE_ROOT . DS . 'login.php');
    }
    require_once($content);
    ?>

    <section class="ftco-section-parallax">
      <div class="parallax-img d-flex align-items-center">
        <div class="container">
          <div class="row d-flex justify-content-center">
            <div class="col-md-7 text-center heading-section heading-section-white ftco-animate">
              <h2>Subscribe to our Newsletter</h2>
              <p>Get notified when new roles and partner companies open hiring on JobPortal.</p>
              <div class="row d-flex justify-content-center mt-4 mb-4">
                <div class="col-md-8">
                  <form action="<?php echo e(web_root); ?>process.php?action=newsletter" method="POST" class="subscribe-form">
                    <div class="form-group d-flex">
                      <input type="email" name="EMAIL" class="form-control" placeholder="Enter email address" required>
                      <input type="submit" value="Subscribe" class="submit px-3">
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <footer class="ftco-footer ftco-bg-dark ftco-section">
      <div class="container">
        <div class="row mb-5">
          <div class="col-md">
            <div class="ftco-footer-widget mb-4">
              <h2 class="ftco-heading-2">About</h2>
              <p>Connecting talented job seekers with verified employers across technology, design, finance, and operations.</p>
            </div>
          </div>
          <div class="col-md">
            <div class="ftco-footer-widget mb-4">
              <h2 class="ftco-heading-2">Employers</h2>
              <ul class="list-unstyled">
                <li><a href="<?php echo e(web_root); ?>admin/" class="py-2 d-block">Employer Portal</a></li>
                <li><a href="<?php echo e(web_root); ?>admin/vacancy/" class="py-2 d-block">Post a Job</a></li>
                <li><a href="<?php echo e(web_root); ?>index.php?q=company" class="py-2 d-block">Partner Companies</a></li>
                <li><a href="<?php echo e(web_root); ?>index.php?q=About" class="py-2 d-block">About Us</a></li>
              </ul>
            </div>
          </div>
          <div class="col-md">
            <div class="ftco-footer-widget mb-4 ml-md-4">
              <h2 class="ftco-heading-2">Job Seekers</h2>
              <ul class="list-unstyled">
                <li><a href="<?php echo e(web_root); ?>index.php?q=register" class="py-2 d-block">Register</a></li>
                <li><a href="<?php echo e(web_root); ?>index.php?q=hiring" class="py-2 d-block">Hiring Now</a></li>
                <li><a href="<?php echo e(web_root); ?>index.php?q=advancesearch" class="py-2 d-block">Advance Search</a></li>
                <li><a href="<?php echo e(web_root); ?>index.php?q=search-company" class="py-2 d-block">Search by Company</a></li>
              </ul>
            </div>
          </div>
          <div class="col-md">
            <div class="ftco-footer-widget mb-4">
              <h2 class="ftco-heading-2">Have Questions?</h2>
              <div class="block-23 mb-3">
                <ul>
                  <li><span class="icon icon-map-marker"></span><span class="text">Bengaluru Tech Park, Outer Ring Road, Bengaluru</span></li>
                  <li><a href="tel:+918041002200"><span class="icon icon-phone"></span><span class="text">+91 80 4100 2200</span></a></li>
                  <li><a href="<?php echo e(web_root); ?>index.php?q=Contact"><span class="icon icon-envelope"></span><span class="text">support@jobportal.example</span></a></li>
                </ul>
              </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12 text-center">
            <p>Copyright &copy; <?php echo date('Y'); ?> Online Job Portal System. All rights reserved.</p>
          </div>
        </div>
      </div>
    </footer>

    <!-- loader -->
    <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px"><circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/><circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00"/></svg></div>

    <script>
      (function() {
        function hideLoader() {
          var el = document.getElementById('ftco-loader');
          if (el) { el.classList.remove('show'); }
        }
        document.addEventListener('DOMContentLoaded', function() { setTimeout(hideLoader, 150); });
        window.addEventListener('load', hideLoader);
        setTimeout(hideLoader, 1500);
      })();
    </script>

    <script src="<?php echo e(web_root); ?>plugins/jobportal/js/jquery.min.js"></script>
    <script src="<?php echo e(web_root); ?>plugins/jobportal/js/jquery-migrate-3.0.1.min.js"></script>
    <script src="<?php echo e(web_root); ?>plugins/jobportal/js/popper.min.js"></script>
    <script src="<?php echo e(web_root); ?>plugins/jobportal/js/bootstrap.min.js"></script>
    <script src="<?php echo e(web_root); ?>plugins/jobportal/js/jquery.easing.1.3.js"></script>
    <script src="<?php echo e(web_root); ?>plugins/jobportal/js/jquery.waypoints.min.js"></script>
    <script src="<?php echo e(web_root); ?>plugins/jobportal/js/jquery.stellar.min.js"></script>
    <script src="<?php echo e(web_root); ?>plugins/jobportal/js/owl.carousel.min.js"></script>
    <script src="<?php echo e(web_root); ?>plugins/jobportal/js/jquery.magnific-popup.min.js"></script>
    <script src="<?php echo e(web_root); ?>plugins/jobportal/js/aos.js"></script>
    <script src="<?php echo e(web_root); ?>plugins/jobportal/js/jquery.animateNumber.min.js"></script>
    <script src="<?php echo e(web_root); ?>plugins/jobportal/js/bootstrap-datepicker.js"></script>
    <script src="<?php echo e(web_root); ?>plugins/jobportal/js/scrollax.min.js"></script>
    <script src="<?php echo e(web_root); ?>plugins/jobportal/js/main.js"></script>
    <script type="text/javascript">
      $(function () {
        if ($.fn.DataTable && $('#dash-table').length) {
          $('#dash-table').DataTable();
        }
        if ($.fn.datepicker && $('.date_picker').length) {
          $('.date_picker').datepicker({ format: 'mm/dd/yyyy', autoclose: true, todayHighlight: true });
        }

        function submitApplicantLogin() {
          var username = $('#user_email').val() || '';
          var pass = $('#user_pass').val() || '';
          var $err = $('#loginerrormessage');

          if ($.trim(username) === '' || $.trim(pass) === '') {
            $err.css({ background: '#dc3545', color: '#fff', padding: '8px 12px' }).text('Please enter both username and password.').fadeIn();
            return;
          }

          $.ajax({
            type: 'POST',
            url: <?php echo json_encode(web_root . 'process.php?action=login'); ?>,
            dataType: 'json',
            headers: { 'Accept': 'application/json' },
            data: { USERNAME: username, PASS: pass },
            success: function (res) {
              if (res && res.ok && res.redirect) {
                window.location.href = res.redirect;
              } else {
                $err.css({ background: '#dc3545', color: '#fff', padding: '8px 12px' }).text((res && res.message) ? res.message : 'Login failed.').fadeIn();
              }
            },
            error: function () {
              $err.css({ background: '#dc3545', color: '#fff', padding: '8px 12px' }).text('Unable to sign in right now. Please try again.').fadeIn();
            }
          });
        }

        $('#btnlogin').on('click', submitApplicantLogin);
        $('#user_pass').on('keypress', function (e) {
          if (e.which === 13) { submitApplicantLogin(); }
        });
      });
    </script>
  </body>
</html>
