<?php
$applicantObj = new Applicants();
$appl = $applicantObj->single_applicant($_SESSION['APPLICANTID']);
?>
<div class="bg-white p-4 border rounded">
  <h3 class="mb-3">Account Details</h3>
  <form class="form-horizontal" method="POST" action="<?php echo e(web_root); ?>applicant/controller.php?action=edit">
    <div class="row">
      <div class="col-md-4 form-group">
        <label for="FNAME">Firstname</label>
        <input class="form-control" id="FNAME" name="FNAME" type="text" value="<?php echo e($appl->FNAME); ?>" required>
      </div>
      <div class="col-md-4 form-group">
        <label for="MNAME">Middle Name</label>
        <input class="form-control" id="MNAME" name="MNAME" type="text" value="<?php echo e($appl->MNAME); ?>">
      </div>
      <div class="col-md-4 form-group">
        <label for="LNAME">Lastname</label>
        <input class="form-control" id="LNAME" name="LNAME" type="text" value="<?php echo e($appl->LNAME); ?>" required>
      </div>
    </div>
    <div class="form-group">
      <label for="ADDRESS">Address</label>
      <textarea class="form-control" id="ADDRESS" name="ADDRESS" required><?php echo e($appl->ADDRESS); ?></textarea>
    </div>
    <div class="form-group">
      <label class="mr-3">Sex:</label>
      <label class="mr-3"><input type="radio" name="optionsRadios" value="Female" <?php echo ($appl->SEX === 'Female') ? 'checked' : ''; ?>> Female</label>
      <label><input type="radio" name="optionsRadios" value="Male" <?php echo ($appl->SEX === 'Male') ? 'checked' : ''; ?>> Male</label>
    </div>
    <div class="row">
      <div class="col-md-6 form-group">
        <label for="BIRTHDATE">Date of Birth</label>
        <input class="form-control date_picker" id="BIRTHDATE" name="BIRTHDATE" type="text" value="<?php echo e(date('m/d/Y', strtotime((string)$appl->BIRTHDATE))); ?>" required>
      </div>
      <div class="col-md-6 form-group">
        <label for="BIRTHPLACE">Place of Birth</label>
        <input class="form-control" id="BIRTHPLACE" name="BIRTHPLACE" type="text" value="<?php echo e($appl->BIRTHPLACE); ?>" required>
      </div>
    </div>
    <div class="row">
      <div class="col-md-6 form-group">
        <label for="TELNO">Contact No.</label>
        <input class="form-control" id="TELNO" name="TELNO" type="text" value="<?php echo e($appl->CONTACTNO); ?>" required>
      </div>
      <div class="col-md-6 form-group">
        <label for="CIVILSTATUS">Civil Status</label>
        <select class="form-control" name="CIVILSTATUS" id="CIVILSTATUS">
          <option value="Single" <?php echo ($appl->CIVILSTATUS === 'Single') ? 'selected' : ''; ?>>Single</option>
          <option value="Married" <?php echo ($appl->CIVILSTATUS === 'Married') ? 'selected' : ''; ?>>Married</option>
          <option value="Widow" <?php echo ($appl->CIVILSTATUS === 'Widow') ? 'selected' : ''; ?>>Widow</option>
        </select>
      </div>
    </div>
    <div class="row">
      <div class="col-md-6 form-group">
        <label for="EMAILADDRESS">Email Address</label>
        <input type="email" class="form-control" id="EMAILADDRESS" name="EMAILADDRESS" value="<?php echo e($appl->EMAILADDRESS); ?>" required>
      </div>
      <div class="col-md-6 form-group">
        <label for="DEGREE">Educational Attainment</label>
        <input class="form-control" id="DEGREE" name="DEGREE" type="text" value="<?php echo e($appl->DEGREE); ?>" required>
      </div>
    </div>
    <button class="btn btn-primary" name="submit" type="submit"><span class="fa fa-save"></span> Save Changes</button>
  </form>
</div>
