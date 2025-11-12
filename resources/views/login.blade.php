<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/Login&RegisterStyle.css') }}">
</head>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

<body onload="getcookiedata()">
    <div class="background">
        <img src="{{ asset('images/loginBackground.gif') }}" alt="Background Image">
    </div>

    <div class="wrapper">
        <span class="icon-close" onclick="window.location.href='{{ url('/') }}'"><ion-icon name="close"></ion-icon></span>

        <div class="form-box login">
            <h2>Login</h2>
            <form action="/login" method="POST" onsubmit="return handleRemember()">
                @csrf
                <div class="input-box">
                    <span class="icon"><ion-icon name="mail"></ion-icon></span>
                    <input type="email" name="email" id="email" required>
                    <label>Email</label>
                </div>
                <div class="input-box">
                    <span class="icon"><ion-icon name="lock-closed"></ion-icon></span>
                    <input type="password" name="password" id="password" required>
                    <label>Password</label>
                </div>
                <div class="remember-forgot">
                    <label>
                        <input type="checkbox" name="remember" id="remember"> Remember me
                    </label>
                    <a href="#">Forgot Password?</a>
                </div>
                <button type="submit" class="btn">Login</button>

                <div class="login-register">
                    <p>Don't have an account? <a href="/register" class="register-link">Register</a></p>
                </div>

                @if($errors->has('login'))
                    <div class="alert error-message">
                        {{ $errors->first('login') }}
                    </div>
                @endif
            </form>
        </div>
    </div>

    <script>
        function handleRemember() {
            var remember = document.getElementById('remember').checked;
            var email = document.getElementById('email').value;
            var password = document.getElementById('password').value;

            if (remember) {
                document.cookie = "email=" + email + "; path=/";
                document.cookie = "password=" + password + "; path=/";
            }

            return true; 
        }

        function getcookiedata() {
            document.getElementById('email').value = getCookie("email");
            document.getElementById('password').value = getCookie("password");
        }

        function getCookie(cname) {
            var name = cname + "=";
            var decodedCookie = decodeURIComponent(document.cookie);
            var ca = decodedCookie.split(';');
            for (var i = 0; i < ca.length; i++) {
                var c = ca[i].trim();
                if (c.indexOf(name) == 0) {
                    return c.substring(name.length, c.length);
                }
            }
            return "";
        }
    </script>
</body>
</html>