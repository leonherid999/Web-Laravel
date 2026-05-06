<?php
// Contoh data dari Database (bisa disesuaikan dengan query SQL Anda nanti)
$labelTahun = ['2021', '2022', '2023', '2024', '2025'];
$jumlahCustomer = [150, 320, 540, 800, 1250];
$teks = ['Dengan Kami', 'Tanpa Kami'];
$waktu = [2, 10];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Designify - Premium Assets</title>
    
    <!-- Font Quantix -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    
    <!-- Chart.js -->
    <script src="{{ asset('chart.js') }}"></script>
    
    <!-- CSS Eksternal -->
    <link rel="stylesheet" href="{{ asset('stylegg2.css') }}">
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar" id="navbar">
        <div class="container">
            <div class="logo nav-brand">
                <img src="img/logo.png" alt="Logo" style="height: 30px; object-fit: contain;">
                <span>Designify</span>
            </div>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#about">About Us</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <div class="hero-split" id="home">
        <div class="container hero-inner">
            <div class="hero-text fade-up">
                <div class="hero-badge">
                    <span class="badge-dot"></span> Welcome to Designify
                </div>
                <h1>Premium Assets that<br><span class="gradient-text">bring worlds to life</span></h1>
                <p class="hero-desc">Your premier resource for high-quality, game-ready, and animation-optimized digital assets built for modern creators.</p>
                <div class="hero-cta">
                    <a href="#services" class="btn btn-primary btn-lg">Our Services</a>
                    <a href="#about" class="btn btn-secondary btn-lg">About Us</a>
                </div>
            </div>

            <!-- CAROUSEL MOCKUP WINDOW -->
            <div class="hero-visual fade-up">
                <div class="mockup-window">
                    <div class="mockup-toolbar">
                        <span class="mockup-dot"></span>
                        <span class="mockup-dot"></span>
                        <span class="mockup-dot"></span>
                    </div>
                    <div class="mockup-body">
                        <div class="carousel-container">
                            <ul class="carousel-track">
                                <li class="carousel-slide"><img src="img/bg (1).jpg" alt="Slide 1"></li>
                                <li class="carousel-slide"><img src="img/bg (2).jpg" alt="Slide 2"></li>
                                <li class="carousel-slide"><img src="img/bg (3).jpg" alt="Slide 3"></li>
                            </ul>
                            <button class="carousel-button prev">&lt;</button>
                            <button class="carousel-button next">&gt;</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SERVICES SECTION -->
    <div class="services-section section" id="services">
        <div class="container">
            <div class="section-header fade-up">
                <p class="section-label">Services</p>
                <h2 class="section-title">Everything you need.</h2>
            </div>
            
            <div class="services-cards-container">
                <a class="service-link fade-up" href="{{ route('katalog') }}">
                    <div class="service-card">
                        <div class="icon-wrap"><img src="img/bg (4).png" alt="Icon" onerror="this.style.display='none'"></div>
                        <div class="heading">Our Catalogue</div>
                        <p>Our asset collection ready to be used.</p>
                    </div>
                </a>
                <a class="service-link fade-up" href="https://mail.google.com/mail/?view=cm&fs=1&to=leonherid@gmail.com" target="_blank">
    <div class="service-card featured">
        <div class="icon-wrap"><img src="img/bg (5).png" alt="Icon" onerror="this.style.display='none'"></div>
        <div class="heading">Custom Asset</div>
        <p>Make a custom asset tailored to you.</p>
    </div>
</a>
                <a class="service-link fade-up" href="{{ route('partnership') }}">
                    <div class="service-card">
                        <div class="icon-wrap"><img src="img/bg (6).png" alt="Icon" onerror="this.style.display='none'"></div>
                        <div class="heading">Partnership</div>
                        <p>Make a partnership with us.</p>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- ABOUT SECTION -->
    <div class="about-section section" id="about">
        <div class="video-overlay"></div>
        <video autoplay muted loop playsinline class="about-bg-video">
            <source src="vid/background.mp4" type="video/mp4">
        </video>

        <div class="container">
            <div class="about-top fade-up">
                <div class="about-logo">
                    <img src="img/logo.png" alt="Logo">
                </div>
                <div class="about-us-text glass-panel">
                    <h2>About Us</h2>
                    <p>Designify is your premier resource for high-quality, game-ready, and animation-optimized digital assets. We don't just sell assets; we craft the foundational elements that bring your virtual worlds and animated stories to life. Our team is dedicated to providing artists and developers with the seamless, detailed, and performance-friendly creations you need to focus on what you do best: building incredible experiences.</p>
                </div>
            </div>

            <!-- BAGIAN GRAFIK BAWAH -->
            <div class="about-bottom">
                <div class="misi-box glass-panel fade-up">
                    <h3 class="gradient-text">Our Mission</h3>
                    <p>"Our mission is to craft and deliver the highest quality, game-ready, and animation-optimized digital assets, empowering artists and developers to build incredible virtual worlds and animated stories with seamless performance and uncompromising detail."</p>
                </div>

                <div class="stats-box glass-panel fade-up">
                    <canvas id="myChart" style="width:100%; max-height:280px;"></canvas>
                </div>
                
                <div class="stats-box2 glass-panel fade-up">
                    <canvas id="myChart2" style="width:100%; max-height:280px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- CONTACT SECTION -->
    <div class="contact-section section" id="contact">
        <div class="container fade-up">
            <div class="section-header">
                <p class="section-label">Get in Touch</p>
                <h2 class="section-title">Contact</h2>
            </div>
            
            <form id="formKontak" class="contact-form glass-panel">
                <div class="form-row">
                    <!-- Tambahkan name="nama" dan required -->
                    <input type="text" name="nama" placeholder="Name" class="glass-input" required>
                    <!-- Tambahkan name="email" -->
                    <input type="email" name="email" placeholder="Email" class="glass-input" required>
                </div>
                <!-- Tambahkan name="pesan" -->
                <textarea name="pesan" placeholder="Ask us anything" class="glass-input" required></textarea>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 14px;">Send Message</button>
                
                <!-- Teks notifikasi akan muncul di sini (tersembunyi awalnya) -->
                <div id="notifPesan" style="display: none; text-align: center; margin-top: 10px; font-weight: 600;"></div>
            </form>
        </div>
    </div>

    <!-- FOOTER -->
    <div class="footer-container">
        <p>Copyright © 2026 Designify. All rights reserved.</p>
    </div>
    <script>
        // Menerima data dari variabel PHP menggunakan json_encode
const labelTahun = <?php echo json_encode($labelTahun); ?>;
const jumlahCustomer = <?php echo json_encode($jumlahCustomer); ?>;

// Inisialisasi Chart.js pada canvas myChart (Menggunakan ctx1)
const ctx1 = document.getElementById('myChart').getContext('2d');
new Chart(ctx1, {
    type: 'line', // Grafik garis
    data: {
        labels: labelTahun, // Sumbu X (Tahun)
        datasets: [{
            label: 'Jumlah Customer per Tahun',
            data: jumlahCustomer, // Sumbu Y (Jumlah Customer)
            backgroundColor: '#FF6B6B',
            borderColor: '#7a3636',
            borderWidth: 3
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

const Teks = <?php echo json_encode($teks); ?>;
const Waktu = <?php echo json_encode($waktu); ?>;

// Inisialisasi Chart.js pada canvas myChart1 (Menggunakan ctx2)
const ctx2 = document.getElementById('myChart2').getContext('2d');
new Chart(ctx2, {
    type: 'bar', // Grafik batang
    data: {
        labels: Teks, // Sumbu X (Teks)
        datasets: [{
            label: 'Waktu yang dibutuhkan untuk membuat Game', // Label disesuaikan dengan data Waktu
            data: Waktu, // Sumbu Y (Waktu)
            backgroundColor: '#FF6B6B', // Mengubah sedikit warna agar berbeda dengan chart pertama
            borderColor: '#7a3636',
            borderWidth: 3
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
    </script>
    <!-- JS EKSTERNAL -->
    <script src="script.js"></script>
</body>
</html>