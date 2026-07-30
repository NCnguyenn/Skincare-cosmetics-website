<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/auth_service.php';
require_once __DIR__ . '/lib/profile_service.php';
require_once __DIR__ . '/lib/avatar_service.php';
require_once __DIR__ . '/lib/address_service.php';
require_once __DIR__ . '/lib/order_service.php';

$userId = requireAuthenticatedUser();
$db = getDB();
$user = findUserById($db, $userId);
if ($user === null) {
    logoutUser();
    redirectTo('login.php');
}
if ((int) $user['profile_completed'] !== 1) {
    redirectTo('profile-setup.php');
}

$locationsPath = __DIR__ . '/assets/data/vn-locations.json';
$requestedTab = (string) ($_GET['tab'] ?? 'overview');
$activeTab = in_array($requestedTab, ['overview', 'profile', 'addresses', 'orders'], true) ? $requestedTab : 'overview';
$ordersResult = in_array($activeTab, ['overview', 'orders'], true)
    ? listUserOrders($db, $userId, max(1, (int) ($_GET['page'] ?? 1)), $activeTab === 'overview' ? 3 : 10)
    : ['ok' => true, 'orders' => [], 'pagination' => null];
$result = null;
$profileValues = [
    'full_name' => (string) $user['full_name'],
    'date_of_birth' => (string) $user['date_of_birth'],
    'gender' => (string) $user['gender'],
    'phone' => (string) $user['phone'],
];
$addressValues = [
    'address_id' => '',
    'recipient_name' => '',
    'phone' => '',
    'province_code' => '',
    'district_code' => '',
    'ward_code' => '',
    'address_line' => '',
    'postal_code' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['action'] ?? '');
    $activeTab = $action === 'update_profile' ? 'profile' : 'addresses';

    if (!verifyCsrfToken(isset($_POST['csrf_token']) ? (string) $_POST['csrf_token'] : null)) {
        $result = ['ok' => false, 'error' => 'Your session has expired. Please try again.'];
    } else {
        switch ($action) {
            case 'update_profile':
                $profileValues = [
                    'full_name' => (string) ($_POST['full_name'] ?? ''),
                    'date_of_birth' => (string) ($_POST['date_of_birth'] ?? ''),
                    'gender' => (string) ($_POST['gender'] ?? ''),
                    'phone' => (string) ($_POST['phone'] ?? ''),
                ];

                // Validate avatar first (no write). Only persist after a successful profile update.
                $avatarCheck = validateAvatarUpload(
                    isset($_FILES['avatar']) && is_array($_FILES['avatar']) ? $_FILES['avatar'] : null
                );
                if (!$avatarCheck['ok']) {
                    $result = $avatarCheck;
                    break;
                }

                $result = updateUserProfile(
                    $db,
                    $userId,
                    $profileValues['full_name'],
                    $profileValues['date_of_birth'],
                    $profileValues['gender'],
                    $profileValues['phone']
                );
                if (!$result['ok']) {
                    break;
                }

                if (!empty($avatarCheck['present'])) {
                    $avatarDir = avatarUploadDirectory(__DIR__);
                    $savedAvatar = saveUserAvatar(
                        $userId,
                        (string) $avatarCheck['tmp_path'],
                        (string) $avatarCheck['extension'],
                        $avatarDir
                    );
                    if (!$savedAvatar['ok']) {
                        // Profile fields were saved; surface avatar failure without claiming full success.
                        $result = [
                            'ok' => false,
                            'error' => (string) ($savedAvatar['error'] ?? 'The avatar could not be saved. Please try again.'),
                            'profile_saved' => true,
                        ];
                        break;
                    }
                }
                break;

            case 'create_address':
            case 'update_address':
                foreach (array_keys($addressValues) as $field) {
                    $addressValues[$field] = (string) ($_POST[$field] ?? '');
                }
                $addressInput = [
                    'recipient_name' => $addressValues['recipient_name'],
                    'phone' => $addressValues['phone'],
                    'province_code' => $addressValues['province_code'],
                    'district_code' => $addressValues['district_code'],
                    'ward_code' => $addressValues['ward_code'],
                    'address_line' => $addressValues['address_line'],
                    'postal_code' => $addressValues['postal_code'],
                ];
                $result = $action === 'create_address'
                    ? createUserAddress($db, $userId, $addressInput, $locationsPath)
                    : updateUserAddress($db, $userId, (int) $addressValues['address_id'], $addressInput, $locationsPath);
                break;

            case 'delete_address':
                $result = deleteUserAddress($db, $userId, (int) ($_POST['address_id'] ?? 0));
                break;

            case 'set_default_address':
                $result = setDefaultAddress($db, $userId, (int) ($_POST['address_id'] ?? 0));
                break;

            default:
                $result = ['ok' => false, 'error' => 'Unsupported profile action.'];
        }
    }

    if (($result['ok'] ?? false) === true) {
        $tab = $action === 'update_profile' ? 'profile' : 'addresses';
        redirectTo("profile.php?tab={$tab}&saved=1");
    }
}

$addressResult = listUserAddresses($db, $userId);
$addresses = $addressResult['ok'] ? $addressResult['addresses'] : [];
$defaultAddress = null;
foreach ($addresses as $address) {
    if (!empty($address['is_default'])) {
        $defaultAddress = $address;
        break;
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && isset($_GET['edit'])) {
    $editId = (int) $_GET['edit'];
    foreach ($addresses as $address) {
        if ((int) $address['id'] === $editId) {
            foreach (array_keys($addressValues) as $field) {
                $addressValues[$field] = (string) ($address[$field] ?? '');
            }
            $activeTab = 'addresses';
            break;
        }
    }
}

$editingAddress = ($addressValues['province_code'] !== '' || $addressValues['address_id'] !== '') ? [
    'province_code' => $addressValues['province_code'],
    'district_code' => $addressValues['district_code'],
    'ward_code' => $addressValues['ward_code'],
] : null;
$initials = profileInitials((string) $user['full_name']);
$csrf = csrfToken();

$avatarUrl = resolveUserAvatarUrl($userId, avatarUploadDirectory(__DIR__));

require_once __DIR__ . '/header.php';

$breadcrumbs = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'My Profile']
];
require __DIR__ . '/partials/breadcrumb.php';
?>

<main class="profile-page bg-background min-vh-100 pb-4 pb-md-5">
  <!-- Profile Banner -->
  <div class="profile-banner w-100 position-relative" style="background: url('images/profile_banner.png') center/cover no-repeat;">
    <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-25"></div>
  </div>

  <div class="profile-shell container-xxl position-relative">
    <!-- Avatar & Info -->
    <div class="profile-header profile-account-hero d-flex flex-column flex-md-row align-items-center align-items-md-end gap-3 gap-md-4 mb-4 mb-md-5">
      <div class="position-relative">
        <div class="profile-avatar rounded-circle overflow-hidden border border-4 border-white shadow bg-white">
          <img src="<?php echo htmlspecialchars($avatarUrl); ?>" alt="Avatar" width="120" height="120">
        </div>
      </div>
      <div class="profile-identity text-center text-md-start flex-grow-1 min-w-0 w-100">
        <h1 class="font-serif text-charcoal mb-1 fw-bold"><?php echo htmlspecialchars((string) $user['full_name'], ENT_QUOTES, 'UTF-8'); ?></h1>
        <p class="text-charcoal-50 mb-0"><?php echo htmlspecialchars((string) $user['email'], ENT_QUOTES, 'UTF-8'); ?></p>
      </div>
      <div class="w-100 w-md-auto">
        <form action="logout.php" method="POST" class="mb-0">
          <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8'); ?>">
          <button type="submit" class="btn btn-dark rounded-3 px-4 py-2 fw-medium shadow-sm w-100 w-md-auto">Sign Out</button>
        </form>
      </div>
    </div>

    <!-- Main Layout: Sidebar & Content -->
    <div class="profile-layout row g-3 g-lg-4 mt-1">
      <aside class="profile-sidebar col-12 col-lg-3">
        <nav class="profile-tabs nav nav-pills flex-column gap-2 mb-3 mb-lg-4" aria-label="Account sections">
          <a class="nav-link profile-nav-link <?php echo $activeTab === 'overview' ? 'active' : ''; ?>" href="profile.php?tab=overview"><i class="fa-solid fa-table-cells-large" aria-hidden="true"></i><span>Overview</span></a>
          <a class="nav-link profile-nav-link <?php echo $activeTab === 'profile' ? 'active' : ''; ?>" href="profile.php?tab=profile"><i class="fa-regular fa-user" aria-hidden="true"></i><span>Personal info</span></a>
          <a class="nav-link profile-nav-link <?php echo $activeTab === 'addresses' ? 'active' : ''; ?>" href="profile.php?tab=addresses"><i class="fa-solid fa-location-dot" aria-hidden="true"></i><span>Addresses</span></a>
          <a class="nav-link profile-nav-link <?php echo $activeTab === 'orders' ? 'active' : ''; ?>" href="profile.php?tab=orders"><i class="fa-solid fa-bag-shopping" aria-hidden="true"></i><span>Order history</span></a>
        </nav>
      </aside>

      <div class="profile-content col-12 col-lg-9 min-w-0">

    <?php if (isset($_GET['saved']) && $_GET['saved'] === '1'): ?>
      <div class="alert alert-success rounded-3" role="status">Your changes have been saved.</div>
    <?php endif; ?>
    <?php if ($result !== null && !($result['ok'] ?? false)): ?>
      <div class="alert alert-danger rounded-3" role="alert">
        <?php echo htmlspecialchars((string) $result['error'], ENT_QUOTES, 'UTF-8'); ?>
        <?php if (!empty($result['profile_saved'])): ?>
          <span class="d-block mt-1">Your profile details were saved, but the avatar was not updated.</span>
        <?php endif; ?>
      </div>
    <?php endif; ?>
    <?php if (!$addressResult['ok'] && $activeTab === 'addresses'): ?>
      <div class="alert alert-danger rounded-3" role="alert"><?php echo htmlspecialchars((string) $addressResult['error'], ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <?php if ($activeTab === 'overview'): ?>
      <section class="profile-overview" aria-labelledby="overview-heading">
        <div class="profile-page-heading d-flex flex-column flex-sm-row align-items-sm-end justify-content-between gap-3 mb-4">
          <div>
            <p class="profile-eyebrow mb-2">MY ACCOUNT</p>
            <h2 id="overview-heading" class="font-serif mb-0">Account overview</h2>
          </div>
          <a class="profile-text-link" href="shop.php">Continue shopping <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        </div>

        <div class="profile-overview-grid mb-4">
          <article class="profile-summary-card">
            <p class="profile-card-label">PERSONAL INFORMATION</p>
            <div class="d-flex align-items-center gap-3 mb-4">
              <img class="profile-summary-avatar" src="<?php echo htmlspecialchars($avatarUrl, ENT_QUOTES, 'UTF-8'); ?>" alt="" width="76" height="76">
              <div>
                <h3 class="font-serif fs-4 mb-1"><?php echo htmlspecialchars((string) $user['full_name'], ENT_QUOTES, 'UTF-8'); ?></h3>
                <p class="text-charcoal-50 mb-0"><?php echo htmlspecialchars((string) $user['email'], ENT_QUOTES, 'UTF-8'); ?></p>
              </div>
            </div>
            <dl class="profile-summary-list">
              <div><dt>Phone</dt><dd><?php echo htmlspecialchars((string) $user['phone'], ENT_QUOTES, 'UTF-8'); ?></dd></div>
              <div><dt>Date of birth</dt><dd><?php echo htmlspecialchars((string) $user['date_of_birth'], ENT_QUOTES, 'UTF-8'); ?></dd></div>
              <div><dt>Gender</dt><dd><?php echo htmlspecialchars((string) $user['gender'], ENT_QUOTES, 'UTF-8'); ?></dd></div>
            </dl>
            <a class="profile-text-link mt-auto" href="profile.php?tab=profile">Edit information <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
          </article>

          <article class="profile-summary-card">
            <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
              <p class="profile-card-label mb-0">DEFAULT ADDRESS</p>
              <?php if ($defaultAddress !== null): ?><span class="profile-default-label">DEFAULT</span><?php endif; ?>
            </div>
            <?php if ($defaultAddress !== null): ?>
              <h3 class="font-serif fs-4 mb-3"><?php echo htmlspecialchars((string) $defaultAddress['recipient_name'], ENT_QUOTES, 'UTF-8'); ?></h3>
              <p class="mb-2"><?php echo htmlspecialchars((string) $defaultAddress['phone'], ENT_QUOTES, 'UTF-8'); ?></p>
              <address class="profile-address-copy mb-4">
                <?php echo htmlspecialchars((string) $defaultAddress['address_line'], ENT_QUOTES, 'UTF-8'); ?><br>
                <?php echo htmlspecialchars((string) $defaultAddress['ward_name'], ENT_QUOTES, 'UTF-8'); ?>, <?php echo htmlspecialchars((string) $defaultAddress['district_name'], ENT_QUOTES, 'UTF-8'); ?><br>
                <?php echo htmlspecialchars((string) $defaultAddress['province_name'], ENT_QUOTES, 'UTF-8'); ?><?php if ((string) ($defaultAddress['postal_code'] ?? '') !== ''): ?> <?php echo htmlspecialchars((string) $defaultAddress['postal_code'], ENT_QUOTES, 'UTF-8'); ?><?php endif; ?>
              </address>
            <?php else: ?>
              <h3 class="font-serif fs-4 mb-2">No saved address</h3>
              <p class="text-charcoal-50 mb-4">Add an address to keep your account details ready for checkout.</p>
            <?php endif; ?>
            <a class="profile-text-link mt-auto" href="profile.php?tab=addresses">Manage addresses <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
          </article>
        </div>

        <section class="profile-orders-panel" aria-labelledby="recent-orders-heading">
          <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
            <div>
              <p class="profile-card-label mb-1">PURCHASES</p>
              <h3 id="recent-orders-heading" class="font-serif fs-4 mb-0">Recent orders</h3>
            </div>
            <a class="profile-text-link" href="profile.php?tab=orders">View all orders <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
          </div>
          <?php if (!$ordersResult['ok']): ?>
            <p class="text-danger mb-0"><?php echo htmlspecialchars((string) $ordersResult['error'], ENT_QUOTES, 'UTF-8'); ?></p>
          <?php elseif ($ordersResult['orders'] === []): ?>
            <p class="text-charcoal-50 mb-0">No orders yet. Your completed purchases will appear here.</p>
          <?php else: ?>
            <div class="profile-order-list">
              <?php foreach ($ordersResult['orders'] as $order): ?>
                <article class="profile-order-row">
                  <div><span class="profile-order-label">ORDER</span><strong><?php echo htmlspecialchars((string) $order['order_number'], ENT_QUOTES, 'UTF-8'); ?></strong></div>
                  <div><span class="profile-order-label">PLACED</span><span><?php echo htmlspecialchars((string) ($order['placed_at'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></span></div>
                  <div><span class="profile-order-label">ITEMS</span><span><?php echo (int) $order['item_count']; ?> item(s)</span></div>
                  <div><span class="profile-order-label">PAYMENT</span><span><?php echo htmlspecialchars((string) ($order['payment']['method'] ?? 'Pending'), ENT_QUOTES, 'UTF-8'); ?> · <?php echo htmlspecialchars((string) ($order['payment']['status'] ?? 'pending'), ENT_QUOTES, 'UTF-8'); ?></span></div>
                  <div><span class="profile-order-label">ORDER STATUS</span><span class="profile-status-label"><?php echo htmlspecialchars((string) $order['status'], ENT_QUOTES, 'UTF-8'); ?></span></div>
                  <div><span class="profile-order-label">TOTAL</span><strong><?php echo htmlspecialchars((string) $order['currency'], ENT_QUOTES, 'UTF-8'); ?> <?php echo number_format((float) $order['total'], 2); ?></strong></div>
                  <a class="profile-text-link" href="order-detail.php?order=<?php echo rawurlencode((string) $order['order_number']); ?>">View details <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                </article>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </section>
      </section>
    <?php elseif ($activeTab === 'profile'): ?>
      <section class="profile-panel profile-form-panel bg-white border border-charcoal-10 p-3 p-sm-4 p-md-5" aria-labelledby="personal-heading">
        <p class="profile-eyebrow mb-2">MY ACCOUNT</p>
        <h2 id="personal-heading" class="font-serif fs-2 mb-2">Personal information</h2>
        <p class="text-charcoal-50 mb-4">Keep the details connected to your Lumenora account up to date.</p>
        <form action="profile.php?tab=profile" method="POST" enctype="multipart/form-data" class="profile-form-grid row g-3 g-md-4">
          <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8'); ?>">
          <input type="hidden" name="action" value="update_profile">
          <div class="col-12 col-md-4 profile-avatar-upload">
            <img src="<?php echo htmlspecialchars($avatarUrl, ENT_QUOTES, 'UTF-8'); ?>" alt="Current profile avatar" class="profile-form-avatar" width="112" height="112">
            <label for="avatar" class="form-label fw-semibold mt-3">Profile avatar</label>
            <input id="avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/gif,image/webp" class="form-control rounded-3 py-2 px-3">
            <div class="form-text text-muted">Optional. JPEG, PNG, GIF, or WebP · max 2 MB.</div>
          </div>
          <div class="col-12 col-md-8">
            <div class="row g-3 g-md-4">
          <div class="col-12 col-lg-6">
            <label for="profile-email" class="form-label fw-semibold">Email</label>
            <input id="profile-email" type="email" class="form-control rounded-3 py-2 px-3 bg-light" value="<?php echo htmlspecialchars((string) $user['email'], ENT_QUOTES, 'UTF-8'); ?>" readonly>
            <div class="form-text text-muted">Your sign-in email cannot be changed here.</div>
          </div>
          <div class="col-12 col-lg-6">
            <label for="full-name" class="form-label fw-semibold">Full name</label>
            <input id="full-name" name="full_name" type="text" maxlength="120" class="form-control rounded-3 py-2 px-3" value="<?php echo htmlspecialchars($profileValues['full_name'], ENT_QUOTES, 'UTF-8'); ?>" required>
          </div>
          <div class="col-12 col-lg-6">
            <label for="profile-phone" class="form-label fw-semibold">Phone</label>
            <input id="profile-phone" name="phone" type="tel" maxlength="30" class="form-control rounded-3 py-2 px-3" value="<?php echo htmlspecialchars($profileValues['phone'], ENT_QUOTES, 'UTF-8'); ?>" required>
          </div>
          <div class="col-12 col-lg-6">
            <label for="date-of-birth" class="form-label fw-semibold">Date of birth</label>
            <input id="date-of-birth" name="date_of_birth" type="date" class="form-control rounded-3 py-2 px-3" value="<?php echo htmlspecialchars($profileValues['date_of_birth'], ENT_QUOTES, 'UTF-8'); ?>" max="<?php echo date('Y-m-d'); ?>" required>
          </div>
          <div class="col-12 col-lg-6">
            <label for="gender" class="form-label fw-semibold">Gender</label>
            <select id="gender" name="gender" class="form-select rounded-3 py-2 px-3" required>
              <?php foreach (['female' => 'Female', 'male' => 'Male', 'non_binary' => 'Non-binary', 'other' => 'Other', 'prefer_not_to_say' => 'Prefer not to say'] as $value => $label): ?>
                <option value="<?php echo htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $profileValues['gender'] === $value ? 'selected' : ''; ?>><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
            </div>
          </div>
          <div class="col-12 profile-save-row mt-2 mt-md-3"><p class="text-charcoal-50 mb-0"><i class="fa-solid fa-lock me-2" aria-hidden="true"></i>Your profile information is managed securely.</p><button type="submit" class="btn btn-dark rounded-3 px-4 px-md-5 py-2 fw-medium shadow-sm">Save profile</button></div>
        </form>
      </section>
    <?php elseif ($activeTab === 'addresses'): ?>
      <section class="profile-addresses" aria-labelledby="addresses-heading">
        <div class="profile-page-heading d-flex flex-column flex-sm-row justify-content-between align-items-sm-end gap-3 mb-4">
          <div><p class="profile-eyebrow mb-2">MY ACCOUNT</p><h2 id="addresses-heading" class="font-serif fs-2 mb-0">Saved addresses</h2></div>
          <a href="#address-form" class="btn profile-outline-button">Add address</a>
        </div>

        <?php if ($addressResult['ok'] && count($addresses) === 0): ?>
          <div class="border border-charcoal-10 p-4 p-md-5 text-center mb-4">
            <h3 class="font-serif fs-4">No saved addresses</h3>
            <p class="text-charcoal-50">Save a delivery address to make checkout faster.</p>
            <a href="#address-form" class="btn btn-dark rounded-3">Add your first address</a>
          </div>
        <?php else: ?>
          <div class="profile-address-grid row g-3 mb-4">
            <?php foreach ($addresses as $address): ?>
              <div class="col-12 col-lg-6">
                <article class="profile-address-card border border-charcoal-10 p-4 h-100 d-flex flex-column">
                  <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                    <h3 class="font-serif fs-5 mb-0"><?php echo htmlspecialchars((string) $address['recipient_name'], ENT_QUOTES, 'UTF-8'); ?></h3>
                    <?php if ($address['is_default']): ?>
                      <span class="badge bg-dark rounded-3">Mặc định</span>
                    <?php else: ?>
                      <span class="badge bg-secondary rounded-3">Địa chỉ phụ</span>
                    <?php endif; ?>
                  </div>
                  <p class="mb-2"><?php echo htmlspecialchars((string) $address['phone'], ENT_QUOTES, 'UTF-8'); ?></p>
                  <address class="text-charcoal-50 mb-4">
                    <?php echo htmlspecialchars((string) $address['address_line'], ENT_QUOTES, 'UTF-8'); ?><br>
                    <?php echo htmlspecialchars((string) $address['ward_name'], ENT_QUOTES, 'UTF-8'); ?>,
                    <?php echo htmlspecialchars((string) $address['district_name'], ENT_QUOTES, 'UTF-8'); ?>,
                    <?php echo htmlspecialchars((string) $address['province_name'], ENT_QUOTES, 'UTF-8'); ?>
                    <?php if ((string) ($address['postal_code'] ?? '') !== ''): ?><br><?php echo htmlspecialchars((string) $address['postal_code'], ENT_QUOTES, 'UTF-8'); ?><?php endif; ?>
                  </address>
                  <div class="address-actions d-flex flex-wrap gap-2 mt-auto">
                    <a href="profile.php?tab=addresses&amp;edit=<?php echo (int) $address['id']; ?>#address-form" class="btn btn-sm btn-outline-dark rounded-3 px-3">Edit</a>
                    <?php if (!$address['is_default']): ?>
                      <form action="profile.php?tab=addresses" method="POST" class="d-inline">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="hidden" name="action" value="set_default_address">
                        <input type="hidden" name="address_id" value="<?php echo htmlspecialchars((string) $address['id'], ENT_QUOTES, 'UTF-8'); ?>">
                        <button type="submit" class="btn btn-sm btn-outline-dark rounded-3 px-3">Make default</button>
                      </form>
                    <?php endif; ?>
                    <form action="profile.php?tab=addresses" method="POST" class="d-inline">
                      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8'); ?>">
                      <input type="hidden" name="action" value="delete_address">
                      <input type="hidden" name="address_id" value="<?php echo htmlspecialchars((string) $address['id'], ENT_QUOTES, 'UTF-8'); ?>">
                      <button type="submit" class="btn btn-sm btn-outline-danger rounded-3 px-3">Delete</button>
                    </form>
                  </div>
                </article>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <div id="address-form" class="profile-form-panel border border-charcoal-10 p-4 p-md-5 scroll-mt-4">
          <h2 class="font-serif fs-3 mb-4"><?php echo $addressValues['address_id'] !== '' ? 'Edit address' : 'Add an address'; ?></h2>
          <form action="profile.php?tab=addresses#address-form" method="POST" class="profile-address-form row g-3">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8'); ?>">
            <?php if ($addressValues['address_id'] !== ''): ?>
              <input type="hidden" name="action" value="update_address">
              <input type="hidden" name="address_id" value="<?php echo htmlspecialchars($addressValues['address_id'], ENT_QUOTES, 'UTF-8'); ?>">
            <?php else: ?>
              <input type="hidden" name="action" value="create_address">
            <?php endif; ?>
            <div class="col-12 col-md-6">
              <label for="recipient-name" class="form-label fw-semibold">Recipient name</label>
              <input id="recipient-name" name="recipient_name" type="text" maxlength="120" class="form-control rounded-3" value="<?php echo htmlspecialchars($addressValues['recipient_name'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="col-12 col-md-6">
              <label for="address-phone" class="form-label fw-semibold">Phone</label>
              <input id="address-phone" name="phone" type="tel" maxlength="30" class="form-control rounded-3" value="<?php echo htmlspecialchars($addressValues['phone'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="col-12 col-sm-6 col-lg-4">
              <label for="province-code" class="form-label fw-semibold">Province / City</label>
              <select id="province-code" name="province_code" class="form-select rounded-3" data-location-select required><option value="">Choose Province/City</option></select>
            </div>
            <div class="col-12 col-sm-6 col-lg-4">
              <label for="district-code" class="form-label fw-semibold">District</label>
              <select id="district-code" name="district_code" class="form-select rounded-3" data-location-select required><option value="">Choose District</option></select>
            </div>
            <div class="col-12 col-sm-6 col-lg-4">
              <label for="ward-code" class="form-label fw-semibold">Ward / Commune</label>
              <select id="ward-code" name="ward_code" class="form-select rounded-3" data-location-select required><option value="">Choose Ward/Commune</option></select>
            </div>
            <div class="col-12">
              <p data-location-error hidden class="text-danger mb-0">Không thể tải dữ liệu địa chỉ. Vui lòng tải lại trang.</p>
            </div>
            <div class="col-12 col-md-8">
              <label for="address-line" class="form-label fw-semibold">Street address</label>
              <input id="address-line" name="address_line" type="text" maxlength="255" class="form-control rounded-3" value="<?php echo htmlspecialchars($addressValues['address_line'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="col-12 col-md-4">
              <label for="postal-code" class="form-label fw-semibold">Postal code <span class="fw-normal text-charcoal-50">(optional)</span></label>
              <input id="postal-code" name="postal_code" type="text" maxlength="20" class="form-control rounded-3" value="<?php echo htmlspecialchars($addressValues['postal_code'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <div class="col-12 d-flex flex-wrap gap-2">
              <button type="submit" class="btn btn-dark rounded-3 px-4"><?php echo $addressValues['address_id'] !== '' ? 'Save address' : 'Add address'; ?></button>
              <?php if ($addressValues['address_id'] !== ''): ?><a href="profile.php?tab=addresses#address-form" class="btn btn-outline-dark rounded-3">Cancel</a><?php endif; ?>
            </div>
          </form>
        </div>
      </section>
    <?php else: ?>
      <section class="profile-order-history" aria-labelledby="orders-heading">
        <div class="profile-page-heading mb-4"><p class="profile-eyebrow mb-2">MY ACCOUNT</p><h2 id="orders-heading" class="font-serif fs-2 mb-2">Order history</h2><p class="text-charcoal-50 mb-0">Review your orders and open their details in one place.</p></div>
        <?php if (!$ordersResult['ok']): ?>
          <div class="alert alert-danger rounded-3" role="alert"><?php echo htmlspecialchars((string) $ordersResult['error'], ENT_QUOTES, 'UTF-8'); ?></div>
        <?php elseif ($ordersResult['orders'] === []): ?>
          <div class="border border-charcoal-10 p-5 text-center"><h3 class="font-serif fs-4">No orders yet</h3><p class="text-charcoal-50">Your completed purchases will appear here.</p><a class="btn btn-dark rounded-3" href="shop.php">Shop now</a></div>
        <?php else: ?>
          <div class="profile-orders-panel profile-order-list">
            <?php foreach ($ordersResult['orders'] as $order): ?>
              <article class="profile-order-row">
                <div><h3 class="font-serif fs-5 mb-1"><?php echo htmlspecialchars((string) $order['order_number'], ENT_QUOTES, 'UTF-8'); ?></h3><p class="text-charcoal-50 mb-0"><?php echo htmlspecialchars((string) ($order['placed_at'] ?? ''), ENT_QUOTES, 'UTF-8'); ?> · <?php echo (int) $order['item_count']; ?> item(s)</p></div>
                <div class="text-md-end"><p class="mb-1"><?php echo htmlspecialchars((string) $order['currency'], ENT_QUOTES, 'UTF-8'); ?> <?php echo number_format((float) $order['total'], 2); ?></p><p class="text-charcoal-50 mb-2"><?php echo htmlspecialchars((string) ($order['payment']['method'] ?? 'Pending'), ENT_QUOTES, 'UTF-8'); ?> · <?php echo htmlspecialchars((string) $order['status'], ENT_QUOTES, 'UTF-8'); ?></p><a href="order-detail.php?order=<?php echo rawurlencode((string) $order['order_number']); ?>">View details</a></div>
              </article>
            <?php endforeach; ?>
          </div>
          <?php $pagination = $ordersResult['pagination']; if ($pagination !== null && (int) $pagination['total_pages'] > 1): ?>
            <nav class="mt-4" aria-label="Order history pages"><ul class="pagination justify-content-center">
              <?php $page = (int) $pagination['page']; $pages = (int) $pagination['total_pages']; ?>
              <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>"><a class="page-link" href="profile.php?tab=orders&amp;page=<?php echo max(1, $page - 1); ?>">Previous</a></li>
              <?php for ($number = 1; $number <= $pages; $number++): ?><li class="page-item <?php echo $number === $page ? 'active' : ''; ?>"><a class="page-link" href="profile.php?tab=orders&amp;page=<?php echo $number; ?>"><?php echo $number; ?></a></li><?php endfor; ?>
              <li class="page-item <?php echo $page >= $pages ? 'disabled' : ''; ?>"><a class="page-link" href="profile.php?tab=orders&amp;page=<?php echo min($pages, $page + 1); ?>">Next</a></li>
            </ul></nav>
          <?php endif; ?>
        <?php endif; ?>
      </section>
    <?php endif; ?>
      </div> <!-- end col-lg-9 -->
    </div> <!-- end row -->
  </div> <!-- end container -->
</main>

<script>
window.LUMENORA_PROFILE = <?php echo json_encode([
    'locationsUrl' => 'assets/data/vn-locations.json',
    'editingAddress' => $editingAddress,
], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
</script>
<script src="js/profile-addresses.js"></script>
<?php require_once __DIR__ . '/footer.php'; ?>
