<!DOCTYPE html>
<html lang="en">
<?php include_once("partials/_header.php"); ?>

<body>
  <div class="account-pages mt-5 mb-5">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6 col-xl-5">
          <div class="card">

            <div class="card-body p-4">

              <div class="text-center w-75 m-auto">
                <a href="login.php">
                  <!-- <span><img src="assets\images\logo-dark.png" alt="" height="22"></span> -->
                  <span><img src="\swam\assets\images\cabagan.png" alt="" height="100"></span>
                </a>
                <h3>Welcome Admin!</h3>
                <p class="text-muted mb-4 mt-3">Enter your username and password to access your account.</p>
              </div>

              <form action="" id="login">

                <div class="form-group mb-3">
                  <label for="emailaddress">Username</label>
                  <input class="form-control" type="text" id="emailaddress" name="username" required=""
                    placeholder="Enter your username">
                </div>

                <div class="form-group mb-3">
                  <label for="password">Password</label>
                  <input class="form-control" type="password" required="" name="password" id="password"
                    placeholder="Enter your password">
                </div>

                <div class="form-group mb-3">
                  <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="checkbox-signin" checked="">
                    <label class="custom-control-label" for="checkbox-signin">Remember me</label>
                  </div>
                </div>

                <div class="form-group mb-0 text-center">
                  <button class="btn btn-primary btn-block" type="submit"> Log In </button>
                  <div class="text-center"><a class="btn btn-light btn-block mt-2" href="home.php">Home</a></div>
                </div>

              </form>

              <!-- <div class="text-center">
                <h5 class="mt-3 text-muted">Sign in with</h5>
                <ul class="social-list list-inline mt-3 mb-0">
                  <li class="list-inline-item">
                    <a href="javascript: void(0);" class="social-list-item border-primary text-primary"><i
                        class="mdi mdi-facebook"></i></a>
                  </li>
                  <li class="list-inline-item">
                    <a href="javascript: void(0);" class="social-list-item border-danger text-danger"><i
                        class="mdi mdi-google"></i></a>
                  </li>
                  <li class="list-inline-item">
                    <a href="javascript: void(0);" class="social-list-item border-info text-info"><i
                        class="mdi mdi-twitter"></i></a>
                  </li>
                  <li class="list-inline-item">
                    <a href="javascript: void(0);" class="social-list-item border-secondary text-secondary"><i
                        class="mdi mdi-github-circle"></i></a>
                  </li>
                </ul>
              </div> -->

            </div> <!-- end card-body -->
          </div>
          <!-- end card -->
          <div class="row mt-3">
            <div class="col-12 text-center">
              <!-- <p> <a href="pages-recoverpw.html" class="text-muted ml-1">Forgot your password?</a></p> -->
              <p class="text-muted">Don't have an account? <a href="#"
                  class="text-primary font-weight-medium ml-1">Contact Administrator</a></p>
            </div> <!-- end col -->
          </div>
          <!-- end row -->

        </div> <!-- end col -->
      </div>
      <!-- end row -->
    </div>
    <!-- end container -->
  </div>
  <!-- end page -->


  <footer class="footer footer-alt">
    2024 &copy; <a href="" class="text-muted">ISU Cabagan Campus - Student Organization</a>
  </footer>

  <?php include_once("partials/_footerPlugins.php"); ?>

  <script>
    $('#login').submit(function (e) {
      e.preventDefault();
      $('#login button[type="button"]').attr('disabled', true).html('Logging in...');
      if ($(this).find('.alert-danger').length > 0)
        $(this).find('.alert-danger').remove();
      // start_load()
      $.ajax({
        url: 'ajax.php?action=login',
        method: 'POST',
        data: $(this).serialize(),
        error: function (err) {
          console.log(err);
          $('#login button[type="button"]').removeAttr('disabled').html('Login');
        },
        success: function (resp) {
          if (resp == 1) {
            // Success: Trigger the SweetAlert for success
            Swal.fire({
              title: 'Success!',
              text: 'Successfully Logged-in! Redirecting...',
              type: 'success',
              confirmButtonClass: 'btn btn-confirm mt-2'
            }).then(function () {
              // Redirect after success
              location.href = 'index.php?page=home';
            });
          } else {
            // Error: Trigger the SweetAlert for error
            Swal.fire({
              title: 'Error!',
              text: 'E-mail or password is incorrect.',
              type: 'error',
              confirmButtonClass: 'btn btn-confirm mt-2'
            });
            $('#login button[type="button"]').removeAttr('disabled').html('Login');

            end_load()
          }
        }
      });
    });
  </script>

</body>

</html>