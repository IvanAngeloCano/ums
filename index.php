<?php
$pageTitle = "Login";
include 'partials/_head.php';
?>

<body>
  <section class="section-main">
    <div class="rectangle rectangle--big"></div>
    <div class="rectangle rectangle--small"></div>

    <div class="login-form-wrapper">
      <div class="login-logo-wrapper">
        <div class="login-logo">
          <img src="assets/images/UMS-logo.png" alt="RADMIS Logo">
          <h2>User<br>Management<br>System</h2>
        </div>
        <h1>Login to system</h1>
      </div>

      <form class="login-form" id="loginForm">
        <div class="input-wrapper">
          <input class="input" type="text" name="username" id="username" required>
          <label class="label" for="username">Username</label>
        </div>

        <div class="input-wrapper">
          <input class="input" type="password" name="password" id="password" required>
          <label class="label" for="password">Password</label>
        </div>

        <div class="custom-checkbox-container">
          <input type="checkbox" id="customCheckbox" class="hidden-checkbox" onclick="showPassword()">
          <label for="customCheckbox" class="custom-checkbox-label">
            <span class="material-symbols-outlined checkmark-icon">check</span>
            Show password
          </label>
        </div>

        <button type="submit" class="btn btn--primary">Login</button>

        <div id="errorMessage" style="color:red; margin-top:10px; display:none;"></div>
      </form>

      <div class="login-footer-wrapper">
        <div class="login-footer">
          <i>
            Midterm Practical Examination<br>
            ITEL304 - INTEGRATIVE PROGRAMMING<br>
            WMAD3A
          </i>
        </div>
      </div>
    </div>
  </section>

<script>
const ANIMATION_DURATION = 2000;

// Toggle password visibility
function showPassword() {
  const passwordInput = document.getElementById("password");
  passwordInput.type = passwordInput.type === "password" ? "text" : "password";
}

// Handle login form
document.getElementById('loginForm').addEventListener('submit', async function(event) {
  event.preventDefault(); // prevent normal form submission

  const form = event.target;
  const formData = new FormData(form);
  const errorDiv = document.getElementById('errorMessage');

  // Send AJAX request
  try {
    const response = await fetch('config/login-process.php', {
      method: 'POST',
      body: formData
    });

    const result = await response.json();

    if(result.success) {
      // Clear error if any
      errorDiv.style.display = 'none';

      // Play animation
      const rectangleBig = document.querySelector('.rectangle--big');
      const rectangleSmall = document.querySelector('.rectangle--small');
      const loginWrapper = document.querySelector('.login-form-wrapper');

      loginWrapper.style.opacity = '0';
      loginWrapper.style.transition = 'opacity 0.5s ease-out';
      loginWrapper.classList.add('animate__animated', 'animate__slideOutDown');

      rectangleSmall.classList.add('is-animating-small');
      rectangleBig.classList.add('is-animating-big');

      // Redirect after animation
      setTimeout(() => {
        window.location.href = "pages/dashboard.php";
      }, ANIMATION_DURATION);

    } else {
      // Show error instantly
      errorDiv.innerText = result.message;
      errorDiv.style.display = 'block';
    }

  } catch(err) {
    console.error('Login error:', err);
    errorDiv.innerText = 'Something went wrong. Try again.';
    errorDiv.style.display = 'block';
  }
});
</script>

</body>
</html>
