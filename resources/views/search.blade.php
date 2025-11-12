<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results - PriceCompareMY</title>
    <link href="{{ asset('css/homeStyle.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="/" class="logo">Price<span>Compare</span>MY</a>
            <div class="nav-links">
                <a href="/index">Home</a>
                <a href="/">About</a>
                <a href="/contactUs">Contact</a>
                @auth
                    <a href="/dashboard"><i class="fas fa-user-circle"></i> Dashboard</a>
                @else
                    <a href="/login"><i class="fas fa-sign-in-alt"></i> Login</a>
                    <a href="/register"><i class="fas fa-user-plus"></i> Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="main-content">
        <section class="search-results">
            <div class="container">
                <h2>Search Results for "{{ $keyword }}"</h2>
                <p class="results-count">{{ count($products) }} products found</p>
                
                <div class="filters-applied">
                    @if($minPrice)
                        <span class="filter-tag">Min Price: RM {{ number_format($minPrice, 2) }}</span>
                    @endif
                    @if($maxPrice)
                        <span class="filter-tag">Max Price: RM {{ number_format($maxPrice, 2) }}</span>
                    @endif
                    <span class="filter-tag">Sort: {{ $sort == 'asc' ? 'Low to High' : 'High to Low' }}</span>
                </div>
                
                <div class="results-grid">
                    @foreach($products as $product)
                    <div class="result-card">
                        <div class="store-badge">{{ $product['source'] }}</div>
                        <div class="product-info">
                            <h3>{{ $product['name'] }}</h3>
                            <div class="price">RM {{ $product['price'] }}</div>
                            <a href="{{ $product['link'] }}" target="_blank" class="view-deal-btn">
                                View Deal <i class="fas fa-external-link-alt"></i>
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                @if(empty($products))
                <div class="no-results">
                    <i class="fas fa-search fa-3x"></i>
                    <h3>No products found matching your criteria</h3>
                    <p>Try adjusting your search or filters</p>
                    <a href="/" class="back-to-home">Back to Home</a>
                </div>
                @endif
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container">
            <p>© {{ date('Y') }} PriceCompareMY. All rights reserved.</p>
            <div style="margin-top: 10px;">
                <a href="/privacy" style="color: #bbb; margin: 0 10px;">Privacy Policy</a>
                <a href="/terms" style="color: #bbb; margin: 0 10px;">Terms of Service</a>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Animation for results cards
            const cards = document.querySelectorAll('.result-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = `opacity 0.5s ${index * 0.1}s ease, transform 0.5s ${index * 0.1}s ease`;
                
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 100);
            });
        });
    </script>
</body>
</html>