<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/lib/auth.php';
require_once __DIR__ . '/lib/auth_service.php';
require_once __DIR__ . '/lib/profile_service.php';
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
$requestedTab = (string) ($_GET['tab'] ?? 'profile');
$activeTab = in_array($requestedTab, ['profile', 'addresses', 'orders'], true) ? $requestedTab : 'profile';
$ordersResult = $activeTab === 'orders'
    ? listUserOrders($db, $userId, max(1, (int) ($_GET['page'] ?? 1)), 10)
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
                $result = updateUserProfile(
                    $db,
                    $userId,
                    $profileValues['full_name'],
                    $profileValues['date_of_birth'],
                    $profileValues['gender'],
                    $profileValues['phone']
                );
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

require_once __DIR__ . '/header.php';
?>

<main class="bg-background min-h-screen py-4 py-md-5">
  <div class="container" style="max-width: 1040px;">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4 border-bottom border-charcoal-10 pb-3">
      <div>
        <p class="text-charcoal-50 text-uppercase fw-bold mb-2" style="font-size: 11px; letter-spacing: .14em;">My Lumenora</p>
        <h1 class="font-serif text-charcoal mb-0" style="font-size: clamp(2rem, 4vw, 3rem);">My Account</h1>
      </div>
      <form action="logout.php" method="POST" class="mb-0">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8'); ?>">
        <button type="submit" class="btn btn-outline-dark rounded-0 text-uppercase fw-bold" style="font-size: 11px; letter-spacing: .1em;">Sign Out</button>
      </form>
    </div>

    <div class="d-flex align-items-center gap-3 mb-4">
      <div class="d-flex align-items-center justify-content-center text-charcoal font-serif fs-4 bg-charcoal bg-opacity-5 border border-charcoal-30 flex-shrink-0" style="width: 56px; height: 56px;">
        <?php echo htmlspecialchars($initials, ENT_QUOTES, 'UTF-8'); ?>
      </div>
      <div class="overflow-hidden">
        <h2 class="font-serif fs-4 text-charcoal mb-1 text-truncate"><?php echo htmlspecialchars((string) $user['full_name'], ENT_QUOTES, 'UTF-8'); ?></h2>
        <p class="text-charcoal-50 mb-0 text-truncate"><?php echo htmlspecialchars((string) $user['email'], ENT_QUOTES, 'UTF-8'); ?></p>
      </div>
    </div>

    <nav class="nav nav-tabs border-charcoal-10 mb-4" aria-label="Account sections">
      <a class="nav-link rounded-0 <?php echo $activeTab === 'profile' ? 'active' : ''; ?>" href="profile.php?tab=profile">Personal information</a>
      <a class="nav-link rounded-0 <?php echo $activeTab === 'addresses' ? 'active' : ''; ?>" href="profile.php?tab=addresses">Address book</a>
      <a class="nav-link rounded-0 <?php echo $activeTab === 'orders' ? 'active' : ''; ?>" href="profile.php?tab=orders">Orders</a>
    </nav>

    <?php if (isset($_GET['saved']) && $_GET['saved'] === '1'): ?>
      <div class="alert alert-success rounded-0" role="status">Your changes have been saved.</div>
    <?php endif; ?>
    <?php if ($result !== null && !($result['ok'] ?? false)): ?>
      <div class="alert alert-danger rounded-0" role="alert"><?php echo htmlspecialchars((string) $result['error'], ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>
    <?php if (!$addressResult['ok'] && $activeTab === 'addresses'): ?>
      <div class="alert alert-danger rounded-0" role="alert"><?php echo htmlspecialchars((string) $addressResult['error'], ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <?php if ($activeTab === 'profile'): ?>
      <section class="border border-charcoal-10 p-4 p-md-5" aria-labelledby="personal-heading">
        <h2 id="personal-heading" class="font-serif fs-3 mb-4">Personal information</h2>
        <form action="profile.php?tab=profile" method="POST" class="row g-4">
          <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8'); ?>">
          <input type="hidden" name="action" value="update_profile">
          <div class="col-12 col-md-6">
            <label for="profile-email" class="form-label fw-semibold">Email</label>
            <input id="profile-email" type="email" class="form-control rounded-0" value="<?php echo htmlspecialchars((string) $user['email'], ENT_QUOTES, 'UTF-8'); ?>" readonly>
            <div class="form-text">Your sign-in email cannot be changed here.</div>
          </div>
          <div class="col-12 col-md-6">
            <label for="full-name" class="form-label fw-semibold">Full name</label>
            <input id="full-name" name="full_name" type="text" maxlength="120" class="form-control rounded-0" value="<?php echo htmlspecialchars($profileValues['full_name'], ENT_QUOTES, 'UTF-8'); ?>" required>
          </div>
          <div class="col-12 col-md-6">
            <label for="profile-phone" class="form-label fw-semibold">Phone</label>
            <input id="profile-phone" name="phone" type="tel" maxlength="30" class="form-control rounded-0" value="<?php echo htmlspecialchars($profileValues['phone'], ENT_QUOTES, 'UTF-8'); ?>" required>
          </div>
          <div class="col-12 col-md-6">
            <label for="date-of-birth" class="form-label fw-semibold">Date of birth</label>
            <input id="date-of-birth" name="date_of_birth" type="date" class="form-control rounded-0" value="<?php echo htmlspecialchars($profileValues['date_of_birth'], ENT_QUOTES, 'UTF-8'); ?>" max="<?php echo date('Y-m-d'); ?>" required>
          </div>
          <div class="col-12 col-md-6">
            <label for="gender" class="form-label fw-semibold">Gender</label>
            <select id="gender" name="gender" class="form-select rounded-0" required>
              <?php foreach (['female' => 'Female', 'male' => 'Male', 'non_binary' => 'Non-binary', 'other' => 'Other', 'prefer_not_to_say' => 'Prefer not to say'] as $value => $label): ?>
                <option value="<?php echo htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $profileValues['gender'] === $value ? 'selected' : ''; ?>><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-12"><button type="submit" class="btn btn-dark rounded-0 px-4">Save profile</button></div>
        </form>
      </section>
    <?php elseif ($activeTab === 'addresses'): ?>
      <section aria-labelledby="addresses-heading">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
          <h2 id="addresses-heading" class="font-serif fs-3 mb-0">Saved addresses</h2>
          <a href="#address-form" class="btn btn-outline-dark rounded-0">Add address</a>
        </div>

        <?php if ($addressResult['ok'] && count($addresses) === 0): ?>
          <div class="border border-charcoal-10 p-4 p-md-5 text-center mb-4">
            <h3 class="font-serif fs-4">No saved addresses</h3>
            <p class="text-charcoal-50">Save a delivery address to make checkout faster.</p>
            <a href="#address-form" class="btn btn-dark rounded-0">Add your first address</a>
          </div>
        <?php else: ?>
          <div class="row g-3 mb-4">
            <?php foreach ($addresses as $address): ?>
              <div class="col-12 col-lg-6">
                <article class="border border-charcoal-10 p-4 h-100 d-flex flex-column">
                  <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                    <h3 class="font-serif fs-5 mb-0"><?php echo htmlspecialchars((string) $address['recipient_name'], ENT_QUOTES, 'UTF-8'); ?></h3>
                    <?php if ($address['is_default']): ?>
                      <span class="badge bg-dark rounded-0">Mặc định</span>
                    <?php else: ?>
                      <span class="badge bg-secondary rounded-0">Địa chỉ phụ</span>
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
                  <div class="d-flex flex-wrap gap-2 mt-auto">
                    <a href="profile.php?tab=addresses&amp;edit=<?php echo (int) $address['id']; ?>#address-form" class="btn btn-sm btn-outline-dark rounded-0">Edit</a>
                    <?php if (!$address['is_default']): ?>
                      <form action="profile.php?tab=addresses" method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="hidden" name="action" value="set_default_address">
                        <input type="hidden" name="address_id" value="<?php echo htmlspecialchars((string) $address['id'], ENT_QUOTES, 'UTF-8'); ?>">
                        <button type="submit" class="btn btn-sm btn-outline-dark rounded-0">Make default</button>
                      </form>
                    <?php endif; ?>
                    <form action="profile.php?tab=addresses" method="POST">
                      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8'); ?>">
                      <input type="hidden" name="action" value="delete_address">
                      <input type="hidden" name="address_id" value="<?php echo htmlspecialchars((string) $address['id'], ENT_QUOTES, 'UTF-8'); ?>">
                      <button type="submit" class="btn btn-sm btn-outline-danger rounded-0">Delete</button>
                    </form>
                  </div>
                </article>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <div id="address-form" class="border border-charcoal-10 p-4 p-md-5 scroll-mt-4">
          <h2 class="font-serif fs-3 mb-4"><?php echo $addressValues['address_id'] !== '' ? 'Edit address' : 'Add an address'; ?></h2>
          <form action="profile.php?tab=addresses#address-form" method="POST" class="row g-3">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8'); ?>">
            <?php if ($addressValues['address_id'] !== ''): ?>
              <input type="hidden" name="action" value="update_address">
              <input type="hidden" name="address_id" value="<?php echo htmlspecialchars($addressValues['address_id'], ENT_QUOTES, 'UTF-8'); ?>">
            <?php else: ?>
              <input type="hidden" name="action" value="create_address">
            <?php endif; ?>
            <div class="col-12 col-md-6">
              <label for="recipient-name" class="form-label fw-semibold">Recipient name</label>
              <input id="recipient-name" name="recipient_name" type="text" maxlength="120" class="form-control rounded-0" value="<?php echo htmlspecialchars($addressValues['recipient_name'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="col-12 col-md-6">
              <label for="address-phone" class="form-label fw-semibold">Phone</label>
              <input id="address-phone" name="phone" type="tel" maxlength="30" class="form-control rounded-0" value="<?php echo htmlspecialchars($addressValues['phone'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="col-12 col-md-4">
              <label for="province-code" class="form-label fw-semibold">Province / City</label>
              <select id="province-code" name="province_code" class="form-select rounded-0" data-location-select required><option value="">Choose Province/City</option></select>
            </div>
            <div class="col-12 col-md-4">
              <label for="district-code" class="form-label fw-semibold">District</label>
              <select id="district-code" name="district_code" class="form-select rounded-0" data-location-select required><option value="">Choose District</option></select>
            </div>
            <div class="col-12 col-md-4">
              <label for="ward-code" class="form-label fw-semibold">Ward / Commune</label>
              <select id="ward-code" name="ward_code" class="form-select rounded-0" data-location-select required><option value="">Choose Ward/Commune</option></select>
            </div>
            <div class="col-12">
              <p data-location-error hidden class="text-danger mb-0">Không thể tải dữ liệu địa chỉ. Vui lòng tải lại trang.</p>
            </div>
            <div class="col-12 col-md-8">
              <label for="address-line" class="form-label fw-semibold">Street address</label>
              <input id="address-line" name="address_line" type="text" maxlength="255" class="form-control rounded-0" value="<?php echo htmlspecialchars($addressValues['address_line'], ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="col-12 col-md-4">
              <label for="postal-code" class="form-label fw-semibold">Postal code <span class="fw-normal text-charcoal-50">(optional)</span></label>
              <input id="postal-code" name="postal_code" type="text" maxlength="20" class="form-control rounded-0" value="<?php echo htmlspecialchars($addressValues['postal_code'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>
            <div class="col-12 d-flex flex-wrap gap-2">
              <button type="submit" class="btn btn-dark rounded-0 px-4"><?php echo $addressValues['address_id'] !== '' ? 'Save address' : 'Add address'; ?></button>
              <?php if ($addressValues['address_id'] !== ''): ?><a href="profile.php?tab=addresses#address-form" class="btn btn-outline-dark rounded-0">Cancel</a><?php endif; ?>
            </div>
          </form>
        </div>
      </section>
    <?php else: ?>
      <section aria-labelledby="orders-heading">
        <h2 id="orders-heading" class="font-serif fs-3 mb-4">Order history</h2>
        <?php if (!$ordersResult['ok']): ?>
          <div class="alert alert-danger rounded-0" role="alert"><?php echo htmlspecialchars((string) $ordersResult['error'], ENT_QUOTES, 'UTF-8'); ?></div>
        <?php elseif ($ordersResult['orders'] === []): ?>
          <div class="border border-charcoal-10 p-5 text-center"><h3 class="font-serif fs-4">No orders yet</h3><p class="text-charcoal-50">Your completed purchases will appear here.</p><a class="btn btn-dark rounded-0" href="shop.php">Shop now</a></div>
        <?php else: ?>
          <div class="d-flex flex-column gap-3">
            <?php foreach ($ordersResult['orders'] as $order): ?>
              <article class="border border-charcoal-10 p-4 d-flex flex-column flex-md-row justify-content-between gap-3">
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
  </div>
</main>

<script>
window.LUMENORA_PROFILE = <?php echo json_encode([
    'locationsUrl' => 'assets/data/vn-locations.json',
    'editingAddress' => $editingAddress,
], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
</script>
<script src="js/profile-addresses.js"></script>
<?php require_once __DIR__ . '/footer.php'; ?>
