  <div class="hero-wrap js-fullheight" style="background-image: url('<?php echo e(web_root); ?>plugins/jobportal/images/bg_2.jpg');" data-stellar-background-ratio="0.5">
      <div class="overlay"></div>
      <div class="container">
        <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start" data-scrollax-parent="true">
          <div class="col-md-8 ftco-animate text-center text-md-left mb-5" data-scrollax=" properties: { translateY: '70%' }">
            <p class="breadcrumbs" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }"><span class="mr-3"><a href="<?php echo e(web_root); ?>index.php">Home <i class="ion-ios-arrow-forward"></i></a></span> <span>Contact</span></p>
            <h1 class="mb-3 bread" data-scrollax="properties: { translateY: '30%', opacity: 1.6 }">Contact Us</h1>
          </div>
        </div>
      </div>
    </div>

    <section class="ftco-section contact-section bg-light">
      <div class="container">
        <?php check_message(); ?>
        <div class="row d-flex mb-5 contact-info">
          <div class="col-md-12 mb-4">
            <h2 class="h3">Contact Information</h2>
          </div>
          <div class="col-md-3">
            <p><span>Address:</span> Bengaluru Tech Park, Outer Ring Road, Bengaluru</p>
          </div>
          <div class="col-md-3">
            <p><span>Phone:</span> <a href="tel:+918041002200">+91 80 4100 2200</a></p>
          </div>
          <div class="col-md-3">
            <p><span>Email:</span> <a href="mailto:support@jobportal.example">support@jobportal.example</a></p>
          </div>
          <div class="col-md-3">
            <p><span>Hours:</span> Mon &ndash; Fri, 9:00 AM &ndash; 6:00 PM</p>
          </div>
        </div>
        <div class="row block-9">
          <div class="col-md-7 order-md-last d-flex">
            <form action="<?php echo e(web_root); ?>process.php?action=contact" method="POST" class="bg-white p-5 contact-form w-100">
              <div class="form-group">
                <input type="text" name="NAME" class="form-control" placeholder="Your Name" required>
              </div>
              <div class="form-group">
                <input type="email" name="EMAIL" class="form-control" placeholder="Your Email" required>
              </div>
              <div class="form-group">
                <input type="text" name="SUBJECT" class="form-control" placeholder="Subject" required>
              </div>
              <div class="form-group">
                <textarea name="MESSAGE" cols="30" rows="6" class="form-control" placeholder="Message" required></textarea>
              </div>
              <div class="form-group">
                <input type="submit" value="Send Message" class="btn btn-primary py-3 px-5">
              </div>
            </form>
          </div>

          <div class="col-md-5 d-flex">
            <div class="bg-white p-5 w-100">
              <h4 class="mb-3">Career &amp; Employer Support</h4>
              <p class="text-muted">Questions about job postings, partner onboarding, or your application status? Send us a message and our team will respond shortly.</p>
              <hr>
              <p class="mb-1"><strong>Employer Desk:</strong> <a href="<?php echo e(web_root); ?>admin/">Post a Job</a></p>
              <p class="mb-0"><strong>Candidates:</strong> <a href="<?php echo e(web_root); ?>index.php?q=register">Create Account</a></p>
            </div>
          </div>
        </div>
      </div>
    </section>
