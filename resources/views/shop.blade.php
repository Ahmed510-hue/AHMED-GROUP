<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ben Fashion Shop - Shop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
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

    .product-card {
      transition: transform 0.3s, box-shadow 0.3s;
      height: 100%;
    }
    .product-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .product-card img {
      height: 250px;
      object-fit: cover;
    }
    .category-btn {
      margin: 5px;
      transition: all 0.3s;
    }
    .category-btn.active {
      background-color: #007bff;
      color: white;
      border-color: #007bff;
    }
    .gender-btn {
      font-size: 1.1rem;
      padding: 12px 30px;
      margin: 10px;
    }
    .out-of-stock {
      position: relative;
    }
    .out-of-stock::after {
      content: 'OUT OF STOCK';
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      background: rgba(220, 53, 69, 0.9);
      color: white;
      padding: 10px 20px;
      font-weight: bold;
      border-radius: 5px;
    }
    .out-of-stock img {
      opacity: 0.5;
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
  <!-- NAV -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
      <a class="navbar-brand" href="{{ route('home') }}">
        <img src="{{ asset('images/logo.png') }}" alt="Ben Fashion Shop Logo">
        <span>Ben Fashion Shop</span>
      </a>
      <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navMain">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navMain">
        <ul class="navbar-nav mx-auto">
          <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">About</a></li>
          <li class="nav-item"><a class="nav-link active" href="{{ route('shop') }}">Shop</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('custom-order') }}">Custom Order</a></li>
          <li class="nav-item">
            <a class="nav-link position-relative" href="{{ route('cart.view') }}">
              <i class="bi bi-cart3"></i> Cart
              <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cartCount">
                {{ \App\Models\CartItem::where('session_id', session('cart_session_id', ''))->sum('quantity') }}
              </span>
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- SHOP SECTION -->
  <section class="py-5">
    <div class="container">
      <!-- Gender Selection -->
      <div class="text-center mb-4">
        <h2 class="mb-4">Shop Our Collection</h2>
        <div>
          <a href="{{ route('shop', ['gender' => 'Men']) }}" 
             class="btn btn-lg gender-btn {{ $gender == 'Men' ? 'btn-primary' : 'btn-outline-primary' }}">
            <i class="bi bi-person me-2"></i>Men's Collection
          </a>
          <a href="{{ route('shop', ['gender' => 'Women']) }}" 
             class="btn btn-lg gender-btn {{ $gender == 'Women' ? 'btn-danger' : 'btn-outline-danger' }}">
            <i class="bi bi-person-dress me-2"></i>Women's Collection
          </a>
        </div>
      </div>

      <!-- Category Filter -->
      <div class="text-center mb-4">
        <h5 class="mb-3">Categories</h5>
        <div class="d-flex flex-wrap justify-content-center">
          <a href="{{ route('shop', ['gender' => $gender]) }}" 
             class="btn btn-outline-secondary category-btn {{ !$category ? 'active' : '' }}">
            All {{ $gender }}'s Items
          </a>
          @foreach(($gender == 'Men' ? $menCategories : $womenCategories) as $cat)
            <a href="{{ route('shop', ['gender' => $gender, 'category' => $cat]) }}" 
               class="btn btn-outline-secondary category-btn {{ $category == $cat ? 'active' : '' }}">
              {{ $cat }}
            </a>
          @endforeach
        </div>
      </div>

      <!-- Products Grid -->
      <div class="row g-4">
        @forelse($products as $product)
          <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="card product-card {{ !$product->inStock() ? 'out-of-stock' : '' }}" style="cursor: pointer;" onclick="window.location='{{ route('product.show', $product->id) }}'">
              @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}">
              @else
                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 250px;">
                  <i class="bi bi-image" style="font-size: 3rem; color: #ccc;"></i>
                </div>
              @endif
              <div class="card-body">
                <h6 class="card-title">{{ $product->name }}</h6>
                <p class="text-muted small mb-2">{{ $product->category }}</p>
                <div class="d-flex justify-content-between align-items-center">
                  <div class="price fw-bold text-success">UGX {{ number_format($product->price, 0) }}</div>
                  <div>
                    @if($product->inStock())
                      <span class="badge bg-success">In Stock</span>
                    @else
                      <span class="badge bg-danger">Unavailable</span>
                    @endif
                  </div>
                </div>
                <div class="mt-3">
                  @if($product->inStock())
                    <a href="{{ route('product.show', $product->id) }}" class="btn btn-sm btn-primary w-100" onclick="event.stopPropagation();">
                      <i class="bi bi-eye me-1"></i>View Details
                    </a>
                  @else
                    <button class="btn btn-sm btn-secondary w-100" disabled>
                      <i class="bi bi-x-circle me-1"></i>Currently Unavailable
                    </button>
                  @endif
                </div>
              </div>
            </div>
          </div>
        @empty
          <div class="col-12">
            <div class="text-center py-5">
              <i class="bi bi-inbox" style="font-size: 4rem; color: #ccc;"></i>
              <h4 class="mt-3 text-muted">No Products Available</h4>
              <p class="text-muted">
                @if($category)
                  No products found in {{ $category }} category.
                @else
                  No {{ $gender }}'s products available at the moment.
                @endif
              </p>
              <a href="{{ route('custom-order') }}" class="btn btn-primary mt-3">
                <i class="bi bi-scissors me-2"></i>Request Custom Order Instead
              </a>
            </div>
          </div>
        @endforelse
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

  <script>document.getElementById('yr').innerText = new Date().getFullYear();</script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
