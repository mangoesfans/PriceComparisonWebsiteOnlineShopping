// Sample product data (in a real application, this would come from a database/API)
const productDatabase = [
    // Electronics - Smartphones
    { id: 1, name: "iPhone 13 Pro", category: "electronics", prices: { allit: 3899, gloo: 3929, lelong: 3959, tmt: 3939, youbeli: 3919 }, image: "Smartphone" },
    { id: 2, name: "Samsung Galaxy S21 Ultra", category: "electronics", prices: { allit: 3299, gloo: 3329, lelong: 3359, tmt: 3339, youbeli: 3319 }, image: "Smartphone" },
    { id: 3, name: "Xiaomi Redmi Note 11", category: "electronics", prices: { allit: 799, gloo: 829, lelong: 849, tmt: 819, youbeli: 809 }, image: "Smartphone" },
    { id: 4, name: "OPPO Reno 6", category: "electronics", prices: { allit: 1699, gloo: 1729, lelong: 1759, tmt: 1739, youbeli: 1719 }, image: "Smartphone" },
    { id: 5, name: "Realme 9 Pro", category: "electronics", prices: { allit: 1199, gloo: 1229, lelong: 1259, tmt: 1239, youbeli: 1219 }, image: "Smartphone" },
    { id: 6, name: "Huawei P50 Pro", category: "electronics", prices: { allit: 3499, gloo: 3529, lelong: 3559, tmt: 3539, youbeli: 3519 }, image: "Smartphone" },
    { id: 7, name: "Vivo V23", category: "electronics", prices: { allit: 1899, gloo: 1929, lelong: 1959, tmt: 1939, youbeli: 1919 }, image: "Smartphone" },
    
    // Electronics - Laptops
    { id: 8, name: "ASUS ROG Gaming Laptop", category: "electronics", prices: { allit: 5499, gloo: 5529, lelong: 5559, tmt: 5539, youbeli: 5519 }, image: "Laptop" },
    { id: 9, name: "MacBook Air M1", category: "electronics", prices: { allit: 4299, gloo: 4329, lelong: 4359, tmt: 4339, youbeli: 4319 }, image: "Laptop" },
    { id: 10, name: "Dell XPS 13", category: "electronics", prices: { allit: 4899, gloo: 4929, lelong: 4959, tmt: 4939, youbeli: 4919 }, image: "Laptop" },
    { id: 11, name: "HP Pavilion 15", category: "electronics", prices: { allit: 2799, gloo: 2829, lelong: 2859, tmt: 2839, youbeli: 2819 }, image: "Laptop" },
    { id: 12, name: "Lenovo ThinkPad X1", category: "electronics", prices: { allit: 5299, gloo: 5329, lelong: 5359, tmt: 5339, youbeli: 5319 }, image: "Laptop" },
    { id: 13, name: "Acer Swift 3", category: "electronics", prices: { allit: 2599, gloo: 2629, lelong: 2659, tmt: 2639, youbeli: 2619 }, image: "Laptop" },
    
    // Electronics - TVs
    { id: 14, name: "Sony 55\" 4K Smart TV", category: "electronics", prices: { allit: 2899, gloo: 2929, lelong: 2959, tmt: 2939, youbeli: 2919 }, image: "TV" },
    { id: 15, name: "Samsung 65\" QLED TV", category: "electronics", prices: { allit: 4299, gloo: 4329, lelong: 4359, tmt: 4339, youbeli: 4319 }, image: "TV" },
    { id: 16, name: "LG 50\" 4K UHD TV", category: "electronics", prices: { allit: 1899, gloo: 1929, lelong: 1959, tmt: 1939, youbeli: 1919 }, image: "TV" },
    { id: 17, name: "TCL 43\" Android TV", category: "electronics", prices: { allit: 1299, gloo: 1329, lelong: 1359, tmt: 1339, youbeli: 1319 }, image: "TV" },
    { id: 18, name: "Xiaomi Mi TV 4S", category: "electronics", prices: { allit: 1499, gloo: 1529, lelong: 1559, tmt: 1539, youbeli: 1519 }, image: "TV" },
    
    // Electronics - Audio
    { id: 19, name: "Sony WH-1000XM4 Headphones", category: "electronics", prices: { allit: 899, gloo: 929, lelong: 959, tmt: 939, youbeli: 919 }, image: "Headphones" },
    { id: 20, name: "JBL Flip 5 Bluetooth Speaker", category: "electronics", prices: { allit: 399, gloo: 429, lelong: 459, tmt: 439, youbeli: 419 }, image: "Speaker" },
    { id: 21, name: "AirPods Pro", category: "electronics", prices: { allit: 999, gloo: 1029, lelong: 1059, tmt: 1039, youbeli: 1019 }, image: "Earphones" },
    { id: 22, name: "Samsung Galaxy Buds Pro", category: "electronics", prices: { allit: 599, gloo: 629, lelong: 659, tmt: 639, youbeli: 619 }, image: "Earphones" },
    { id: 23, name: "Marshall Stanmore II Speaker", category: "electronics", prices: { allit: 1299, gloo: 1329, lelong: 1359, tmt: 1339, youbeli: 1319 }, image: "Speaker" },
    
    // Home Appliances
    { id: 24, name: "Dyson Vacuum Cleaner", category: "home", prices: { allit: 1599, gloo: 1629, lelong: 1659, tmt: 1639, youbeli: 1619 }, image: "Vacuum" },
    { id: 25, name: "Panasonic Microwave Oven", category: "home", prices: { allit: 299, gloo: 329, lelong: 359, tmt: 339, youbeli: 319 }, image: "Microwave" },
    { id: 26, name: "Sharp Air Purifier", category: "home", prices: { allit: 699, gloo: 729, lelong: 759, tmt: 739, youbeli: 719 }, image: "Air Purifier" },
    { id: 27, name: "Philips Air Fryer", category: "home", prices: { allit: 399, gloo: 429, lelong: 459, tmt: 439, youbeli: 419 }, image: "Air Fryer" },
    { id: 28, name: "Tefal Rice Cooker", category: "home", prices: { allit: 199, gloo: 229, lelong: 259, tmt: 239, youbeli: 219 }, image: "Rice Cooker" },
    { id: 29, name: "Midea Washing Machine", category: "home", prices: { allit: 899, gloo: 929, lelong: 959, tmt: 939, youbeli: 919 }, image: "Washing Machine" },
    { id: 30, name: "Samsung Refrigerator", category: "home", prices: { allit: 2199, gloo: 2229, lelong: 2259, tmt: 2239, youbeli: 2219 }, image: "Refrigerator" },
    { id: 31, name: "Elba Induction Cooker", category: "home", prices: { allit: 249, gloo: 279, lelong: 299, tmt: 269, youbeli: 259 }, image: "Induction Cooker" },
    
    // Fashion
    { id: 32, name: "Nike Air Max Shoes", category: "fashion", prices: { allit: 499, gloo: 529, lelong: 559, tmt: 539, youbeli: 519 }, image: "Shoes" },
    { id: 33, name: "Adidas Ultraboost", category: "fashion", prices: { allit: 599, gloo: 629, lelong: 659, tmt: 639, youbeli: 619 }, image: "Shoes" },
    { id: 34, name: "Uniqlo Cotton Shirt", category: "fashion", prices: { allit: 59, gloo: 69, lelong: 79, tmt: 65, youbeli: 63 }, image: "Shirt" },
    { id: 35, name: "H&M Jeans", category: "fashion", prices: { allit: 129, gloo: 139, lelong: 149, tmt: 135, youbeli: 133 }, image: "Jeans" },
    { id: 36, name: "Puma Backpack", category: "fashion", prices: { allit: 159, gloo: 169, lelong: 179, tmt: 165, youbeli: 163 }, image: "Backpack" },
    { id: 37, name: "Zara Blazer", category: "fashion", prices: { allit: 299, gloo: 319, lelong: 339, tmt: 309, youbeli: 305 }, image: "Blazer" },
    { id: 38, name: "Cotton On T-Shirt", category: "fashion", prices: { allit: 49, gloo: 55, lelong: 59, tmt: 52, youbeli: 51 }, image: "T-Shirt" },
    { id: 39, name: "Skechers Sports Shoes", category: "fashion", prices: { allit: 239, gloo: 249, lelong: 259, tmt: 245, youbeli: 243 }, image: "Sports Shoes" },
    
    // Health & Beauty
    { id: 40, name: "Xiaomi Mi Smart Band 6", category: "electronics", prices: { allit: 129, gloo: 149, lelong: 159, tmt: 139, youbeli: 135 }, image: "Smart Band" },
    { id: 41, name: "Foreo Luna Mini 3", category: "beauty", prices: { allit: 499, gloo: 519, lelong: 539, tmt: 509, youbeli: 505 }, image: "Face Cleanser" },
    { id: 42, name: "Philips Electric Toothbrush", category: "beauty", prices: { allit: 199, gloo: 219, lelong: 239, tmt: 209, youbeli: 205 }, image: "Toothbrush" },
    { id: 43, name: "Braun Hair Straightener", category: "beauty", prices: { allit: 159, gloo: 179, lelong: 189, tmt: 169, youbeli: 165 }, image: "Hair Straightener" },
    { id: 44, name: "Dyson Supersonic Hair Dryer", category: "beauty", prices: { allit: 1599, gloo: 1629, lelong: 1659, tmt: 1639, youbeli: 1619 }, image: "Hair Dryer" },
    { id: 45, name: "Oral-B Electric Toothbrush", category: "beauty", prices: { allit: 179, gloo: 199, lelong: 209, tmt: 189, youbeli: 185 }, image: "Toothbrush" },
    { id: 46, name: "Nivea Men Care Set", category: "beauty", prices: { allit: 49, gloo: 55, lelong: 59, tmt: 52, youbeli: 51 }, image: "Skincare Set" },
    { id: 47, name: "L'Oreal Shampoo & Conditioner", category: "beauty", prices: { allit: 29, gloo: 32, lelong: 35, tmt: 31, youbeli: 30 }, image: "Hair Care" },
    
    // Gaming
    { id: 48, name: "PlayStation 5", category: "electronics", prices: { allit: 2299, gloo: 2329, lelong: 2359, tmt: 2339, youbeli: 2319 }, image: "Gaming Console" },
    { id: 49, name: "Xbox Series X", category: "electronics", prices: { allit: 2199, gloo: 2229, lelong: 2259, tmt: 2239, youbeli: 2219 }, image: "Gaming Console" },
    { id: 50, name: "Nintendo Switch", category: "electronics", prices: { allit: 1299, gloo: 1329, lelong: 1359, tmt: 1339, youbeli: 1319 }, image: "Gaming Console" },
    { id: 51, name: "Razer Gaming Mouse", category: "electronics", prices: { allit: 299, gloo: 319, lelong: 339, tmt: 309, youbeli: 305 }, image: "Gaming Mouse" },
    { id: 52, name: "Logitech Gaming Keyboard", category: "electronics", prices: { allit: 349, gloo: 369, lelong: 389, tmt: 359, youbeli: 355 }, image: "Gaming Keyboard" },
    { id: 53, name: "PlayStation DualSense Controller", category: "electronics", prices: { allit: 299, gloo: 319, lelong: 339, tmt: 309, youbeli: 305 }, image: "Game Controller" },
    
    // Cameras
    { id: 54, name: "Canon EOS R6", category: "electronics", prices: { allit: 8999, gloo: 9029, lelong: 9059, tmt: 9039, youbeli: 9019 }, image: "Camera" },
    { id: 55, name: "Sony Alpha A7 III", category: "electronics", prices: { allit: 7999, gloo: 8029, lelong: 8059, tmt: 8039, youbeli: 8019 }, image: "Camera" },
    { id: 56, name: "Nikon Z6 II", category: "electronics", prices: { allit: 8499, gloo: 8529, lelong: 8559, tmt: 8539, youbeli: 8519 }, image: "Camera" },
    { id: 57, name: "GoPro Hero 10", category: "electronics", prices: { allit: 1999, gloo: 2029, lelong: 2059, tmt: 2039, youbeli: 2019 }, image: "Action Camera" },
    { id: 58, name: "DJI Mavic Air 2", category: "electronics", prices: { allit: 3299, gloo: 3329, lelong: 3359, tmt: 3339, youbeli: 3319 }, image: "Drone" },
    
    // Smart Home
    { id: 59, name: "Google Nest Hub", category: "electronics", prices: { allit: 399, gloo: 419, lelong: 439, tmt: 409, youbeli: 405 }, image: "Smart Display" },
    { id: 60, name: "Amazon Echo Dot", category: "electronics", prices: { allit: 199, gloo: 219, lelong: 239, tmt: 209, youbeli: 205 }, image: "Smart Speaker" },
    { id: 61, name: "Xiaomi Smart Home Kit", category: "electronics", prices: { allit: 299, gloo: 319, lelong: 339, tmt: 309, youbeli: 305 }, image: "Smart Home" },
    { id: 62, name: "Philips Hue Starter Kit", category: "electronics", prices: { allit: 499, gloo: 519, lelong: 539, tmt: 509, youbeli: 505 }, image: "Smart Lighting" },
    { id: 63, name: "Ring Video Doorbell", category: "electronics", prices: { allit: 499, gloo: 519, lelong: 539, tmt: 509, youbeli: 505 }, image: "Smart Doorbell" },
    
    // Sports & Outdoors
    { id: 64, name: "Nike Football", category: "sports", prices: { allit: 129, gloo: 139, lelong: 149, tmt: 135, youbeli: 133 }, image: "Football" },
    { id: 65, name: "Adidas Yoga Mat", category: "sports", prices: { allit: 89, gloo: 99, lelong: 109, tmt: 95, youbeli: 93 }, image: "Yoga Mat" },
    { id: 66, name: "Wilson Tennis Racket", category: "sports", prices: { allit: 299, gloo: 319, lelong: 339, tmt: 309, youbeli: 305 }, image: "Tennis Racket" },
    { id: 67, name: "Yonex Badminton Racket", category: "sports", prices: { allit: 199, gloo: 219, lelong: 239, tmt: 209, youbeli: 205 }, image: "Badminton Racket" },
    { id: 68, name: "Fitbit Charge 5", category: "electronics", prices: { allit: 699, gloo: 719, lelong: 739, tmt: 709, youbeli: 705 }, image: "Fitness Tracker" },
    
    // Toys & Kids
    { id: 69, name: "Lego Star Wars Set", category: "toys", prices: { allit: 299, gloo: 319, lelong: 339, tmt: 309, youbeli: 305 }, image: "Lego Set" },
    { id: 70, name: "Barbie Dreamhouse", category: "toys", prices: { allit: 399, gloo: 419, lelong: 439, tmt: 409, youbeli: 405 }, image: "Dollhouse" },
    { id: 71, name: "Hot Wheels Track Set", category: "toys", prices: { allit: 129, gloo: 139, lelong: 149, tmt: 135, youbeli: 133 }, image: "Toy Cars" },
    { id: 72, name: "Nerf Elite Blaster", category: "toys", prices: { allit: 99, gloo: 109, lelong: 119, tmt: 105, youbeli: 103 }, image: "Toy Gun" },
    
    // Automotive
    { id: 73, name: "Michelin Car Tyre", category: "automotive", prices: { allit: 399, gloo: 419, lelong: 439, tmt: 409, youbeli: 405 }, image: "Car Tyre" },
    { id: 74, name: "Bosch Car Battery", category: "automotive", prices: { allit: 499, gloo: 519, lelong: 539, tmt: 509, youbeli: 505 }, image: "Car Battery" },
    { id: 75, name: "Car Phone Holder", category: "automotive", prices: { allit: 29, gloo: 35, lelong: 39, tmt: 32, youbeli: 31 }, image: "Car Accessory" }
];

// Platform data
const platforms = [
    { name: 'AllIT', key: 'allit', class: 'allit', color: '#FF6B6B' },
    { name: 'Gloo', key: 'gloo', class: 'gloo', color: '#4ECDC4' },
    { name: 'Lelong', key: 'lelong', class: 'lelong', color: '#FFE66D' },
    { name: 'TMT', key: 'tmt', class: 'tmt', color: '#1A535C' },
    { name: 'Youbeli', key: 'youbeli', class: 'youbeli', color: '#6A11CB' }
];