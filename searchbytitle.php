<section class="ftco-section bg-light" style="padding-top:120px;min-height:520px;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8 bg-white p-4 shadow-sm">
        <h3 class="mb-4">Search by Job Title</h3>
        <form action="<?php echo e(web_root); ?>index.php?q=result&amp;searchfor=bytitle" method="POST">
          <div class="input-group">
            <input type="text" name="SEARCH" class="form-control" placeholder="Search by Job Title" required>
            <div class="input-group-append">
              <button class="btn btn-primary" type="submit">Search</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>
