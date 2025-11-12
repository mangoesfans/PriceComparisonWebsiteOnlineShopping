// Sample product data (in a real application, this would come from a database/API)
const productDatabase = [
    { id: 1, name: "iPhone 13 Pro", category: "electronics", prices: { allit: 3899, gloo: 3929, lelong: 3959, tmt: 3939, youbeli: 3919 }, image: "Smartphone" },
    { id: 2, name: "Samsung Galaxy S21 Ultra", category: "electronics", prices: { allit: 3299, gloo: 3329, lelong: 3359, tmt: 3339, youbeli: 3319 }, image: "Smartphone" },
    { id: 3, name: "ASUS ROG Gaming Laptop", category: "electronics", prices: { allit: 5499, gloo: 5529, lelong: 5559, tmt: 5539, youbeli: 5519 }, image: "Laptop" },
    { id: 4, name: "Sony 55\" 4K Smart TV", category: "electronics", prices: { allit: 2899, gloo: 2929, lelong: 2959, tmt: 2939, youbeli: 2919 }, image: "TV" },
    { id: 5, name: "Sony WH-1000XM4 Headphones", category: "electronics", prices: { allit: 899, gloo: 929, lelong: 959, tmt: 939, youbeli: 919 }, image: "Headphones" },
    { id: 6, name: "Dyson Vacuum Cleaner", category: "home", prices: { allit: 1599, gloo: 1629, lelong: 1659, tmt: 1639, youbeli: 1619 }, image: "Vacuum" },
    { id: 7, name: "Nike Air Max Shoes", category: "fashion", prices: { allit: 499, gloo: 529, lelong: 559, tmt: 539, youbeli: 519 }, image: "Shoes" },
    { id: 8, name: "Xiaomi Mi Smart Band 6", category: "electronics", prices: { allit: 129, gloo: 149, lelong: 159, tmt: 139, youbeli: 135 }, image: "Smart Band" }
];

// Platform data
const platforms = [
    { name: 'AllIT', key: 'allit', class: 'allit', color: '#FF6B6B' },
    { name: 'Gloo', key: 'gloo', class: 'gloo', color: '#4ECDC4' },
    { name: 'Lelong', key: 'lelong', class: 'lelong', color: '#FFE66D' },
    { name: 'TMT', key: 'tmt', class: 'tmt', color: '#1A535C' },
    { name: 'Youbeli', key: 'youbeli', class: 'youbeli', color: '#6A11CB' }
];