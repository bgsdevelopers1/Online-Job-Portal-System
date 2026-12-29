    <div class="hero-wrap js-fullheight" style="background-image: url('<?php echo e(web_root); ?>plugins/jobportal/images/bg_2.jpg');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start" data-scrollax-parent="true">
          <div class="col-md-8 ftco-animate text-center text-md-left mb-5" data-scrollax=" properties: { translateY: '70%' }">
            <p class="breadcrumbs" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }"><span class="mr-3"><a href="<?php echo e(web_root); ?>index.php">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Company</span></p>
            <h1 class="mb-3 bread" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">Partner Companies</h1>
          </div>
        </div>
      </div>
    </div>

    <section class="ftco-section bg-light">
      <div class="container">
        <div class="row d-flex">
          <?php
            $mydb->setQuery('SELECT c.*, COUNT(j.JOBID) AS OPEN_JOBS FROM tblcompany c LEFT JOIN tbljob j ON c.COMPANYID = j.COMPANYID GROUP BY c.COMPANYID ORDER BY c.COMPANYNAME ASC');
            $comp = $mydb->loadResultList();
            $idx = 0;
            foreach ($comp as $company):
              $idx++;
              $imgNum = (($idx - 1) % 8) + 1;
              $hiringUrl = web_root . 'index.php?q=hiring&search=' . urlencode((string)$company->COMPANYNAME);
          ?>
            <div class="col-md-4 d-flex ftco-animate">
              <div class="blog-entry align-self-stretch w-100 bg-white p-3">
                <a href="<?php echo e($hiringUrl); ?>" class="block-20" style="background-image: url('<?php echo e(web_root . 'plugins/jobportal/images/image_' . $imgNum . '.jpg'); ?>');"></a>
                <div class="text mt-3">
                  <div class="meta mb-2">
                    <div><span><?php echo (int)$company->OPEN_JOBS; ?> Open Role<?php echo ((int)$company->OPEN_JOBS === 1 ? '' : 's'); ?></span></div>
                    <div><span><?php echo e($company->COMPANYSTATUS ?: 'Active'); ?></span></div>
                  </div>
                  <h3 class="heading"><a href="<?php echo e($hiringUrl); ?>"><?php echo e($company->COMPANYNAME); ?></a></h3>
                  <p class="mb-1"><strong>Address:</strong> <?php echo e($company->COMPANYADDRESS); ?></p>
                  <p class="mb-2"><strong>Contact:</strong> <?php echo e($company->COMPANYCONTACTNO); ?></p>
                  <?php if (!empty($company->COMPANYMISSION)): ?>
                    <p class="text-muted small mb-0"><?php echo e($company->COMPANYMISSION); ?></p>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
