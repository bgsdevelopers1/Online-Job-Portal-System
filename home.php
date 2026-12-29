<?php
$mydb->setQuery("SELECT COUNT(*) AS cnt FROM tbljob");
$jobCount = (int)($mydb->loadSingleResult()->cnt ?? 0);

$mydb->setQuery("SELECT COUNT(*) AS cnt FROM tblapplicants");
$memberCount = (int)($mydb->loadSingleResult()->cnt ?? 0);

$mydb->setQuery("SELECT COUNT(*) AS cnt FROM tblattachmentfile");
$resumeCount = (int)($mydb->loadSingleResult()->cnt ?? 0);

$mydb->setQuery("SELECT COUNT(*) AS cnt FROM tblcompany");
$companyCount = (int)($mydb->loadSingleResult()->cnt ?? 0);

$mydb->setQuery("SELECT c.CATEGORY, COUNT(j.JOBID) AS JOB_COUNT FROM tblcategory c LEFT JOIN tbljob j ON c.CATEGORY = j.CATEGORY GROUP BY c.CATEGORYID, c.CATEGORY ORDER BY JOB_COUNT DESC, c.CATEGORY ASC");
$categories = $mydb->loadResultList();

$mydb->setQuery("SELECT j.*, c.COMPANYNAME, c.COMPANYADDRESS FROM tbljob j INNER JOIN tblcompany c ON j.COMPANYID = c.COMPANYID ORDER BY j.DATEPOSTED DESC, j.JOBID DESC LIMIT 10");
$recentJobs = $mydb->loadResultList();
?>

    <div class="hero-wrap js-fullheight" style="background-image: url('<?php echo e(web_root); ?>plugins/jobportal/images/bg_2.jpg');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-center justify-content-start" data-scrollax-parent="true">
          <div class="col-xl-10 ftco-animate mb-5 pb-5" data-scrollax=" properties: { translateY: '70%' }">
            <p class="mb-4 mt-5 pt-5" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">We have <span class="number" data-number="<?php echo $jobCount; ?>"><?php echo $jobCount; ?></span> active job offers waiting for you!</p>
            <h1 class="mb-5" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">Your Dream <br><span>Job is Waiting</span></h1>

            <div class="ftco-search">
              <div class="row">
                <div class="col-md-12 nav-link-wrap">
                  <div class="nav nav-pills text-center" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                    <a class="nav-link active mr-md-1" id="v-pills-1-tab" data-toggle="pill" href="#v-pills-1" role="tab" aria-controls="v-pills-1" aria-selected="true">Find a Job</a>
                  </div>
                </div>
                <div class="col-md-12 tab-wrap">
                  <div class="tab-content p-4" id="v-pills-tabContent">
                    <div class="tab-pane fade show active" id="v-pills-1" role="tabpanel" aria-labelledby="v-pills-1-tab">
                      <form class="search-job" action="<?php echo e(web_root); ?>index.php?q=result&amp;searchfor=advancesearch" method="POST">
                        <div class="row">
                          <div class="col-md">
                            <div class="form-group">
                              <div class="form-field">
                                <div class="icon"><span class="icon-briefcase"></span></div>
                                <input type="text" name="SEARCH" class="form-control" placeholder="eg. Developer, Analyst">
                              </div>
                            </div>
                          </div>
                          <div class="col-md">
                            <div class="form-group">
                              <div class="form-field">
                                <div class="select-wrap">
                                  <div class="icon"><span class="ion-ios-arrow-down"></span></div>
                                  <select name="CATEGORY" class="form-control">
                                    <option value="">Category</option>
                                    <?php
                                      $mydb->setQuery("SELECT * FROM tblcategory ORDER BY CATEGORY ASC");
                                      $res = $mydb->loadResultList();
                                      foreach ($res as $row) {
                                        echo '<option value="' . e($row->CATEGORY) . '">' . e($row->CATEGORY) . '</option>';
                                      }
                                    ?>
                                  </select>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="col-md">
                            <div class="form-group">
                              <div class="form-field">
                                <div class="icon"><span class="icon-map-marker"></span></div>
                                 <select name="COMPANY" class="form-control">
                                    <option value="">Company</option>
                                   <?php
                                      $mydb->setQuery("SELECT * FROM tblcompany ORDER BY COMPANYNAME ASC");
                                      $res = $mydb->loadResultList();
                                      foreach ($res as $row) {
                                        echo '<option value="' . e($row->COMPANYNAME) . '">' . e($row->COMPANYNAME) . '</option>';
                                      }
                                    ?>
                                  </select>
                              </div>
                            </div>
                          </div>
                          <div class="col-md">
                            <div class="form-group">
                              <div class="form-field">
                                <input type="submit" value="Search" class="form-control btn btn-primary">
                              </div>
                            </div>
                          </div>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <section class="ftco-section services-section bg-light">
      <div class="container">
        <div class="row d-flex">
          <div class="col-md-3 d-flex align-self-stretch ftco-animate">
            <div class="media block-6 services d-block">
              <div class="icon"><span class="flaticon-resume"></span></div>
              <div class="media-body">
                <h3 class="heading mb-3">Search Curated Jobs</h3>
                <p>Explore verified roles across technology, finance, design, and operations.</p>
              </div>
            </div>
          </div>
          <div class="col-md-3 d-flex align-self-stretch ftco-animate">
            <div class="media block-6 services d-block">
              <div class="icon"><span class="flaticon-collaboration"></span></div>
              <div class="media-body">
                <h3 class="heading mb-3">Easy To Manage Jobs</h3>
                <p>Track your submitted applications, interview feedback, and status updates in real time.</p>
              </div>
            </div>
          </div>
          <div class="col-md-3 d-flex align-self-stretch ftco-animate">
            <div class="media block-6 services d-block">
              <div class="icon"><span class="flaticon-promotions"></span></div>
              <div class="media-body">
                <h3 class="heading mb-3">Top Careers</h3>
                <p>Connect directly with growing companies hiring full-time, hybrid, and remote talent.</p>
              </div>
            </div>
          </div>
          <div class="col-md-3 d-flex align-self-stretch ftco-animate">
            <div class="media block-6 services d-block">
              <div class="icon"><span class="flaticon-employee"></span></div>
              <div class="media-body">
                <h3 class="heading mb-3">Direct Applications</h3>
                <p>Upload your resume once and apply smoothly with instant confirmation.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="ftco-section ftco-counter">
      <div class="container">
        <div class="row justify-content-center mb-5 pb-3">
          <div class="col-md-7 heading-section text-center ftco-animate">
            <span class="subheading">Categories waiting for you</span>
            <h2 class="mb-4"><span>Current</span> Job Categories</h2>
          </div>
        </div>
        <div class="row">
          <?php
          $chunks = !empty($categories) ? array_chunk($categories, (int)ceil(count($categories) / 4) ?: 1) : [];
          foreach ($chunks as $chunk) {
              echo '<div class="col-md-3 ftco-animate"><ul class="category">';
              foreach ($chunk as $cat) {
                  $catUrl = web_root . 'index.php?q=category&search=' . urlencode((string)$cat->CATEGORY);
                  echo '<li><a href="' . e($catUrl) . '">' . e($cat->CATEGORY) . ' <span class="number" data-number="' . (int)$cat->JOB_COUNT . '">' . (int)$cat->JOB_COUNT . '</span></a></li>';
              }
              echo '</ul></div>';
          }
          ?>
        </div>
      </div>
    </section>

    <section class="ftco-section bg-light">
      <div class="container">
        <div class="row justify-content-center mb-5 pb-3">
          <div class="col-md-7 heading-section text-center ftco-animate">
            <span class="subheading">Recently Added Jobs</span>
            <h2 class="mb-4"><span>Recent</span> Jobs</h2>
          </div>
        </div>
        <div class="row">
          <?php if (empty($recentJobs)): ?>
            <div class="col-md-12 text-center"><p>No job vacancies posted yet.</p></div>
          <?php else: ?>
            <?php foreach ($recentJobs as $job): ?>
              <div class="col-md-12 ftco-animate">
                <div class="job-post-item bg-white p-4 d-block d-md-flex align-items-center">
                  <div class="mb-4 mb-md-0 mr-5">
                    <div class="job-post-item-header d-flex align-items-center">
                      <h2 class="mr-3 text-black h3"><a href="<?php echo e(web_root . 'index.php?q=viewjob&search=' . (int)$job->JOBID); ?>" style="color:#000;"><?php echo e($job->OCCUPATIONTITLE); ?></a></h2>
                      <div class="badge-wrap">
                        <span class="bg-primary text-white badge py-2 px-3"><?php echo e($job->CATEGORY); ?></span>
                      </div>
                    </div>
                    <div class="job-post-item-body d-block d-md-flex">
                      <div class="mr-3"><span class="icon-layers"></span> <a href="<?php echo e(web_root . 'index.php?q=hiring&search=' . urlencode((string)$job->COMPANYNAME)); ?>"><?php echo e($job->COMPANYNAME); ?></a></div>
                      <div class="mr-3"><span class="icon-my_location"></span> <span><?php echo e($job->COMPANYADDRESS); ?></span></div>
                      <div><span class="icon-clock-o"></span> <span><?php echo e($job->DURATION_EMPLOYEMENT); ?></span></div>
                    </div>
                  </div>

                  <div class="ml-auto d-flex">
                    <a href="<?php echo e(web_root . 'index.php?q=viewjob&search=' . (int)$job->JOBID); ?>" class="btn btn-outline-primary py-2 mr-2">Details</a>
                    <a href="<?php echo e(web_root . 'index.php?q=apply&job=' . (int)$job->JOBID . '&view=personalinfo'); ?>" class="btn btn-primary py-2 mr-1">Apply Job</a>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
        <div class="row mt-4">
          <div class="col text-center">
            <a href="<?php echo e(web_root); ?>index.php?q=hiring" class="btn btn-primary py-3 px-4">Browse All Hiring Jobs</a>
          </div>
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

    <section class="ftco-section testimony-section">
      <div class="container">
        <div class="row justify-content-center mb-5 pb-3">
          <div class="col-md-7 text-center heading-section ftco-animate">
            <span class="subheading">Testimonial</span>
            <h2 class="mb-4"><span>Happy</span> Clients</h2>
          </div>
        </div>
        <div class="row ftco-animate">
          <div class="col-md-12">
            <div class="carousel-testimony owl-carousel ftco-owl">
              <div class="item">
                <div class="testimony-wrap py-4 pb-5">
                  <div class="user-img mb-4" style="background-image: url(<?php echo e(web_root); ?>plugins/jobportal/images/person_1.jpg)">
                    <span class="quote d-flex align-items-center justify-content-center">
                      <i class="icon-quote-left"></i>
                    </span>
                  </div>
                  <div class="text">
                    <p class="mb-4">We hired three engineers through JobPortal in under two weeks. Candidate profiles and resumes were well organized.</p>
                    <p class="name">Ananya Nair</p>
                    <span class="position">Engineering Manager</span>
                  </div>
                </div>
              </div>
              <div class="item">
                <div class="testimony-wrap py-4 pb-5">
                  <div class="user-img mb-4" style="background-image: url(<?php echo e(web_root); ?>plugins/jobportal/images/person_2.jpg)">
                    <span class="quote d-flex align-items-center justify-content-center">
                      <i class="icon-quote-left"></i>
                    </span>
                  </div>
                  <div class="text">
                    <p class="mb-4">Applying took less than two minutes and I received interview updates straight inside my applicant dashboard.</p>
                    <p class="name">Vikram Kulkarni</p>
                    <span class="position">Product Designer</span>
                  </div>
                </div>
              </div>
              <div class="item">
                <div class="testimony-wrap py-4 pb-5">
                  <div class="user-img mb-4" style="background-image: url(<?php echo e(web_root); ?>plugins/jobportal/images/person_3.jpg)">
                    <span class="quote d-flex align-items-center justify-content-center">
                      <i class="icon-quote-left"></i>
                    </span>
                  </div>
                  <div class="text">
                    <p class="mb-4">Clean search filters by category and company made finding relevant finance roles effortless.</p>
                    <p class="name">Meera Joshi</p>
                    <span class="position">Financial Analyst</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="ftco-section bg-light">
      <div class="container">
        <div class="row justify-content-center mb-5 pb-3">
          <div class="col-md-7 heading-section text-center ftco-animate">
            <span class="subheading">Career Insights</span>
            <h2><span>Hiring</span> Resources</h2>
          </div>
        </div>
        <div class="row d-flex">
          <div class="col-md-3 d-flex ftco-animate">
            <div class="blog-entry align-self-stretch">
              <a href="<?php echo e(web_root); ?>index.php?q=hiring" class="block-20" style="background-image: url('<?php echo e(web_root); ?>plugins/jobportal/images/image_1.jpg');"></a>
              <div class="text mt-3">
                <div class="meta mb-2">
                  <div><span>Dec 2026</span></div>
                  <div><span>Careers</span></div>
                </div>
                <h3 class="heading"><a href="<?php echo e(web_root); ?>index.php?q=hiring">Crafting a Resume That Passes Technical Screening</a></h3>
                <p>Highlight measurable impact, core technologies, and clean project outcomes in your CV.</p>
              </div>
            </div>
          </div>
          <div class="col-md-3 d-flex ftco-animate">
            <div class="blog-entry align-self-stretch">
              <a href="<?php echo e(web_root); ?>index.php?q=company" class="block-20" style="background-image: url('<?php echo e(web_root); ?>plugins/jobportal/images/image_2.jpg');"></a>
              <div class="text mt-3">
                <div class="meta mb-2">
                  <div><span>Dec 2026</span></div>
                  <div><span>Employers</span></div>
                </div>
                <h3 class="heading"><a href="<?php echo e(web_root); ?>index.php?q=company">Top Companies Actively Hiring This Quarter</a></h3>
                <p>Explore verified partner companies across cloud engineering, design, and analytics.</p>
              </div>
            </div>
          </div>
          <div class="col-md-3 d-flex ftco-animate">
            <div class="blog-entry align-self-stretch">
              <a href="<?php echo e(web_root); ?>index.php?q=advancesearch" class="block-20" style="background-image: url('<?php echo e(web_root); ?>plugins/jobportal/images/image_3.jpg');"></a>
              <div class="text mt-3">
                <div class="meta mb-2">
                  <div><span>Dec 2026</span></div>
                  <div><span>Search</span></div>
                </div>
                <h3 class="heading"><a href="<?php echo e(web_root); ?>index.php?q=advancesearch">Using Advance Search to Target Your Next Role</a></h3>
                <p>Filter open vacancies by company, job function, and keywords in seconds.</p>
              </div>
            </div>
          </div>
          <div class="col-md-3 d-flex ftco-animate">
            <div class="blog-entry align-self-stretch">
              <a href="<?php echo e(web_root); ?>index.php?q=register" class="block-20" style="background-image: url('<?php echo e(web_root); ?>plugins/jobportal/images/image_4.jpg');"></a>
              <div class="text mt-3">
                <div class="meta mb-2">
                  <div><span>Dec 2026</span></div>
                  <div><span>Onboarding</span></div>
                </div>
                <h3 class="heading"><a href="<?php echo e(web_root); ?>index.php?q=register">Create Your Applicant Profile &amp; Track Status</a></h3>
                <p>Register once to manage applications, receive recruiter feedback, and update your profile.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
