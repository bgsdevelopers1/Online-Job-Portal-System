<?php
$category = isset($_GET['search']) ? trim((string)$_GET['search']) : '';
$mydb->setQuery(
    'SELECT j.*, c.COMPANYNAME, c.COMPANYADDRESS FROM tblcompany c INNER JOIN tbljob j ON c.COMPANYID = j.COMPANYID WHERE j.CATEGORY LIKE ? ORDER BY j.DATEPOSTED DESC, j.JOBID DESC',
    ['%' . $category . '%']
);
$cur = $mydb->loadResultList();
?>
    <div class="hero-wrap js-fullheight" style="background-image: url('<?php echo e(web_root); ?>plugins/jobportal/images/bg_2.jpg');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start" data-scrollax-parent="true">
          <div class="col-md-8 ftco-animate text-center text-md-left mb-5" data-scrollax=" properties: { translateY: '70%' }">
            <p class="breadcrumbs" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }"><span class="mr-3"><a href="<?php echo e(web_root); ?>index.php">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Category</span></p>
            <h1 class="mb-3 bread" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }"><?php echo $category !== '' ? e($category) : 'All Categories'; ?></h1>
          </div>
        </div>
      </div>
    </div>

<section class="ftco-section bg-light">
  <div class="container">
    <div class="row">
      <?php if (empty($cur)): ?>
        <div class="col-md-12 text-center py-4"><h4>No jobs currently listed in this category.</h4></div>
      <?php else: ?>
        <?php foreach ($cur as $result): ?>
          <div class="col-md-12 ftco-animate mb-3">
            <div class="job-post-item bg-white p-4 d-block d-md-flex align-items-center">
              <div class="mb-4 mb-md-0 mr-5">
                <div class="job-post-item-header d-flex align-items-center">
                  <h2 class="mr-3 text-black h3"><a href="<?php echo e(web_root . 'index.php?q=viewjob&search=' . (int)$result->JOBID); ?>" style="color:#000;"><?php echo e($result->OCCUPATIONTITLE); ?></a></h2>
                  <div class="badge-wrap"><span class="bg-primary text-white badge py-2 px-3"><?php echo e($result->CATEGORY); ?></span></div>
                </div>
                <div class="job-post-item-body d-block d-md-flex mb-2">
                  <div class="mr-3"><span class="icon-layers"></span> <?php echo e($result->COMPANYNAME); ?></div>
                  <div class="mr-3"><span class="icon-my_location"></span> <?php echo e($result->COMPANYADDRESS); ?></div>
                  <div><span class="icon-calendar"></span> Posted <?php echo e(date('M d, Y', strtotime((string)$result->DATEPOSTED))); ?></div>
                </div>
                <p class="mb-1 text-muted"><?php echo e($result->JOBDESCRIPTION); ?></p>
              </div>
              <div class="ml-auto d-flex">
                <a href="<?php echo e(web_root . 'index.php?q=apply&job=' . (int)$result->JOBID . '&view=personalinfo'); ?>" class="btn btn-primary py-2 px-3">Apply Now</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>
