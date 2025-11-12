<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PriceLOL- Compare Prices Across Malaysian E-commerce</title>
    <link href="{{ asset('css/homeStyle.css') }}" rel="stylesheet">
    <script src="{{ asset('js/app.js') }}"></script>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    @php
        // Set default values for all variables
        $minPrice = $minPrice ?? null;
        $maxPrice = $maxPrice ?? null;
        $sort = $sort ?? 'asc';
        $keyword = $keyword ?? '';
        $featuredProducts = $featuredProducts ?? [];
    @endphp

    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <a href="/" class="logo">PriceLOL</a>
            <div class="nav-links">
                <a href="/home">Home</a>
                <a href="/">About</a>
                <a href="/contactUs">Contact</a>
                <!-- Dynamic Pricing Button -->
                <!-- <a href="/dynamic-pricing" class="dynamic-pricing-btn">
                    <i class="fas fa-chart-line"></i> Price Trends
                </a> -->
                @auth
                    <a href="MyAccount\profile" class="auth-link">
                        <i class="fas fa-user-circle"></i> My Profile
                    </a>
                @else
                    <a href="{{ route('login') }}" class="auth-link">
                        <i class="fas fa-user"></i> My Account
                    </a>
                @endauth
            </div>
        </div>
    </nav>
    <!-- Main Content -->
    <main class="main-content">
        <!-- Hero Section with Search -->
        <section class="hero-section">
            <div class="container">
                <h1>Compare Prices Across Malaysian Online Stores</h1>
                <p>Find the best deals on electronics, gadgets, and more. Save money by comparing prices from multiple retailers.</p>
                
                <form action="{{ route('search') }}" method="GET" class="search-form">
                    <div class="search-box">
                        <input type="text" name="keyword" placeholder="Search for products (e.g., iPhone 15, ASUS laptop)" 
                               value="{{ old('keyword', $keyword) }}" required>
                        <button type="submit" class="search-button">
                            <i class="fas fa-search"></i> Search
                        </button>
                    </div>
                    
                    <div class="filters">
                        <div class="filter-group">
                            <label for="min_price">Min Price (RM)</label>
                            <input type="number" name="min_price" id="min_price" 
                                   class="form-control" value="{{ old('min_price', $minPrice) }}" min="0" placeholder="Min">
                        </div>
                        
                        <div class="filter-group">
                            <label for="max_price">Max Price (RM)</label>
                            <input type="number" name="max_price" id="max_price" 
                                   class="form-control" value="{{ old('max_price', $maxPrice) }}" min="0" placeholder="Max">
                        </div>
                        
                        <div class="filter-group">
                            <label for="sort">Sort By</label>
                            <select name="sort" id="sort">
                                <option value="asc" {{ (old('sort', $sort) == 'asc' ? 'selected' : '') }}>Price: Low to High</option>
                                <option value="desc" {{ (old('sort', $sort) == 'desc' ? 'selected' : '') }}>Price: High to Low</option>
                                <option value="popular" {{ (old('sort', $sort) == 'popular' ? 'selected' : '') }}>Most Popular</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>
        </section>

        <!-- Popular Categories -->
        <section class="categories-section">
            <div class="container">
                <div class="section-title">
                    <h2>Popular Categories</h2>
                </div>
                <div class="category-grid">
                    <a href="/search?keyword=laptop" class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-laptop"></i>
                        </div>
                        <h3>Laptops</h3>
                    </a>
                    
                    <a href="/search?keyword=smartphone" class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h3>Smartphones</h3>
                    </a>
                    
                    <a href="/search?keyword=tablet" class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-tablet-alt"></i>
                        </div>
                        <h3>Tablets</h3>
                    </a>
                    
                    <a href="/search?keyword=camera" class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-camera"></i>
                        </div>
                        <h3>Cameras</h3>
                    </a>
                    
                    <a href="/search?keyword=headphones" class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-headphones"></i>
                        </div>
                        <h3>Headphones</h3>
                    </a>
                    
                    <a href="/search?keyword=printer" class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-print"></i>
                        </div>
                        <h3>Printers</h3>
                    </a>

                    <a href="/search?keyword=powerbank" class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-print"></i>
                        </div>
                        <h3>Powerbank</h3>
                    </a>

                    <a href="/search?keyword=cctv" class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-globe"></i>
                        </div>
                        <h3>CCTV</h3>
                    </a>                
                </div>
            </div>
        </section>

        <!-- How It Works -->
        <section class="how-it-works">
            <div class="container">
                <div class="section-title">
                    <h2>How It Works</h2>
                </div>
                <div class="steps">
                    <div class="step">
                        <div class="step-number">1</div>
                        <h3>Search for Products</h3>
                        <p>Enter what you're looking for in our search box. We'll scan multiple Malaysian online stores.</p>
                    </div>
                    
                    <div class="step">
                        <div class="step-number">2</div>
                        <h3>Compare Prices</h3>
                        <p>See results from GLOO, Lelong, All IT, and more - all in one place.</p>
                    </div>
                    
                    <div class="step">
                        <div class="step-number">3</div>
                        <h3>Save Money</h3>
                        <p>Choose the best deal and click through to purchase directly from the store.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Featured Deals -->
        <section class="featured-deals">
            <div class="container">
                <div class="section-title">
                    <h2>Popular Product</h2>
                </div>
                <div class="deals-grid">
                    @if(count($featuredProducts) > 0)
                        @foreach($featuredProducts as $product)
                        <div class="product-card">
                            <div class="store-badge">{{ $product->source ?? 'Unknown' }}</div>
                            <img src="{{ $product->image_url ?? '/images/placeholder-product.png' }}" alt="{{ $product->name ?? 'Product image' }}">
                            <div class="product-info">
                                <h3>{{ Str::limit($product->name ?? 'Product name not available', 50) }}</h3>
                                <div class="price">
                                    RM {{ number_format($product->price_value, 2) }}
                                    @if(isset($product->priceHistory) && $product->priceHistory->count() > 1)
                                        @php
                                            $change = $product->priceHistory[0]->price - $product->priceHistory[1]->price;
                                            $percentChange = ($change / $product->priceHistory[1]->price) * 100;
                                        @endphp
                                        <span class="price-change {{ $change > 0 ? 'price-up' : 'price-down' }}">
                                            {{ $change > 0 ? '↑' : '↓' }} 
                                            RM{{ abs($change) }} ({{ number_format(abs($percentChange), 2) }}%)
                                        </span>
                                    @endif
                                </div>
                                <a href="{{ $product->link ?? '#' }}" target="_blank" class="view-deal-btn">View Deal</a>
                            </div>
                        </div>
                        @endforeach                    
                        @else

                        <!-- Placeholder products when no data -->
                        <div class="product-card">
                            <div class="store-badge">Lelong</div>
                            <img src="{{ asset('images\cctv.png') }}" alt="High-speed PTZ Dome LG Camera">
                            <div class="product-info">
                                <h3>High-speed PTZ Dome LG Camera</h3>
                                <div class="price">RM 2,200.00</div>
                                <a href="https://www.lelong.com.my/high-speed-ptz-dome-lg-camera-resolution-480tvl-27xzoom-szxenon-130243947-2026-05-Sale-P.htm" 
                                class="view-deal-btn"
                                target="_blank">View Deal</a>                        
                            </div>
                        </div>   

                        <div class="product-card">
                            <div class="store-badge">ALLIT</div>
                            <img src="{{ asset('images\iphone.png') }}" alt="Apple iPhone 15 Pro ">
                            <div class="product-info">
                                <h3>Apple iPhone 15 Pro ( 128GB / 256GB / 512GB / 1TB )</h3>
                                <div class="price">RM 6,629.00</div>
                                <a href="https://www.allithypermarket.com.my/products/apple-iphone-15-pro-128gb-256gb-512gb-1tb?variant=44180414300388" 
                                class="view-deal-btn"
                                target="_blank">View Deal</a>                        
                            </div>
                        </div>                        
                        
                        <div class="product-card">
                            <div class="store-badge">GLOO</div>
                            <img src="{{ asset('images\powerbank.png') }}" alt="Anker 737 Power Bank (PowerCore 24K) A1289">
                            <div class="product-info">
                                <h3>Anker 737 Power Bank (PowerCore 24K) A1289</h3>
                                <div class="price">RM 899.00</div>
                                <a href="https://www.gloo.com.my/Anker-737-Power-Bank-PowerCore-24K-A1289?search=power%20bank&category_id=0" 
                                class="view-deal-btn"
                                target="_blank">View Deal</a>                        
                            </div>
                        </div>                        
                    @endif
                </div>
            </div>
        </section>    
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>© {{ date('Y') }} PriceCompareMY. All rights reserved.</p>
            <div style="margin-top: 10px;">
                <a href="/privacy" style="color: #bbb; margin: 0 10px;">Privacy Policy</a>
                <a href="/terms" style="color: #bbb; margin: 0 10px;">Terms of Service</a>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Simple JavaScript for enhanced interactivity
        document.addEventListener('DOMContentLoaded', function() {
            // Add animation to elements when they come into view
            const animateOnScroll = function() {
                const elements = document.querySelectorAll('.step, .category-card, .product-card');
                
                elements.forEach(element => {
                    const elementPosition = element.getBoundingClientRect().top;
                    const windowHeight = window.innerHeight;
                    
                    if (elementPosition < windowHeight - 100) {
                        element.style.opacity = '1';
                        element.style.transform = 'translateY(0)';
                    }
                });
            };
            
            // Set initial state for animation
            const steps = document.querySelectorAll('.step');
            const cards = document.querySelectorAll('.category-card, .product-card');
            
            steps.forEach(step => {
                step.style.opacity = '0';
                step.style.transform = 'translateY(20px)';
                step.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            });
            
            cards.forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            });
            
            // Run once on load
            animateOnScroll();
            
            // Run on scroll
            window.addEventListener('scroll', animateOnScroll);
            
            // Form validation
            const searchForm = document.querySelector('.search-form');
            if (searchForm) {
                searchForm.addEventListener('submit', function(e) {
                    const minPrice = document.getElementById('min_price').value;
                    const maxPrice = document.getElementById('max_price').value;
                    
                    if (minPrice && maxPrice && parseFloat(minPrice) > parseFloat(maxPrice)) {
                        alert('Minimum price cannot be greater than maximum price');
                        e.preventDefault();
                    }
                });
            }
        });
    </script>
</body>
</html>