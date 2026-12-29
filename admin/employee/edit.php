<?php
require_admin();
$empid = trim((string)($_GET['id'] ?? ''));
if ($empid === '') {
    redirect('index.php');
}
$employee = new Employee();
$emp = $employee->single_employee($empid);
if (!$emp) {
    echo '<div class="alert alert-warning">Employee not found. <a href="index.php">Back</a></div>';
    return;
}
?>
<h2 class="page-header">Update Employee</h2>
<form class="form-horizontal span6" action="controller.php?action=edit" method="POST">
  <input id="EMPLOYEEID" name="EMPLOYEEID" type="hidden" value="<?php echo e($emp->EMPLOYEEID); ?>">
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="FNAME">Firstname:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="FNAME" name="FNAME" type="text" value="<?php echo e($emp->FNAME); ?>" required>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="LNAME">Lastname:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="LNAME" name="LNAME" type="text" value="<?php echo e($emp->LNAME); ?>" required>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="MNAME">Middle Name:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="MNAME" name="MNAME" type="text" value="<?php echo e($emp->MNAME); ?>">
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="ADDRESS">Address:</label>
      <div class="col-md-8">
        <textarea class="form-control input-sm" id="ADDRESS" name="ADDRESS" required><?php echo e($emp->ADDRESS); ?></textarea>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label">Sex:</label>
      <div class="col-md-8">
        <label class="radio-inline"><input name="optionsRadios" type="radio" value="Female" <?php echo ($emp->SEX === 'Female') ? 'checked' : ''; ?>> Female</label>
        <label class="radio-inline"><input name="optionsRadios" type="radio" value="Male" <?php echo ($emp->SEX === 'Male') ? 'checked' : ''; ?>> Male</label>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="BIRTHDATE">Date of Birth:</label>
      <div class="col-md-8">
        <input class="form-control input-sm date_picker" id="BIRTHDATE" name="BIRTHDATE" type="text" value="<?php echo e(date('m/d/Y', strtotime((string)$emp->BIRTHDATE))); ?>" required>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="BIRTHPLACE">Place of Birth:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="BIRTHPLACE" name="BIRTHPLACE" type="text" value="<?php echo e($emp->BIRTHPLACE); ?>" required>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="TELNO">Contact No.:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="TELNO" name="TELNO" type="text" value="<?php echo e($emp->TELNO); ?>" required>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="CIVILSTATUS">Civil Status:</label>
      <div class="col-md-8">
        <select class="form-control input-sm" name="CIVILSTATUS" id="CIVILSTATUS">
          <option value="Single" <?php echo ($emp->CIVILSTATUS === 'Single') ? 'selected' : ''; ?>>Single</option>
          <option value="Married" <?php echo ($emp->CIVILSTATUS === 'Married') ? 'selected' : ''; ?>>Married</option>
          <option value="Widow" <?php echo ($emp->CIVILSTATUS === 'Widow') ? 'selected' : ''; ?>>Widow</option>
        </select>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="POSITION">Position:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="POSITION" name="POSITION" type="text" value="<?php echo e($emp->POSITION); ?>" required>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="HIREDDATE">Hired Date:</label>
      <div class="col-md-8">
        <input type="text" class="form-control input-sm date_picker" id="HIREDDATE" name="EMP_HIREDDATE" value="<?php echo e(date('m/d/Y', strtotime((string)$emp->DATEHIRED))); ?>">
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="EMP_EMAILADDRESS">Email Address:</label>
      <div class="col-md-8">
        <input type="email" class="form-control input-sm" id="EMP_EMAILADDRESS" name="EMP_EMAILADDRESS" value="<?php echo e($emp->EMP_EMAILADDRESS); ?>">
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="COMPANYID">Company Name:</label>
      <div class="col-md-8">
        <select class="form-control input-sm" id="COMPANYID" name="COMPANYID" required>
          <?php
          $mydb->setQuery('SELECT * FROM tblcompany ORDER BY COMPANYNAME ASC');
          foreach ($mydb->loadResultList() as $row) {
              $sel = ((int)$row->COMPANYID === (int)$emp->COMPANYID) ? 'selected' : '';
              echo '<option ' . $sel . ' value="' . (int)$row->COMPANYID . '">' . e($row->COMPANYNAME) . '</option>';
          }
          ?>
        </select>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <div class="col-md-offset-4 col-md-8">
        <button class="btn btn-primary btn-sm" name="save" type="submit"><span class="fa fa-save fw-fa"></span> Save</button>
        <a href="index.php" class="btn btn-default btn-sm">Back</a>
      </div>
    </div>
  </div>
</form>
