<?php
require_admin();
$autonum = new Autonumber();
$res = $autonum->set_autonumber('employeeid');
?>
<form class="form-horizontal span6" action="controller.php?action=add" method="POST">
  <h2 class="page-header">Add New Employee</h2>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="EMPLOYEEID">Employee ID:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="EMPLOYEEID" name="EMPLOYEEID" placeholder="Employee ID" type="text" value="<?php echo e($res->AUTO ?? ''); ?>" required>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="FNAME">Firstname:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="FNAME" name="FNAME" placeholder="Firstname" type="text" required>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="LNAME">Lastname:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="LNAME" name="LNAME" placeholder="Lastname" type="text" required>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="MNAME">Middle Name:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="MNAME" name="MNAME" placeholder="Middle Name" type="text">
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="ADDRESS">Address:</label>
      <div class="col-md-8">
        <textarea class="form-control input-sm" id="ADDRESS" name="ADDRESS" placeholder="Address" required></textarea>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label">Sex:</label>
      <div class="col-md-8">
        <label class="radio-inline"><input checked name="optionsRadios" type="radio" value="Female"> Female</label>
        <label class="radio-inline"><input name="optionsRadios" type="radio" value="Male"> Male</label>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="BIRTHDATE">Date of Birth:</label>
      <div class="col-md-8">
        <input class="form-control input-sm date_picker" id="BIRTHDATE" name="BIRTHDATE" placeholder="mm/dd/yyyy" type="text" required>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="BIRTHPLACE">Place of Birth:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="BIRTHPLACE" name="BIRTHPLACE" placeholder="Place of Birth" type="text" required>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="TELNO">Contact No.:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="TELNO" name="TELNO" placeholder="Contact No." type="text" required>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="CIVILSTATUS">Civil Status:</label>
      <div class="col-md-8">
        <select class="form-control input-sm" name="CIVILSTATUS" id="CIVILSTATUS">
          <option value="Single">Single</option>
          <option value="Married">Married</option>
          <option value="Widow">Widow</option>
        </select>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="POSITION">Position:</label>
      <div class="col-md-8">
        <input class="form-control input-sm" id="POSITION" name="POSITION" placeholder="Position" type="text" required>
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="HIREDDATE">Hired Date:</label>
      <div class="col-md-8">
        <input type="text" class="form-control input-sm date_picker" id="HIREDDATE" name="EMP_HIREDDATE" placeholder="mm/dd/yyyy" value="<?php echo e(date('m/d/Y')); ?>">
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="EMP_EMAILADDRESS">Email Address:</label>
      <div class="col-md-8">
        <input type="email" class="form-control input-sm" id="EMP_EMAILADDRESS" name="EMP_EMAILADDRESS" placeholder="Email Address">
      </div>
    </div>
  </div>
  <div class="form-group">
    <div class="col-md-8">
      <label class="col-md-4 control-label" for="COMPANYID">Company Name:</label>
      <div class="col-md-8">
        <select class="form-control input-sm" id="COMPANYID" name="COMPANYID" required>
          <option value="">Select</option>
          <?php
          $mydb->setQuery('SELECT * FROM tblcompany ORDER BY COMPANYNAME ASC');
          foreach ($mydb->loadResultList() as $row) {
              echo '<option value="' . (int)$row->COMPANYID . '">' . e($row->COMPANYNAME) . '</option>';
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
        <a href="index.php" class="btn btn-default btn-sm">Cancel</a>
      </div>
    </div>
  </div>
</form>
