<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/auth_service.php';

$userId = requireAuthenticatedUser();
$db = getDB();
$user = findUserById($db, $userId);
if ($user === null) {
    logoutUser();
    redirectTo('login.php');
}
if ((int) $user['profile_completed'] === 1) {
    redirectTo('index.php');
}

$errorMessage = '';
$values = [
    'full_name' => (string) ($user['full_name'] ?? ''),
    'date_of_birth' => (string) ($user['date_of_birth'] ?? ''),
    'gender' => (string) ($user['gender'] ?? ''),
    'phone' => (string) ($user['phone'] ?? ''),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($values) as $field) {
        $values[$field] = trim((string) ($_POST[$field] ?? ''));
    }

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        $errorMessage = 'Your session has expired. Please try again.';
    } else {
        $result = completeUserProfile($db, $userId, $values['full_name'], $values['date_of_birth'], $values['gender'], $values['phone']);
        if ($result['ok']) {
            redirectTo('index.php');
        }
        $errorMessage = $result['error'];
    }
}

require_once __DIR__ . '/header.php';

$breadcrumbs = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Profile Setup']
];
require __DIR__ . '/partials/breadcrumb.php';
?>

<div class="d-flex align-items-center justify-content-center bg-background px-3 py-5" style="min-height: 80vh;">
  <div class="w-100 border border-charcoal-10 p-4 p-md-5" style="max-width: 560px;">
    <div class="text-center mb-5">
      <p class="text-xs uppercase tracking-wider text-charcoal-50 fw-bold mb-2" style="font-size: 11px;">Step 2 of 2</p>
      <h1 class="font-serif fs-2 text-charcoal mb-2">Complete Your Profile</h1>
      <p class="text-charcoal-50 mb-0">This helps us personalise your Lumenora experience.</p>
    </div>

    <?php if ($errorMessage !== ''): ?>
      <div class="alert alert-danger rounded-0 mb-4 p-3 text-center text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.1em;">
        <?php echo htmlspecialchars($errorMessage); ?>
      </div>
    <?php endif; ?>

    <form action="profile-setup.php" method="POST" class="d-flex flex-column gap-4">
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrfToken()); ?>">
      <div>
        <label for="full_name" class="form-label text-charcoal-50 fw-bold text-uppercase mb-2" style="font-size: 10px; letter-spacing: 0.15em;">Profile Name</label>
        <input type="text" name="full_name" id="full_name" value="<?php echo htmlspecialchars($values['full_name']); ?>" required autocomplete="name" class="form-control border-0 border-bottom border-charcoal-20 rounded-0 bg-transparent py-2 text-charcoal" style="font-size: 13px; box-shadow: none;" placeholder="e.g. Mai Nguyen">
      </div>
      <div class="row g-3">
        <div class="col-md-6">
          <label for="date_of_birth" class="form-label text-charcoal-50 fw-bold text-uppercase mb-2" style="font-size: 10px; letter-spacing: 0.15em;">Date of Birth</label>
          <input type="date" name="date_of_birth" id="date_of_birth" value="<?php echo htmlspecialchars($values['date_of_birth']); ?>" required class="form-control border-0 border-bottom border-charcoal-20 rounded-0 bg-transparent py-2 text-charcoal" style="font-size: 13px; box-shadow: none;">
        </div>
        <div class="col-md-6">
          <label for="gender" class="form-label text-charcoal-50 fw-bold text-uppercase mb-2" style="font-size: 10px; letter-spacing: 0.15em;">Gender</label>
          <select name="gender" id="gender" required class="form-select border-0 border-bottom border-charcoal-20 rounded-0 bg-transparent py-2 text-charcoal" style="font-size: 13px; box-shadow: none;">
            <option value="">Select an option</option>
            <?php foreach (['female' => 'Female', 'male' => 'Male', 'non_binary' => 'Non-binary', 'other' => 'Other', 'prefer_not_to_say' => 'Prefer not to say'] as $value => $label): ?>
              <option value="<?php echo $value; ?>" <?php echo $values['gender'] === $value ? 'selected' : ''; ?>><?php echo $label; ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div>
        <label for="phone" class="form-label text-charcoal-50 fw-bold text-uppercase mb-2" style="font-size: 10px; letter-spacing: 0.15em;">Phone Number</label>
        <input type="tel" name="phone" id="phone" value="<?php echo htmlspecialchars($values['phone']); ?>" required autocomplete="tel" class="form-control border-0 border-bottom border-charcoal-20 rounded-0 bg-transparent py-2 text-charcoal" style="font-size: 13px; box-shadow: none;" placeholder="0901234567">
      </div>
      <button type="submit" class="btn btn-premium w-100 py-3 mt-3">Finish &amp; Go Home</button>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
