@include('layouts.header')

<div class="product-search-container">
    <!-- Search Bar -->
    <div class="search-container">
        <form action="{{ route('search') }}" method="GET" class="search-form">
            <div class="search-input-group">
                <span class="search-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </span>
                <input type="text" name="keyword" class="search-field"
                       placeholder="Search for products..." value="{{ $keyword }}" required>
                <button type="submit" class="search-button">
                    Search
                </button>
            </div>
        </form>
    </div>

    <!-- Filters & Sort -->
    <div class="filters-container">
        <form action="{{ route('search') }}" method="GET" class="filters-form">
            <input type="hidden" name="keyword" value="{{ $keyword }}">

            <div class="filters-grid">
                <!-- Price Filters -->
                <div class="price-range-filters">
                    <div class="price-input-wrapper">
                        <input type="number" name="min_price" placeholder="Min price" value="{{ $minPrice }}">
                    </div>
                    <div class="price-input-wrapper">
                        <input type="number" name="max_price" placeholder="Max price" value="{{ $maxPrice }}">
                    </div>
                </div>

                <!-- Sort Dropdown -->
                <div class="sort-options">
                    <div class="select-container">
                        <select name="sort" onchange="this.form.submit()">
                            <option value="asc" {{ $sort === 'asc' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="desc" {{ $sort === 'desc' ? 'selected' : '' }}>Price: High to Low</option>
                            <option value="popular" {{ $sort === 'popular' ? 'selected' : '' }}>Most Popular</option>
                        </select>
                        <span class="select-arrow"></span>
                    </div>
                </div>

                <!-- Apply & Reset Buttons -->
                <div class="filter-buttons">
                    <button type="submit" class="apply-filters">Apply Filters</button>
                    <a href="{{ route('search', ['keyword' => $keyword]) }}" class="reset-filters">Reset</a>
                </div>
            </div>
        </form>
    </div>

    <!-- Platform Comparison -->
    @if($platformStats->isNotEmpty())
    <div class="platforms-section">
        <div class="section-heading">
            <h2>
                <span class="heading-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                        <path d="M3 9h18M9 21V9"></path>
                    </svg>
                </span>
                Platform Comparison
            </h2>
        </div>

        <div class="platforms-list">
            @foreach($platformStats as $platform => $stats)
            <a href="{{ route('platform.products', [
                'platform' => $platform,
                'keyword' => $keyword,
                'min_price' => $minPrice,
                'max_price' => $maxPrice,
                'sort' => $sort
            ]) }}" class="platform-card">

                <!-- Main Row -->
                <div class="platform-main">
                    <!-- Left: Brand Info -->
                    <div class="platform-brand">
                        <div class="platform-logo">
                            @php
                                // Convert platform names to consistent lowercase with no spaces
                                $imageName = strtolower(str_replace(' ', '', $platform));
                            @endphp
                            <img src="{{ asset('images/platforms/' . $imageName . '.png') }}"
                                alt="{{ $platform }}" >
                        </div>
                        <div class="platform-name">
                        {{ $platform }}
                        </div>                    
                    </div>

                    <!-- Right: Price & Count -->
                    <div class="platform-meta">
                        <span class="platform-price">{{ $stats['average_price'] }}</span>
                        <span class="platform-inventory">{{ $stats['count'] }} items</span>
                    </div>
                </div>

                <!-- Right Arrow -->
                <div class="platform-action">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M5 12h14M12 5l7 7-7 7"></path>
                    </svg>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

</div>

<footer class="footer">
    <div class="container">
        <p>© {{ date('Y') }} PriceCompareMY. All rights reserved.</p>
        <div style="margin-top: 10px;">
            <a href="/privacy" style="color: #bbb; margin: 0 10px;">Privacy Policy</a>
            <a href="/terms" style="color: #bbb; margin: 0 10px;">Terms of Service</a>
        </div>
    </div>
</footer>

<style>
    :root {
    --primary: #4f46e5;
    --primary-light: #eef2ff;
    --text: #1f2937;
    --text-light: #6b7280;
    --border: #e5e7eb;
    --background: #f9fafb;
    --white: #ffffff;
    --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.1);
    --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.1);
    --shadow-lg: 0 10px 15px rgba(0, 0, 0, 0.1);
    --radius-sm: 0.375rem;
    --radius-md: 0.5rem;
    --radius-lg: 0.75rem;
    --transition: all 0.2s ease;
}

body {
    background-color: var(--background);
    color: var(--text);
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    line-height: 1.5;
}

.product-search-container {
    max-width: 800px;
    margin: 0 auto;
    padding: 1.5rem;
}

/* Search Bar */
.search-container {
    margin-bottom: 1.5rem;
}

.search-input-group {
    display: flex;
    align-items: center;
    background: var(--white);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
    border: 1px solid var(--border);
    transition: var(--transition);
}

.search-input-group:focus-within {
    box-shadow: var(--shadow-md);
    border-color: var(--primary);
}

.search-icon {
    padding: 0 1rem;
    color: var(--text-light);
    display: flex;
    align-items: center;
}

.search-field {
    flex: 1;
    border: none;
    padding: 0.875rem 0;
    font-size: 1rem;
    outline: none;
    background: transparent;
}

.search-button {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    background: var(--primary);
    color: var(--white);
    border: none;
    padding: 0.875rem 1.5rem;
    font-weight: 500;
    cursor: pointer;
    transition: var(--transition);
}

.search-button:hover {
    background: #3e30dbff;
}

.button-icon {
    display: flex;
    align-items: center;
}

/* Filters */
.filters-container {
    margin-bottom: 1.5rem;
    background: #f8f9fa; /* Light gray background */
    border-radius: 12px; /* More rounded corners */
    padding: 1.5rem 1.75rem; /* Increased padding */
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Softer shadow */
    border: 1px solid #dee2e6; /* Light border */
    display: flex;
    flex-wrap: wrap;
    gap: 1.5rem; /* Increased gap */
    align-items: center;
}

.filters-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 1.5rem; /* Increased gap */
    width: 100%;
}

.price-range-filters {
    display: flex;
    gap: 1rem; /* Increased gap */
    align-items: center;
}

.price-input-wrapper input {
    width: 120px; /* Slightly wider input */
    padding: 0.75rem 1rem; /* Increased padding */
    border: 1px solid #ced4da; /* Light border */
    border-radius: 8px; /* More rounded corners */
    font-size: 1rem; /* Slightly larger font */
    background: #ffffff; /* White background */
    transition: border-color 0.3s, box-shadow 0.3s; /* Smooth transition */
}

.price-input-wrapper input:focus {
    border-color: #007bff; /* Bootstrap primary color */
    box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.2); /* Lighter shadow */
    background: #ffffff; /* Keep white background */
}

.apply-filters {
    padding: 0.75rem 1.25rem; /* Increased padding */
    background: #007bff; /* Bootstrap primary color */
    border: none;
    border-radius: 8px; /* More rounded corners */
    font-size: 1rem; /* Slightly larger font */
    font-weight: 600; /* Bolder font */
    color: #ffffff; /* White text */
    cursor: pointer;
    transition: background 0.3s, transform 0.3s; /* Smooth transition */
}

.apply-filters:hover {
    background: #0056b3; /* Darker shade on hover */
    transform: translateY(-2px); /* Slight lift effect */
}

.sort-options {
    display: flex;
    gap: 1rem; /* Increased gap */
    align-items: center;
}

.select-container select {
    padding: 0.75rem 2.25rem 0.75rem 1rem; /* Increased padding */
    border: 1px solid #ced4da; /* Light border */
    border-radius: 8px; /* More rounded corners */
    background: #ffffff; /* White background */
    font-size: 1rem; /* Slightly larger font */
    cursor: pointer;
}

.select-container select:focus {
    border-color: #007bff; /* Bootstrap primary color */
    box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.2); /* Lighter shadow */
    background: #ffffff; /* Keep white background */
}

/* Reset Filters Button - Matches Apply Filters */
.reset-filters {
    display: inline-block;
    padding: 0.75rem 1.25rem; /* Same padding as Apply Filters */
    background: #6c757d; /* Neutral gray color */
    border: none;
    border-radius: 8px; /* Same rounded corners */
    font-size: 1rem; /* Same font size */
    font-weight: 600; /* Bold font */
    color: #ffffff; /* White text */
    cursor: pointer;
    text-decoration: none; /* Remove underline for link */
    transition: background 0.3s, transform 0.3s; /* Smooth hover effect */
}

.reset-filters:hover {
    background: #5a6268; /* Darker gray on hover */
    transform: translateY(-2px); /* Same lift effect as Apply Filters */
}

/* Platform Comparison */
.platforms-section {
    background: var(--white);
    border-radius: var(--radius-lg);
    padding: 1.5rem;
    box-shadow: var(--shadow-sm);
    border: 1px solid var(--border);
}

.section-heading {
    margin-bottom: 1.25rem;
}

.section-heading h2 {
    font-size: 1.25rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin: 0;
}

.heading-icon {
    display: flex;
    align-items: center;
    color: var(--primary);
}

.platforms-list {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.platform-card {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 1.25rem;
    background: var(--white);
    border-radius: var(--radius-md);
    border: 1px solid var(--border);
    text-decoration: none;
    color: inherit;
    transition: var(--transition);
}

.platform-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
    border-color: var(--primary);
}

.platform-main {
    display: flex;
    align-items: center;
    flex: 1;
    gap: 1rem;
}

.platform-brand {
    display: flex;
    align-items: center;
    gap: 1rem;
    flex: 1;
}

.platform-logo {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--background);
    border-radius: var(--radius-sm);
    padding: 0.5rem;
}

.platform-logo img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.platform-details {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.platform-title {
    font-size: 1rem;
    font-weight: 500;
    margin: 0;
}

.platform-tag {
    font-size: 0.75rem;
    font-weight: 500;
    background: #fee2e2;
    color: #dc2626;
    padding: 0.125rem 0.5rem;
    border-radius: 9999px;
    width: fit-content;
}

.platform-meta {
    text-align: right;
    margin-left: 1rem;
}

.platform-price {
    font-size: 1rem;
    font-weight: 600;
    display: block;
}

.platform-inventory {
    font-size: 0.875rem;
    color: var(--text-light);
    display: block;
}

.platform-action {
    margin-left: 1rem;
    color: var(--text-light);
    transition: var(--transition);
}

.platform-card:hover .platform-action {
    color: var(--primary);
}

/* Responsive */
@media (max-width: 768px) {
    .product-search-container {
        padding: 1rem;
    }
    
    .filters-grid {
        grid-template-columns: 1fr;
    }
    
    .price-range-filters {
        flex-direction: column;
    }
    
    .sort-options {
        flex-direction: column;
    }
    
    .platform-brand {
        gap: 0.75rem;
    }
}
</style>