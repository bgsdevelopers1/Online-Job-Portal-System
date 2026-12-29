<?php
require_admin();
$jobid = (int)($_GET['id'] ?? 0);
$job = new Jobs();
$res = $job->single_job($jobid);
if (!$res) {
    echo '<div class="alert alert-warning">Vacancy not found. <a href="index.php">Back</a></div>';
    return;
}
?>
<form class="form-horizontal span6" action="controller.php?action=edit" method="POST">
  <div class="row">
    <div class="col-lg-12">
      <h1 class="page-header">Update Job Vacancy</h1>
    </div>
  </div>
  <input type="hidden" name="JOBID" value="<?php echo (int)$res->JOBID; ?>">
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="COMPANYID">Company Name:</label>
      <div class="col-md-8">
        <select class="form-control input-sm" id="COMPANYID" name="COMPANYID" required>
          <?php
          $mydb->setQuery('SELECT * FROM tblcompany ORDER BY COMPANYNAME ASC');
          foreach ($mydb->loadResultList() as $row) {
              $sel = ((int)$row->COMPANYID === (int)$res->COMPANYID) ? 'selected' : '';
              echo '<option ' . $sel . ' value="' . (int)$row->COMPANYID . '">' . e($row->COMPANYNAME) . '</option>';
          }
          ?>
        </select>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="CATEGORY">Category:</label>
      <div class="col-md-8">
        <select class="form-control input-sm" id="CATEGORY" name="CATEGORY" required>
          <?php
          $mydb->setQuery('SELECT * FROM tblcategory ORDER BY CATEGORY ASC');
          foreach ($mydb->loadResultList() as $row) {
              $sel = ($row->CATEGORY === $res->CATEGORY) ? 'selected' : '';
              echo '<option ' . $sel . ' value="' . e($row->CATEGORY) . '">' . e($row->CATEGORY) . '</option>';
          }
          ?>
        </select>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="OCCUPATIONTITLE">Occupation Title:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="OCCUPATIONTITLE" name="OCCUPATIONTITLE" value="<?php echo e($res->OCCUPATIONTITLE); ?>" required>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="REQ_NO_EMPLOYEES">Required no. of Employees:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="REQ_NO_EMPLOYEES" name="REQ_NO_EMPLOYEES" type="number" min="1" value="<?php echo (int)$res->REQ_NO_EMPLOYEES; ?>" required>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="SALARIES">Salary:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="SALARIES" name="SALARIES" type="number" min="0" step="0.01" value="<?php echo e($res->SALARIES); ?>" required>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="DURATION_EMPLOYEMENT">Duration of Employment:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="DURATION_EMPLOYEMENT" name="DURATION_EMPLOYEMENT" value="<?php echo e($res->DURATION_EMPLOYEMENT); ?>">
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="QUALIFICATION_WORKEXPERIENCE">Qualification / Work Experience:</label>
      <div class="col-md-8">
        <textarea class="form-control input-sm" id="QUALIFICATION_WORKEXPERIENCE" name="QUALIFICATION_WORKEXPERIENCE"><?php echo e($res->QUALIFICATION_WORKEXPERIENCE); ?></textarea>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="JOBDESCRIPTION">Job Description:</label>
      <div class="col-md-8">
        <textarea class="form-control input-sm" id="JOBDESCRIPTION" name="JOBDESCRIPTION"><?php echo e($res->JOBDESCRIPTION); ?></textarea>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="PREFEREDSEX">Preferred Sex:</label>
      <div class="col-md-8">
        <select class="form-control input-sm" id="PREFEREDSEX" name="PREFEREDSEX">
          <option value="Male/Female" <?php echo ($res->PREFEREDSEX === 'Male/Female') ? 'selected' : ''; ?>>Male/Female</option>
          <option value="Male" <?php echo ($res->PREFEREDSEX === 'Male') ? 'selected' : ''; ?>>Male</option>
          <option value="Female" <?php echo ($res->PREFEREDSEX === 'Female') ? 'selected' : ''; ?>>Female</option>
        </select>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="SECTOR_VACANCY">Sector of Vacancy:</label>
      <div class="col-md-8">
        <textarea class="form-control input-sm" id="SECTOR_VACANCY" name="SECTOR_VACANCY"><?php echo e($res->SECTOR_VACANCY); ?></textarea>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="JOBSTATUS">Status:</label>
      <div class="col-md-8">
        <select class="form-control input-sm" id="JOBSTATUS" name="JOBSTATUS">
          <option value="Open" <?php echo ($res->JOBSTATUS === 'Open' || $res->JOBSTATUS === '') ? 'selected' : ''; ?>>Open</option>
          <option value="Closed" <?php echo ($res->JOBSTATUS === 'Closed') ? 'selected' : ''; ?>>Closed</option>
          <option value="Draft" <?php echo ($res->JOBSTATUS === 'Draft') ? 'selected' : ''; ?>>Draft</option>
        </select>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <div class="col-md-offset-4 col-md-8">
        <button class="btn btn-primary btn-sm" name="save" type="submit"><span class="fa fa-save fw-fa"></span> Save</button>
        <a href="index.php" class="btn btn-default btn-sm">Cancel</a>
      </div>
    </div>
  </div>
</form>
