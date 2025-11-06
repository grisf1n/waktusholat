<?php
session_start();

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Waktu Sholat - Jadwal Sholat & Arah Kiblat</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            overflow-x: hidden;
            color: #333;
        }
        
        /* Navigation */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 15px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
            z-index: 1000;
            animation: slideDown 0.5s ease;
        }
        
        @keyframes slideDown {
            from { transform: translateY(-100%); }
            to { transform: translateY(0); }
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 24px;
            font-weight: 700;
            color: #667eea;
        }
        
        .logo i {
            font-size: 28px;
        }
        
        .nav-links {
            display: flex;
            gap: 30px;
            align-items: center;
        }
        
        .nav-links a {
            color: #333;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }
        
        .nav-links a:hover {
            color: #667eea;
        }
        
        .btn {
            padding: 10px 25px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-block;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }
        
        .btn-outline {
            border: 2px solid #667eea;
            color: #667eea;
        }
        
        .btn-outline:hover {
            background: #667eea;
            color: white;
        }
        
        /* Hero Section */
        .hero {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 100px 50px 50px;
            position: relative;
            overflow: hidden;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>');
            animation: float 20s linear infinite;
        }
        
        @keyframes float {
            from { transform: translateY(0); }
            to { transform: translateY(-100px); }
        }
        
        .hero-content {
            max-width: 1200px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
            position: relative;
            z-index: 1;
        }
        
        .hero-text {
            color: white;
        }
        
        .hero-text h1 {
            font-size: 56px;
            margin-bottom: 20px;
            line-height: 1.2;
            animation: fadeInUp 0.8s ease;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .hero-text p {
            font-size: 20px;
            margin-bottom: 30px;
            opacity: 0.95;
            line-height: 1.6;
            animation: fadeInUp 0.8s ease 0.2s backwards;
        }
        
        .hero-buttons {
            display: flex;
            gap: 15px;
            animation: fadeInUp 0.8s ease 0.4s backwards;
        }
        
        .hero-image {
            position: relative;
            animation: fadeInUp 0.8s ease 0.3s backwards;
        }
        
        .hero-image img {
            width: 100%;
            max-width: 500px;
            filter: drop-shadow(0 20px 40px rgba(0,0,0,0.3));
            animation: float-image 3s ease-in-out infinite;
        }
        
        @keyframes float-image {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        
        /* Features Section */
        .features {
            padding: 100px 50px;
            background: #f5f7fa;
        }
        
        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }
        
        .section-header h2 {
            font-size: 42px;
            color: #333;
            margin-bottom: 15px;
        }
        
        .section-header p {
            font-size: 18px;
            color: #666;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .features-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }
        
        .feature-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            transition: all 0.3s;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 25px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            color: white;
        }
        
        .feature-card h3 {
            font-size: 24px;
            margin-bottom: 15px;
            color: #333;
        }
        
        .feature-card p {
            color: #666;
            line-height: 1.6;
        }
        
        /* Prayer Times Preview */
        .prayer-preview {
            padding: 100px 50px;
            background: white;
        }
        
        .preview-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }
        
        .preview-content h2 {
            font-size: 42px;
            color: #333;
            margin-bottom: 20px;
        }
        
        .preview-content p {
            font-size: 18px;
            color: #666;
            margin-bottom: 30px;
            line-height: 1.8;
        }
        
        .preview-features {
            list-style: none;
            margin-bottom: 30px;
        }
        
        .preview-features li {
            padding: 12px 0;
            color: #333;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 16px;
        }
        
        .preview-features i {
            color: #667eea;
            font-size: 20px;
        }
        
        .preview-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 25px;
            padding: 40px;
            color: white;
            box-shadow: 0 20px 60px rgba(102, 126, 234, 0.3);
        }
        
        .preview-card h3 {
            font-size: 28px;
            margin-bottom: 25px;
            text-align: center;
        }
        
        .prayer-time-preview {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        
        .prayer-item-preview {
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(10px);
            padding: 20px;
            border-radius: 15px;
            text-align: center;
        }
        
        .prayer-item-preview .name {
            font-size: 14px;
            opacity: 0.9;
            margin-bottom: 8px;
        }
        
        .prayer-item-preview .time {
            font-size: 24px;
            font-weight: 700;
        }
        
        /* CTA Section */
        .cta {
            padding: 100px 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            text-align: center;
            color: white;
        }
        
        .cta h2 {
            font-size: 48px;
            margin-bottom: 20px;
        }
        
        .cta p {
            font-size: 20px;
            margin-bottom: 40px;
            opacity: 0.95;
        }
        
        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
        }
        
        .btn-white {
            background: white;
            color: #667eea;
        }
        
        .btn-white:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(255,255,255,0.3);
        }
        
        /* Footer */
        .footer {
            background: #2c3e50;
            color: white;
            padding: 40px 50px;
            text-align: center;
        }
        
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .footer-links {
            display: flex;
            gap: 30px;
            justify-content: center;
            margin-bottom: 20px;
        }
        
        .footer-links a {
            color: white;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        .footer-links a:hover {
            color: #667eea;
        }
        
        .footer p {
            opacity: 0.8;
            font-size: 14px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .navbar {
                padding: 15px 20px;
            }
            
            .nav-links {
                gap: 15px;
            }
            
            .hero-content {
                grid-template-columns: 1fr;
                text-align: center;
            }
            
            .hero-text h1 {
                font-size: 36px;
            }
            
            .hero-buttons {
                justify-content: center;
            }
            
            .preview-container {
                grid-template-columns: 1fr;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
            }
        }
        
        /* Scroll Animations */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease;
        }
        
        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="logo">
            <i class="fas fa-mosque"></i>
            <span>Waktu Sholat</span>
        </div>
        <div class="nav-links">
            <a href="#features">Fitur</a>
            <a href="#preview">Preview</a>
            <a href="login.php" class="btn btn-outline">Login</a>
            <a href="register.php" class="btn btn-primary">Daftar Gratis</a>
        </div>
    </nav>
    
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <div class="hero-text">
                <h1>Jadwal Sholat Akurat dalam Satu Platform</h1>
                <p>Dapatkan waktu sholat akurat untuk lokasi Anda dan pengingat sholat otomatis. Semua dalam satu aplikasi yang mudah digunakan.</p>
                <div class="hero-buttons">
                    <a href="register.php" class="btn btn-white">Mulai Sekarang</a>
                    <a href="#features" class="btn btn-outline" style="color: white; border-color: white;">Pelajari Lebih Lanjut</a>
                </div>
            </div>
            <div class="hero-image">
                <svg width="500" height="500" viewBox="0 0 500 500" xmlns="http://www.w3.org/2000/svg">
                    <!-- Mosque illustration -->
                    <defs>
                        <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" style="stop-color:rgba(255,255,255,0.9);stop-opacity:1" />
                            <stop offset="100%" style="stop-color:rgba(255,255,255,0.6);stop-opacity:1" />
                        </linearGradient>
                    </defs>
                    <!-- Main dome -->
                    <ellipse cx="250" cy="200" rx="120" ry="80" fill="url(#grad1)"/>
                    <!-- Building -->
                    <rect x="130" y="200" width="240" height="200" fill="url(#grad1)" rx="10"/>
                    <!-- Minarets -->
                    <rect x="100" y="100" width="40" height="300" fill="url(#grad1)" rx="5"/>
                    <rect x="360" y="100" width="40" height="300" fill="url(#grad1)" rx="5"/>
                    <!-- Minaret tops -->
                    <circle cx="120" cy="90" r="20" fill="url(#grad1)"/>
                    <circle cx="380" cy="90" r="20" fill="url(#grad1)"/>
                    <!-- Door -->
                    <rect x="220" y="300" width="60" height="100" fill="rgba(102, 126, 234, 0.3)" rx="30"/>
                    <!-- Windows -->
                    <circle cx="180" cy="260" r="15" fill="rgba(102, 126, 234, 0.3)"/>
                    <circle cx="320" cy="260" r="15" fill="rgba(102, 126, 234, 0.3)"/>
                    <!-- Stars -->
                    <circle cx="80" cy="50" r="3" fill="rgba(255,255,255,0.8)"/>
                    <circle cx="420" cy="70" r="2" fill="rgba(255,255,255,0.8)"/>
                    <circle cx="450" cy="40" r="2.5" fill="rgba(255,255,255,0.8)"/>
                    <!-- Crescent moon -->
                    <path d="M 200 50 Q 190 60 200 70 Q 185 60 200 50" fill="rgba(255,255,255,0.9)"/>
                </svg>
            </div>
        </div>
    </section>
    
    <!-- Features Section -->
    <section class="features" id="features">
        <div class="section-header fade-in">
            <h2>Fitur Lengkap untuk Ibadah Anda</h2>
            <p>Semua yang Anda butuhkan untuk menjalankan ibadah tepat waktu</p>
        </div>
        <div class="features-grid">
            <div class="feature-card fade-in">
                <div class="feature-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3>Statistik Ibadah</h3>
                <p>Pantau konsistensi ibadah Anda dengan dashboard yang informatif dan mudah dipahami.</p>
            </div>
            
            <div class="feature-card fade-in">
                <div class="feature-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h3>Jadwal Sholat Akurat</h3>
                <p>Waktu sholat yang presisi berdasarkan lokasi Anda dengan metode perhitungan yang terpercaya.</p>
            </div>
            
            <div class="feature-card fade-in">
                <div class="feature-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <h3>Kalender Hijriyah</h3>
                <p>Lihat tanggal Hijriyah terkini dan hari-hari penting dalam kalender Islam.</p>
            </div>
            
            <div class="feature-card fade-in">
                <div class="feature-icon">
                    <i class="fas fa-bell"></i>
                </div>
                <h3>Pengingat Otomatis</h3>
                <p>Countdown waktu sholat berikutnya agar Anda tidak ketinggalan waktu ibadah.</p>
            </div>
            
            <div class="feature-card fade-in">
                <div class="feature-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h3>Multi Lokasi</h3>
                <p>Cek jadwal sholat di berbagai kota di seluruh Indonesia dan dunia.</p>
            </div>
            
            <div class="feature-card fade-in">
                <div class="feature-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <h3>Responsive Design</h3>
                <p>Akses dari perangkat apa saja - desktop, tablet, atau smartphone dengan tampilan optimal.</p>
            </div>
        </div>
    </section>
    
    <!-- Prayer Times Preview -->
    <section class="prayer-preview" id="preview">
        <div class="preview-container">
            <div class="preview-content fade-in">
                <h2>Dashboard yang Intuitif dan Informatif</h2>
                <p>Tampilan yang bersih dan mudah dipahami membuat Anda dapat mengakses informasi yang dibutuhkan dengan cepat.</p>
                
                <ul class="preview-features">
                    <li><i class="fas fa-check-circle"></i> Real-time prayer times update</li>
                    <li><i class="fas fa-check-circle"></i> Beautiful gradient design</li>
                    <li><i class="fas fa-check-circle"></i> Quick city search function</li>
                    <li><i class="fas fa-check-circle"></i> Hijri date display</li>
                    <li><i class="fas fa-check-circle"></i> Next prayer countdown</li>
                </ul>
                
                <a href="register.php" class="btn btn-primary">Coba Sekarang</a>
            </div>
            
            <div class="preview-card fade-in">
                <h3>📍 Jakarta, Indonesia</h3>
                <p style="text-align: center; margin-bottom: 25px; opacity: 0.9;" id="live-date">Loading...</p>
                <div class="prayer-time-preview">
                    <div class="prayer-item-preview">
                        <div class="name">🌅 Subuh</div>
                        <div class="time" id="fajr-time">--:--</div>
                    </div>
                    <div class="prayer-item-preview">
                        <div class="name">☀️ Dzuhur</div>
                        <div class="time" id="dhuhr-time">--:--</div>
                    </div>
                    <div class="prayer-item-preview">
                        <div class="name">🌤️ Ashar</div>
                        <div class="time" id="asr-time">--:--</div>
                    </div>
                    <div class="prayer-item-preview">
                        <div class="name">🌆 Maghrib</div>
                        <div class="time" id="maghrib-time">--:--</div>
                    </div>
                    <div class="prayer-item-preview">
                        <div class="name">🌙 Isya</div>
                        <div class="time" id="isha-time">--:--</div>
                    </div>
                    <div class="prayer-item-preview" style="grid-column: 1 / -1;">
                        <div class="name">⏰ Sholat Berikutnya</div>
                        <div class="time" id="next-prayer">Memuat...</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- CTA Section -->
    <section class="cta">
        <h2>Siap Memulai?</h2>
        <p>Bergabunglah dengan ribuan Muslim yang sudah menggunakan platform kami</p>
        <div class="cta-buttons">
            <a href="register.php" class="btn btn-white">Daftar Gratis</a>
            <a href="login.php" class="btn btn-outline" style="color: white; border-color: white;">Sudah Punya Akun?</a>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-links">
                <a href="#features">Fitur</a>
                <a href="#preview">Preview</a>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            </div>
            <p>&copy; 2024 Waktu Sholat. All rights reserved. Made with ❤️ for Muslims</p>
            <p style="margin-top: 10px; font-size: 12px;">Powered by <a href="https://aladhan.com" target="_blank" style="color: #667eea;">Aladhan API</a></p>
        </div>
    </footer>
    
    <script>
        // Scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);
        
        document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));
        
        // Load live prayer times for preview
        async function loadLivePrayerTimes() {
            try {
                const today = new Date();
                const day = today.getDate();
                const month = today.getMonth() + 1;
                const year = today.getFullYear();
                
                const response = await fetch(`https://api.aladhan.com/v1/timingsByCity/${day}-${month}-${year}?city=Jakarta&country=Indonesia&method=20`);
                const data = await response.json();
                
                if (data.code === 200) {
                    const timings = data.data.timings;
                    document.getElementById('fajr-time').textContent = timings.Fajr.substring(0, 5);
                    document.getElementById('dhuhr-time').textContent = timings.Dhuhr.substring(0, 5);
                    document.getElementById('asr-time').textContent = timings.Asr.substring(0, 5);
                    document.getElementById('maghrib-time').textContent = timings.Maghrib.substring(0, 5);
                    document.getElementById('isha-time').textContent = timings.Isha.substring(0, 5);
                    
                    // Update date
                    const hijri = data.data.date.hijri;
                    document.getElementById('live-date').textContent = 
                        `${data.data.date.readable} / ${hijri.day} ${hijri.month.en} ${hijri.year} H`;
                    
                    // Calculate next prayer
                    const now = new Date();
                    const currentTime = now.getHours() * 60 + now.getMinutes();
                    
                    const prayers = [
                        { name: 'Subuh', time: timings.Fajr },
                        { name: 'Dzuhur', time: timings.Dhuhr },
                        { name: 'Ashar', time: timings.Asr },
                        { name: 'Maghrib', time: timings.Maghrib },
                        { name: 'Isya', time: timings.Isha }
                    ];
                    
                    for (let prayer of prayers) {
                        const [hours, minutes] = prayer.time.split(':').map(Number);
                        const prayerTime = hours * 60 + minutes;
                        
                        if (prayerTime > currentTime) {
                            const timeRemaining = prayerTime - currentTime;
                            const hoursRemaining = Math.floor(timeRemaining / 60);
                            const minutesRemaining = timeRemaining % 60;
                            document.getElementById('next-prayer').textContent = 
                                `${prayer.name} (${hoursRemaining}j ${minutesRemaining}m)`;
                            return;
                        }
                    }
                    
                    document.getElementById('next-prayer').textContent = 'Subuh (Besok)';
                }
            } catch (error) {
                console.error('Error loading prayer times:', error);
            }
        }
        
        // Load prayer times on page load
        loadLivePrayerTimes();
        
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>