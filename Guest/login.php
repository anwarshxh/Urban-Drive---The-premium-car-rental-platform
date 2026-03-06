<?php
include("gheader.php");
?>

<div class="carousel-inner" role="listbox">
  <div class="carousel-item active" style="height: 100vh;">
    <img src="img/carousel-2.jpg" class="img-fluid w-100" alt="Login" style="height: 100vh; object-fit: cover; width:100%;" />
    <div class="carousel-caption">
      <div class="container py-4">
        <div class="row g-5">
          <div class="col-lg-12 fadeInLeft animated" data-animation="fadeInLeft" data-delay="1s"
            style="animation-delay: 1s;">
            <div class="bg-secondary rounded p-5" style="width: 600px;margin-left: 320px;margin-top: 50px;">
              <div class="text-center mb-4">
                <h4 class="text-white mb-2">Welcome Back</h4>
                <p class="text-light mb-0">Login to access your Urban Drive account</p>
              </div>

              <form action="loginaction.php" method="POST">
                <div class="row g-3">
                  <!-- Username -->
                  <div class="col-12">
                    <div class="input-group">
                      <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                        <i class="fas fa-user me-2"></i>
                        <span class="ms-1">Username</span>
                      </div>
                      <input class="form-control" type="text" id="username" name="username" placeholder="Enter Your Username"
                        required>
                    </div>
                  </div>

                  <!-- Password -->
                  <div class="col-12">
                    <div class="input-group">
                      <div class="d-flex align-items-center bg-light text-body rounded-start p-2">
                        <i class="fas fa-lock me-2"></i>
                        <span class="ms-1">Password</span>
                      </div>
                      <!-- keep id and toggle eye button -->
                      <input class="form-control" type="password" id="password" name="password" placeholder="Enter Your Password" required>
                      <button class="btn btn-light border-start-0" type="button" id="togglePassword" aria-label="Show password" title="Show / hide password" style="border-top-left-radius:0;border-bottom-left-radius:0;">
                        <i class="fa fa-eye" aria-hidden="true"></i>
                      </button>
                    </div>
                    <div id="passwordError" class="invalid-feedback" style="display:none; color:#f44336; font-weight:600; margin-top:6px;">
                      Please enter your password.
                    </div>
                  </div>

                  <!-- Remember Me & Forgot Password -->
                  <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center">
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="rememberMe">
                        <label class="form-check-label text-light" for="rememberMe">
                          Remember me
                        </label>
                      </div>
                      <a href="" id="forgotLink" class="text-warning text-decoration-none small">Forgot Password?</a>
                    </div>
                  </div>

                  <!-- Submit Button -->
                  <div class="col-12">
                    <button type="submit" name="submit" class="btn btn-light w-100 py-2">
                      <i class="fas fa-sign-in-alt me-2"></i>Login to Account
                    </button>
                  </div>

                  <!-- Registration Link -->
                  <div class="col-12 text-center">
                    <p class="text-light mb-0">
                      Don't have an account?
                      <a href="customer_registration.php" class="text-warning fw-bold text-decoration-none">Create
                        Account</a>
                    </p>
                  </div>
                  <div class="col-12 text-center mt-2">
                    <a href="index.php" class="text-light small text-decoration-underline">Login as Guest</a>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Forgot password username parameter handler -->
    <script>
        document.getElementById('forgotLink').addEventListener('click', function(event) {
            const username = document.getElementById('username').value.trim();
            if (!username) {
                document.getElementById('username').classList.add('is-invalid');
                document.getElementById('username').focus();
                event.preventDefault();
            } else {
                window.location.href = 'forgotpassword.php?username=' + encodeURIComponent(username);
                event.preventDefault();
            }
        });
    </script>

<!-- NEW: simplified validation + password toggle -->
<script>
document.addEventListener('DOMContentLoaded', function () {
  const form = document.querySelector('form[action="loginaction.php"]') || document.querySelector('form');
  const username = document.getElementById('username');
  const password = document.getElementById('password');
  const toggle = document.getElementById('togglePassword');
  const passwordError = document.getElementById('passwordError');

  // Toggle password visibility
  toggle && toggle.addEventListener('click', function () {
    if (password.type === 'password') {
      password.type = 'text';
      toggle.querySelector('i').classList.remove('fa-eye');
      toggle.querySelector('i').classList.add('fa-eye-slash');
    } else {
      password.type = 'password';
      toggle.querySelector('i').classList.remove('fa-eye-slash');
      toggle.querySelector('i').classList.add('fa-eye');
    }
    password.focus();
  });

  // Clear invalid state on input
  username && username.addEventListener('input', () => username.classList.remove('is-invalid'));
  password && password.addEventListener('input', () => {
    password.classList.remove('is-invalid');
    passwordError.style.display = 'none';
  });

  form && form.addEventListener('submit', function (e) {
    let ok = true;

    if (!username.value.trim()) {
      username.classList.add('is-invalid');
      ok = false;
    } else {
      username.classList.remove('is-invalid');
    }

    const pwd = password.value || '';
    if (pwd.trim() === '') {
      password.classList.add('is-invalid');
      passwordError.style.display = 'block';
      ok = false;
    } else {
      password.classList.remove('is-invalid');
      passwordError.style.display = 'none';
    }

    if (!ok) {
      e.preventDefault();
      // focus first invalid control
      const firstInvalid = form.querySelector('.is-invalid');
      if (firstInvalid) firstInvalid.focus();
    }
  });
});
</script>

<?php
include("footer.php");
?>