<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/auth_service.php';

if (($userId = currentUserId()) !== null) {
    $currentUser = findUserById(getDB(), $userId);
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
            redirectTo((int) $user['profile_completed'] === 1 ? 'index.php' : 'profile-setup.php');
        }
    }
}

require_once __DIR__ . '/header.php';
?>

<div class="d-flex align-items-center justify-content-center bg-background px-3 py-5" style="min-height: 80vh;">
  <div class="w-100 border border-charcoal-10 p-4 p-md-5" style="max-width: 450px;">
    <div class="text-center mb-5">
      <h1 class="font-serif fs-2 text-charcoal mb-2">Welcome Back</h1>
      <p class="text-xs uppercase tracking-wider text-charcoal-50 fw-bold mb-0" style="font-size: 11px;">Sign in to your Lumenora account.</p>
    </div>

    <?php if ($errorMessage !== ''): ?>
      <div class="alert alert-danger rounded-0 mb-4 p-3 text-center text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.1em;">
        <?php echo htmlspecialchars($errorMessage); ?>
      </div>
    <?php endif; ?>

    <?php if (isset($_GET['logged_out'])): ?>
      <div class="alert alert-success rounded-0 mb-4 p-3 text-center text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.1em;">You have signed out.</div>
    <?php endif; ?>

    <form action="login.php" method="POST" class="d-flex flex-column gap-4">
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrfToken()); ?>">
      <div>
        <label for="email" class="form-label text-charcoal-50 fw-bold text-uppercase mb-2" style="font-size: 10px; letter-spacing: 0.15em;">Email Address</label>
        <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($email); ?>" required autocomplete="email" class="form-control border-0 border-bottom border-charcoal-20 rounded-0 bg-transparent py-2 text-charcoal" style="font-size: 13px; box-shadow: none;" placeholder="you@email.com">
      </div>
      <div>
        <label for="password" class="form-label text-charcoal-50 fw-bold text-uppercase mb-2" style="font-size: 10px; letter-spacing: 0.15em;">Password</label>
        <input type="password" name="password" id="password" required autocomplete="current-password" class="form-control border-0 border-bottom border-charcoal-20 rounded-0 bg-transparent py-2 text-charcoal" style="font-size: 13px; box-shadow: none;" placeholder="••••••••">
      </div>
      <button type="submit" class="btn btn-premium w-100 py-3 mt-3">Sign In</button>
    </form>

    <div class="mt-4 text-center text-xs uppercase font-bold tracking-wider text-charcoal-50" style="font-size: 11px; letter-spacing: 0.1em;">
      Don't have an account? <a href="register.php" class="text-charcoal text-decoration-none border-bottom border-charcoal-30 pb-0.5 hover:text-secondary-custom">Create one</a>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
