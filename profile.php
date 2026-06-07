<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Redirect to login if not authenticated
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

require_once 'header.php';

$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Jane Doe';
$user_email = isset($_SESSION['user_email']) ? $_SESSION['user_email'] : 'jane@example.com';

// Mock orders
$orders = [
    ['id' => '#GLW-893248', 'date' => 'Oct 24, 2023', 'total' => 114.98, 'status' => 'Processing'],
    ['id' => '#GLW-762391', 'date' => 'Sep 12, 2023', 'total' => 64.00, 'status' => 'Delivered'],
    ['id' => '#GLW-239120', 'date' => 'Jul 04, 2023', 'total' => 210.50, 'status' => 'Delivered']
];
?>

<div class="bg-background min-h-screen py-5">
  <div class="container-xxl px-4">
    <h1 class="font-serif text-charcoal mb-4 leading-tight" style="font-size: clamp(2rem, 4vw, 3rem);">My Account</h1>
    
    <div class="row g-4">
      
      <!-- Sidebar -->
      <aside class="col-12 col-lg-3 flex-shrink-0">
        <div class="bg-transparent border border-charcoal-10 p-4 d-flex flex-column h-100">
          <div class="d-flex align-items-center gap-3 mb-4">
            <div class="d-flex align-items-center justify-content-center text-charcoal font-serif fs-4 bg-charcoal bg-opacity-5 border border-charcoal-30" style="width: 48px; height: 48px;">
              <?php 
                $words = explode(' ', $user_name);
                echo strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
              ?>
            </div>
            <div>
              <h3 class="font-serif text-charcoal mb-0" style="font-size: 15px;"><?php echo htmlspecialchars($user_name); ?></h3>
              <p class="text-[11px] text-uppercase tracking-widest text-charcoal-50 mt-1 mb-0">Member since <?php echo date('Y'); ?></p>
            </div>
          </div>

          <div class="d-flex flex-column gap-1 flex-grow-1" role="tablist" aria-label="User profile sections">
            <button id="btnTabProfile" role="tab" aria-selected="true" aria-controls="contentProfile" class="w-100 d-flex align-items-center gap-3 text-xs text-uppercase tracking-widest fw-bold px-3 py-2.5 transition-colors bg-charcoal bg-opacity-5 text-charcoal border-start border-3 border-dark border-top-0 border-end-0 border-bottom-0 text-start">
              <i class="fa-regular fa-user" style="width: 14px;"></i> <span>Profile Info</span>
            </button>
            <button id="btnTabOrders" role="tab" aria-selected="false" aria-controls="contentOrders" class="w-100 d-flex align-items-center gap-3 text-xs text-uppercase tracking-widest fw-bold px-3 py-2.5 transition-colors text-charcoal-50 hover-text-charcoal bg-transparent border-0 text-start">
              <i class="fa-solid fa-box" style="width: 14px;"></i> <span>Order History</span>
            </button>
            <a href="wishlist.php" class="w-100 d-flex align-items-center gap-3 text-xs text-uppercase tracking-widest fw-bold px-3 py-2.5 transition-colors text-charcoal-50 hover-text-charcoal text-decoration-none text-start" aria-label="Go to wishlist page">
              <i class="fa-regular fa-heart" style="width: 14px;"></i> <span>Wishlist</span>
            </a>
            <button id="btnTabAddresses" role="tab" aria-selected="false" aria-controls="contentAddresses" class="w-100 d-flex align-items-center gap-3 text-xs text-uppercase tracking-widest fw-bold px-3 py-2.5 transition-colors text-charcoal-50 hover-text-charcoal bg-transparent border-0 text-start">
              <i class="fa-solid fa-map-pin" style="width: 14px;"></i> <span>Addresses</span>
            </button>
            <button id="btnTabSettings" role="tab" aria-selected="false" aria-controls="contentSettings" class="w-100 d-flex align-items-center gap-3 text-xs text-uppercase tracking-widest fw-bold px-3 py-2.5 transition-colors text-charcoal-50 hover-text-charcoal bg-transparent border-0 text-start">
              <i class="fa-solid fa-gear" style="width: 14px;"></i> <span>Settings</span>
            </button>
          </div>

          <div class="pt-4 mt-4 border-top border-charcoal-10">
             <a href="login.php?logout=1" class="d-flex align-items-center gap-3 text-xs text-uppercase tracking-widest fw-bold text-charcoal-50 hover-text-secondary-custom text-decoration-none px-3">
               <i class="fa-solid fa-right-from-bracket" style="width: 14px;"></i> <span>Logout</span>
             </a>
          </div>
        </div>
      </aside>

      <!-- Main Content Area -->
      <div class="col-12 col-lg-9 bg-transparent border border-charcoal-10 p-4 p-md-5">
        
        <!-- Profile tab content -->
        <div id="contentProfile" class="tab-profile-content" role="tabpanel" aria-labelledby="btnTabProfile">
          <h2 class="text-[13px] font-bold uppercase tracking-[0.2em] text-charcoal mb-4 border-bottom border-charcoal-10 pb-3">Personal Information</h2>
          <form class="space-y-6" onsubmit="event.preventDefault(); showToast('Profile updated successfully!');" style="max-width: 550px;">
            <div class="row g-4 mb-3">
              <div class="col-12 col-md-6">
                <label class="block text-[11px] font-bold text-charcoal-50 uppercase tracking-widest mb-1">First Name</label>
                <input type="text" value="<?php echo htmlspecialchars(explode(' ', $user_name)[0]); ?>" class="form-control border-0 border-bottom border-charcoal-20 rounded-0 bg-transparent text-[13px] text-charcoal py-2 px-1 focus:border-charcoal shadow-none" />
              </div>
              <div class="col-12 col-md-6">
                <label class="block text-[11px] font-bold text-charcoal-50 uppercase tracking-widest mb-1">Last Name</label>
                <input type="text" value="<?php echo htmlspecialchars(isset(explode(' ', $user_name)[1]) ? explode(' ', $user_name)[1] : ''); ?>" class="form-control border-0 border-bottom border-charcoal-20 rounded-0 bg-transparent text-[13px] text-charcoal py-2 px-1 focus:border-charcoal shadow-none" />
              </div>
            </div>
            <div class="mb-4">
              <label class="block text-[11px] font-bold text-charcoal-50 uppercase tracking-widest mb-1">Email Address</label>
              <input type="email" value="<?php echo htmlspecialchars($user_email); ?>" class="form-control border-0 border-bottom border-charcoal-20 rounded-0 bg-transparent text-[13px] text-charcoal py-2 px-1 focus:border-charcoal shadow-none" />
            </div>
            <div class="mb-4">
              <label class="block text-[11px] font-bold text-charcoal-50 uppercase tracking-widest mb-1">Phone Number</label>
              <input type="tel" value="+1 555-0192" class="form-control border-0 border-bottom border-charcoal-20 rounded-0 bg-transparent text-[13px] text-charcoal py-2 px-1 focus:border-charcoal shadow-none" />
            </div>
            
            <div class="pt-2">
              <button type="submit" class="btn btn-premium shadow-sm">
                Save Changes
              </button>
            </div>
          </form>
        </div>

        <!-- Orders tab content -->
        <div id="contentOrders" class="tab-profile-content d-none" role="tabpanel" aria-labelledby="btnTabOrders">
          <h2 class="text-[13px] font-bold uppercase tracking-[0.2em] text-charcoal mb-4 border-bottom border-charcoal-10 pb-3">Order History</h2>
          <div class="table-responsive">
            <table class="table align-middle text-start">
              <thead>
                <tr class="border-bottom border-charcoal-10 text-[11px] text-charcoal-50 uppercase tracking-widest font-bold">
                  <th class="p-3 ps-0">Order ID</th>
                  <th class="p-3">Date</th>
                  <th class="p-3 text-center">Total</th>
                  <th class="p-3 text-center">Status</th>
                  <th class="p-3 pe-0 text-end">Action</th>
                </tr>
              </thead>
              <tbody class="text-[13px]">
                <?php foreach ($orders as $order): ?>
                  <tr class="border-bottom border-charcoal-10 table-hover-row" style="transition: background-color 0.2s;">
                    <td class="p-3 ps-0 fw-bold text-charcoal"><?php echo $order['id']; ?></td>
                    <td class="p-3 text-charcoal-70"><?php echo $order['date']; ?></td>
                    <td class="p-3 text-center text-charcoal fw-medium">$<?php echo number_format($order['total'], 2); ?></td>
                    <td class="p-3 text-center">
                      <?php if ($order['status'] === 'Delivered'): ?>
                        <span class="badge rounded-0 border text-[10px] text-uppercase tracking-widest fw-bold py-1 px-2 border-success-subtle text-success bg-success bg-opacity-10">
                          <?php echo $order['status']; ?>
                        </span>
                      <?php else: ?>
                        <span class="badge rounded-0 border text-[10px] text-uppercase tracking-widest fw-bold py-1 px-2 border-warning-subtle text-warning bg-warning bg-opacity-10">
                          <?php echo $order['status']; ?>
                        </span>
                      <?php endif; ?>
                    </td>
                    <td class="p-3 pe-0 text-end">
                      <button onclick="showToast('Order detail view is coming soon!')" class="btn btn-sm p-0 border-0 border-bottom border-charcoal text-charcoal text-xs uppercase tracking-widest fw-bold pb-0.5 ms-auto d-block" style="border-radius: 0;">View</button>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Addresses & Settings Fallbacks -->
        <div id="contentAddresses" class="tab-profile-content d-none py-5 text-center text-secondary" role="tabpanel" aria-labelledby="btnTabAddresses">
           <i class="fa-solid fa-map-pin fs-2 mb-3 text-body-tertiary"></i>
           <p class="text-sm">Manage shipping and billing addresses. (Under Development)</p>
        </div>
        
        <div id="contentSettings" class="tab-profile-content d-none py-5 text-center text-secondary" role="tabpanel" aria-labelledby="btnTabSettings">
           <i class="fa-solid fa-gear fs-2 mb-3 text-body-tertiary"></i>
           <p class="text-sm">Configure communication preferences and password updates. (Under Development)</p>
        </div>
        
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const tabs = {
        'btnTabProfile': 'contentProfile',
        'btnTabOrders': 'contentOrders',
        'btnTabAddresses': 'contentAddresses',
        'btnTabSettings': 'contentSettings'
    };
    
    Object.keys(tabs).forEach(btnId => {
        const btn = document.getElementById(btnId);
        if (btn) {
            btn.addEventListener('click', () => {
                // Reset all tabs
                Object.keys(tabs).forEach(id => {
                    const b = document.getElementById(id);
                    if (b) {
                        b.className = 'w-100 d-flex align-items-center gap-3 text-xs text-uppercase tracking-widest fw-bold px-3 py-2.5 transition-colors text-charcoal-50 hover-text-charcoal bg-transparent border-0 text-start';
                        b.setAttribute('aria-selected', 'false');
                    }
                    const content = document.getElementById(tabs[id]);
                    if (content) content.classList.add('d-none');
                });
                
                // Set active tab
                btn.className = 'w-100 d-flex align-items-center gap-3 text-xs text-uppercase tracking-widest fw-bold px-3 py-2.5 transition-colors bg-charcoal bg-opacity-5 text-charcoal border-start border-3 border-dark border-top-0 border-end-0 border-bottom-0 text-start';
                btn.setAttribute('aria-selected', 'true');
                document.getElementById(tabs[btnId]).classList.remove('d-none');
            });
        }
    });
});
</script>

<?php
require_once 'footer.php';
?>
