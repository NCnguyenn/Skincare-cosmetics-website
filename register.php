<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/auth_service.php';

if (currentUserId() !== null) {
    redirectTo('profile-setup.php');
}

$errorMessage = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));
    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $errorMessage = 'Your session has expired. Please try again.';
    } else {
        $result = registerUser(
            getDB(),
            $email,
            (string) ($_POST['password'] ?? ''),
            (string) ($_POST['confirm_password'] ?? ''),
            isset($_POST['agree'])
        );

        if ($result['ok']) {
            loginUser((int) $result['user_id']);
            redirectTo('profile-setup.php');
        }
        $errorMessage = $result['error'];
    }
}

require_once __DIR__ . '/header.php';

$breadcrumbs = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Create Account']
];
require __DIR__ . '/partials/breadcrumb.php';
?>

<div class="auth-page auth-page-register d-flex align-items-center justify-content-center bg-background px-3 py-4 py-md-5" style="min-height: 80vh;">
  <div class="auth-form-shell w-100 border border-charcoal-10 p-3 p-sm-4 p-md-5" style="max-width: 500px;">
    <div class="text-center mb-4 mb-md-5">
      <h1 class="font-serif fs-2 text-charcoal mb-2">Create Account</h1>
      <p class="text-xs uppercase tracking-wider text-charcoal-50 fw-bold mb-0" style="font-size: 11px;">Start with your email and a secure password.</p>
    </div>

    <?php if ($errorMessage !== ''): ?>
      <div class="alert alert-danger rounded-0 mb-4 p-3 text-center text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.1em;">
        <?php echo htmlspecialchars($errorMessage); ?>
      </div>
    <?php endif; ?>

    <form action="register.php" method="POST" data-auth-form="register" class="d-flex flex-column gap-3 gap-md-4">
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrfToken()); ?>">
      <div>
        <label for="email" class="form-label text-charcoal-50 fw-bold text-uppercase mb-2" style="font-size: 10px; letter-spacing: 0.15em;">Email</label>
        <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($email); ?>" required autocomplete="email" class="form-control border-0 border-bottom border-charcoal-20 rounded-0 bg-transparent py-2 text-charcoal" style="box-shadow: none;" placeholder="you@email.com">
      </div>
      <div>
        <label for="password" class="form-label text-charcoal-50 fw-bold text-uppercase mb-2" style="font-size: 10px; letter-spacing: 0.15em;">Password</label>
        <input type="password" name="password" id="password" required minlength="8" autocomplete="new-password" class="form-control border-0 border-bottom border-charcoal-20 rounded-0 bg-transparent py-2 text-charcoal" style="box-shadow: none;" placeholder="At least 8 characters">
      </div>
      <div>
        <label for="confirm_password" class="form-label text-charcoal-50 fw-bold text-uppercase mb-2" style="font-size: 10px; letter-spacing: 0.15em;">Confirm Password</label>
        <input type="password" name="confirm_password" id="confirm_password" required autocomplete="new-password" class="form-control border-0 border-bottom border-charcoal-20 rounded-0 bg-transparent py-2 text-charcoal" style="box-shadow: none;" placeholder="Re-enter password">
      </div>
      <label class="form-check d-flex align-items-start cursor-pointer px-0">
        <input type="checkbox" name="agree" value="1" required class="form-check-input me-3 mt-1" style="border-color: var(--color-charcoal); box-shadow: none;">
        <span class="text-xs text-charcoal-50 fw-bold text-uppercase tracking-wider" style="font-size: 10px; letter-spacing: 0.05em; line-height: 1.5;">I agree to the Terms and Privacy Policy.</span>
      </label>
      <button type="submit" class="btn btn-premium w-100 py-3 mt-2 mt-md-3">Create Account</button>
    </form>

    <div class="mt-4 text-center text-xs uppercase font-bold tracking-wider text-charcoal-50" style="font-size: 11px; letter-spacing: 0.1em;">
      Already have an account? <a href="login.php" class="text-charcoal text-decoration-none border-bottom border-charcoal-30 pb-0.5">Sign in</a>
    </div>
  </div>
</div>

<script src="js/auth-validation.js"></script>
<?php require_once __DIR__ . '/footer.php'; ?>
