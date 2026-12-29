<section class="ftco-section bg-light" style="padding-top:120px;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8 bg-white p-5 shadow-sm">
        <?php check_message(); ?>
        <h2 class="mb-4">Register New Applicant Account</h2>
        <form action="<?php echo e(web_root); ?>process.php?action=register" method="POST">
          <input name="JOBID" type="hidden" value="<?php echo (int)($_GET['job'] ?? 0); ?>">
          <div class="row">
            <div class="col-md-4 form-group">
              <label for="FNAME">Firstname</label>
              <input class="form-control" id="FNAME" name="FNAME" placeholder="Firstname" type="text" required>
            </div>
            <div class="col-md-4 form-group">
              <label for="MNAME">Middle Name</label>
              <input class="form-control" id="MNAME" name="MNAME" placeholder="Middle Name" type="text">
            </div>
            <div class="col-md-4 form-group">
              <label for="LNAME">Lastname</label>
              <input class="form-control" id="LNAME" name="LNAME" placeholder="Lastname" type="text" required>
            </div>
          </div>
          <div class="form-group">
            <label for="ADDRESS">Address</label>
            <textarea class="form-control" id="ADDRESS" name="ADDRESS" placeholder="Address" required></textarea>
          </div>
          <div class="form-group">
            <label class="mr-3">Sex:</label>
            <label class="mr-3"><input checked name="optionsRadios" type="radio" value="Female"> Female</label>
            <label><input name="optionsRadios" type="radio" value="Male"> Male</label>
          </div>
          <div class="row">
            <div class="col-md-4 form-group">
              <label>Birth Month</label>
              <select class="form-control" name="month" required>
                <option value="">Month</option>
                <?php
                  $mon = ['Jan' => 1, 'Feb' => 2, 'Mar' => 3, 'Apr' => 4, 'May' => 5, 'Jun' => 6, 'Jul' => 7, 'Aug' => 8, 'Sep' => 9, 'Oct' => 10, 'Nov' => 11, 'Dec' => 12];
                  foreach ($mon as $month => $value) {
                      echo '<option value="' . $value . '">' . $month . '</option>';
                  }
                ?>
              </select>
            </div>
            <div class="col-md-4 form-group">
              <label>Birth Day</label>
              <select class="form-control" name="day" required>
                <option value="">Day</option>
                <?php foreach (range(1, 31) as $day): ?>
                  <option value="<?php echo $day; ?>"><?php echo $day; ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4 form-group">
              <label>Birth Year</label>
              <select class="form-control" name="year" required>
                <option value="">Year</option>
                <?php foreach (range((int)date('Y') - 18, 1945) as $yr): ?>
                  <option value="<?php echo $yr; ?>"><?php echo $yr; ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label for="BIRTHPLACE">Place of Birth</label>
            <input class="form-control" id="BIRTHPLACE" name="BIRTHPLACE" placeholder="Place of Birth" type="text" required>
          </div>
          <div class="row">
            <div class="col-md-6 form-group">
              <label for="TELNO">Contact No.</label>
              <input class="form-control" id="TELNO" name="TELNO" placeholder="Contact No." type="text" required>
            </div>
            <div class="col-md-6 form-group">
              <label for="CIVILSTATUS">Civil Status</label>
              <select class="form-control" name="CIVILSTATUS" id="CIVILSTATUS">
                <option value="Single">Single</option>
                <option value="Married">Married</option>
                <option value="Widow">Widow</option>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label for="EMAILADDRESS">Email Address</label>
            <input type="email" class="form-control" id="EMAILADDRESS" name="EMAILADDRESS" placeholder="Email Address" required>
          </div>
          <div class="row">
            <div class="col-md-6 form-group">
              <label for="USERNAME">Username</label>
              <input class="form-control" id="USERNAME" name="USERNAME" placeholder="Username" type="text" required>
            </div>
            <div class="col-md-6 form-group">
              <label for="PASS">Password</label>
              <input class="form-control" id="PASS" name="PASS" placeholder="Password" type="password" minlength="6" required>
            </div>
          </div>
          <div class="form-group">
            <label for="DEGREE">Educational Attainment</label>
            <input class="form-control" id="DEGREE" name="DEGREE" placeholder="Educational Attainment" type="text" required>
          </div>
          <div class="form-group">
            <label><input type="checkbox" required> By signing up you agree to our terms and conditions.</label>
          </div>
          <button class="btn btn-primary py-2 px-4" name="btnRegister" type="submit">Register Account</button>
        </form>
      </div>
    </div>
  </div>
</section>
