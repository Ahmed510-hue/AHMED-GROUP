<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ben Fashion Shop - Home</title>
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
    
    .navbar-nav {
      margin: 0 auto;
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

    /* Banner Carousel Styles */
    .banner-section {
      position: relative;
      overflow: hidden;
    }

    .carousel-inner {
      height: 600px;
    }

    .carousel-item {
      height: 600px;
      position: relative;
    }

    .carousel-item img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center;
    }

    .carousel-caption {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(to right, rgba(0, 0, 0, 0.7) 0%, rgba(0, 0, 0, 0.3) 60%, transparent 100%);
      display: flex;
      align-items: center;
      text-align: left;
      padding: 0;
    }

    .carousel-caption h1,
    .carousel-caption p {
      text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
    }

    /* Fade transition */
    .carousel-fade .carousel-item {
      opacity: 0;
      transition: opacity 1s ease-in-out;
    }

    .carousel-fade .carousel-item.active {
      opacity: 1;
    }

    /* Animation for caption content */
    @keyframes slideUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .carousel-item.active .animate-slide-up {
      animation: slideUp 0.8s ease-out forwards;
    }

    .carousel-item.active .animate-slide-up:nth-child(1) {
      animation-delay: 0.2s;
    }

    .carousel-item.active .animate-slide-up:nth-child(2) {
      animation-delay: 0.4s;
    }

    .carousel-item.active .animate-slide-up:nth-child(3) {
      animation-delay: 0.6s;
    }

    /* Carousel controls */
    .carousel-control-prev,
    .carousel-control-next {
      width: 5%;
      opacity: 0.7;
      transition: opacity 0.3s;
    }

    .carousel-control-prev:hover,
    .carousel-control-next:hover {
      opacity: 1;
    }

    .carousel-control-prev-icon,
    .carousel-control-next-icon {
      width: 3rem;
      height: 3rem;
      background-color: rgba(0, 0, 0, 0.5);
      border-radius: 50%;
      padding: 0.5rem;
    }

    /* Carousel indicators */
    .carousel-indicators {
      margin-bottom: 2rem;
    }

    .carousel-indicators button {
      width: 12px;
      height: 12px;
      border-radius: 50%;
      margin: 0 5px;
      background-color: rgba(255, 255, 255, 0.5);
      border: 2px solid white;
      transition: all 0.3s;
    }

    .carousel-indicators button.active {
      background-color: white;
      transform: scale(1.2);
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
      .carousel-inner,
      .carousel-item {
        height: 400px;
      }

      .carousel-caption h1 {
        font-size: 2rem;
      }

      .carousel-caption p {
        font-size: 1rem;
      }

      .carousel-caption .btn {
        font-size: 0.9rem;
        padding: 0.5rem 1rem;
      }

      .carousel-caption {
        background: linear-gradient(to top, rgba(0, 0, 0, 0.8) 0%, rgba(0, 0, 0, 0.4) 100%);
      }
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
          <li class="nav-item"><a class="nav-link active" href="{{ route('home') }}">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">About</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('shop') }}">Shop</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('custom-order') }}">Custom Order</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- BANNER CAROUSEL -->
  <section class="banner-section">
    <div id="bannerCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="4000">
      <!-- Indicators -->
      <div class="carousel-indicators">
        <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="2"></button>
      </div>

      <!-- Slides -->
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="{{ asset('images/banner1.png') }}" class="d-block w-100" alt="Banner 1">
          <div class="carousel-caption">
            <div class="container">
              <div class="row">
                <div class="col-lg-6">
                  <h1 class="display-4 fw-bold mb-3 animate-slide-up">Quality Clothing & Custom Tailoring</h1>
                  <p class="lead mb-4 animate-slide-up">Shop the latest for Men & Women — or request a custom-made piece tailored to your measurements.</p>
                  <div class="animate-slide-up">
                    <a href="{{ route('shop') }}" class="btn btn-primary btn-lg me-2">
                      <i class="bi bi-shop me-2"></i>Shop Now
                    </a>
                    <a href="{{ route('custom-order') }}" class="btn btn-outline-light btn-lg">
                      <i class="bi bi-scissors me-2"></i>Request Custom
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="carousel-item">
          <img src="{{ asset('images/banner2.png') }}" class="d-block w-100" alt="Banner 2">
          <div class="carousel-caption">
            <div class="container">
              <div class="row">
                <div class="col-lg-6">
                  <h1 class="display-4 fw-bold mb-3 animate-slide-up">Discover Your Style</h1>
                  <p class="lead mb-4 animate-slide-up">Explore our exclusive collections for men and women. Fashion that fits your lifestyle.</p>
                  <div class="animate-slide-up">
                    <a href="{{ route('shop', ['gender' => 'Men']) }}" class="btn btn-primary btn-lg me-2">
                      <i class="bi bi-person me-2"></i>Men's Collection
                    </a>
                    <a href="{{ route('shop', ['gender' => 'Women']) }}" class="btn btn-danger btn-lg">
                      <i class="bi bi-person-dress me-2"></i>Women's Collection
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="carousel-item">
          <img src="{{ asset('images/banner3.png') }}" class="d-block w-100" alt="Banner 3">
          <div class="carousel-caption">
            <div class="container">
              <div class="row">
                <div class="col-lg-6">
                  <h1 class="display-4 fw-bold mb-3 animate-slide-up">Custom Made Just For You</h1>
                  <p class="lead mb-4 animate-slide-up">Bring your ideas to life with our expert tailoring services. Perfect fit guaranteed.</p>
                  <div class="animate-slide-up">
                    <a href="{{ route('custom-order') }}" class="btn btn-success btn-lg me-2">
                      <i class="bi bi-scissors me-2"></i>Order Custom
                    </a>
                    <a href="{{ route('about') }}" class="btn btn-outline-light btn-lg">
                      <i class="bi bi-info-circle me-2"></i>Learn More
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Controls -->
      <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>
  </section>

  <!-- FEATURES -->
  <section class="py-5">
    <div class="container">
      <h3 class="mb-4">Featured Categories</h3>
      <div class="row g-3">
        <div class="col-sm-6 col-md-4">
          <div class="card h-100 shadow-sm" style="cursor: pointer; transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-10px)'" onmouseout="this.style.transform='translateY(0)'" onclick="window.location='{{ route('shop', ['gender' => 'Men']) }}'">
            <img src="https://via.placeholder.com/600x400/4e73df/ffffff?text=Men's+Collection" class="card-img-top" alt="Men">
            <div class="card-body">
              <h5 class="card-title">Men's Collection</h5>
              <p class="card-text">Shirts, trousers, shoes and more.</p>
              <a href="{{ route('shop', ['gender' => 'Men']) }}" class="btn btn-sm btn-primary w-100">
                <i class="bi bi-arrow-right-circle me-2"></i>Explore Men's Wear
              </a>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-md-4">
          <div class="card h-100 shadow-sm" style="cursor: pointer; transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-10px)'" onmouseout="this.style.transform='translateY(0)'" onclick="window.location='{{ route('shop', ['gender' => 'Women']) }}'">
            <img src="https://via.placeholder.com/600x400/e74a3b/ffffff?text=Women's+Collection" class="card-img-top" alt="Women">
            <div class="card-body">
              <h5 class="card-title">Women's Collection</h5>
              <p class="card-text">Dresses, blouses, heels and accessories.</p>
              <a href="{{ route('shop', ['gender' => 'Women']) }}" class="btn btn-sm btn-danger w-100">
                <i class="bi bi-arrow-right-circle me-2"></i>Explore Women's Wear
              </a>
            </div>
          </div>
        </div>
        <div class="col-sm-6 col-md-4">
          <div class="card h-100 shadow-sm" style="cursor: pointer; transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-10px)'" onmouseout="this.style.transform='translateY(0)'" onclick="window.location='{{ route('custom-order') }}'">
            <img src="https://via.placeholder.com/600x400/1cc88a/ffffff?text=Custom+Tailoring" class="card-img-top" alt="Custom">
            <div class="card-body">
              <h5 class="card-title">Custom Tailoring</h5>
              <p class="card-text">Bring your ideas — we’ll make it fit perfectly.</p>
              <a href="{{ route('custom-order') }}" class="btn btn-sm btn-success w-100">
                <i class="bi bi-scissors me-2"></i>Request Custom Order
              </a>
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

  <!-- Back to Top Button -->
  <button id="backToTop" class="back-to-top" title="Back to Top">
    <i class="bi bi-arrow-up-circle-fill"></i>
  </button>

  <!-- Live Chat Widget -->
  <div id="chatWidget" class="chat-widget">
    <div class="chat-header" id="chatHeader">
      <div class="d-flex align-items-center">
        <i class="bi bi-chat-dots-fill me-2"></i>
        <span id="chatTitle">Chat with Us</span>
      </div>
      <div class="d-flex align-items-center gap-2">
        <button class="chat-refresh" id="chatRefresh" title="Refresh Chat">
          <i class="bi bi-arrow-clockwise"></i>
        </button>
        <button class="chat-close" id="chatClose" title="Close Chat">
          <i class="bi bi-x-lg"></i>
        </button>
      </div>
    </div>
    
    <!-- Name Input Screen -->
    <div class="chat-welcome" id="chatWelcome">
      <div class="welcome-content">
        <div class="welcome-icon">
          <i class="bi bi-chat-heart-fill"></i>
        </div>
        <h4>Welcome to Ben Fashion Shop!</h4>
        <p>Please enter your name to start chatting with us</p>
        <div class="name-input-group">
          <input type="text" id="userName" class="name-input" placeholder="Enter your name" maxlength="50">
          <button class="start-chat-btn" id="startChatBtn">
            <i class="bi bi-arrow-right-circle-fill me-2"></i>Start Chat
          </button>
        </div>
      </div>
    </div>
    
    <!-- Chat Body -->
    <div class="chat-body" id="chatBody" style="display: none;">
      <!-- Messages will be added here -->
    </div>
    
    <!-- Chat Footer -->
    <div class="chat-footer" id="chatFooter" style="display: none;">
      <input type="text" id="chatInput" class="chat-input" placeholder="Type your message...">
      <button class="chat-send" id="chatSend">
        <i class="bi bi-send-fill"></i>
      </button>
    </div>
  </div>

  <!-- Chat Toggle Button -->
  <button id="chatToggle" class="chat-toggle">
    <i class="bi bi-chat-dots-fill"></i>
    <span class="chat-badge">1</span>
  </button>

  <style>
    /* Back to Top Button */
    .back-to-top {
      position: fixed;
      bottom: 100px;
      right: 30px;
      width: 50px;
      height: 50px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      border: none;
      border-radius: 50%;
      font-size: 1.5rem;
      cursor: pointer;
      opacity: 0;
      visibility: hidden;
      transition: all 0.3s;
      z-index: 999;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .back-to-top.show {
      opacity: 1;
      visibility: visible;
    }

    .back-to-top:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
    }

    /* Live Chat Widget */
    .chat-widget {
      position: fixed;
      bottom: 170px;
      right: 30px;
      width: 350px;
      height: 500px;
      background: white;
      border-radius: 15px;
      box-shadow: 0 5px 40px rgba(0, 0, 0, 0.16);
      display: none;
      flex-direction: column;
      z-index: 1000;
      overflow: hidden;
    }

    .chat-widget.show {
      display: flex;
      animation: slideUp 0.3s ease-out;
    }

    @keyframes slideUp {
      from {
        transform: translateY(20px);
        opacity: 0;
      }
      to {
        transform: translateY(0);
        opacity: 1;
      }
    }

    .chat-header {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-weight: 600;
    }

    .chat-close, .chat-refresh {
      background: none;
      border: none;
      color: white;
      font-size: 1.2rem;
      cursor: pointer;
      padding: 0;
      width: 30px;
      height: 30px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      transition: all 0.3s;
    }

    .chat-close:hover, .chat-refresh:hover {
      background: rgba(255, 255, 255, 0.2);
    }

    .chat-refresh:active {
      transform: rotate(180deg);
    }

    /* Chat Welcome Screen */
    .chat-welcome {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 30px;
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    }

    .welcome-content {
      text-align: center;
      max-width: 280px;
    }

    .welcome-icon {
      font-size: 4rem;
      color: #667eea;
      margin-bottom: 20px;
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0%, 100% {
        transform: scale(1);
      }
      50% {
        transform: scale(1.1);
      }
    }

    .welcome-content h4 {
      color: #333;
      margin-bottom: 10px;
      font-weight: 600;
    }

    .welcome-content p {
      color: #666;
      margin-bottom: 25px;
      font-size: 0.9rem;
    }

    .name-input-group {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    .name-input {
      width: 100%;
      padding: 12px 15px;
      border: 2px solid #e0e0e0;
      border-radius: 10px;
      font-size: 0.95rem;
      outline: none;
      transition: border-color 0.3s;
    }

    .name-input:focus {
      border-color: #667eea;
    }

    .start-chat-btn {
      width: 100%;
      padding: 12px 20px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      border: none;
      border-radius: 10px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .start-chat-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }

    .start-chat-btn:disabled {
      opacity: 0.6;
      cursor: not-allowed;
      transform: none;
    }

    .chat-body {
      flex: 1;
      padding: 20px;
      overflow-y: auto;
      background: #f8f9fa;
    }

    .chat-message {
      margin-bottom: 15px;
      display: flex;
    }

    .bot-message .message-content {
      background: white;
      padding: 10px 15px;
      border-radius: 15px 15px 15px 5px;
      max-width: 80%;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .user-message {
      justify-content: flex-end;
    }

    .user-message .message-content {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 10px 15px;
      border-radius: 15px 15px 5px 15px;
      max-width: 80%;
    }

    .message-content p {
      margin: 0;
      font-size: 0.9rem;
    }

    .chat-footer {
      padding: 15px;
      background: white;
      border-top: 1px solid #e0e0e0;
      display: flex;
      gap: 10px;
    }

    .chat-input {
      flex: 1;
      border: 1px solid #e0e0e0;
      border-radius: 25px;
      padding: 10px 15px;
      font-size: 0.9rem;
      outline: none;
    }

    .chat-input:focus {
      border-color: #667eea;
    }

    .chat-send {
      width: 40px;
      height: 40px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      border: none;
      border-radius: 50%;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: transform 0.3s;
    }

    .chat-send:hover {
      transform: scale(1.1);
    }

    .chat-toggle {
      position: fixed;
      bottom: 30px;
      right: 30px;
      width: 60px;
      height: 60px;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      border: none;
      border-radius: 50%;
      font-size: 1.5rem;
      cursor: pointer;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
      z-index: 999;
      transition: all 0.3s;
    }

    .chat-toggle:hover {
      transform: scale(1.1);
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
    }

    .chat-badge {
      position: absolute;
      top: -5px;
      right: -5px;
      background: #dc3545;
      color: white;
      width: 24px;
      height: 24px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.75rem;
      font-weight: bold;
    }

    @media (max-width: 768px) {
      .chat-widget {
        width: calc(100% - 40px);
        right: 20px;
        bottom: 100px;
      }

      .back-to-top {
        bottom: 80px;
        right: 20px;
      }

      .chat-toggle {
        right: 20px;
      }
    }
  </style>

  <script>
    // Back to Top Button
    const backToTopBtn = document.getElementById('backToTop');
    
    window.addEventListener('scroll', () => {
      if (window.pageYOffset > 300) {
        backToTopBtn.classList.add('show');
      } else {
        backToTopBtn.classList.remove('show');
      }
    });

    backToTopBtn.addEventListener('click', () => {
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    });

    // Live Chat Widget
    const chatToggle = document.getElementById('chatToggle');
    const chatWidget = document.getElementById('chatWidget');
    const chatClose = document.getElementById('chatClose');
    const chatRefresh = document.getElementById('chatRefresh');
    const chatSend = document.getElementById('chatSend');
    const chatInput = document.getElementById('chatInput');
    const chatBody = document.getElementById('chatBody');
    const chatFooter = document.getElementById('chatFooter');
    const chatWelcome = document.getElementById('chatWelcome');
    const chatTitle = document.getElementById('chatTitle');
    const userName = document.getElementById('userName');
    const startChatBtn = document.getElementById('startChatBtn');
    const chatBadge = document.querySelector('.chat-badge');

    let userFullName = '';
    let chatStarted = false;

    // Toggle chat widget
    chatToggle.addEventListener('click', () => {
      chatWidget.classList.toggle('show');
      if (chatWidget.classList.contains('show')) {
        chatBadge.style.display = 'none';
        if (!chatStarted) {
          userName.focus();
        } else {
          chatInput.focus();
        }
      }
    });

    // Close chat
    chatClose.addEventListener('click', () => {
      chatWidget.classList.remove('show');
    });

    // Enable/disable start button based on name input
    userName.addEventListener('input', () => {
      startChatBtn.disabled = userName.value.trim().length === 0;
    });

    // Start chat when button is clicked
    startChatBtn.addEventListener('click', startChat);
    
    // Start chat when Enter is pressed in name input
    userName.addEventListener('keypress', (e) => {
      if (e.key === 'Enter' && userName.value.trim().length > 0) {
        startChat();
      }
    });

    function startChat() {
      const name = userName.value.trim();
      if (name) {
        userFullName = name;
        chatStarted = true;
        
        // Hide welcome screen, show chat
        chatWelcome.style.display = 'none';
        chatBody.style.display = 'block';
        chatFooter.style.display = 'flex';
        
        // Update chat title
        chatTitle.textContent = `Chat - ${userFullName}`;
        
        // Add welcome message
        addMessage(`Hello ${userFullName}! Welcome to Ben Fashion Shop. How can we help you today?`, false);
        
        // Focus on chat input
        chatInput.focus();
      }
    }

    // Refresh chat
    chatRefresh.addEventListener('click', () => {
      if (confirm('Are you sure you want to refresh the chat? All messages will be cleared.')) {
        refreshChat();
      }
    });

    function refreshChat() {
      // Clear chat
      chatBody.innerHTML = '';
      chatStarted = false;
      userFullName = '';
      userName.value = '';
      startChatBtn.disabled = true;
      
      // Show welcome screen
      chatWelcome.style.display = 'flex';
      chatBody.style.display = 'none';
      chatFooter.style.display = 'none';
      
      // Reset title
      chatTitle.textContent = 'Chat with Us';
      
      // Reset badge
      chatBadge.style.display = 'flex';
      
      // Focus on name input
      if (chatWidget.classList.contains('show')) {
        userName.focus();
      }
    }

    function addMessage(message, isUser = false) {
      const messageDiv = document.createElement('div');
      messageDiv.className = `chat-message ${isUser ? 'user-message' : 'bot-message'}`;
      messageDiv.innerHTML = `
        <div class="message-content">
          <p>${message}</p>
        </div>
      `;
      chatBody.appendChild(messageDiv);
      chatBody.scrollTop = chatBody.scrollHeight;
    }

    function getBotResponse(userMessage) {
      const message = userMessage.toLowerCase();
      
      if (message.includes('hello') || message.includes('hi')) {
        return 'Hello! How can I assist you today?';
      } else if (message.includes('price') || message.includes('cost')) {
        return 'Our products range from UGX 20,000 to UGX 500,000. You can browse our shop to see specific prices.';
      } else if (message.includes('custom') || message.includes('tailor')) {
        return 'We offer custom tailoring services! You can request a custom order from our Custom Order page.';
      } else if (message.includes('location') || message.includes('where')) {
        return 'We are located at Grand Corner Plaza, Kampala, Uganda. Open Mon-Sat, 9:00 AM - 6:00 PM.';
      } else if (message.includes('contact') || message.includes('phone')) {
        return 'You can reach us at +256 7xx xxx xxx or email us at info@benfashionshop.test';
      } else if (message.includes('delivery') || message.includes('shipping')) {
        return 'We offer FREE delivery within Kampala. For other areas, delivery charges may apply.';
      } else if (message.includes('payment')) {
        return 'We accept cash, mobile money, and bank transfers. Payment is made upon delivery.';
      } else if (message.includes('thank')) {
        return 'You\'re welcome! Feel free to ask if you need anything else.';
      } else {
        return 'Thank you for your message! For specific inquiries, please call us at +256 7xx xxx xxx or visit our shop at Grand Corner Plaza.';
      }
    }

    function sendMessage() {
      const message = chatInput.value.trim();
      if (message) {
        addMessage(message, true);
        chatInput.value = '';
        
        setTimeout(() => {
          const botResponse = getBotResponse(message);
          addMessage(botResponse, false);
        }, 500);
      }
    }

    chatSend.addEventListener('click', sendMessage);
    
    chatInput.addEventListener('keypress', (e) => {
      if (e.key === 'Enter') {
        sendMessage();
      }
    });

    document.getElementById('yr').innerText = new Date().getFullYear();
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
