<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <link rel="stylesheet" href="{{ asset('css/contactUs.css') }}">
</head>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

<body>
    <div class="contactUs">
        <div class="title">
            <h1> Contact Us </h1>
        </div>
        <div class="box">
            <!--form-->
            <div class="contact form">
                <h3>Send a Message</h3>
                <form action="send_email.php" method="POST">
                    <div class="formBox">
                        <div class="row50">
                            <div class="inputBox">
                                <span>First Name</span>
                                <input type="text" name="firstName" placeholder="Ying Qi" required>
                            </div>
                            <div class="inputBox">
                                <span>Last Name</span>
                                <input type="text" name="lastName" placeholder="Lee" required>
                            </div>
                        </div>

                        <div class="row50">
                            <div class="inputBox">
                                <span>Email</span>
                                <input type="email" name="email" placeholder="yingqilee@email.com" required>
                            </div>
                            <div class="inputBox">
                                <span>Mobile</span>
                                <input type="tel" name="mobile" placeholder="010-123456789">
                            </div>
                        </div>

                        <div class="row100">
                            <div class="inputBox">
                                <span>Message</span>
                                <textarea name="message" placeholder="Write you message here..." required></textarea>
                            </div>
                        </div>

                        <div class="row100">
                            <div class="inputBox">
                                <input type="submit" value="Send">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            
            <!--Info box-->
            <div class="contact info">
                <h3>Contact Info</h3>
                <div class="infoBox">
                    <div>
                        <span><ion-icon name="location-outline"></ion-icon></span>
                        <p>Jalan Sungai Long, Bandar Sungai Long <br> 43000 Kajang, Selangor, Malaysia</p>
                    </div>
                    <div>
                        <span><ion-icon name="mail-outline"></ion-icon></span>
                        <a href="mailto:yingqiiii0819@gmail.com">yingqiiii0819@gmail.com</a>
                    </div>
                    <div>
                        <span><ion-icon name="call-outline"></ion-icon></span>
                        <a href="tel:+60-10 2613514">+60-10 2613514</a>
                    </div>
                    <ul class="sci"> <!--Social Media Icons-->
                        <li><a href="https://www.facebook.com/lee.yingqi.1/?locale=zh_CN" target="_blank"><ion-icon name="logo-facebook"></ion-icon></a></li>
                        <li><a href="https://www.instagram.com/yingqi_lee19/" target="_blank"><ion-icon name="logo-instagram"></ion-icon></a></li>
                        <li><a href="https://www.linkedin.com/in/ying-qi-lee-24973a315/" target="_blank"><ion-icon name="logo-linkedin"></ion-icon></a></li>                
                    </ul>
                </div>
            </div>

            <!--Map-->
            <div class="contact map">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3984.2049780304537!2d101.79166137457781!3d3.0396442969361925!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31cc34a5f21a8235%3A0x78796ffc32ce3fcd!2sUniversiti%20Tunku%20Abdul%20Rahman%20(UTAR)!5e0!3m2!1sen!2smy!4v1756320812760!5m2!1sen!2smy" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>
</body>
</html>