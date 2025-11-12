// DOM Elements
const searchInput = document.getElementById('searchInput');
const searchResults = document.getElementById('searchResults');
const priceComparison = document.getElementById('priceComparison');
const recommendedProducts = document.getElementById('recommendedProducts');
const noComparisonResults = document.getElementById('noComparisonResults');

// Search functionality
searchInput.addEventListener('input', function() {
    const searchTerm = this.value.trim().toLowerCase();
    
    if (searchTerm.length < 2) {
        searchResults.style.display = 'none';
        return;
    }
    
    // Filter products based on search term
    const filteredProducts = productDatabase.filter(product => 
        product.name.toLowerCase().includes(searchTerm)
    );
    
    displaySearchResults(filteredProducts);
});

function displaySearchResults(products) {
    searchResults.innerHTML = '';
    
    if (products.length === 0) {
        searchResults.innerHTML = '<div class="search-result-item">No products found</div>';
        searchResults.style.display = 'block';
        return;
    }
    
    products.forEach(product => {
        const lowestPrice = Math.min(...Object.values(product.prices));
        const resultItem = document.createElement('div');
        resultItem.className = 'search-result-item';
        resultItem.innerHTML = `
            <div class="result-product">${product.name}</div>
            <div class="result-price">From RM ${lowestPrice.toLocaleString()}</div>
        `;
        
        resultItem.addEventListener('click', () => {
            searchInput.value = product.name;
            searchResults.style.display = 'none';
            displayProductDetails(product);
        });
        
        searchResults.appendChild(resultItem);
    });
    
    searchResults.style.display = 'block';
}

function displayProductDetails(product) {
    // Hide no results message
    noComparisonResults.style.display = 'none';
    
    let priceComparisonHTML = '';
    let bestPrice = Infinity;
    let bestPlatform = '';
    
    platforms.forEach(platform => {
        const price = product.prices[platform.key];
        if (price < bestPrice) {
            bestPrice = price;
            bestPlatform = platform.key;
        }
        
        priceComparisonHTML += `
            <div class="platform-price ${platform.key === bestPlatform ? 'best-price' : ''}">
                <div class="platform">
                    <div class="platform-logo ${platform.class}">${platform.name.charAt(0)}</div>
                    <span>${platform.name}</span>
                </div>
                <div class="price">RM ${price.toLocaleString()}</div>
            </div>
        `;
    });
    
    // Add prediction
    const predictedPrice = bestPrice - Math.floor(Math.random() * 100);
    const daysUntilDrop = Math.floor(Math.random() * 7) + 1;
    
    priceComparisonHTML += `
        <div class="price-prediction">
            Predicted price drop in <span class="price-down">${daysUntilDrop} days</span> (Expected: RM ${predictedPrice.toLocaleString()})
        </div>
    `;
    
    priceComparison.innerHTML = priceComparisonHTML;
    
    // Update recommended products (show products from same category)
    const recommended = productDatabase
        .filter(p => p.id !== product.id && p.category === product.category)
        .slice(0, 4);
    
    if (recommended.length > 0) {
        let recommendedHTML = '';
        
        recommended.forEach(product => {
            const lowestPrice = Math.min(...Object.values(product.prices));
            const platformEntries = Object.entries(product.prices);
            const bestPlatformEntry = platformEntries.find(([_, price]) => price === lowestPrice);
            const bestPlatformName = bestPlatformEntry ? bestPlatformEntry[0] : 'allit';
            
            recommendedHTML += `
                <div class="product-card">
                    <div class="product-image">${product.image}</div>
                    <div class="product-info">
                        <div class="product-title">${product.name}</div>
                        <div class="product-price">RM ${lowestPrice.toLocaleString()}</div>
                        <div class="product-platform"><ion-icon name="cart"></ion-icon> ${bestPlatformName.charAt(0).toUpperCase() + bestPlatformName.slice(1)}</div>
                    </div>
                </div>
            `;
        });
        
        recommendedProducts.innerHTML = recommendedHTML;
    } else {
        recommendedProducts.innerHTML = `
            <div class="no-results">
                <ion-icon name="alert-circle-outline"></ion-icon>
                <p>No recommendations available for this product</p>
            </div>
        `;
    }
    
    // Update price chart with the selected product's data
    updatePriceChart(product);
}

// Close search results when clicking outside
document.addEventListener('click', function(e) {
    if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
        searchResults.style.display = 'none';
    }
});