<?php
$searchfor = (isset($_GET['searchfor']) && $_GET['searchfor'] !== '') ? (string)$_GET['searchfor'] : '';
$search = trim((string)($_POST['SEARCH'] ?? $_GET['SEARCH'] ?? ''));
$company = trim((string)($_POST['COMPANY'] ?? $_GET['COMPANY'] ?? ''));
$category = trim((string)($_POST['CATEGORY'] ?? $_GET['CATEGORY'] ?? ''));

$sql = 'SELECT j.*, c.COMPANYNAME, c.COMPANYADDRESS FROM tbljob j INNER JOIN tblcompany c ON j.COMPANYID = c.COMPANYID WHERE c.COMPANYNAME LIKE ? AND j.CATEGORY LIKE ? AND (j.OCCUPATIONTITLE LIKE ? OR j.JOBDESCRIPTION LIKE ? OR j.QUALIFICATION_WORKEXPERIENCE LIKE ?) ORDER BY j.DATEPOSTED DESC, j.JOBID DESC';
$searchLike = '%' . $search . '%';
$mydb->setQuery($sql, ['%' . $company . '%', '%' . $category . '%', $searchLike, $searchLike, $searchLike]);
$res = $mydb->loadResultList();
?>

  <div class="hero-wrap js-fullheight" style="background-image: url('<?php echo e(web_root); ?>plugins/jobportal/images/bg_2.jpg');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start" data-scrollax-parent="true">
          <div class="col-md-8 ftco-animate text-center text-md-left mb-5" data-scrollax=" properties: { translateY: '70%' }">
            <p class="breadcrumbs" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }"><span class="mr-3"><a href="<?php echo e(web_root); ?>index.php">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Search Results</span></p>
            <h1 class="mb-3 bread" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">Job Search Results</h1>
          </div>
        </div>
      </div>
    </div>

<section class="ftco-section bg-light">
  <div class="container">
    <div class="row mb-4">
      <div class="col-md-12">
        <p class="text-muted">
          Keyword: <strong><?php echo e($search !== '' ? $search : 'All'); ?></strong> |
          Company: <strong><?php echo e($company !== '' ? $company : 'All'); ?></strong> |
          Category: <strong><?php echo e($category !== '' ? $category : 'All'); ?></strong>
        </p>
      </div>
    </div>
    <div class="row">
      <?php if (empty($res)): ?>
        <div class="col-md-12">
          <div class="alert alert-info">No matching job vacancies found. <a href="<?php echo e(web_root); ?>index.php?q=hiring">View all jobs</a>.</div>
        </div>
      <?php else: ?>
        <?php foreach ($res as $row): ?>
          <div class="col-md-12 ftco-animate">
            <div class="job-post-item bg-white p-4 d-block d-md-flex align-items-center">
              <div class="mb-4 mb-md-0 mr-5">
                <div class="job-post-item-header d-flex align-items-center">
                  <h2 class="mr-3 text-black h3"><a href="<?php echo e(web_root . 'index.php?q=viewjob&search=' . (int)$row->JOBID); ?>" style="color:#000;"><?php echo e($row->OCCUPATIONTITLE); ?></a></h2>
                  <div class="badge-wrap"><span class="bg-primary text-white badge py-2 px-3"><?php echo e($row->CATEGORY); ?></span></div>
                </div>
                <div class="job-post-item-body d-block d-md-flex">
                  <div class="mr-3"><span class="icon-layers"></span> <a href="<?php echo e(web_root . 'index.php?q=hiring&search=' . urlencode((string)$row->COMPANYNAME)); ?>"><?php echo e($row->COMPANYNAME); ?></a></div>
                  <div><span class="icon-my_location"></span> <span><?php echo e($row->COMPANYADDRESS); ?></span></div>
                </div>
              </div>
              <div class="ml-auto d-flex">
                <a href="<?php echo e(web_root . 'index.php?q=viewjob&search=' . (int)$row->JOBID); ?>" class="btn btn-outline-primary py-2 mr-2">Details</a>
                <a href="<?php echo e(web_root . 'index.php?q=apply&job=' . (int)$row->JOBID . '&view=personalinfo'); ?>" class="btn btn-primary py-2 mr-1">Apply Job</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>
