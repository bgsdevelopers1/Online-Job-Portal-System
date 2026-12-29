<?php
$mydb->setQuery('SELECT COUNT(*) AS cnt FROM tbljob');
$jobCount = (int)($mydb->loadSingleResult()->cnt ?? 0);
$mydb->setQuery('SELECT COUNT(*) AS cnt FROM tblapplicants');
$memberCount = (int)($mydb->loadSingleResult()->cnt ?? 0);
$mydb->setQuery('SELECT COUNT(*) AS cnt FROM tblattachmentfile');
$resumeCount = (int)($mydb->loadSingleResult()->cnt ?? 0);
$mydb->setQuery('SELECT COUNT(*) AS cnt FROM tblcompany');
$companyCount = (int)($mydb->loadSingleResult()->cnt ?? 0);
?>
   <div class="hero-wrap js-fullheight" style="background-image: url('<?php echo e(web_root); ?>plugins/jobportal/images/bg_2.jpg');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start" data-scrollax-parent="true">
          <div class="col-md-8 ftco-animate text-center text-md-left mb-5" data-scrollax=" properties: { translateY: '70%' }">
            <p class="breadcrumbs" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }"><span class="mr-3"><a href="<?php echo e(web_root); ?>index.php">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>About</span></p>
            <h1 class="mb-3 bread" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">About Us</h1>
          </div>
        </div>
      </div>
    </div>

 <section class="ftco-about d-md-flex">
      <div class="one-half img" style="background-image: url(<?php echo e(web_root); ?>plugins/jobportal/images/about.jpg);"></div>
      <div class="one-half ftco-animate">
        <div class="heading-section ftco-animate ">
          <h2 class="mb-4"><span>We Are The Job Portal Agency</span></h2>
        </div>
        <div>
          <p>JobPortal connects skilled professionals with forward-thinking employers. Candidates can explore curated job vacancies, submit resumes online, and receive real-time interview status updates while employers manage openings and applications in one streamlined dashboard.</p>
        </div>
      </div>
    </section>

    <section class="ftco-section ftco-counter img" id="section-counter" style="background-image: url(<?php echo e(web_root); ?>plugins/jobportal/images/bg_1.jpg);" data-stellar-background-ratio="0.5">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-md-10">
            <div class="row">
              <div class="col-md-3 d-flex justify-content-center counter-wrap ftco-animate">
                <div class="block-18 text-center">
                  <div class="text">
                    <strong class="number" data-number="<?php echo $jobCount; ?>"><?php echo $jobCount; ?></strong>
                    <span>Jobs</span>
                  </div>
                </div>
              </div>
              <div class="col-md-3 d-flex justify-content-center counter-wrap ftco-animate">
                <div class="block-18 text-center">
                  <div class="text">
                    <strong class="number" data-number="<?php echo $memberCount; ?>"><?php echo $memberCount; ?></strong>
                    <span>Members</span>
                  </div>
                </div>
              </div>
              <div class="col-md-3 d-flex justify-content-center counter-wrap ftco-animate">
                <div class="block-18 text-center">
                  <div class="text">
                    <strong class="number" data-number="<?php echo $resumeCount; ?>"><?php echo $resumeCount; ?></strong>
                    <span>Resumes</span>
                  </div>
                </div>
              </div>
              <div class="col-md-3 d-flex justify-content-center counter-wrap ftco-animate">
                <div class="block-18 text-center">
                  <div class="text">
                    <strong class="number" data-number="<?php echo $companyCount; ?>"><?php echo $companyCount; ?></strong>
                    <span>Companies</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
