<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Handle logout
if (isset($_GET['logout']) && $_GET['logout'] == 1) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// Redirect if already logged in
if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true) {
    header("Location: profile.php");
    exit();
}

$error_msg = "";
$email = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    
    // Server-side validation
    if (empty($email) || empty($password)) {
        $error_msg = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_msg = "Invalid email format.";
    } elseif ($email === 'fail@example.com') {
        $error_msg = "Invalid credentials. Please try again.";
    } else {
        // Successful login
        $_SESSION['user_logged_in'] = true;
        $_SESSION['user_name'] = 'Jane Doe';
        $_SESSION['user_email'] = $email;
        header("Location: profile.php");
        exit();
    }
}

require_once 'header.php';
?>

<div class="d-flex align-items-center justify-content-center bg-background px-3 py-5" style="min-height: 80vh;">
  <div class="w-100 border border-charcoal-10 p-4 p-md-5" style="max-width: 450px;">
    <div class="text-center mb-5">
      <h1 class="font-serif fs-2 text-charcoal mb-2">Welcome Back</h1>
      <p class="text-xs uppercase tracking-wider text-charcoal-50 fw-bold mb-0" style="font-size: 11px;">Sign in to your GlowCare account.</p>
    </div>

    <?php if (!empty($error_msg)): ?>
      <div class="alert alert-danger rounded-0 mb-4 p-3 text-center text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.1em;">
        <?php echo htmlspecialchars($error_msg); ?>
      </div>
    <?php endif; ?>

    <form action="login.php" method="POST" class="d-flex flex-column gap-4">
      
      <!-- Email Address Input -->
      <div>
        <label for="email" class="form-label text-charcoal-50 fw-bold text-uppercase mb-2" style="font-size: 10px; letter-spacing: 0.15em;">Email Address</label>
        <input 
          type="email" 
          name="email"
          id="email"
          value="<?php echo htmlspecialchars($email); ?>"
          required
          class="form-control border-0 border-bottom border-charcoal-20 rounded-0 bg-transparent py-2 text-charcoal"
          style="font-size: 13px; box-shadow: none;"
          placeholder="jane@example.com"
        />
      </div>

      <!-- Password Input -->
      <div>
        <div class="d-flex justify-content-between align-items-center mb-2">
          <label for="password" class="form-label text-charcoal-50 fw-bold text-uppercase mb-0" style="font-size: 10px; letter-spacing: 0.15em;">Password</label>
          <a href="#" onclick="event.preventDefault(); showToast('Password reset link sent!');" class="btn btn-link p-0 text-decoration-none text-charcoal-50 hover:text-charcoal text-uppercase fw-bold" style="font-size: 10px; letter-spacing: 0.1em;">Forgot password?</a>
        </div>
        <div class="position-relative">
          <input 
            type="password" 
            name="password"
            id="password"
            required
            class="form-control border-0 border-bottom border-charcoal-20 rounded-0 bg-transparent py-2 pe-5 text-charcoal"
            style="font-size: 13px; box-shadow: none;"
            placeholder="••••••••"
          />
          <button 
            type="button"
            id="togglePassword"
            class="btn border-0 position-absolute end-0 top-50 translate-middle-y text-charcoal-50 hover:text-charcoal p-0 me-2"
            style="box-shadow: none;"
          >
            <i class="fa-regular fa-eye" id="eyeIcon" style="font-size: 14px;"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="btn btn-premium w-100 py-3 mt-3">
        Sign In
      </button>
    </form>

    <div class="mt-4 text-center text-xs uppercase font-bold tracking-wider text-charcoal-50" style="font-size: 11px; letter-spacing: 0.1em;">
      Don't have an account? <a href="register.php" class="text-charcoal text-decoration-none border-bottom border-charcoal-30 pb-0.5 hover:text-secondary-custom">Create one</a>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const passwordInput = document.getElementById('password');
    const toggleButton = document.getElementById('togglePassword');
    const eyeIcon = document.getElementById('eyeIcon');
    
    if (toggleButton && passwordInput) {
        toggleButton.addEventListener('click', () => {
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.className = 'fa-regular fa-eye-slash';
            } else {
                passwordInput.type = 'password';
                eyeIcon.className = 'fa-regular fa-eye';
            }
        });
    }
});
</script>

<?php
require_once 'footer.php';
?>
