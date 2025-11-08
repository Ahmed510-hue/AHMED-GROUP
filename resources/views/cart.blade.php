<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Shopping Cart - Ben Fashion Shop</title>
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
          <li class="nav-item"><a class="nav-link" href="{{ route('shop') }}">Shop</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('custom-order') }}">Custom Order</a></li>
          <li class="nav-item">
            <a class="nav-link active position-relative" href="{{ route('cart.view') }}">
              <i class="bi bi-cart3"></i> Cart
              <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="cartCount">
                {{ $cartItems->sum('quantity') }}
              </span>
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- CART SECTION -->
  <section class="py-5">
    <div class="container">
      <h2 class="mb-4"><i class="bi bi-cart3 me-2"></i>Shopping Cart</h2>

      @if(count($cartItems) > 0)
        <div class="row g-4">
          <!-- Cart Items -->
          <div class="col-lg-8">
            <div class="card">
              <div class="card-body">
                @foreach($cartItems as $item)
                  <div class="row align-items-center border-bottom py-3" id="cart-item-{{ $item->id }}">
                    <!-- Product Image -->
                    <div class="col-md-2">
                      @if($item->product->image)
                        <img src="{{ asset('storage/' . $item->product->image) }}" class="img-fluid rounded" alt="{{ $item->product->name }}">
                      @else
                        <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 80px;">
                          <i class="bi bi-image text-muted"></i>
                        </div>
                      @endif
                    </div>

                    <!-- Product Details -->
                    <div class="col-md-4">
                      <h6 class="mb-1">{{ $item->product->name }}</h6>
                      <small class="text-muted">{{ $item->product->category }}</small>
                      @if($item->size)
                        <div><small><strong>Size:</strong> {{ $item->size }}</small></div>
                      @endif
                      @if($item->color)
                        <div><small><strong>Color:</strong> {{ $item->color }}</small></div>
                      @endif
                    </div>

                    <!-- Price -->
                    <div class="col-md-2">
                      <strong class="text-success">UGX {{ number_format($item->price, 0) }}</strong>
                    </div>

                    <!-- Quantity -->
                    <div class="col-md-2">
                      <div class="input-group input-group-sm">
                        <button class="btn btn-outline-secondary" type="button" onclick="updateQuantity({{ $item->id }}, -1)">-</button>
                        <input type="number" class="form-control text-center" id="qty-{{ $item->id }}" value="{{ $item->quantity }}" min="1" readonly>
                        <button class="btn btn-outline-secondary" type="button" onclick="updateQuantity({{ $item->id }}, 1)">+</button>
                      </div>
                    </div>

                    <!-- Subtotal & Remove -->
                    <div class="col-md-2 text-end">
                      <div class="fw-bold text-success mb-2" id="subtotal-{{ $item->id }}">
                        UGX {{ number_format($item->subtotal, 0) }}
                      </div>
                      <button class="btn btn-sm btn-outline-danger" onclick="removeItem({{ $item->id }})">
                        <i class="bi bi-trash"></i>
                      </button>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>

            <!-- Continue Shopping -->
            <div class="mt-3">
              <a href="{{ route('shop') }}" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-2"></i>Continue Shopping
              </a>
              <form action="{{ route('cart.clear') }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to clear your cart?');">
                @csrf
                <button type="submit" class="btn btn-outline-danger">
                  <i class="bi bi-trash me-2"></i>Clear Cart
                </button>
              </form>
            </div>
          </div>

          <!-- Order Summary -->
          <div class="col-lg-4">
            <div class="card">
              <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-receipt me-2"></i>Order Summary</h5>
              </div>
              <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                  <span>Subtotal:</span>
                  <span id="cartSubtotal">UGX {{ number_format($total, 0) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                  <span>Shipping:</span>
                  <span class="text-success">FREE</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-3">
                  <strong>Total:</strong>
                  <strong class="text-success fs-4" id="cartTotal">UGX {{ number_format($total, 0) }}</strong>
                </div>
                <div class="d-grid gap-2">
                  <a href="{{ route('custom-order') }}" class="btn btn-primary btn-lg">
                    <i class="bi bi-check-circle me-2"></i>Proceed to Checkout
                  </a>
                </div>
              </div>
            </div>

            <!-- Cart Items Summary -->
            <div class="card mt-3">
              <div class="card-body">
                <h6 class="mb-3">Cart Summary</h6>
                <div class="d-flex justify-content-between">
                  <span>Total Items:</span>
                  <strong id="totalItems">{{ $cartItems->sum('quantity') }}</strong>
                </div>
                <div class="d-flex justify-content-between">
                  <span>Unique Products:</span>
                  <strong>{{ count($cartItems) }}</strong>
                </div>
              </div>
            </div>
          </div>
        </div>
      @else
        <!-- Empty Cart -->
        <div class="text-center py-5">
          <i class="bi bi-cart-x" style="font-size: 5rem; color: #ccc;"></i>
          <h3 class="mt-4">Your Cart is Empty</h3>
          <p class="text-muted">Add some products to your cart to see them here.</p>
          <a href="{{ route('shop') }}" class="btn btn-primary btn-lg mt-3">
            <i class="bi bi-shop me-2"></i>Start Shopping
          </a>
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
    function updateQuantity(itemId, change) {
      const qtyInput = document.getElementById('qty-' + itemId);
      let newQty = parseInt(qtyInput.value) + change;
      
      if (newQty < 1) return;
      
      fetch(`/cart/${itemId}`, {
        method: 'PUT',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ quantity: newQty })
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          qtyInput.value = newQty;
          document.getElementById('subtotal-' + itemId).textContent = 'UGX ' + Math.round(data.subtotal).toLocaleString();
          document.getElementById('cartSubtotal').textContent = 'UGX ' + Math.round(data.total).toLocaleString();
          document.getElementById('cartTotal').textContent = 'UGX ' + Math.round(data.total).toLocaleString();
          
          // Update total items
          let totalItems = 0;
          document.querySelectorAll('[id^="qty-"]').forEach(input => {
            totalItems += parseInt(input.value);
          });
          document.getElementById('totalItems').textContent = totalItems;
          document.getElementById('cartCount').textContent = totalItems;
        }
      });
    }

    function removeItem(itemId) {
      if (!confirm('Remove this item from cart?')) return;
      
      fetch(`/cart/${itemId}`, {
        method: 'DELETE',
        headers: {
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          document.getElementById('cart-item-' + itemId).remove();
          document.getElementById('cartSubtotal').textContent = 'UGX ' + Math.round(data.total).toLocaleString();
          document.getElementById('cartTotal').textContent = 'UGX ' + Math.round(data.total).toLocaleString();
          document.getElementById('cartCount').textContent = data.cart_count;
          document.getElementById('totalItems').textContent = data.cart_count;
          
          // Reload if cart is empty
          if (data.cart_count === 0) {
            location.reload();
          }
        }
      });
    }

    document.getElementById('yr').innerText = new Date().getFullYear();
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
