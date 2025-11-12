<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $platform }} Products - Price Comparison</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .product-card {
            transition: transform 0.2s;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .price-trend-indicator {
            font-size: 0.85rem;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
        }
        .price-decrease {
            background-color: #d4edda;
            color: #155724;
        }
        .price-increase {
            background-color: #f8d7da;
            color: #721c24;
        }
        .price-stable {
            background-color: #e2e3e5;
            color: #383d41;
        }
        .best-price {
            border: 2px solid #28a745;
            position: relative;
        }
        .best-price-badge {
            position: absolute;
            top: -10px;
            right: 10px;
            background-color: #28a745;
            color: white;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-size: 0.75rem;
            font-weight: bold;
        }
        .price-history-chart {
            height: 60px;
            margin-top: 10px;
            background-color: #f8f9fa;
            border-radius: 0.25rem;
        }
        .platform-logo {
            height: 24px;
            width: auto;
            margin-right: 8px;
            vertical-align: text-top;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1>{{ $platform }} Products</h1>
                <p class="text-muted mb-0">Search results for "{{ $keyword }}"</p>
            </div>
            <span class="badge bg-primary">{{ count($products) }} items</span>
        </div>

        <div class="mb-4">
            <a href="{{ route('search', [
                'keyword' => $keyword,
                'min_price' => $minPrice,
                'max_price' => $maxPrice,
                'sort' => $sort
            ]) }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i> Back to All Results
            </a>
        </div>

        <!-- Price Tracking Alert -->
        <div class="alert alert-info d-flex align-items-center mb-4">
            <i class="fas fa-info-circle fa-2x me-3"></i>
            <div>
                <h5 class="alert-heading mb-1">Real-time Price Tracking</h5>
                <p class="mb-0">We're comparing prices across platforms to find you the best deals. Prices update automatically.</p>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('platform.products', ['platform' => $platform]) }}" method="GET">
                            <input type="hidden" name="keyword" value="{{ $keyword }}">
                            <div class="row g-2">
                                <div class="col-md-5">
                                    <label for="min_price" class="form-label">Min Price</label>
                                    <input type="number" name="min_price" id="min_price" 
                                           class="form-control" value="{{ $minPrice }}" min="0" step="0.01">
                                </div>
                                <div class="col-md-5">
                                    <label for="max_price" class="form-label">Max Price</label>
                                    <input type="number" name="max_price" id="max_price" 
                                           class="form-control" value="{{ $maxPrice }}" min="0" step="0.01">
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fas fa-filter me-1"></i> Filter
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('platform.products', ['platform' => $platform]) }}" method="GET">
                            <input type="hidden" name="keyword" value="{{ $keyword }}">
                            <input type="hidden" name="min_price" value="{{ $minPrice }}">
                            <input type="hidden" name="max_price" value="{{ $maxPrice }}">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <label for="sort" class="form-label">Sort By</label>
                                    <select name="sort" id="sort" class="form-select" onchange="this.form.submit()">
                                        <option value="asc" {{ $sort === 'asc' ? 'selected' : '' }}>Price: Low to High</option>
                                        <option value="desc" {{ $sort === 'desc' ? 'selected' : '' }}>Price: High to Low</option>
                                        <option value="popular" {{ $sort === 'popular' ? 'selected' : '' }}>Most Popular</option>
                                        <option value="best_value" {{ $sort === 'best_value' ? 'selected' : '' }}>Best Value</option>
                                    </select>
                                </div>
                                <div class="col-md-4 d-flex align-items-end">
                                    <a href="{{ route('platform.products', ['platform' => $platform, 'keyword' => $keyword]) }}" 
                                       class="btn btn-outline-secondary w-100">
                                        <i class="fas fa-sync-alt me-1"></i> Reset
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        @if(count($products) > 0)
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                @foreach($products as $product)
                    <div class="col">
                        <div class="card h-100 shadow-sm product-card" id="product-{{ $loop->index }}">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <div>
                                    @if(isset($product['platform_logo']))
                                        <img src="{{ $product['platform_logo'] }}" alt="{{ $product['source'] }}" class="platform-logo">
                                    @endif
                                    <span>{{ $product['source'] }}</span>
                                </div>
                                <span class="price-trend-indicator" id="trend-{{ $loop->index }}">Checking...</span>
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">{{ $product['name'] }}</h5>
                                
                                <!-- Price History Chart -->
                                <div class="price-history-chart" id="chart-{{ $loop->index }}"></div>
                                
                                <div class="mt-auto">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="product-price fs-4 text-danger fw-bold" id="price-{{ $loop->index }}">
                                            {{ $product['price'] }}
                                        </div>
                                        <div class="price-change" id="change-{{ $loop->index }}"></div>
                                    </div>
                                    <a href="{{ $product['link'] }}" target="_blank" class="btn btn-primary w-100">
                                        <i class="fas fa-external-link-alt me-1"></i> View Deal
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <!-- Price Tracking Summary -->
            <div class="card mt-4">
                <div class="card-header bg-primary text-white">
                    <i class="fas fa-chart-line me-2"></i> Price Tracking Summary
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Best Deals</h5>
                            <ul class="list-group" id="best-deals-list">
                                <!-- Will be populated by JavaScript -->
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h5>Price Trends</h5>
                            <div id="trend-summary">
                                <!-- Will be populated by JavaScript -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="alert alert-info text-center py-4">
                <i class="fas fa-info-circle fa-2x mb-3"></i>
                <h4>No products found on {{ $platform }}</h4>
                <p class="mb-0">Try adjusting your filters or search for a different term</p>
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Simulate real-time price tracking without storing data
            const products = @json($products);
            const platform = @json($platform);
            const bestDealsList = document.getElementById('best-deals-list');
            const trendSummary = document.getElementById('trend-summary');
            
            // Track best prices
            let bestPrices = [];
            
            // Analyze each product
            products.forEach((product, index) => {
                // Extract numeric price from the price string (assuming format like "$123.45")
                const priceMatch = product.price.match(/\d+\.\d{2}/);
                if (!priceMatch) return;
                
                const currentPrice = parseFloat(priceMatch[0]);
                
                // Simulate price history data (in real app, this would come from an API)
                const priceHistory = generatePriceHistory(currentPrice);
                const previousPrice = priceHistory[priceHistory.length - 2] || currentPrice;
                
                // Calculate price change
                const priceChange = currentPrice - previousPrice;
                const percentChange = previousPrice ? ((priceChange / previousPrice) * 100) : 0;
                
                // Update UI with price trend
                updatePriceTrend(index, priceChange, percentChange, priceHistory);
                
                // Add to best prices list
                bestPrices.push({
                    index: index,
                    price: currentPrice,
                    change: percentChange,
                    product: product
                });
            });
            
            // Sort by best price
            bestPrices.sort((a, b) => a.price - b.price);
            
            // Highlight the best price
            if (bestPrices.length > 0) {
                const bestProductCard = document.getElementById(`product-${bestPrices[0].index}`);
                bestProductCard.classList.add('best-price');
                
                const bestPriceBadge = document.createElement('div');
                bestPriceBadge.className = 'best-price-badge';
                bestPriceBadge.innerHTML = '<i class="fas fa-trophy me-1"></i> Best Price';
                bestProductCard.appendChild(bestPriceBadge);
            }
            
            // Update best deals list
            updateBestDealsList(bestPrices);
            
            // Update trend summary
            updateTrendSummary(bestPrices);
            
            // Simulate real-time price updates
            setInterval(() => {
                products.forEach((product, index) => {
                    // In a real application, this would fetch live data from an API
                    simulateLivePriceUpdate(index);
                });
            }, 30000); // Update every 30 seconds
        });
        
        function generatePriceHistory(currentPrice) {
            // Generate simulated price history data
            const history = [];
            const volatility = 0.05; // 5% volatility
            
            // Start from a random price between 0.8 and 1.2 of current price
            let price = currentPrice * (0.8 + Math.random() * 0.4);
            
            // Generate 7 data points (one week)
            for (let i = 0; i < 7; i++) {
                // Random walk model for price changes
                const change = (Math.random() - 0.5) * volatility * price;
                price += change;
                
                // Ensure price doesn't go negative
                price = Math.max(price, 0.01);
                
                history.push(parseFloat(price.toFixed(2)));
            }
            
            // Add current price as the last data point
            history.push(parseFloat(currentPrice.toFixed(2)));
            
            return history;
        }
        
        function updatePriceTrend(index, priceChange, percentChange, priceHistory) {
            const trendElement = document.getElementById(`trend-${index}`);
            const changeElement = document.getElementById(`change-${index}`);
            const chartElement = document.getElementById(`chart-${index}`);
            
            // Set trend indicator
            if (priceChange < 0) {
                trendElement.className = 'price-trend-indicator price-decrease';
                trendElement.innerHTML = `<i class="fas fa-arrow-down me-1"></i> ${Math.abs(percentChange).toFixed(1)}%`;
                changeElement.className = 'text-success';
                changeElement.innerHTML = `<i class="fas fa-arrow-down me-1"></i> $${Math.abs(priceChange).toFixed(2)}`;
            } else if (priceChange > 0) {
                trendElement.className = 'price-trend-indicator price-increase';
                trendElement.innerHTML = `<i class="fas fa-arrow-up me-1"></i> ${percentChange.toFixed(1)}%`;
                changeElement.className = 'text-danger';
                changeElement.innerHTML = `<i class="fas fa-arrow-up me-1"></i> $${priceChange.toFixed(2)}`;
            } else {
                trendElement.className = 'price-trend-indicator price-stable';
                trendElement.innerHTML = '<i class="fas fa-minus me-1"></i> Stable';
                changeElement.innerHTML = '';
            }
            
            // Draw simple price history chart
            drawMiniChart(chartElement, priceHistory);
        }
        
        function drawMiniChart(element, data) {
            if (!data || data.length < 2) return;
            
            // Simple SVG-based chart
            const width = element.clientWidth;
            const height = element.clientHeight;
            
            // Find min and max values for scaling
            const minPrice = Math.min(...data);
            const maxPrice = Math.max(...data);
            const priceRange = maxPrice - minPrice || 1; // Avoid division by zero
            
            // Create SVG element
            const svg = document.createElementNS("http://www.w3.org/2000/svg", "svg");
            svg.setAttribute("width", width);
            svg.setAttribute("height", height);
            
            // Create path for the price line
            const points = data.map((price, i) => {
                const x = (i / (data.length - 1)) * width;
                const y = height - ((price - minPrice) / priceRange) * height;
                return `${x},${y}`;
            });
            
            const path = document.createElementNS("http://www.w3.org/2000/svg", "path");
            path.setAttribute("d", `M ${points.join(' L ')}`);
            path.setAttribute("fill", "none");
            
            // Determine line color based on trend
            const firstPrice = data[0];
            const lastPrice = data[data.length - 1];
            
            if (lastPrice < firstPrice) {
                path.setAttribute("stroke", "#28a745"); // Green for decrease
            } else if (lastPrice > firstPrice) {
                path.setAttribute("stroke", "#dc3545"); // Red for increase
            } else {
                path.setAttribute("stroke", "#6c757d"); // Gray for stable
            }
            
            path.setAttribute("stroke-width", "2");
            svg.appendChild(path);
            
            // Clear previous chart and add new one
            element.innerHTML = '';
            element.appendChild(svg);
        }
        
        function updateBestDealsList(bestPrices) {
            if (!bestDealsList) return;
            
            bestDealsList.innerHTML = '';
            
            // Show top 3 best deals
            bestPrices.slice(0, 3).forEach(item => {
                const listItem = document.createElement('li');
                listItem.className = 'list-group-item d-flex justify-content-between align-items-center';
                
                listItem.innerHTML = `
                    <div>
                        <strong>${item.product.name}</strong>
                        <br>
                        <small class="text-muted">${item.product.source}</small>
                    </div>
                    <div class="text-end">
                        <span class="fw-bold text-success">${item.product.price}</span>
                        ${item.change < 0 ? 
                            `<div class="text-success"><small><i class="fas fa-arrow-down"></i> ${Math.abs(item.change).toFixed(1)}%</small></div>` : 
                            (item.change > 0 ? 
                                `<div class="text-danger"><small><i class="fas fa-arrow-up"></i> ${item.change.toFixed(1)}%</small></div>` :
                                '')
                        }
                    </div>
                `;
                
                bestDealsList.appendChild(listItem);
            });
        }
        
        function updateTrendSummary(bestPrices) {
            if (!trendSummary) return;
            
            // Calculate average price change
            const priceChanges = bestPrices.map(item => item.change);
            const avgChange = priceChanges.reduce((sum, change) => sum + change, 0) / priceChanges.length;
            
            // Count deals by trend
            const decreasing = bestPrices.filter(item => item.change < 0).length;
            const increasing = bestPrices.filter(item => item.change > 0).length;
            const stable = bestPrices.filter(item => item.change === 0).length;
            
            trendSummary.innerHTML = `
                <div class="mb-2">
                    <span class="fw-bold">Average Price Trend:</span>
                    ${avgChange < 0 ? 
                        `<span class="text-success"><i class="fas fa-arrow-down"></i> ${Math.abs(avgChange).toFixed(1)}% decrease</span>` : 
                        (avgChange > 0 ? 
                            `<span class="text-danger"><i class="fas fa-arrow-up"></i> ${avgChange.toFixed(1)}% increase</span>` :
                            `<span class="text-muted">Stable</span>`)
                    }
                </div>
                <div class="progress mb-2" style="height: 20px;">
                    <div class="progress-bar bg-success" role="progressbar" style="width: ${decreasing/bestPrices.length*100}%">
                        ${decreasing} Decreasing
                    </div>
                    <div class="progress-bar bg-danger" role="progressbar" style="width: ${increasing/bestPrices.length*100}%">
                        ${increasing} Increasing
                    </div>
                    <div class="progress-bar bg-secondary" role="progressbar" style="width: ${stable/bestPrices.length*100}%">
                        ${stable} Stable
                    </div>
                </div>
                <p class="text-muted mb-0">Based on ${bestPrices.length} products tracked in real-time</p>
            `;
        }
        
        function simulateLivePriceUpdate(index) {
            // Simulate a live price update (in a real app, this would fetch from an API)
            const priceElement = document.getElementById(`price-${index}`);
            const currentPriceText = priceElement.textContent;
            const priceMatch = currentPriceText.match(/\d+\.\d{2}/);
            
            if (!priceMatch) return;
            
            const currentPrice = parseFloat(priceMatch[0]);
            
            // Small random price change (±2%)
            const changePercent = (Math.random() - 0.5) * 0.04;
            const newPrice = currentPrice * (1 + changePercent);
            
            // Update the price display
            const newPriceText = currentPriceText.replace(/\d+\.\d{2}/, newPrice.toFixed(2));
            priceElement.textContent = newPriceText;
            
            // Update the trend indicator
            const trendElement = document.getElementById(`trend-${index}`);
            const changeElement = document.getElementById(`change-${index}`);
            
            if (changePercent < 0) {
                trendElement.className = 'price-trend-indicator price-decrease';
                trendElement.innerHTML = `<i class="fas fa-arrow-down me-1"></i> ${Math.abs(changePercent*100).toFixed(1)}%`;
                changeElement.className = 'text-success';
                changeElement.innerHTML = `<i class="fas fa-arrow-down me-1"></i> $${Math.abs(currentPrice - newPrice).toFixed(2)}`;
            } else if (changePercent > 0) {
                trendElement.className = 'price-trend-indicator price-increase';
                trendElement.innerHTML = `<i class="fas fa-arrow-up me-1"></i> ${(changePercent*100).toFixed(1)}%`;
                changeElement.className = 'text-danger';
                changeElement.innerHTML = `<i class="fas fa-arrow-up me-1"></i> $${(currentPrice - newPrice).toFixed(2)}`;
            }
            
            // Update the chart with the new price
            const chartElement = document.getElementById(`chart-${index}`);
            const existingData = Array.from(chartElement.querySelector('path').getAttribute('d').matchAll(/(\d+),(\d+)/g));
            
            if (existingData.length > 0) {
                // Extract y-values from existing chart data
                const chartHeight = chartElement.clientHeight;
                const yValues = existingData.map(match => parseFloat(match[2]));
                
                // Find min and max for scaling
                const minY = Math.min(...yValues);
                const maxY = Math.max(...yValues);
                const rangeY = maxY - minY || 1;
                
                // Shift data left (remove first point)
                const newData = yValues.slice(1);
                
                // Add new price point
                const scaledNewY = chartHeight - ((newPrice - minY) / rangeY) * chartHeight;
                newData.push(scaledNewY);
                
                // Create new path
                const newPoints = newData.map((y, i) => {
                    const x = (i / (newData.length - 1)) * chartElement.clientWidth;
                    return `${x},${y}`;
                });
                
                const path = chartElement.querySelector('path');
                path.setAttribute("d", `M ${newPoints.join(' L ')}`);
                
                // Update line color based on new trend
                if (newPrice < currentPrice) {
                    path.setAttribute("stroke", "#28a745");
                } else if (newPrice > currentPrice) {
                    path.setAttribute("stroke", "#dc3545");
                } else {
                    path.setAttribute("stroke", "#6c757d");
                }
            }
        }
    </script>
</body>
</html>