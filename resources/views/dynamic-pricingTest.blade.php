<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dynamic Pricing Prediction - Malaysian E-commerce</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/dynamic-pricing.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <h1>Dynamic Pricing Prediction</h1>
                <div class="platform-tags">
                    <div class="platform-tag">AllIT</div>
                    <div class="platform-tag">Gloo</div>
                    <div class="platform-tag">Lelong</div>
                    <div class="platform-tag">TMT</div>
                    <div class="platform-tag">Youbeli</div>
                </div>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="controls">
            <div class="search-box">
                <input type="text" id="searchInput" placeholder="Search for products (e.g., iPhone 13, Samsung TV, Gaming Chair)">
                <div class="search-results" id="searchResults"></div>
            </div>
            <div class="filters">
                <select id="categoryFilter">
                    <option value="all">All Categories</option>
                    <option value="electronics">Electronics</option>
                    <option value="home">Home Appliances</option>
                    <option value="fashion">Fashion</option>
                    <option value="beauty">Health & Beauty</option>
                </select>
                <select id="sortFilter">
                    <option value="best-match">Sort by: Best Match</option>
                    <option value="price-low">Price: Low to High</option>
                    <option value="price-high">Price: High to Low</option>
                    <option value="prediction">Predicted Price Drop</option>
                </select>
            </div>
        </div>

        <div class="dashboard">
            <div class="card">
                <h2><ion-icon name="stats-chart"></ion-icon> Price Comparison</h2>
                <div class="price-comparison" id="priceComparison">
                    <div class="no-results" id="noComparisonResults">
                        <ion-icon name="search-outline"></ion-icon>
                        <p>Search for a product to see price comparisons</p>
                    </div>
                </div>
            </div>

            <div class="card">
                <h2><ion-icon name="trending-up"></ion-icon> Price Trend Analysis</h2>
                <div class="chart-container">
                    <canvas id="priceChart"></canvas>
                </div>
            </div>
        </div>

        <div class="card">
            <h2><ion-icon name="bag-handle"></ion-icon> Recommended Products</h2>
            <div class="products-grid" id="recommendedProducts">
                <div class="no-results">
                    <ion-icon name="search-outline"></ion-icon>
                    <p>Search for a product to see recommendations</p>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <p>Dynamic Pricing Prediction System &copy; 2023 | Tracking prices across AllIT, Gloo, Lelong, TMT, and Youbeli</p>
    </footer>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    
    <script src="js/data.js"></script> <!--product database-->
    <script src="js/chart.js"></script> <!--chart functionality-->
    <script src="js/main.js"></script>  <!--main application logic-->
</body>
</html>