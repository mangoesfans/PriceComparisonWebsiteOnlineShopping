<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link rel="stylesheet" href="{{ asset('css/Login&RegisterStyle.css') }}">
</head>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

<body>
    <div class="background">
        <img src="{{ asset('images/loginBackground.gif') }}" alt="Background Image">
    </div>

    <div class="wrapper">
        <span class="icon-close" onclick="window.location.href='{{ url('/') }}'">
            <ion-icon name="close"></ion-icon>
        </span>

        <div class="form-box register">
            <h2>Registration</h2>
            <form action="/register" method="POST" id="register-form">
                @csrf
                <div class="input-box">
                    <span class="icon"><ion-icon name="person"></ion-icon></span>
                    <input type="text" name="username" required>
                    <label>Username</label>
                </div>
                <div class="input-box">
                    <span class="icon"><ion-icon name="mail"></ion-icon></span>
                    <input type="email" name="email" required>
                    <label>Email</label>
                    @error('email')
                        <span class="error-message">* {{ $message }}</span>
                    @enderror
                </div>
                <div class="input-box">
                    <span class="icon"><ion-icon name="lock-closed"></ion-icon></span>
                    <input type="password" name="password" required>
                    <label>Password</label>
                    @error('password')
                        <span class="error-message">* {{ $message }}</span>
                    @enderror
                </div>
                <div class="input-box">
                    <span class="icon"><ion-icon name="lock-closed"></ion-icon></span>
                    <input type="password" name="password_confirmation" required>
                    <label>Confirm Password</label>
                </div>
                <div class="remember-forgot">
                    <label>
                        <input type="checkbox" id="terms-checkbox">
                        I agree to the terms & conditions
                    </label>
                </div>
                <button type="submit" class="btn">Register</button>                
                <div class="login-register">
                    <p>Already have an account? <a href="/login" class="login-link">Login</a></p>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('register-form').addEventListener('submit', function (e) {
            const password = document.querySelector('input[name="password"]').value;
            const confirmPassword = document.querySelector('input[name="password_confirmation"]').value;
            const checkbox = document.getElementById('terms-checkbox');

            // Check if checkbox is ticked
            if (!checkbox.checked) {
                e.preventDefault();
                alert("Please click the checkbox to agree to the terms & conditions.");
                return;
            }

            // Check if passwords match
            if (password !== confirmPassword) {
                e.preventDefault();
                alert("Passwords do not match! Please try again.");
            }
        });
    </script>
</body>
</html>
