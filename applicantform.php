<style type="text/css">
.form-control-2 {
  display: inline-block;
  width: 30%;
  padding: 0.375rem 0.75rem;
  font-size: 0.95rem;
  line-height: 1.5;
  color: #495057;
  background-color: #fff;
  border: 1px solid #ced4da;
  border-radius: 0.25rem;
}
</style>

<?php if (!isset($_SESSION['APPLICANTID'])): ?>
  <input name="JOBID" type="hidden" value="<?php echo (int)($result->JOBID ?? ($_GET['job'] ?? 0)); ?>">
  <h4 class="mb-3">Applicant Information</h4>
  <div class="form-group">
    <input class="form-control" id="FNAME" name="FNAME" placeholder="Firstname" type="text" required>
  </div>
  <div class="form-group">
    <input class="form-control" id="LNAME" name="LNAME" placeholder="Lastname" type="text" required>
  </div>
  <div class="form-group">
    <input class="form-control" id="MNAME" name="MNAME" placeholder="Middle Name" type="text">
  </div>
  <div class="form-group">
    <textarea class="form-control" id="ADDRESS" name="ADDRESS" placeholder="Address" required></textarea>
  </div>
  <div class="form-group">
    <label class="mr-3">Sex:</label>
    <label class="mr-2"><input id="optionsRadios1" checked name="optionsRadios" type="radio" value="Female"> Female</label>
    <label><input id="optionsRadios2" name="optionsRadios" type="radio" value="Male"> Male</label>
  </div>
  <div class="form-group">
    <label class="d-block">Date of Birth</label>
    <select class="form-control-2" name="month" required>
      <option value="">Month</option>
      <?php
        $mon = ['Jan' => 1, 'Feb' => 2, 'Mar' => 3, 'Apr' => 4, 'May' => 5, 'Jun' => 6, 'Jul' => 7, 'Aug' => 8, 'Sep' => 9, 'Oct' => 10, 'Nov' => 11, 'Dec' => 12];
        foreach ($mon as $month => $value) {
            echo '<option value="' . $value . '">' . $month . '</option>';
        }
      ?>
    </select>
    <select class="form-control-2" name="day" required>
      <option value="">Day</option>
      <?php foreach (range(1, 31) as $day): ?>
        <option value="<?php echo $day; ?>"><?php echo $day; ?></option>
      <?php endforeach; ?>
    </select>
    <select class="form-control-2" name="year" required>
      <option value="">Year</option>
      <?php foreach (range((int)date('Y') - 18, 1945) as $yr): ?>
        <option value="<?php echo $yr; ?>"><?php echo $yr; ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="form-group">
    <textarea class="form-control" id="BIRTHPLACE" name="BIRTHPLACE" placeholder="Place of Birth" required></textarea>
  </div>
  <div class="form-group">
    <input class="form-control" id="TELNO" name="TELNO" placeholder="Contact No." type="text" required>
  </div>
  <div class="form-group">
    <select class="form-control" name="CIVILSTATUS" id="CIVILSTATUS">
      <option value="Single">Single</option>
      <option value="Married">Married</option>
      <option value="Widow">Widow</option>
    </select>
  </div>
  <div class="form-group">
    <input type="email" class="form-control" id="EMAILADDRESS" name="EMAILADDRESS" placeholder="Email Address" required autocomplete="off">
  </div>
  <div class="form-group">
    <input class="form-control" id="USERNAME" name="USERNAME" placeholder="Username" type="text" required>
  </div>
  <div class="form-group">
    <input class="form-control" id="PASS" name="PASS" placeholder="Password" type="password" required>
  </div>
  <div class="form-group">
    <input class="form-control" id="DEGREE" name="DEGREE" placeholder="Educational Attainment" type="text" required>
  </div>
  <div class="form-group">
    <label for="picture">Attach your Resume (PDF, DOC, DOCX, JPG, PNG - max 5 MB)</label>
    <input id="picture" name="picture" type="file" class="form-control-file" required>
  </div>
  <div class="form-group">
    <label><input type="checkbox" required> I agree to the terms and conditions</label>
  </div>
  <div class="form-group">
    <input type="submit" value="Submit Application" name="submit" class="btn btn-primary py-3 px-5">
  </div>
<?php else: ?>
  <input name="JOBID" type="hidden" value="<?php echo (int)($result->JOBID ?? ($_GET['job'] ?? 0)); ?>">
  <h4 class="mb-3">Attach Your Resume</h4>
  <p class="text-muted">Applying as logged-in applicant (<strong><?php echo e($_SESSION['USERNAME'] ?? ''); ?></strong>).</p>
  <div class="form-group">
    <label for="picture">Attachment File (PDF, DOC, DOCX, JPG, PNG - max 5 MB):</label>
    <input id="picture" name="picture" type="file" class="form-control-file" required>
  </div>
  <div class="form-group mt-4">
    <button class="btn btn-primary btn-md" name="submit" type="submit">Submit Application <span class="fa fa-arrow-right"></span></button>
    <a href="<?php echo e(web_root); ?>index.php?q=hiring" class="btn btn-secondary ml-2">Back</a>
  </div>
<?php endif; ?>
