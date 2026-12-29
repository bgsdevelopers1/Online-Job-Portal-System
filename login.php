     <!-- Login Modal -->
          <div class="modal fade" id="myModal" tabindex="-1">
            <div class="modal-dialog">
              <div class="modal-content">
                <div class="modal-header">
                  <h4 class="modal-title">Applicant Login</h4>
                  <button class="close" data-dismiss="modal" type="button">&times;</button>
                </div>

                <div class="modal-body hold-transition login-page">
                  <div id="loginerrormessage" style="display:none;margin-bottom:10px;border-radius:4px;"></div>
                  <div class="login-box">
                    <div class="login-box-body" style="border: solid 1px #ddd;padding: 25px;">
                      <form id="applicantLoginForm" action="" method="post" onsubmit="return false;">
                        <div class="form-group has-feedback">
                          <label for="user_email">Username</label>
                          <input type="text" class="form-control" placeholder="Username" name="user_email" id="user_email" autocomplete="username">
                        </div>
                        <div class="form-group has-feedback">
                          <label for="user_pass">Password</label>
                          <input type="password" class="form-control" placeholder="Password" name="user_pass" id="user_pass" autocomplete="current-password">
                        </div>
                        <p class="mb-1" style="font-size:13px;">New here? <a href="<?php echo e(web_root); ?>index.php?q=register">Create an applicant account</a></p>
                        <p class="mb-0" style="font-size:13px;">Admin / Employer? <a href="<?php echo e(web_root); ?>admin/login.php">Sign in at Admin Portal</a></p>
                      </form>
                    </div>
                  </div>
                </div>

                <div class="modal-footer">
                  <button class="btn btn-secondary" data-dismiss="modal" type="button">Close</button>
                  <button class="btn btn-primary" name="btnlogin" id="btnlogin" type="button">Login</button>
                </div>
              </div>
            </div>
          </div>
