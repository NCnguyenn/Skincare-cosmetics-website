<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/auth_service.php';

if (($userId = currentUserId()) !== null) {
    $currentUser = findUserById(getDB(), $userId);
    if ($currentUser && ($currentUser['role'] ?? '') === 'admin') {
        redirectTo('admin/index.php');
    }
    redirectTo($currentUser && (int) $currentUser['profile_completed'] === 1 ? 'index.php' : 'profile-setup.php');
}

$errorMessage = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $errorMessage = 'Your session has expired. Please try again.';
    } else {
        $user = authenticateUser(getDB(), $email, $password);
        if ($user === null) {
            $errorMessage = 'Email or password is incorrect.';
        } else {
            loginUser((int) $user['id']);
            if (($user['role'] ?? '') === 'admin') {
                redirectTo('admin/index.php');
            }
            redirectTo((int) $user['profile_completed'] === 1 ? 'index.php' : 'profile-setup.php');
        }
    }
}

require_once __DIR__ . '/header.php';

$breadcrumbs = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Account Login']
];
require __DIR__ . '/partials/breadcrumb.php';
?>

<div class="auth-page auth-page-login container-fluid p-0 bg-white">
  <div class="row g-0 min-vh-100">
    <!-- Left: Image & Branding (desktop / large tablet) -->
    <div class="auth-split-visual col-12 col-lg-6 d-none d-lg-flex position-relative align-items-center justify-content-center" style="background: url('images/home/lumenora-hero-pexels-7690307.jpg') center/cover no-repeat;">
      <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-25"></div>
      <div class="position-relative z-1 text-center text-white p-4 p-xl-5">
        <h1 class="font-serif display-3 fw-bold mb-3 shadow-sm" style="letter-spacing: 0.15em;">LUMENORA</h1>
        <p class="fs-5 fw-light shadow-sm mb-0">Discover the pure essence of luxury skincare.</p>
      </div>
    </div>

    <!-- Right: Login Form -->
    <div class="auth-form-column col-12 col-lg-6 d-flex align-items-center justify-content-center bg-white px-3 py-4 py-md-5">
      <div class="auth-form-shell w-100">
        <div class="text-center mb-4 mb-md-5">
          <h2 class="auth-brand-mobile font-serif fs-1 text-charcoal mb-3 mb-md-4 d-lg-none">LUMENORA</h2>
          <h1 class="font-serif fs-2 text-charcoal mb-2 fw-semibold">Welcome Back</h1>
          <p class="text-charcoal-50 fs-6 mb-0">Sign in to your Lumenora account.</p>
        </div>

        <?php if ($errorMessage !== ''): ?>
          <div class="alert alert-danger rounded-3 mb-4 p-3 text-center fw-medium" style="font-size: 14px;">
            <?php echo htmlspecialchars($errorMessage); ?>
          </div>
        <?php endif; ?>

        <?php if (isset($_GET['logged_out'])): ?>
          <div class="alert alert-success rounded-3 mb-4 p-3 text-center fw-medium" style="font-size: 14px;">
            You have signed out successfully.
          </div>
        <?php endif; ?>

        <form action="login.php" method="POST" data-auth-form="login" class="auth-form-card d-flex flex-column gap-3 gap-md-4 shadow-sm p-4 p-md-5 border border-charcoal-10 rounded-4 bg-white">
          <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrfToken()); ?>">

          <div class="form-group">
            <label for="email" class="form-label fw-semibold text-charcoal mb-2" style="font-size: 14px;">Email Address</label>
            <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($email); ?>" required autocomplete="email" class="form-control rounded-3 py-2 px-3 text-charcoal" style="border: 1.5px solid #e2e8f0; box-shadow: none;" placeholder="you@email.com">
          </div>

          <div class="form-group">
            <label for="password" class="form-label fw-semibold text-charcoal mb-2" style="font-size: 14px;">Password</label>
            <input type="password" name="password" id="password" required autocomplete="current-password" class="form-control rounded-3 py-2 px-3 text-charcoal" style="border: 1.5px solid #e2e8f0; box-shadow: none;" placeholder="••••••••">
          </div>

          <button type="submit" class="btn btn-dark w-100 py-2 mt-1 rounded-3 fs-6 fw-medium shadow-sm" style="background-color: #1a1a1a;">Sign In</button>
        </form>

        <div class="mt-4 mt-md-5 text-center fw-medium text-charcoal-50" style="font-size: 14px;">
          Don't have an account? <a href="register.php" class="text-charcoal fw-bold text-decoration-none border-bottom border-dark pb-1 ms-1">Create one</a>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="js/auth-validation.js"></script>
<?php require_once __DIR__ . '/footer.php'; ?>
