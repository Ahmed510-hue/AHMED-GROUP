<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ben Fashion Shop - Custom Order</title>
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
          <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">About</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('shop') }}">Shop</a></li>
          <li class="nav-item"><a class="nav-link active" href="{{ route('custom-order') }}">Custom Order</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <section class="form-section">
    <div class="container">
      <h3 class="mb-3">Request a Custom-Made Garment</h3>
      <p class="text-muted">Fill in details below and we will contact you to confirm measurements and booking.</p>

      @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <strong>Please fix the following errors:</strong>
          <ul class="mb-0">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      <form action="{{ route('custom-order.submit') }}" method="post" enctype="multipart/form-data" class="row g-3">
        @csrf
        <div class="col-md-6">
          <label class="form-label">Full Name</label>
          <input name="customer_name" type="text" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Email</label>
          <input name="email" type="email" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Phone</label>
          <input name="phone" type="text" class="form-control" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Gender</label>
          <select name="gender" class="form-select">
            <option value="Male">Male</option>
            <option value="Female">Female</option>
          </select>
        </div>

        <div class="col-12">
          <label class="form-label">Garment Type</label>
          <input name="garment_type" class="form-control" placeholder="e.g., Dress, Shirt, Trousers" required>
        </div>

        <div class="col-12">
          <label class="form-label">Measurement Details</label>
          <textarea name="measurement_details" class="form-control" rows="4" placeholder="Provide sizes, special instructions..." required></textarea>
        </div>

        <div class="col-md-6">
          <label class="form-label">Preferred Fabric</label>
          <input name="fabric" class="form-control" placeholder="e.g., Cotton, Ankara, Satin">
        </div>

        <div class="col-md-6">
          <label class="form-label">Preferred Delivery Date</label>
          <input name="delivery_date" type="date" class="form-control">
        </div>

        <div class="col-12">
          <label class="form-label">Upload Design Images (optional)</label>
          <input name="images[]" type="file" class="form-control" multiple accept="image/*">
        </div>

        <div class="col-12">
          <button class="btn btn-accent">Submit Request</button>
          <a href="{{ route('shop') }}" class="btn btn-outline-secondary ms-2">Back to Shop</a>
        </div>
      </form>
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
  <script>document.getElementById('yr').innerText=new Date().getFullYear()</script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
