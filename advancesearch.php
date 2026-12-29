<section class="ftco-section bg-light" style="padding-top:120px;min-height:520px;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8 bg-white p-4 shadow-sm">
        <h3 class="mb-4">Advance Job Search</h3>
        <form action="<?php echo e(web_root); ?>index.php?q=result&amp;searchfor=advancesearch" method="POST">
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Keyword</label>
            <div class="col-sm-9">
              <input class="form-control" type="text" name="SEARCH" placeholder="Job title, skills, or description">
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Company</label>
            <div class="col-sm-9">
              <select class="form-control" name="COMPANY">
                <option value="">All</option>
                <?php
                  $mydb->setQuery('SELECT * FROM tblcompany ORDER BY COMPANYNAME ASC');
                  foreach ($mydb->loadResultList() as $row) {
                      echo '<option value="' . e($row->COMPANYNAME) . '">' . e($row->COMPANYNAME) . '</option>';
                  }
                ?>
              </select>
            </div>
          </div>
          <div class="form-group row">
            <label class="col-sm-3 col-form-label">Function</label>
            <div class="col-sm-9">
              <select class="form-control" name="CATEGORY">
                <option value="">All</option>
                <?php
                  $mydb->setQuery('SELECT * FROM tblcategory ORDER BY CATEGORY ASC');
                  foreach ($mydb->loadResultList() as $row) {
                      echo '<option value="' . e($row->CATEGORY) . '">' . e($row->CATEGORY) . '</option>';
                  }
                ?>
              </select>
            </div>
          </div>
          <div class="form-group row">
            <div class="col-sm-9 offset-sm-3">
              <input type="submit" name="submit" value="Search Jobs" class="btn btn-primary">
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>
