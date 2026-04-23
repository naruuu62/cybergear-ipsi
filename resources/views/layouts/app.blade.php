<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CYBERGEAR')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Exo+2:wght@300;400;500;600&family=Share+Tech+Mono&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/product.css') }}">

    @stack('styles')
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <a href="/" class="navbar-brand">CYBERGEAR</a>
        <ul class="navbar-nav">
            <li><a href="#" class="active">Gear</a></li>
            <li><a href="#">Components</a></li>
            <li><a href="#">Laptops</a></li>
            <li><a href="#">Desktops</a></li>
        </ul>
        <div class="navbar-right">
            <input type="text" class="search-box" placeholder="Search hardware...">
            <button class="navbar-icon"><i class="fas fa-shopping-cart"></i></button>
            <button class="navbar-icon"><i class="fas fa-bell"></i></button>
            <button class="navbar-icon"><i class="fas fa-user"></i></button>
        </div>
    </nav>

    @yield('content')

    <!-- FOOTER -->
    <footer class="site-footer">
        <div class="footer-grid">
            <div>
                <div class="footer-brand-name">CYBERGEAR</div>
                <p class="footer-brand-desc">Tactical performance hardware for the elite competitive landscape. Engineering dominance since 2017.</p>
            </div>
            <div>
                <div class="footer-col-title">Navigation</div>
                <ul class="footer-links">
                    <li><a href="#">Gear</a></li>
                    <li><a href="#">Components</a></li>
                    <li><a href="#">Laptops</a></li>
                    <li><a href="#">Desktops</a></li>
                </ul>
            </div>
            <div>
                <div class="footer-col-title">Support &amp; Intel</div>
                <ul class="footer-links">
                    <li><a href="#">Support</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms of Service</a></li>
                    <li><a href="#">Warranty</a></li>
                </ul>
            </div>
            <div>
                <div class="footer-col-title">Connect</div>
                <div class="footer-social">
                    <div class="social-btn"><i class="fas fa-globe"></i></div>
                    <div class="social-btn"><i class="fab fa-youtube"></i></div>
                    <div class="social-btn"><i class="fas fa-share-alt"></i></div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; 2024 CYBERGEAR PRECISION. ALL RIGHTS RESERVED.
        </div>
    </footer>

    <script src="{{ asset('js/product.js') }}"></script>
    @stack('scripts')
</body>
</html>