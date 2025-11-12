// Price trend chart
let priceChart;
const ctx = document.getElementById('priceChart').getContext('2d');

function initChart() {
    priceChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: [],
            datasets: []
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                title: {
                    display: true,
                    text: 'Price Trends Over Time (RM)'
                },
                tooltip: {
                    mode: 'index',
                    intersect: false
                }
            },
            scales: {
                x: {
                    title: {
                        display: true,
                        text: 'Date'
                    }
                },
                y: {
                    title: {
                        display: true,
                        text: 'Price (RM)'
                    }
                }
            }
        }
    });
}

function updatePriceChart(product) {
    // Generate dates for the past 7 days
    const dates = [];
    for (let i = 6; i >= 0; i--) {
        const date = new Date();
        date.setDate(date.getDate() - i);
        dates.push(date.toLocaleDateString('en-GB', { day: 'numeric', month: 'short' }));
    }
    
    const datasets = platforms.map(platform => {
        const currentPrice = product.prices[platform.key];
        const data = [];
        
        // Generate historical prices (in a real app, this would come from a database)
        for (let i = 0; i < 7; i++) {
            // Start with a higher price and gradually decrease to current price
            const historicalPrice = currentPrice + (6 - i) * 50 + Math.floor(Math.random() * 50);
            data.push(historicalPrice);
        }
        
        // Ensure the last data point is the current price
        data[6] = currentPrice;
        
        return {
            label: platform.name,
            data: data,
            borderColor: platform.color,
            tension: 0.3,
            fill: false
        };
    });
    
    // Update the chart
    priceChart.data.labels = dates;
    priceChart.data.datasets = datasets;
    priceChart.update();
}

// Initialize the chart with empty data
initChart();