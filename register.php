<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Redirect if already logged in
if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true) {
    header("Location: profile.php");
    exit();
}

$error_msg = "";
$name = "";
$email = "";
$phone = "";
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirm_password = isset($_POST['confirmPassword']) ? $_POST['confirmPassword'] : '';
    $agree = isset($_POST['agree']) ? true : false;
    
    // Server-side validation
    if (empty($name) || empty($email) || empty($phone) || empty($password) || empty($confirm_password)) {
        $error_msg = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_msg = "Invalid email format.";
    } elseif (strlen($password) < 8) {
        $error_msg = "Password must be at least 8 characters.";
    } elseif ($password !== $confirm_password) {
        $error_msg = "Passwords do not match.";
    } elseif (!$agree) {
        $error_msg = "You must agree to the Terms and Conditions.";
    } else {
        $success = true;
    }
}

require_once 'header.php';
?>

<div class="d-flex align-items-center justify-content-center bg-background px-3 py-5" style="min-height: 80vh;">
  <div class="w-100 border border-charcoal-10 p-4 p-md-5" style="max-width: 500px;">
    <div class="text-center mb-5">
      <h1 class="font-serif fs-2 text-charcoal mb-2">Create Account</h1>
      <p class="text-xs uppercase tracking-wider text-charcoal-50 fw-bold mb-0" style="font-size: 11px;">Join GlowCare for exclusive drops.</p>
    </div>

    <?php if ($success): ?>
      <script>
        document.addEventListener('DOMContentLoaded', () => {
            showToast("Registration successful! Welcome to GlowCare. Please sign in.", "success");
            setTimeout(() => {
                window.location.href = "login.php";
            }, 2000);
        });
      </script>
    <?php endif; ?>

    <?php if (!empty($error_msg)): ?>
      <div class="alert alert-danger rounded-0 mb-4 p-3 text-center text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.1em;">
        <?php echo htmlspecialchars($error_msg); ?>
      </div>
    <?php endif; ?>

    <form action="register.php" method="POST" class="d-flex flex-column gap-4">
      
      <!-- Full Name -->
      <div>
        <label for="name" class="form-label text-charcoal-50 fw-bold text-uppercase mb-2" style="font-size: 10px; letter-spacing: 0.15em;">Full Name</label>
        <input 
          type="text" 
          name="name" 
          id="name" 
          value="<?php echo htmlspecialchars($name); ?>" 
          required 
          class="form-control border-0 border-bottom border-charcoal-20 rounded-0 bg-transparent py-2 text-charcoal"
          style="font-size: 13px; box-shadow: none;"
          placeholder="e.g. Jane Doe"
        />
      </div>

      <!-- Email and Phone Row -->
      <div class="row g-3">
        <div class="col-md-6">
          <label for="email" class="form-label text-charcoal-50 fw-bold text-uppercase mb-2" style="font-size: 10px; letter-spacing: 0.15em;">Email</label>
          <input 
            type="email" 
            name="email" 
            id="email" 
            value="<?php echo htmlspecialchars($email); ?>" 
            required 
            class="form-control border-0 border-bottom border-charcoal-20 rounded-0 bg-transparent py-2 text-charcoal"
            style="font-size: 13px; box-shadow: none;"
            placeholder="you@email.com"
          />
        </div>
        <div class="col-md-6">
          <label for="phone" class="form-label text-charcoal-50 fw-bold text-uppercase mb-2" style="font-size: 10px; letter-spacing: 0.15em;">Phone</label>
          <input 
            type="tel" 
            name="phone" 
            id="phone" 
            value="<?php echo htmlspecialchars($phone); ?>" 
            required 
            class="form-control border-0 border-bottom border-charcoal-20 rounded-0 bg-transparent py-2 text-charcoal"
            style="font-size: 13px; box-shadow: none;"
            placeholder="+1 555-0000"
          />
        </div>
      </div>

      <!-- Password -->
      <div>
        <label for="password" class="form-label text-charcoal-50 fw-bold text-uppercase mb-2" style="font-size: 10px; letter-spacing: 0.15em;">Password</label>
        <div class="position-relative mb-2">
          <input 
            type="password" 
            name="password" 
            id="password" 
            required 
            class="form-control border-0 border-bottom border-charcoal-20 rounded-0 bg-transparent py-2 pe-5 text-charcoal"
            style="font-size: 13px; box-shadow: none;"
            placeholder="Min 8 characters"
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
        <!-- Password Strength Meter -->
        <div class="d-flex align-items-center justify-content-between mt-2">
          <div class="d-flex gap-1 flex-grow-1 me-3" style="height: 4px;">
            <div id="bar-1" class="flex-grow-1 bg-charcoal bg-opacity-10" style="transition: background 0.3s ease;"></div>
            <div id="bar-2" class="flex-grow-1 bg-charcoal bg-opacity-10" style="transition: background 0.3s ease;"></div>
            <div id="bar-3" class="flex-grow-1 bg-charcoal bg-opacity-10" style="transition: background 0.3s ease;"></div>
            <div id="bar-4" class="flex-grow-1 bg-charcoal bg-opacity-10" style="transition: background 0.3s ease;"></div>
          </div>
          <span id="strengthLabel" class="text-charcoal-50 font-bold text-uppercase tracking-wider" style="font-size: 9px; min-width: 80px; text-align: right;">Weak</span>
        </div>
      </div>

      <!-- Confirm Password -->
      <div>
        <label for="confirmPassword" class="form-label text-charcoal-50 fw-bold text-uppercase mb-2" style="font-size: 10px; letter-spacing: 0.15em;">Confirm Password</label>
        <input 
          type="password" 
          name="confirmPassword" 
          id="confirmPassword" 
          required 
          class="form-control border-0 border-bottom border-charcoal-20 rounded-0 bg-transparent py-2 text-charcoal"
          style="font-size: 13px; box-shadow: none;"
          placeholder="Re-enter password"
        />
      </div>

      <!-- Agreement -->
      <div class="pt-2">
        <label class="form-check d-flex align-items-start cursor-pointer px-0">
          <input type="checkbox" name="agree" value="1" required class="form-check-input me-3 mt-1" style="border-color: var(--color-charcoal); box-shadow: none;" />
          <span class="text-xs text-charcoal-50 fw-bold text-uppercase tracking-wider" style="font-size: 10px; letter-spacing: 0.05em; line-height: 1.5;">
            I agree to the <a href="#" class="text-charcoal text-decoration-none border-bottom border-charcoal-30 hover:border-charcoal hover:text-charcoal transition-colors">Terms</a> and <a href="#" class="text-charcoal text-decoration-none border-bottom border-charcoal-30 hover:border-charcoal hover:text-charcoal transition-colors">Privacy Policy</a>.
          </span>
        </label>
      </div>

      <button type="submit" class="btn btn-premium w-100 py-3 mt-3">
        Create Account
      </button>
    </form>

    <div class="mt-4 text-center text-xs uppercase font-bold tracking-wider text-charcoal-50" style="font-size: 11px; letter-spacing: 0.1em;">
      Already have an account? <a href="login.php" class="text-charcoal text-decoration-none border-bottom border-charcoal-30 pb-0.5 hover:text-secondary-custom">Sign in</a>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const passwordInput = document.getElementById('password');
    const confirmInput = document.getElementById('confirmPassword');
    const toggleButton = document.getElementById('togglePassword');
    const eyeIcon = document.getElementById('eyeIcon');
    
    if (toggleButton && passwordInput) {
        toggleButton.addEventListener('click', () => {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            confirmInput.type = isPassword ? 'text' : 'password';
            eyeIcon.className = isPassword ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
        });
    }

    // Password strength logic
    const strengthLabel = document.getElementById('strengthLabel');
    const bars = [
        document.getElementById('bar-1'),
        document.getElementById('bar-2'),
        document.getElementById('bar-3'),
        document.getElementById('bar-4')
    ];
    
    function getStrengthScore(pass) {
        let score = 0;
        if (pass.length >= 8) score++;
        if (/[A-Z]/.test(pass)) score++;
        if (/[0-9]/.test(pass)) score++;
        if (/[^A-Za-z0-9]/.test(pass)) score++;
        return score;
    }
    
    if (passwordInput && strengthLabel) {
        passwordInput.addEventListener('input', () => {
            const pass = passwordInput.value;
            const score = pass ? getStrengthScore(pass) : 0;
            
            let labelText = 'Weak';
            let colorClass = 'bg-danger';
            
            if (pass.length === 0) {
                labelText = 'Weak';
                colorClass = 'bg-charcoal bg-opacity-10';
            } else if (score <= 1) {
                labelText = 'Weak';
                colorClass = 'bg-danger';
            } else if (score === 2) {
                labelText = 'Medium';
                colorClass = 'bg-warning';
            } else if (score === 3) {
                labelText = 'Strong';
                colorClass = 'bg-info';
            } else if (score === 4) {
                labelText = 'Very Strong';
                colorClass = 'bg-success';
            }
            
            strengthLabel.innerText = labelText;
            
            bars.forEach((bar, idx) => {
                bar.className = 'flex-grow-1';
                if (idx < score) {
                    bar.classList.add(colorClass);
                } else {
                    bar.classList.add('bg-charcoal', 'bg-opacity-10');
                }
            });
        });
    }
});
</script>

<?php
require_once 'footer.php';
?>
