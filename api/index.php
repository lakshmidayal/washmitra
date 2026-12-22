<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Title and description: edit these if you rename the brand (script.js also updates the title from config.js) -->
  <title>WashMitra Laundry &amp; Dry Care | Laundry Pickup &amp; Delivery</title>
  <meta name="description" content="Book a laundry and dry-cleaning pickup from your home. Choose services, see an estimated price and send your order request on WhatsApp.">
  <meta name="theme-color" content="#0e9f8e">

  <!-- Favicon placeholder (a simple droplet). Replace with your own favicon.ico or logo file later. -->
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%230e9f8e'/%3E%3Cpath d='M16 6c4 5 7 8.5 7 12a7 7 0 0 1-14 0c0-3.500 3-7 7-12z' fill='%23fff'/%3E%3C/svg%3E">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../assets/style.css" rel="stylesheet">
</head>
<body>
  <a class="skip-link" href="#main">Skip to main content</a>

  <!-- ===================== A. HEADER ============================ -->
  <header class="site-header sticky-top">
    <nav class="navbar navbar-expand-lg" aria-label="Main navigation">
      <div class="container">
        <a class="navbar-brand brand" href="#home">
          <span class="brand-mark" aria-hidden="true"><i class="bi bi-droplet-half"></i></span>
          <span class="brand-name" data-cfg="brandName">WashMitra Laundry &amp; Dry Care</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Open menu">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
          <ul class="navbar-nav ms-lg-auto me-lg-3 gap-lg-1">
            <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
            <li class="nav-item"><a class="nav-link" href="#pricing">Pricing</a></li>
            <li class="nav-item"><a class="nav-link" href="#how-it-works">How It Works</a></li>
            <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
          </ul>
          <a class="btn btn-accent" href="#booking"><i class="bi bi-calendar-check me-1" aria-hidden="true"></i>Book a Pickup</a>
        </div>
      </div>
    </nav>
  </header>

  <main id="main">

    <noscript>
      <div class="alert alert-warning m-3">This website needs JavaScript to show services and take order requests. Please turn JavaScript on.</div>
    </noscript>

    <!-- ===================== B. HERO ===================== -->
    <section id="home" class="hero">
      <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
          <div class="col-lg-6">
            <p class="eyebrow">Home pickup &amp; delivery</p>
            <h1>Laundry Day, Made Easy.</h1>
            <p class="lead">Book a pickup from your home. We take care of your laundry and deliver it back fresh and ready to wear.</p>
            <div class="d-flex flex-wrap gap-2 mb-4">
              <a class="btn btn-accent btn-lg" href="#booking">Book a Pickup</a>
              <a class="btn btn-outline-navy btn-lg" href="#services">View Services</a>
            </div>
            <ul class="trust-list list-unstyled mb-0">
              <li><i class="bi bi-truck" aria-hidden="true"></i><span><strong>Convenient pickup</strong> from your door</span></li>
              <li><i class="bi bi-shield-check" aria-hidden="true"></i><span><strong>Careful handling</strong> of every garment</span></li>
              <li><i class="bi bi-receipt" aria-hidden="true"></i><span><strong>Transparent pricing</strong> shown before you book</span></li>
            </ul>
          </div>
          <div class="col-lg-6">
            <!-- Hero illustration (inline SVG = no image download, loads instantly).
                 To use your own photo instead, replace this whole <svg> with:
                 <img src="images/hero.jpg" alt="Neatly folded laundry" class="img-fluid" width="600" height="500" fetchpriority="high"> -->
            <svg class="hero-art" viewBox="0 0 520 440" role="img"
                 aria-label="Illustration of a neat stack of folded clothes next to a shirt on a hanger, with soap bubbles">
              <rect x="20" y="30" width="480" height="380" rx="40" fill="#e3f5f2"/>
              <circle cx="95" cy="95" r="14" fill="#fff" stroke="#0e9f8e" stroke-width="3"/>
              <circle cx="130" cy="140" r="8" fill="#fff" stroke="#0e9f8e" stroke-width="3"/>
              <circle cx="440" cy="110" r="18" fill="#fff" stroke="#0e9f8e" stroke-width="3"/>
              <circle cx="410" cy="170" r="8" fill="#fff" stroke="#0e9f8e" stroke-width="3"/>
              <!-- folded stack -->
              <rect x="70" y="320" width="230" height="48" rx="12" fill="#0e9f8e"/>
              <rect x="80" y="274" width="215" height="48" rx="12" fill="#ffffff" stroke="#0f2a43" stroke-width="3"/>
              <rect x="66" y="228" width="236" height="48" rx="12" fill="#0f2a43"/>
              <rect x="78" y="182" width="212" height="48" rx="12" fill="#8fd3c8"/>
              <path d="M262 326v36M268 280v36M270 234v36M258 188v36" stroke="#ffffff" stroke-opacity=".55" stroke-width="3" stroke-linecap="round"/>
              <!-- shirt on hanger -->
              <g transform="translate(395 250)">
                <path d="M0-92v-14a8 8 0 1 1 8 8" fill="none" stroke="#0f2a43" stroke-width="4" stroke-linecap="round"/>
                <path d="M-58-58L0-92 58-58" fill="none" stroke="#0f2a43" stroke-width="4" stroke-linecap="round"/>
                <path d="M-26-58L-56-42-43-16-30-22V60H30V-22L43-16 56-42 26-58Q0-34-26-58Z" fill="#ffffff" stroke="#0f2a43" stroke-width="4" stroke-linejoin="round"/>
                <path d="M-26-58Q0-34 26-58" fill="none" stroke="#0e9f8e" stroke-width="4"/>
                <path d="M0-30V56" stroke="#0e9f8e" stroke-width="3" stroke-dasharray="2 8" stroke-linecap="round"/>
              </g>
              <path d="M360 372h80" stroke="#0f2a43" stroke-opacity=".15" stroke-width="6" stroke-linecap="round"/>
            </svg>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== C. SERVICES ===================== -->
    <section id="services" class="section">
      <div class="container">
        <div class="section-head">
          <p class="eyebrow">What we do</p>
          <h2>Our Services</h2>
          <p class="text-muted mb-0">Pick a service and tap <strong>Add to Order</strong>. You can change quantities before you send your request.</p>
        </div>
        <div class="alert alert-sample d-none" data-sample-notice role="note">
          <i class="bi bi-info-circle me-2" aria-hidden="true"></i>
          <span><strong>Sample prices</strong> - to be confirmed before launch. Items marked "starting at" need inspection, so their final price may be higher.</span>
        </div>
        <div class="row g-3 g-lg-4" id="serviceGrid" aria-live="polite"></div>
      </div>
    </section>

    <!-- ===================== PRICING ===================== -->
    <section id="pricing" class="section section-ivory">
      <div class="container">
        <div class="section-head">
          <p class="eyebrow">Transparent pricing</p>
          <h2>Price List</h2>
          <p class="text-muted mb-0">What you see is an estimate. The business confirms the final amount after weighing or inspecting your garments.</p>
        </div>
        <div class="alert alert-sample d-none" data-sample-notice role="note">
          <i class="bi bi-info-circle me-2" aria-hidden="true"></i>
          <span><strong>Sample prices</strong> - to be confirmed before launch.</span>
        </div>
        <div class="row g-4">
          <div class="col-lg-8">
            <div class="card-soft p-0 overflow-hidden">
              <div class="table-responsive">
                <table class="table price-table align-middle mb-0">
                  <caption class="visually-hidden">Service price list</caption>
                  <thead><tr><th scope="col">Service</th><th scope="col" class="text-end">Price</th></tr></thead>
                  <tbody id="priceTable"></tbody>
                </table>
              </div>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="card-soft h-100">
              <h3 class="h6 mb-3">Good to know</h3>
              <ul class="list-unstyled small mb-0 note-list" id="pricingNotes"></ul>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== G. HOW IT WORKS ===================== -->
    <section id="how-it-works" class="section">
      <div class="container">
        <div class="section-head">
          <p class="eyebrow">Simple steps</p>
          <h2>How It Works</h2>
        </div>
        <div class="row g-3 g-lg-4">
          <div class="col-sm-6 col-lg-3"><div class="step-card h-100"><span class="step-num">1</span><h3>Choose your services</h3><p>Add what you need to your order and see an estimated price.</p></div></div>
          <div class="col-sm-6 col-lg-3"><div class="step-card h-100"><span class="step-num">2</span><h3>Book your pickup</h3><p>Enter your address, pick a date and time slot, then send your request on WhatsApp.</p></div></div>
          <div class="col-sm-6 col-lg-3"><div class="step-card h-100"><span class="step-num">3</span><h3>We clean and quality-check</h3><p>Your garments are cleaned and checked before they are packed.</p></div></div>
          <div class="col-sm-6 col-lg-3"><div class="step-card h-100"><span class="step-num">4</span><h3>Receive your clothes</h3><p>We deliver them to your chosen delivery address. Timing is confirmed on WhatsApp.</p></div></div>
        </div>
      </div>
    </section>

    <!-- ===================== D + E + F. CART, BOOKING FORM, WHATSAPP ===================== -->
    <section id="booking" class="section section-ivory">
      <div class="container">
        <div class="section-head">
          <p class="eyebrow">Book a pickup</p>
          <h2>Your Order &amp; Pickup Details</h2>
          <p class="text-muted mb-0">Fill in the form, check your order summary, then send your request on WhatsApp.</p>
        </div>

        <!-- Shown after the customer confirms -->
        <div id="orderReady" class="card-soft order-ready d-none" tabindex="-1" role="status">
          <div class="d-flex align-items-start gap-3">
            <span class="ready-icon" aria-hidden="true"><i class="bi bi-whatsapp"></i></span>
            <div class="flex-grow-1">
              <h3 class="h5 mb-1">Order request ready to send</h3>
              <p class="mb-2">Your reference: <strong class="ref-code" id="orderRef"></strong></p>
              <p class="small text-muted mb-3" id="orderReadyNote">
                We opened WhatsApp with your order details filled in. <strong>Please press Send in WhatsApp.</strong>
                Opening WhatsApp does not mean the message was sent, and your order is not accepted until
                <span data-cfg="brandName">the business</span> replies to confirm it. Please quote your reference in any follow-up.
              </p>
              <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-accent btn-sm" id="reopenWhatsapp" href="#" target="_blank" rel="noopener"><i class="bi bi-whatsapp me-1" aria-hidden="true"></i>Open WhatsApp again</a>
                <button class="btn btn-outline-navy btn-sm" type="button" id="copyMessage"><i class="bi bi-clipboard me-1" aria-hidden="true"></i>Copy message</button>
                <button class="btn btn-link btn-sm" type="button" id="startNew">Start a new order</button>
              </div>
              <p class="small mt-2 mb-0" id="copyStatus" aria-live="polite"></p>
            </div>
          </div>
        </div>

        <div class="row g-4">
          <!-- Booking form -->
          <div class="col-lg-7">
            <form id="bookingForm" class="card-soft" novalidate aria-describedby="formIntro">
              <p id="formIntro" class="small text-muted">Fields marked <span class="text-danger">*</span> are required. We do not take any payment on this website.</p>
              <div class="row g-3">
                <div class="col-12">
                  <label for="fullName" class="form-label">Full name <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="fullName" name="fullName" autocomplete="name" maxlength="60" required>
                  <div class="invalid-feedback" id="fullName-err"></div>
                </div>
                <div class="col-12">
                  <label for="mobile" class="form-label">Mobile number <span class="text-danger">*</span></label>
                  <div class="input-group has-validation">
                    <span class="input-group-text">+91</span>
                    <input type="tel" class="form-control" id="mobile" name="mobile" inputmode="numeric" autocomplete="tel-national" placeholder="10-digit mobile number" maxlength="17" required>
                    <div class="invalid-feedback" id="mobile-err"></div>
                  </div>
                </div>
                <div class="col-12">
                  <label for="address" class="form-label">Pickup address <span class="text-danger">*</span></label>
                  <textarea class="form-control" id="address" name="address" rows="2" autocomplete="street-address" maxlength="250" placeholder="House / flat no., building, street, landmark" required></textarea>
                  <div class="invalid-feedback" id="address-err"></div>
                </div>
                <div class="col-sm-7">
                  <label for="area" class="form-label">Area / locality <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="area" name="area" maxlength="60" required>
                  <div class="invalid-feedback" id="area-err"></div>
                </div>
                <div class="col-sm-5">
                  <label for="pin" class="form-label">PIN code <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="pin" name="pin" inputmode="numeric" autocomplete="postal-code" maxlength="6" placeholder="6 digits" required>
                  <div class="invalid-feedback" id="pin-err"></div>
                </div>
                <div class="col-sm-6">
                  <label for="pickupDate" class="form-label">Pickup date <span class="text-danger">*</span></label>
                  <input type="date" class="form-control" id="pickupDate" name="pickupDate" required>
                  <div class="invalid-feedback" id="pickupDate-err"></div>
                </div>
                <div class="col-sm-6">
                  <label for="timeSlot" class="form-label">Pickup time slot <span class="text-danger">*</span></label>
                  <select class="form-select" id="timeSlot" name="timeSlot" required></select>
                  <div class="invalid-feedback" id="timeSlot-err"></div>
                </div>
                <div class="col-12">
                  <label for="delivery" class="form-label">Delivery preference <span class="text-danger">*</span></label>
                  <select class="form-select" id="delivery" name="delivery" required></select>
                  <div class="invalid-feedback" id="delivery-err"></div>
                </div>
                <div class="col-12">
                  <label for="notes" class="form-label">Special instructions <span class="text-muted fw-normal">(optional)</span></label>
                  <textarea class="form-control" id="notes" name="notes" rows="2" maxlength="300" placeholder="Stains to look at, fragile items, gate code, best time to call..."></textarea>
                  <div class="invalid-feedback" id="notes-err"></div>
                </div>
                <div class="col-12">
                  <label for="coupon" class="form-label">Coupon code <span class="text-muted fw-normal">(optional)</span></label>
                  <input type="text" class="form-control text-uppercase" id="coupon" name="coupon" maxlength="20" autocomplete="off" aria-describedby="coupon-msg">
                  <div class="form-text" id="coupon-msg" aria-live="polite"></div>
                </div>
                <div class="col-12">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="understand" name="understand" required>
                    <label class="form-check-label small" for="understand">
                      I understand this prepares a WhatsApp message. My order request is not accepted until the business confirms it, and the price is an estimate.
                      <span class="text-danger">*</span>
                    </label>
                    <div class="invalid-feedback" id="understand-err"></div>
                  </div>
                </div>
                <div class="col-12">
                  <div id="formAlert" class="alert alert-danger d-none mb-3" role="alert" tabindex="-1"></div>
                  <button type="submit" class="btn btn-accent btn-lg w-100"><i class="bi bi-clipboard-check me-2" aria-hidden="true"></i>Review Order</button>
                </div>
              </div>
            </form>
          </div>

          <!-- Cart / order summary -->
          <div class="col-lg-5">
            <aside class="card-soft cart-card" aria-labelledby="cartTitle">
              <h3 class="h5 mb-3" id="cartTitle"><i class="bi bi-basket2 me-2" aria-hidden="true"></i>Your Order</h3>
              <div id="cartEmpty" class="empty-state">
                <p class="mb-2">Your order is empty.</p>
                <a href="#services" class="btn btn-outline-navy btn-sm">Browse services</a>
              </div>
              <ul id="cartList" class="list-unstyled cart-list mb-0"></ul>
              <div id="cartTotals" class="totals d-none">
                <dl class="mb-0" id="totalsList"></dl>
                <p class="small text-muted mt-2 mb-0" id="estimateNote"></p>
              </div>
              <p class="visually-hidden" id="cartLive" aria-live="polite"></p>
            </aside>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== H. SERVICE AREA ===================== -->
    <section id="service-area" class="section">
      <div class="container">
        <div class="section-head">
          <p class="eyebrow">Where we pick up</p>
          <h2>Service Area</h2>
          <p class="text-muted mb-0" id="serviceAreaIntro"></p>
        </div>
        <div class="row g-4">
          <div class="col-lg-7">
            <div class="card-soft p-0 overflow-hidden">
              <div class="table-responsive">
                <table class="table price-table align-middle mb-0">
                  <caption class="visually-hidden">PIN codes served and pickup and delivery fees</caption>
                  <thead><tr><th scope="col">PIN code</th><th scope="col">Area</th><th scope="col" class="text-end">Pickup &amp; delivery fee</th></tr></thead>
                  <tbody id="areaTable"></tbody>
                </table>
              </div>
            </div>
          </div>
          <div class="col-lg-5">
            <div class="card-soft h-100">
              <h3 class="h6 mb-2">Not on the list?</h3>
              <p class="small mb-3">Message us on WhatsApp and we will tell you whether we can help. We cannot check availability on this website.</p>
              <a class="btn btn-outline-navy btn-sm" id="areaHelpLink" href="#" target="_blank" rel="noopener"><i class="bi bi-whatsapp me-1" aria-hidden="true"></i>Ask on WhatsApp</a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== I. POLICIES ===================== -->
    <section id="policies" class="section section-ivory">
      <div class="container">
        <div class="section-head">
          <p class="eyebrow">Trust &amp; policies</p>
          <h2>Our Policies</h2>
        </div>
        <div class="alert alert-sample" role="note">
          <i class="bi bi-exclamation-triangle me-2" aria-hidden="true"></i>
          <span><strong>Draft policies.</strong> The business owner must review, edit and approve all policies before launch.</span>
        </div>
        <div class="accordion" id="policyAccordion"></div>
      </div>
    </section>

    <!-- ===================== CONTACT ===================== -->
    <section id="contact" class="section">
      <div class="container">
        <div class="section-head">
          <p class="eyebrow">Get in touch</p>
          <h2>Contact Us</h2>
        </div>
        <div class="row g-3 g-lg-4">
          <div class="col-sm-6 col-lg-3"><div class="card-soft contact-card h-100"><i class="bi bi-telephone" aria-hidden="true"></i><h3>Call</h3><a data-cfg="contactNumber" data-cfg-tel href="#"></a></div></div>
          <div class="col-sm-6 col-lg-3"><div class="card-soft contact-card h-100"><i class="bi bi-whatsapp" aria-hidden="true"></i><h3>WhatsApp</h3><a data-wa-link target="_blank" rel="noopener" href="#">Chat with us</a></div></div>
          <div class="col-sm-6 col-lg-3"><div class="card-soft contact-card h-100"><i class="bi bi-geo-alt" aria-hidden="true"></i><h3>Shop address</h3><p class="mb-0" data-cfg="shopAddress"></p></div></div>
          <div class="col-sm-6 col-lg-3"><div class="card-soft contact-card h-100"><i class="bi bi-clock" aria-hidden="true"></i><h3>Opening hours</h3><div data-hours></div></div></div>
        </div>
      </div>
    </section>
  </main>

  <!-- ===================== J. FOOTER ===================== -->
  <footer class="site-footer">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-4">
          <p class="footer-brand"><i class="bi bi-droplet-half me-2" aria-hidden="true"></i><span data-cfg="brandName"></span></p>
          <p class="small mb-3">Laundry and dry-cleaning with home pickup and delivery.</p>
          <div class="social d-flex gap-2" id="socialLinks"></div>
        </div>
        <div class="col-sm-6 col-lg-4">
          <h2 class="footer-h">Contact</h2>
          <ul class="list-unstyled small footer-list">
            <li><i class="bi bi-telephone me-2" aria-hidden="true"></i><a data-cfg="contactNumber" data-cfg-tel href="#"></a></li>
            <li><i class="bi bi-whatsapp me-2" aria-hidden="true"></i><a data-wa-link target="_blank" rel="noopener" href="#">WhatsApp us</a></li>
            <li><i class="bi bi-geo-alt me-2" aria-hidden="true"></i><span data-cfg="shopAddress"></span></li>
            <li><i class="bi bi-pin-map me-2" aria-hidden="true"></i><span>Service area: <span data-cfg="serviceAreaName"></span></span></li>
          </ul>
        </div>
        <div class="col-sm-6 col-lg-4">
          <h2 class="footer-h">Opening hours</h2>
          <div class="small" data-hours></div>
          <h2 class="footer-h mt-3">Legal</h2>
          <ul class="list-unstyled small footer-list mb-0">
            <li><a href="#policies" data-open-policy="privacy">Privacy policy</a></li>
            <li><a href="#policies" data-open-policy="terms">Terms &amp; conditions</a></li>
          </ul>
        </div>
      </div>
      <hr>
      <p class="small mb-0">&copy; <span id="year"></span> <span data-cfg="brandName"></span>. Prices are estimates and are confirmed by the business.</p>
    </div>
  </footer>

  <!-- Sticky mobile booking button (hidden on large screens by CSS) -->
  <a href="#booking" class="sticky-book" id="stickyBook">
    <i class="bi bi-calendar-check me-2" aria-hidden="true"></i>Book a Pickup
    <span class="badge-count d-none" id="stickyCount" aria-label="items in your order"></span>
  </a>

  <!-- Order review modal -->
  <div class="modal fade" id="reviewModal" tabindex="-1" aria-labelledby="reviewTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h2 class="modal-title h5" id="reviewTitle">Review your order request</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" id="reviewBody"></div>
        <div class="modal-footer flex-column flex-sm-row">
          <button type="button" class="btn btn-outline-navy w-100 w-sm-auto" data-bs-dismiss="modal">Edit order</button>
          <button type="button" class="btn btn-accent w-100 w-sm-auto" id="confirmWhatsapp"><i class="bi bi-whatsapp me-2" aria-hidden="true"></i>Confirm Order on WhatsApp</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Order = visible toast-like message for config warnings -->
  <script src="config.js.php"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/script.js"></script>
</body>
</html>
