<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $product->name }} - Ben Fashion Shop</title>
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

    .product-image-main {
      width: 100%;
      height: 500px;
      object-fit: contain;
      border: 1px solid #ddd;
      border-radius: 8px;
      background: white;
    }
    .product-thumbnail {
      width: 80px;
      height: 80px;
      object-fit: cover;
      border: 2px solid #ddd;
      border-radius: 5px;
      cursor: pointer;
      transition: all 0.3s;
    }
    .product-thumbnail:hover,
    .product-thumbnail.active {
      border-color: #007bff;
      transform: scale(1.05);
    }
    .size-option, .color-option {
      min-width: 50px;
      padding: 10px 15px;
      border: 2px solid #ddd;
      border-radius: 5px;
      cursor: pointer;
      transition: all 0.3s;
      text-align: center;
    }
    .size-option:hover, .color-option:hover {
      border-color: #007bff;
      background-color: #f8f9fa;
    }
    .size-option.selected, .color-option.selected {
      border-color: #007bff;
      background-color: #007bff;
      color: white;
    }
    .color-option {
      width: 50px;
      height: 50px;
      border-radius: 50%;
    }
    .related-product-card {
      transition: transform 0.3s;
      cursor: pointer;
    }
    .related-product-card:hover {
      transform: translateY(-5px);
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

  <!-- BREADCRUMB -->
  <div class="container mt-3">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('shop', ['gender' => $product->gender]) }}">{{ $product->gender }}'s Collection</a></li>
        <li class="breadcrumb-item"><a href="{{ route('shop', ['gender' => $product->gender, 'category' => $product->category]) }}">{{ $product->category }}</a></li>
        <li class="breadcrumb-item active">{{ $product->name }}</li>
      </ol>
    </nav>
  </div>

  <!-- PRODUCT DETAIL -->
  <section class="py-4">
    <div class="container">
      <div class="row g-4">
        <!-- Product Images -->
        <div class="col-md-6">
          <div class="mb-3">
            <img id="mainImage" src="{{ asset('storage/' . $product->image) }}" class="product-image-main" alt="{{ $product->name }}">
          </div>
          
          <!-- Thumbnails -->
          @if($product->additional_images && count($product->additional_images) > 0)
          <div class="d-flex gap-2 flex-wrap">
            <img src="{{ asset('storage/' . $product->image) }}" class="product-thumbnail active" onclick="changeImage(this.src)" alt="Main">
            @foreach($product->additional_images as $img)
              <img src="{{ asset('storage/' . $img) }}" class="product-thumbnail" onclick="changeImage(this.src)" alt="Image">
            @endforeach
          </div>
          @endif
        </div>

        <!-- Product Info -->
        <div class="col-md-6">
          <div class="mb-2">
            <span class="badge {{ $product->gender == 'Men' ? 'bg-primary' : 'bg-danger' }}">{{ $product->gender }}'s {{ $product->category }}</span>
          </div>
          
          <h2 class="mb-3">{{ $product->name }}</h2>
          
          <div class="mb-3">
            <h3 class="text-success">UGX {{ number_format($product->price, 0) }}</h3>
          </div>

          @if($product->inStock())
            <div class="alert alert-success">
              <i class="bi bi-check-circle me-2"></i>In Stock ({{ $product->stock }} available)
            </div>
          @else
            <div class="alert alert-danger">
              <i class="bi bi-x-circle me-2"></i>Currently Out of Stock
            </div>
          @endif

          <!-- Description -->
          @if($product->description)
          <div class="mb-4">
            <h5>Description</h5>
            <p>{{ $product->description }}</p>
          </div>
          @endif

          <!-- Size Selection -->
          @if($product->sizes && count($product->sizes) > 0)
          <div class="mb-4">
            <h5>Select Size <span class="text-danger">*</span></h5>
            <div class="d-flex gap-2 flex-wrap" id="sizeOptions">
              @foreach($product->sizes as $size)
                <div class="size-option" onclick="selectSize('{{ $size }}')">{{ $size }}</div>
              @endforeach
            </div>
            <input type="hidden" id="selectedSize" name="size">
          </div>
          @endif

          <!-- Color Selection -->
          @if($product->colors && count($product->colors) > 0)
          <div class="mb-4">
            <h5>Select Color <span class="text-danger">*</span></h5>
            <div class="d-flex gap-2 flex-wrap" id="colorOptions">
              @foreach($product->colors as $color)
                <div class="color-option" style="background-color: {{ strtolower($color) }}; border: 2px solid #ddd;" 
                     onclick="selectColor('{{ $color }}')" title="{{ $color }}">
                </div>
              @endforeach
            </div>
            <input type="hidden" id="selectedColor" name="color">
            <small class="text-muted" id="colorName"></small>
          </div>
          @endif

          <!-- Quantity -->
          <div class="mb-4">
            <h5>Quantity</h5>
            <div class="input-group" style="max-width: 150px;">
              <button class="btn btn-outline-secondary" type="button" onclick="decreaseQty()">-</button>
              <input type="number" class="form-control text-center" id="quantity" value="1" min="1" max="{{ $product->stock }}">
              <button class="btn btn-outline-secondary" type="button" onclick="increaseQty()">+</button>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="d-grid gap-2">
            @if($product->inStock())
              <button class="btn btn-primary btn-lg" onclick="addToCart()">
                <i class="bi bi-cart-plus me-2"></i>Add to Cart
              </button>
              <a href="{{ route('custom-order') }}" class="btn btn-outline-primary btn-lg">
                <i class="bi bi-scissors me-2"></i>Request Custom Version
              </a>
            @else
              <button class="btn btn-secondary btn-lg" disabled>
                <i class="bi bi-x-circle me-2"></i>Out of Stock
              </button>
              <a href="{{ route('custom-order') }}" class="btn btn-primary btn-lg">
                <i class="bi bi-scissors me-2"></i>Request Custom Order
              </a>
            @endif
          </div>

          <!-- Product Details -->
          <div class="mt-4">
            <h5>Product Details</h5>
            <ul class="list-unstyled">
              <li><strong>Category:</strong> {{ $product->category }}</li>
              <li><strong>Gender:</strong> {{ $product->gender }}</li>
              @if($product->sizes && count($product->sizes) > 0)
                <li><strong>Available Sizes:</strong> {{ implode(', ', $product->sizes) }}</li>
              @endif
              @if($product->colors && count($product->colors) > 0)
                <li><strong>Available Colors:</strong> {{ implode(', ', $product->colors) }}</li>
              @endif
            </ul>
          </div>
        </div>
      </div>

      <!-- Related Products -->
      @if(count($relatedProducts) > 0)
      <div class="mt-5">
        <h3 class="mb-4">Related Products</h3>
        <div class="row g-4">
          @foreach($relatedProducts as $related)
            <div class="col-sm-6 col-md-3">
              <div class="card related-product-card" onclick="window.location='{{ route('product.show', $related->id) }}'">
                @if($related->image)
                  <img src="{{ asset('storage/' . $related->image) }}" class="card-img-top" alt="{{ $related->name }}" style="height: 200px; object-fit: cover;">
                @else
                  <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                    <i class="bi bi-image" style="font-size: 2rem; color: #ccc;"></i>
                  </div>
                @endif
                <div class="card-body">
                  <h6 class="card-title">{{ $related->name }}</h6>
                  <p class="text-success fw-bold">UGX {{ number_format($related->price, 0) }}</p>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
      @endif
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

  <script>
    let selectedSize = null;
    let selectedColor = null;

    function changeImage(src) {
      document.getElementById('mainImage').src = src;
      document.querySelectorAll('.product-thumbnail').forEach(thumb => {
        thumb.classList.remove('active');
      });
      event.target.classList.add('active');
    }

    function selectSize(size) {
      selectedSize = size;
      document.getElementById('selectedSize').value = size;
      document.querySelectorAll('.size-option').forEach(opt => {
        opt.classList.remove('selected');
      });
      event.target.classList.add('selected');
    }

    function selectColor(color) {
      selectedColor = color;
      document.getElementById('selectedColor').value = color;
      document.getElementById('colorName').textContent = 'Selected: ' + color;
      document.querySelectorAll('.color-option').forEach(opt => {
        opt.style.border = '2px solid #ddd';
      });
      event.target.style.border = '3px solid #007bff';
      event.target.classList.add('selected');
    }

    function decreaseQty() {
      const qtyInput = document.getElementById('quantity');
      if (qtyInput.value > 1) {
        qtyInput.value = parseInt(qtyInput.value) - 1;
      }
    }

    function increaseQty() {
      const qtyInput = document.getElementById('quantity');
      const max = parseInt(qtyInput.max);
      if (parseInt(qtyInput.value) < max) {
        qtyInput.value = parseInt(qtyInput.value) + 1;
      }
    }

    function addToCart() {
      const hasSizes = {{ $product->sizes && count($product->sizes) > 0 ? 'true' : 'false' }};
      const hasColors = {{ $product->colors && count($product->colors) > 0 ? 'true' : 'false' }};
      
      if (hasSizes && !selectedSize) {
        alert('Please select a size');
        return;
      }
      
      if (hasColors && !selectedColor) {
        alert('Please select a color');
        return;
      }

      const quantity = document.getElementById('quantity').value;
      
      // Add to cart via AJAX
      fetch('{{ route("cart.add") }}', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
          product_id: {{ $product->id }},
          quantity: parseInt(quantity),
          size: selectedSize,
          color: selectedColor
        })
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          alert('✓ Product added to cart!\n\nQuantity: ' + quantity + 
                (selectedSize ? '\nSize: ' + selectedSize : '') +
                (selectedColor ? '\nColor: ' + selectedColor : ''));
          
          // Update cart count in navbar if exists
          const cartBadge = document.getElementById('cartCount');
          if (cartBadge) {
            cartBadge.textContent = data.cart_count;
          }
        }
      })
      .catch(error => {
        alert('Error adding to cart. Please try again.');
        console.error('Error:', error);
      });
    }

    document.getElementById('yr').innerText = new Date().getFullYear();
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
