<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard</title>
</head>

<body>
    <header>
        <a href="#" class="brand"><ion-icon name="pricetags-outline"></ion-icon> PRICELOL</a>
        <div class="navigation">
            <div class="navigation-items">
                <a href="/home">Home</a>
                <a href="/index">About</a>
                <a href="#">Categories</a>
                <a href="#">All Stores</a>
                <a href="/contactUs">Contact</a>
            </div>
        </div>
    </header>
</body>

<style>
/* ===== Header Styles ===== */
:root {
  --primary-color: #3498db;
  --secondary-color: #2c3e50;
  --accent-color: #f1c40f;
  --text-color: #ffffff;
  --hover-color: #f1c40f;
  --transition-speed: 0.3s;
}

/* Base Header Styles */
header {
  background-color: var(--secondary-color);
  color: var(--text-color);
  padding: 1rem 2rem;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
  position: sticky;
  top: 0;
  z-index: 1000;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

/* Brand/Logo Styles */
.brand {
  display: flex;
  align-items: center;
  font-size: 1.5rem;
  font-weight: 700;
  color: var(--text-color);
  text-decoration: none;
  transition: color var(--transition-speed);
}

.brand:hover {
  color: var(--hover-color);
}

.brand ion-icon {
  margin-right: 0.5rem;
  font-size: 1.8rem;
}

/* Navigation Styles */
.navigation-items {
  display: flex;
  gap: 1.5rem;
}

.navigation-items a {
  color: var(--text-color);
  text-decoration: none;
  font-weight: 500;
  font-size: 1.1rem;
  position: relative;
  padding: 0.5rem 0;
  transition: color var(--transition-speed);
}

.navigation-items a:hover {
  color: var(--hover-color);
}

/* Underline Animation */
.navigation-items a::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 0;
  width: 0;
  height: 2px;
  background-color: var(--accent-color);
  transition: width var(--transition-speed);
}

.navigation-items a:hover::after {
  width: 100%;
}

/* Responsive Design */
@media (max-width: 768px) {
  header {
    flex-direction: column;
    padding: 1rem;
  }

  .navigation {
    width: 100%;
    margin-top: 1rem;
  }

  .navigation-items {
    flex-direction: column;
    gap: 0.5rem;
    align-items: center;
  }
}

/* Add this to your head section */
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script></style>