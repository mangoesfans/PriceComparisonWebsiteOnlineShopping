<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/indexStyle.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.14.0/css/all.min.css">
</head>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

<body>
    <header>
            <a href="#" class="brand"><ion-icon name="pricetags-outline"></ion-icon> PRICELOL</a>
            <!-- <div class="navigation">
                <div class="navigation-items">
                    <a href="{{ route('home') }}">Home</a>
                    <a href="/index">About</a>
                    <a href="#">Categories</a>
                    <a href="#">All Stores</a>
                    <a href="/contactUs">Contact</a>
                </div>
            </div>
        </nav> -->
    </header>

    <section class="home">
        <video class="video-slide active" src="{{ asset('images/1.mp4') }}" autoplay muted loop></video>
        <video class="video-slide" src="{{ asset('images/2.mp4') }}" autoplay muted loop></video>
        <video class="video-slide" src="{{ asset('images/3.mp4') }}" autoplay muted loop></video>

        <div class="content active">
            <h1>Shop Smart with PRICELOL</h1>
            <h2>Compare Prices, Catch Deals, Save More</h2>
            <p>
                PRICELOL gives you instant access to real-time price comparisons from top retailers. Whether you're after gadgets, fashion, or home goods, our platform helps you find the best deals with ease. Say goodbye to overpaying—shop confidently and save every time.
            </p>
            @auth
                <a href="/home" class="auth-link">
                    Let's Start
                </a>
            @else
                <a href="/login" class="auth-link">Sign In</a>
                <a href="/register" class="auth-link highlight">Join Now</a>
            @endauth
        </div>
        <div class="content">
            <h1>Your Deal Detective</h1>
            <h2>Sniff Out the Best Prices in Seconds</h2>
            <p>
                Let PRICELOL do the searching for you! We scan multiple retailers in real-time so you can quickly see where to buy at the lowest price. With smart filters and an easy-to-use interface, shopping smarter has never been this simple.            
            </p>
            @auth
                <a href="/home" class="auth-link">
                    Let's Start
                </a>
            @else
                <a href="/login" class="auth-link">Sign In</a>
                <a href="/register" class="auth-link highlight">Join Now</a>
            @endauth
        </div>
        <div class="content">
            <h1>Power Your Purchase</h1>
            <h2> Smarter Choices, Bigger Savings</h2>
            <p>
                Take control of your shopping experience with PRICELOL. Our platform compares prices across a variety of trusted stores to ensure you always get the best value. No more guesswork—just fast, informed, and money-saving decisions at your fingertips.            
            </p>
            @auth
                <a href="/home" class="auth-link">
                    Let's Start
                </a>
            @else
                <a href="/login" class="auth-link">Sign In</a>
                <a href="/register" class="auth-link highlight">Join Now</a>
            @endauth
        </div>


        <div class="slider-navigation">
            <div class="nav-btn active"></div>
            <div class="nav-btn"></div>
            <div class="nav-btn"></div> 
        </div>   
    </section>

    <script type="text/javascript">
        //javaScript for video slider navigation
        const btns = document.querySelectorAll(".nav-btn");
        const slides = document.querySelectorAll(".video-slide");
        const contents = document.querySelectorAll(".content");

        var sliderNav = function(manual){
            btns.forEach((btn) => {
                btn.classList.remove("active");
            });

            slides.forEach((slide) => {
                slide.classList.remove("active");
            });

            contents.forEach((content) => {
                content.classList.remove("active");
            });

            btns[manual].classList.add("active");
            slides[manual].classList.add("active");
            contents[manual].classList.add("active");
        }

        btns.forEach((btn, i) => {
            btn.addEventListener("click", () => {
                sliderNav(i);
            });
        });
    </script>
</body>

</html>
