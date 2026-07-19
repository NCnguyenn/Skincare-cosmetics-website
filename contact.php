<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$success_msg = "";
$error_msg = "";
$name = "";
$email = "";
$subject = "";
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';
    
    // Server-side validation
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error_msg = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_msg = "Invalid email format.";
    } else {
        require_once __DIR__ . '/db.php';
        if (saveContactMessage($name, $email, $subject, $message)) {
            $success_msg = "Message sent successfully! Our skincare concierges will respond within 24 hours.";
            // Reset variables
            $name = $email = $subject = $message = "";
        } else {
            $error_msg = "Failed to send message. Please try again later.";
        }
    }
}

require_once 'db.php';
require_once 'header.php';

$breadcrumbs = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Contact Us']
];
require __DIR__ . '/partials/breadcrumb.php';
?>

<div class="bg-background min-h-screen py-5">
  <div class="container-xxl px-4">
    <!-- Header -->
    <div class="text-center mb-5 mt-lg-3">
      <span class="text-uppercase text-xs tracking-widest text-primary-custom fw-bold mb-3 d-block" style="letter-spacing: 0.3em !important;">Get in Touch</span>
      <h1 class="font-serif text-charcoal mb-2" style="font-size: clamp(2rem, 4vw, 3rem);">Contact Lumenora</h1>
      <div class="bg-secondary-custom mx-auto mt-2 mb-4" style="height: 2px; width: 60px;"></div>
      <p class="text-charcoal-70 mx-auto" style="font-size: 14px; max-width: 500px;">
        Questions about our ingredients, order tracking, or finding the perfect ritual? Our skincare specialists are here to guide you.
      </p>
    </div>

    <!-- Alert / Notifications -->
    <div class="max-w-md mx-auto" style="max-width: 600px;">
      <?php if (!empty($error_msg)): ?>
        <div class="alert alert-danger rounded-0 mb-4 p-3 text-center text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.1em;">
          <?php echo htmlspecialchars($error_msg); ?>
        </div>
      <?php endif; ?>
      
      <?php if (!empty($success_msg)): ?>
        <script>
          document.addEventListener('DOMContentLoaded', () => {
              showToast("<?php echo $success_msg; ?>", "success");
          });
        </script>
        <div class="alert alert-success rounded-0 mb-4 p-3 text-center text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 0.1em; background-color: rgba(168, 195, 160, 0.15) !important; color: #5f7a57 !important; border-color: rgba(168, 195, 160, 0.3) !important;">
          <?php echo htmlspecialchars($success_msg); ?>
        </div>
      <?php endif; ?>
    </div>

    <!-- Split Layout Grid -->
    <div class="row g-5 align-items-start mb-5 pb-4">
      
      <!-- Left Column: Contact Cards -->
      <div class="col-12 col-lg-5">
        <div class="d-flex flex-column gap-4">
          <!-- Card 1: Concierge -->
          <div class="border border-charcoal-10 p-4 bg-white d-flex align-items-start gap-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center text-primary-custom bg-primary-custom bg-opacity-10 flex-shrink-0" style="width: 44px; height: 44px;">
              <i class="fa-regular fa-envelope fs-5"></i>
            </div>
            <div>
              <h3 class="font-serif text-charcoal mb-1" style="font-size: 16px;">Skincare Concierge</h3>
              <p class="text-charcoal-70 text-xs mb-1" style="font-size: 13px;">Our advisors are available for general enquiries and skincare consultations.</p>
              <a href="mailto:support@lumenora.com" class="text-charcoal text-xs fw-bold text-decoration-none border-bottom border-charcoal-30 pb-0.5 hover:text-secondary-custom transition-colors" style="font-size: 13px;">support@lumenora.com</a>
            </div>
          </div>

          <!-- Card 2: Phone & Hours -->
          <div class="border border-charcoal-10 p-4 bg-white d-flex align-items-start gap-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center text-primary-custom bg-primary-custom bg-opacity-10 flex-shrink-0" style="width: 44px; height: 44px;">
              <i class="fa-solid fa-phone-volume fs-5"></i>
            </div>
            <div>
              <h3 class="font-serif text-charcoal mb-1" style="font-size: 16px;">Client Relations</h3>
              <p class="text-charcoal-70 text-xs mb-2" style="font-size: 13px;">Call us directly Monday through Friday, 9:00 AM — 6:00 PM PST.</p>
              <div class="d-flex flex-column gap-1 text-xs fw-semibold text-charcoal" style="font-size: 13px;">
                <span>Phone: +1 800-GLOW-CARE</span>
                <span>International: +1 206-555-0143</span>
              </div>
            </div>
          </div>

          <!-- Card 3: HQ -->
          <div class="border border-charcoal-10 p-4 bg-white d-flex align-items-start gap-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center text-primary-custom bg-primary-custom bg-opacity-10 flex-shrink-0" style="width: 44px; height: 44px;">
              <i class="fa-solid fa-map-pin fs-5"></i>
            </div>
            <div>
              <h3 class="font-serif text-charcoal mb-1" style="font-size: 16px;">Lumenora Headquarters</h3>
              <p class="text-charcoal-70 text-xs mb-0" style="font-size: 13px; line-height: 1.6;">
                1420 Botanical Avenue, Suite 400<br>
                Seattle, WA 98101<br>
                United States
              </p>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Column: Premium Form -->
      <div class="col-12 col-lg-7">
        <div class="border border-charcoal-10 p-4 p-md-5 bg-white">
          <h2 class="font-serif text-charcoal mb-4 fs-4 border-bottom border-charcoal-10 pb-3">Send a Message</h2>
          
          <form action="contact.php" method="POST" class="d-flex flex-column gap-4" id="contactForm">
            <div class="row g-3">
              <!-- Name Input -->
              <div class="col-md-6">
                <label for="name" class="form-label text-charcoal-50 fw-bold text-uppercase mb-2" style="font-size: 10px; letter-spacing: 0.15em;">Your Name</label>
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
              
              <!-- Email Input -->
              <div class="col-md-6">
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
            </div>

            <!-- Subject Input -->
            <div>
              <label for="subject" class="form-label text-charcoal-50 fw-bold text-uppercase mb-2" style="font-size: 10px; letter-spacing: 0.15em;">Subject</label>
              <input 
                type="text" 
                name="subject" 
                id="subject" 
                value="<?php echo htmlspecialchars($subject); ?>" 
                required 
                class="form-control border-0 border-bottom border-charcoal-20 rounded-0 bg-transparent py-2 text-charcoal"
                style="font-size: 13px; box-shadow: none;"
                placeholder="e.g. Question about my order"
              />
            </div>

            <!-- Message Input -->
            <div>
              <label for="message" class="form-label text-charcoal-50 fw-bold text-uppercase mb-2" style="font-size: 10px; letter-spacing: 0.15em;">Message</label>
              <textarea 
                name="message" 
                id="message" 
                rows="4" 
                required 
                class="form-control border border-charcoal-20 rounded-0 bg-transparent py-2 px-3 text-charcoal"
                style="font-size: 13px; box-shadow: none; resize: none;"
                placeholder="Tell us how we can help..."
              ><?php echo htmlspecialchars($message); ?></textarea>
            </div>

            <button type="submit" class="btn btn-premium w-100 py-3 mt-2">
              Send Message
            </button>
          </form>
        </div>
      </div>

    </div>

    <!-- FAQ Accordion -->
    <div class="border-top border-charcoal-10 pt-5" style="max-width: 800px; margin: 0 auto;">
      <h2 class="font-serif text-charcoal mb-4 text-center fs-2">Frequently Asked Questions</h2>
      <div class="accordion accordion-flush" id="contactFaq">
        
        <!-- FAQ item 1 -->
        <div class="accordion-item bg-transparent border-bottom border-charcoal-10 py-2">
          <h3 class="accordion-header" id="faq-heading-1">
            <button class="accordion-button collapsed bg-transparent shadow-none font-serif text-charcoal fs-5 px-0 py-3" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-1" aria-expanded="false" aria-controls="faq-collapse-1">
              When will my order ship?
            </button>
          </h3>
          <div id="faq-collapse-1" class="accordion-collapse collapse" aria-labelledby="faq-heading-1" data-bs-parent="#contactFaq">
            <div class="accordion-body px-0 text-charcoal-70" style="font-size: 14px; line-height: 1.7;">
              All orders are processed and shipped within 1-2 business days. Once shipped, you will receive a tracking link via email. Standard shipping typically takes 3-5 business days.
            </div>
          </div>
        </div>

        <!-- FAQ item 2 -->
        <div class="accordion-item bg-transparent border-bottom border-charcoal-10 py-2">
          <h3 class="accordion-header" id="faq-heading-2">
            <button class="accordion-button collapsed bg-transparent shadow-none font-serif text-charcoal fs-5 px-0 py-3" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-2" aria-expanded="false" aria-controls="faq-collapse-2">
              Are your products vegan and cruelty-free?
            </button>
          </h3>
          <div id="faq-collapse-2" class="accordion-collapse collapse" aria-labelledby="faq-heading-2" data-bs-parent="#contactFaq">
            <div class="accordion-body px-0 text-charcoal-70" style="font-size: 14px; line-height: 1.7;">
              Yes, absolutely. Lumenora is certified cruelty-free. 100% of our products are formulation-tested without animal products or byproducts, ensuring completely vegan formulas.
            </div>
          </div>
        </div>

        <!-- FAQ item 3 -->
        <div class="accordion-item bg-transparent border-bottom border-charcoal-10 py-2">
          <h3 class="accordion-header" id="faq-heading-3">
            <button class="accordion-button collapsed bg-transparent shadow-none font-serif text-charcoal fs-5 px-0 py-3" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-3" aria-expanded="false" aria-controls="faq-collapse-3">
              Can I return my skincare products if I have a reaction?
            </button>
          </h3>
          <div id="faq-collapse-3" class="accordion-collapse collapse" aria-labelledby="faq-heading-3" data-bs-parent="#contactFaq">
            <div class="accordion-body px-0 text-charcoal-70" style="font-size: 14px; line-height: 1.7;">
              We want you to love your ritual. If a product causes discomfort or doesn't suit your skin, you can return it within 30 days of purchase for a full refund or exchange. Contact support for a return slip.
            </div>
          </div>
        </div>
        
      </div>
    </div>
  </div>
</div>

<script>
// Simple form client-side validations and animations
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('contactForm');
    if (form) {
        form.addEventListener('submit', (e) => {
            const emailInput = document.getElementById('email');
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            
            if (emailInput && !emailRegex.test(emailInput.value.trim())) {
                e.preventDefault();
                showToast("Please enter a valid email address.", "error");
            }
        });
    }
});
</script>

<?php
require_once 'footer.php';
?>
