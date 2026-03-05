<?php
    include "koneksi.php";
    if(!isset($_SESSION['user'])) {
        header('location:login.php');
    }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Showroom Mobil</title>
    <!-- favicons -->
    <link rel="shortcut icon" href="./img/mobil.png" type="image/x-icon">
    <!-- box icons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <!-- custom css -->
    <link rel="stylesheet" href="./css/style.css">
    <!-- ANINATION -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    <!-- EmailJS -->
    <script
type="text/javascript"
    src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js">
</script>
<script type="text/javascript">
    emailjs.init({
    publicKey: 'dcYmyVrAID0nIl6jw',
});
</script>
</head>

<body id="main">
    <div>
        

        <header class="header">
            <a href="" class="logoo"><span>SHOWROOM</span> WiseWay</a>
            <i class='bx bx-menu' id="menu-icon"></i>
            <nav class="navbar">
                <a href="#home" class="active">Home</a>
                <a href="#about">About</a>
                <a href="#mobil">Products</a>
                <a href="#merek">Dealer Merek</a>
                <a href="logout.php">Logout</a>
            </nav>
        </header>
        <!-- Home section design -->
        <section class="home" id="home">
            <div class="home-content " data-aos="fade-up">
                <h1>SHOWROOM WiseWay</h1>
                <h3>Cara cepat dan mudah untuk<span> membeli mobil impian anda</span></h3><br>
                <p>Temukan mobil terbaik yang sesuai dengan gaya hidup Anda di Wise Way. Kami menyediakan berbagai pilihan kendaraan dari berbagai merek ternama, dengan kualitas terjamin dan harga bersaing. Dapatkan layanan profesional dari tim kami yang siap membantu Anda menemukan mobil impian dengan cara yang bijak dan tepat.</p>
            </div>
            <div class="home-img" data-aos="fade-left">
                <img src="./img/carss.png" alt="">
            </div>
        </section>
    </div>
    <!-- about section design -->
    <section class="about" id="about">
        <h2 class="heading" data-aos="fade-down">About <span>Us</span></h2>
        <div class="about-content">
            <div data-aos="fade-right">

                <h3>MOBIL WISEWAY</h3>
                <p>Selamat datang di Wise Way, tempat Anda menemukan mobil impian dengan cara yang bijak dan terpercaya. Kami adalah showroom mobil yang berkomitmen untuk memberikan solusi mobilitas terbaik bagi setiap pelanggan, dengan fokus pada kualitas, kejujuran, dan kepuasan pelanggan.</p>
                <div class="contact-email"><span class="contact-span">Email:</span> wisewaymobil.627@gmail.com</div>
                    <div class="contact-number phone"><span class="contact-span">Phone:</span> +62 822 8955 6477</div>
                    <div class="social-media">
                    <a href="https://www.facebook.com/profile.php?id=61562319591027&mibextid=LQQJ4d"><i class='bx bxl-facebook'></i></a>
                    <a href="https://www.instagram.com/risqi_afd?igsh=bzM3a2Y4dDd4ODJ0&utm_source=qr"><i class='bx bxl-instagram-alt'></i></a>
                    <a href="https://www.tiktok.com/@rsqyyy_?_t=8pPfOcFMlov&_r=1"><i class='bx bxl-tiktok'></i></a>
                </div>
            </div>
            <div class="about-img" data-aos="fade-up">
                <img src="./img/1.jpeg" alt="">
            </div>
        </div>
    </section>
    <!-- services section design -->
    <section class="services" id="mobil">
        <h2 class="heading" data-aos="fade-down">
            <span>Prod</span>ucts
        </h2>
        <div class="services-container" data-aos="fade-up">
            <div class="services-box">
                <img class="img" src="img/mobil7.png" alt="">
            <h3>Mitsubishi Pajero Dakar 4x4</h3>
            <p>Rp 762,2 Juta <br>Perkiraan Harga Lampung </p>
            <a href="http://localhost/kasir_showroom/index.php" class="btn" >Beli</a>
        </div>
        <div class="services-box">
                <img class="img" src="img/mobil1.png" alt="">
                <h3>Toyota Fortuner GR Sport Type</h3>
                <p>Rp 720,8 Juta<br>Perkiraan Harga Lampung</p>
                <a href="http://localhost/kasir_showroom/index.php" class="btn">Beli</a>
            </div>
            <div class="services-box">
                <img class="img" src="img/mobil4.png" alt="">
                <h3>Honda HR-V Type 1.5 Turbo RS</h3>
                <p>Rp 540,3 Juta<br>Perkiraan Harga Lampung</p>
                <a href="http://localhost/kasir_showroom/index.php" class="btn">Beli</a>
            </div>
            <div class="services-box">
                <img class="img" src="img/mobil2.png" alt="">
                <h3>Toyota Rush GR-Sport MT</h3>
                <p>Rp 295,4 Juta<br>Perkiraan Harga Lampung</p>
                <a href="http://localhost/kasir_showroom/index.php" class="btn">Beli</a>
            </div>
            <div class="services-box">
                <img class="img" src="img/mobil.png" alt="">
                <h3>Toyota GR 86</h3>
                <p>Rp 1,054 Milyar<br>Perkiraan Harga Lampung</p>
                <a href="http://localhost/kasir_showroom/index.php" class="btn">Beli</a>
            </div>
            <div class="services-box">
                <img class="img" src="img/mobil3.png" alt="">
                <h3>Honda Civic Type R</h3>
                <p>Rp 1,428 Milyar<br>Perkiraan Harga Lampung</p>
                <a href="http://localhost/kasir_showroom/index.php" class="btn">Beli</a>
            </div>
            <div class="services-box">
                <img class="img" src="img/8.png" alt="">
                <h3>Toyota Alphard 2.5 X CVT</h3>
                <p>Rp 1,407 Milyar<br>Perkiraan Harga Lampung</p>
                <a href="http://localhost/kasir_showroom/index.php" class="btn">Beli</a>
            </div>
            <div class="services-box">
                <img class="img" src="img/mobil6.png" alt="">
                <h3>Toyota GR Supra</h3>
                <p>Rp 2,238 Milyar<br>Perkiraan Harga Lampung</p>
                <a href="http://localhost/kasir_showroom/index.php" class="btn">Beli</a>
            </div>
            <div class="services-box">
                <img class="img" src="img/mobil9.png" alt="">
                <h3>Hyundai Palisade</h3>
                <p>Rp 910 Juta<br>Perkiraan Harga Lampung</p>
                <a href="http://localhost/kasir_showroom/index.php" class="btn">Beli</a>
            </div>
        </div>
        </section>
        
    <!-- logo section design -->
    <section class="logo" id="merek"> 
        <h2 class="heading" data-aos="fade-down">Dealer <span>Merek </span></h2>
        <div class="logo-container" data-aos="fade-up">

                    <div class="logo-box">
                        <img class="img" src="img/images__9_-removebg-preview.png" alt="">
                    <h3>Honda</h3>
                </div>

                <div class="logo-box">
                        <img class="img" src="img/toyota-removebg-preview.png" alt="">
                    <h3>Toyota</h3>
                </div>

                <div class="logo-box">
                        <img class="img" src="img/mitsubishi-removebg-preview.png" alt="">
                    <h3>Mitsubishi</h3>
                </div>

                <div class="logo-box">
                        <img class="img" src="img/hyundai-removebg-preview.png" alt="">
                    <h3>Hyundai</h3>
                </div>

                <div class="logo-box">
                        <img class="img" src="img/weling-removebg-preview.png" alt="">
                <h3>Wuling</h3>
                </div>

                <div class="logo-box">
                        <img class="img" src="img/download__6_-removebg-preview.png" alt="">
                    <h3>Daihatsu</h3>
                </div>

            </div>
        </div>
    </section>

    <!-- foter design -->
    <div class="footer" >
        <div class="footer-text">
            <p>Copyright &copy; 2024 by Risqi Ahmad | All Rights Reserved.</p>
        </div>
        <div class="footericonTop">
            <a href="#"><i class="bx bx-up-arrow-alt"></i></a>
        </div>
    </div>
    <!-- JS section -->
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="./js/index.js"></script>
    <script>

    </script>
</body>

</html>
