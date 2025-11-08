<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ben Fashion Shop - About</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link rel="stylesheet" href="css/styles.css">
  <style>
    /* Navigation Enhancements */
    .navbar {
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      padding: 1rem 0;
    }
    
    .navbar-brand {
      font-size: 1.5rem;
      font-weight: bold;
      color: #4e73df !important;
      transition: all 0.3s;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    
    .navbar-brand:hover {
      transform: scale(1.05);
      color: #224abe !important;
    }

    .navbar-brand img {
      height: 40px;
      width: auto;
    }
    
    .nav-link {
      position: relative;
      padding: 0.5rem 1.5rem !important;
      font-weight: 500;
      color: #5a5c69 !important;
      transition: all 0.3s;
    }
    
    .nav-link:hover {
      color: #4e73df !important;
      transform: translateY(-2px);
    }
    
    .nav-link::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 50%;
      width: 0;
      height: 3px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      transition: all 0.3s;
      transform: translateX(-50%);
    }
    
    .nav-link:hover::after,
    .nav-link.active::after {
      width: 80%;
    }
    
    .nav-link.active {
      color: #4e73df !important;
    }

    /* Footer Styles */
    .footer {
      background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
      color: white;
      padding: 3rem 0 1rem;
      margin-top: 4rem;
    }
    
    .footer h5 {
      color: white;
      font-weight: 600;
      margin-bottom: 1.5rem;
      position: relative;
      padding-bottom: 0.5rem;
    }
    
    .footer h5::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 50px;
      height: 3px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .footer-link {
      color: rgba(255, 255, 255, 0.8);
      text-decoration: none;
      display: block;
      padding: 0.5rem 0;
      transition: all 0.3s;
    }
    
    .footer-link:hover {
      color: white;
      padding-left: 10px;
    }
    
    .social-icon {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.1);
      color: white;
      margin-right: 10px;
      transition: all 0.3s;
      text-decoration: none;
    }
    
    .social-icon:hover {
      transform: translateY(-5px);
      color: white;
    }
    
    .social-icon.facebook:hover {
      background: #3b5998;
    }
    
    .social-icon.twitter:hover {
      background: #1da1f2;
    }
    
    .social-icon.instagram:hover {
      background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
    }
    
    .social-icon.whatsapp:hover {
      background: #25d366;
    }
    
    .footer-bottom {
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      margin-top: 2rem;
      padding-top: 1.5rem;
      text-align: center;
      color: rgba(255, 255, 255, 0.6);
    }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
      <a class="navbar-brand" href="{{ route('home') }}">
        <img src="{{ asset('images/logo.png') }}" alt="Ben Fashion Shop Logo">
        <span>Ben Fashion Shop</span>
      </a>
      <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navMain"><span class="navbar-toggler-icon"></span></button>
      <div class="collapse navbar-collapse" id="navMain">
        <ul class="navbar-nav mx-auto">
          <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
          <li class="nav-item"><a class="nav-link active" href="{{ route('about') }}">About</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('shop') }}">Shop</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('custom-order') }}">Custom Order</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- HERO SECTION -->
  <section class="py-5 bg-light">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6">
          <h1 class="display-4 fw-bold mb-3">About Ben Fashion Shop</h1>
          <p class="lead text-muted mb-4">
            Your premier destination for quality clothing and custom tailoring in Kampala, Uganda.
          </p>
        </div>
        <div class="col-lg-6 text-center">
          <img src="{{ asset('images/logo.png') }}" class="img-fluid" alt="Ben Fashion Shop Logo" style="max-width: 400px;">
        </div>
      </div>
    </div>
  </section>

  <!-- ABOUT CONTENT -->
  <section class="py-5">
    <div class="container">
      <!-- What We Offer -->
      <div class="row justify-content-center mb-5">
        <div class="col-lg-10">
          <div class="card border-0 shadow-sm">
            <div class="card-body p-5">
              <div class="text-center mb-4">
                <i class="bi bi-award text-success" style="font-size: 3rem;"></i>
                <h3 class="mt-3">What We Offer</h3>
                <p class="text-muted">Quality clothing and custom tailoring services in Kampala</p>
              </div>
              <div class="row g-4">
                <div class="col-md-6">
                  <div class="d-flex align-items-start">
                    <i class="bi bi-check-circle-fill text-success me-3 mt-1" style="font-size: 1.5rem;"></i>
                    <div>
                      <h5>Ready-Made Collections</h5>
                      <p class="text-muted mb-0">Stylish clothing and shoes for men and women</p>
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="d-flex align-items-start">
                    <i class="bi bi-check-circle-fill text-success me-3 mt-1" style="font-size: 1.5rem;"></i>
                    <div>
                      <h5>Custom Tailoring</h5>
                      <p class="text-muted mb-0">Bespoke garments tailored to your exact measurements</p>
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="d-flex align-items-start">
                    <i class="bi bi-check-circle-fill text-success me-3 mt-1" style="font-size: 1.5rem;"></i>
                    <div>
                      <h5>Quality Fabrics</h5>
                      <p class="text-muted mb-0">Wide selection of premium materials</p>
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="d-flex align-items-start">
                    <i class="bi bi-check-circle-fill text-success me-3 mt-1" style="font-size: 1.5rem;"></i>
                    <div>
                      <h5>Expert Craftsmanship</h5>
                      <p class="text-muted mb-0">Skilled tailors with years of experience</p>
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="d-flex align-items-start">
                    <i class="bi bi-check-circle-fill text-success me-3 mt-1" style="font-size: 1.5rem;"></i>
                    <div>
                      <h5>Personal Service</h5>
                      <p class="text-muted mb-0">One-on-one consultations and fittings</p>
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="d-flex align-items-start">
                    <i class="bi bi-check-circle-fill text-success me-3 mt-1" style="font-size: 1.5rem;"></i>
                    <div>
                      <h5>Convenient Location</h5>
                      <p class="text-muted mb-0">Located at Grand Corner Plaza, Kampala</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- CONTACT INFO & HOURS -->
      <div class="row g-4 mb-5">
        <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm text-center">
            <div class="card-body p-4">
              <i class="bi bi-geo-alt-fill text-danger" style="font-size: 2.5rem;"></i>
              <h5 class="mt-3">Visit Us</h5>
              <p class="mb-0">Grand Corner Plaza<br>Kampala, Uganda</p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm text-center">
            <div class="card-body p-4">
              <i class="bi bi-clock-fill text-primary" style="font-size: 2.5rem;"></i>
              <h5 class="mt-3">Opening Hours</h5>
              <p class="mb-0">Monday - Saturday<br>9:00 AM - 6:00 PM<br><small class="text-muted">Closed on Sundays</small></p>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 border-0 shadow-sm text-center">
            <div class="card-body p-4">
              <i class="bi bi-telephone-fill text-success" style="font-size: 2.5rem;"></i>
              <h5 class="mt-3">Contact Us</h5>
              <p class="mb-0">
                <a href="tel:+256700000000" class="text-decoration-none">+256 7xx xxx xxx</a><br>
                <a href="mailto:info@benfashionshop.test" class="text-decoration-none">info@benfashionshop.test</a>
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CONTACT FORM & MAP -->
  <section class="py-5 bg-light">
    <div class="container">
      <div class="row g-4">
        <!-- Contact Form -->
        <div class="col-lg-6">
          <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
              <h3 class="mb-4"><i class="bi bi-envelope-fill me-2 text-primary"></i>Send Us Your Feedback</h3>
              <p class="text-muted mb-4">Have questions or feedback? We'd love to hear from you. Fill out the form below and we'll get back to you as soon as possible.</p>
              
              @if(session('feedback_success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                  <i class="bi bi-check-circle-fill me-2"></i>{{ session('feedback_success') }}
                  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
              @endif

              <form action="{{ route('feedback.submit') }}" method="POST">
                @csrf
                <div class="mb-3">
                  <label class="form-label">Your Name <span class="text-danger">*</span></label>
                  <input type="text" name="name" class="form-control" placeholder="Enter your full name" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Email Address <span class="text-danger">*</span></label>
                  <input type="email" name="email" class="form-control" placeholder="your.email@example.com" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Phone Number</label>
                  <input type="tel" name="phone" class="form-control" placeholder="+256 7xx xxx xxx">
                </div>
                <div class="mb-3">
                  <label class="form-label">Subject <span class="text-danger">*</span></label>
                  <select name="subject" class="form-select" required>
                    <option value="">Select a subject</option>
                    <option value="General Inquiry">General Inquiry</option>
                    <option value="Product Question">Product Question</option>
                    <option value="Custom Order">Custom Order Inquiry</option>
                    <option value="Feedback">Feedback</option>
                    <option value="Complaint">Complaint</option>
                    <option value="Other">Other</option>
                  </select>
                </div>
                <div class="mb-3">
                  <label class="form-label">Message <span class="text-danger">*</span></label>
                  <textarea name="message" class="form-control" rows="5" placeholder="Write your message here..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-lg w-100">
                  <i class="bi bi-send-fill me-2"></i>Send Message
                </button>
              </form>
            </div>
          </div>
        </div>

        <!-- Google Map -->
        <div class="col-lg-6">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
              <h3 class="mb-4"><i class="bi bi-map-fill me-2 text-danger"></i>Find Us Here</h3>
              <p class="text-muted mb-4">Visit us at Grand Corner Plaza in Kampala. We're easy to find and always happy to welcome you!</p>
              
              <!-- Google Map Embed -->
              <div class="ratio ratio-4x3">
                <iframe 
                  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.756277446447!2d32.58247731475394!3d0.31746999978524!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x177dbb0e6c7e5555%3A0x1234567890abcdef!2sGrand%20Corner%20Plaza%2C%20Kampala!5e0!3m2!1sen!2sug!4v1234567890123!5m2!1sen!2sug" 
                  style="border:0;" 
                  allowfullscreen="" 
                  loading="lazy" 
                  referrerpolicy="no-referrer-when-downgrade"
                  class="rounded">
                </iframe>
              </div>
              
              <div class="mt-3 p-3 bg-light rounded">
                <p class="mb-2"><strong><i class="bi bi-geo-alt-fill text-danger me-2"></i>Address:</strong></p>
                <p class="mb-0">Grand Corner Plaza, Kampala, Uganda</p>
              </div>
              
              <div class="mt-3">
                <a href="https://www.google.com/maps/search/Grand+Corner+Plaza+Kampala" target="_blank" class="btn btn-outline-primary w-100">
                  <i class="bi bi-map me-2"></i>Get Directions on Google Maps
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="container">
      <div class="row g-4">
        <!-- About Section -->
        <div class="col-lg-4 col-md-6">
          <h5><i class="bi bi-shop me-2"></i>Ben Fashion Shop</h5>
          <p class="text-white-50">
            Your premier destination for quality clothing and custom tailoring. 
            We blend contemporary fashion with traditional craftsmanship.
          </p>
          <div class="mt-3">
            <a href="#" class="social-icon facebook" title="Facebook">
              <i class="bi bi-facebook"></i>
            </a>
            <a href="#" class="social-icon twitter" title="Twitter">
              <i class="bi bi-twitter"></i>
            </a>
            <a href="#" class="social-icon instagram" title="Instagram">
              <i class="bi bi-instagram"></i>
            </a>
            <a href="#" class="social-icon whatsapp" title="WhatsApp">
              <i class="bi bi-whatsapp"></i>
            </a>
          </div>
        </div>

        <!-- Quick Links -->
        <div class="col-lg-2 col-md-6">
          <h5>Quick Links</h5>
          <a href="{{ route('home') }}" class="footer-link">
            <i class="bi bi-chevron-right me-2"></i>Home
          </a>
          <a href="{{ route('about') }}" class="footer-link">
            <i class="bi bi-chevron-right me-2"></i>About Us
          </a>
          <a href="{{ route('shop') }}" class="footer-link">
            <i class="bi bi-chevron-right me-2"></i>Shop
          </a>
          <a href="{{ route('custom-order') }}" class="footer-link">
            <i class="bi bi-chevron-right me-2"></i>Custom Order
          </a>
        </div>

        <!-- Shop Categories -->
        <div class="col-lg-3 col-md-6">
          <h5>Shop Categories</h5>
          <a href="{{ route('shop', ['gender' => 'Men']) }}" class="footer-link">
            <i class="bi bi-chevron-right me-2"></i>Men's Collection
          </a>
          <a href="{{ route('shop', ['gender' => 'Women']) }}" class="footer-link">
            <i class="bi bi-chevron-right me-2"></i>Women's Collection
          </a>
          <a href="{{ route('cart.view') }}" class="footer-link">
            <i class="bi bi-chevron-right me-2"></i>Shopping Cart
          </a>
          <a href="{{ route('login') }}" class="footer-link">
            <i class="bi bi-chevron-right me-2"></i>Admin Login
          </a>
        </div>

        <!-- Contact Info -->
        <div class="col-lg-3 col-md-6">
          <h5>Contact Us</h5>
          <div class="text-white-50">
            <p class="mb-2">
              <i class="bi bi-geo-alt-fill me-2"></i>
              Kampala, Uganda
            </p>
            <p class="mb-2">
              <i class="bi bi-telephone-fill me-2"></i>
              <a href="tel:+256700000000" class="text-white-50 text-decoration-none">+256 7xx xxx xxx</a>
            </p>
            <p class="mb-2">
              <i class="bi bi-envelope-fill me-2"></i>
              <a href="mailto:info@benfashionshop.test" class="text-white-50 text-decoration-none">info@benfashionshop.test</a>
            </p>
            <p class="mb-0">
              <i class="bi bi-clock-fill me-2"></i>
              Mon - Sat: 9:00 AM - 6:00 PM
            </p>
          </div>
        </div>
      </div>

      <!-- Footer Bottom -->
      <div class="footer-bottom">
        <p class="mb-0">
          © <span id="yr"></span> Ben Fashion Shop. All rights reserved. 
          | Made with <i class="bi bi-heart-fill text-danger"></i> in Uganda
        </p>
      </div>
    </div>
  </footer>

  <script>document.getElementById('yr').innerText = new Date().getFullYear()</script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
