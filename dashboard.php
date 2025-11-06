<?php
require_once 'config/database.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$user = getCurrentUser($conn);
$city = $user['city'];
$country = $user['country'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Waktu Sholat</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: #f5f7fa;
            color: #333;
        }
        
        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            width: 260px;
            background: white;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
            padding: 20px 0;
            z-index: 100;
        }
        
        .sidebar-header {
            padding: 0 20px 20px;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .sidebar-header h2 {
            color: #667eea;
            font-size: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .sidebar-menu {
            padding: 20px 0;
        }
        
        .menu-item {
            padding: 12px 20px;
            color: #666;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .menu-item:hover, .menu-item.active {
            background: #f0f3ff;
            color: #667eea;
            border-left: 3px solid #667eea;
        }
        
        .user-info {
            position: absolute;
            bottom: 20px;
            left: 20px;
            right: 20px;
            padding: 15px;
            background: #f5f7fa;
            border-radius: 10px;
        }
        
        .user-info p {
            font-size: 12px;
            color: #666;
            margin-bottom: 5px;
        }
        
        .user-info strong {
            font-size: 14px;
            color: #333;
        }
        
        /* Main Content */
        .main-content {
            margin-left: 260px;
            padding: 20px 30px;
        }
        
        /* Header */
        .header {
            background: white;
            padding: 20px 30px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h1 {
            color: #333;
            font-size: 28px;
        }
        
        .header-actions {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-primary {
            background: #667eea;
            color: white;
        }
        
        .btn-primary:hover {
            background: #5568d3;
            transform: translateY(-2px);
        }
        
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        
        .btn-danger:hover {
            background: #c82333;
        }
        
        /* Prayer Times Card */
        .prayer-times-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            padding: 30px;
            color: white;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }
        
        .prayer-times-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .prayer-times-header h2 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .prayer-times-header p {
            opacity: 0.9;
            font-size: 16px;
        }
        
        .location-selector {
            background: rgba(255,255,255,0.2);
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 30px;
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .location-selector input {
            flex: 1;
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
        }
        
        .location-selector button {
            padding: 10px 20px;
            background: white;
            color: #667eea;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
        }
        
        .prayer-times-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
        }
        
        .prayer-time-item {
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            transition: transform 0.3s;
        }
        
        .prayer-time-item:hover {
            transform: translateY(-5px);
            background: rgba(255,255,255,0.25);
        }
        
        .prayer-time-item .icon {
            font-size: 32px;
            margin-bottom: 10px;
        }
        
        .prayer-time-item .name {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .prayer-time-item .time {
            font-size: 24px;
            font-weight: 700;
        }
        
        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
        
        .stat-icon.blue { background: #e3f2fd; color: #2196f3; }
        .stat-icon.green { background: #e8f5e9; color: #4caf50; }
        .stat-icon.orange { background: #fff3e0; color: #ff9800; }
        .stat-icon.purple { background: #f3e5f5; color: #9c27b0; }
        
        .stat-info h3 {
            color: #666;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 5px;
        }
        
        .stat-info p {
            font-size: 24px;
            font-weight: 700;
            color: #333;
        }
        
        /* Loading */
        .loading {
            text-align: center;
            padding: 40px;
            color: #666;
        }
        
        .loading i {
            font-size: 32px;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h2><i class="fas fa-mosque"></i> Waktu Sholat</h2>
        </div>
        
        <div class="sidebar-menu">
            <a href="#" class="menu-item active">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="logout.php" class="menu-item">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
        
        <div class="user-info">
            <p>Logged in as:</p>
            <strong><?php echo htmlspecialchars($user['username']); ?></strong>
            <p style="margin-top: 5px; font-size: 11px;">
                <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($city); ?>
            </p>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <div class="header">
            <div>
                <h1>Assalamu'alaikum, <?php echo htmlspecialchars($user['username']); ?>!</h1>
                <p id="current-date-time" style="color: #666; margin-top: 5px;"></p>
            </div>
            <div class="header-actions">
                <a href="logout.php" class="btn btn-danger">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
        
        <!-- Prayer Times Card -->
        <div class="prayer-times-card">
            <div class="prayer-times-header">
                <h2>Jadwal Waktu Sholat</h2>
                <p id="hijri-date">Loading...</p>
            </div>
            
            <div class="location-selector">
                <i class="fas fa-map-marker-alt" style="color: white;"></i>
                <input type="text" id="city-input" value="<?php echo htmlspecialchars($city); ?>" placeholder="Masukkan nama kota...">
                <button onclick="updatePrayerTimes()">
                    <i class="fas fa-search"></i> Cari
                </button>
            </div>
            
            <div id="prayer-times-container" class="prayer-times-grid">
                <div class="loading">
                    <i class="fas fa-spinner"></i>
                    <p>Memuat jadwal sholat...</p>
                </div>
            </div>
        </div>
        
        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="fas fa-calendar-day"></i>
                </div>
                <div class="stat-info">
                    <h3>Tanggal Hijriyah</h3>
                    <p id="hijri-date-stat">-</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-info">
                    <h3>Sholat Berikutnya</h3>
                    <p id="next-prayer">-</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon orange">
                    <i class="fas fa-hourglass-half"></i>
                </div>
                <div class="stat-info">
                    <h3>Waktu Tersisa</h3>
                    <p id="time-remaining">-</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon purple">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <div class="stat-info">
                    <h3>Lokasi</h3>
                    <p id="current-location"><?php echo htmlspecialchars($city); ?></p>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        let prayerTimesData = null;
        
        // Update tanggal dan waktu
        function updateDateTime() {
            const now = new Date();
            const options = { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            };
            document.getElementById('current-date-time').textContent = now.toLocaleDateString('id-ID', options);
        }
        
        // Load prayer times dari API
        async function loadPrayerTimes(city = '<?php echo $city; ?>') {
            try {
                const today = new Date();
                const day = today.getDate();
                const month = today.getMonth() + 1;
                const year = today.getFullYear();
                
                const response = await fetch(`https://api.aladhan.com/v1/timingsByCity/${day}-${month}-${year}?city=${encodeURIComponent(city)}&country=Indonesia&method=20`);
                const data = await response.json();
                
                if (data.code === 200) {
                    prayerTimesData = data.data;
                    displayPrayerTimes(data.data);
                    updateHijriDate(data.data.date.hijri);
                    updateNextPrayer(data.data.timings);
                } else {
                    showError('Gagal memuat jadwal sholat');
                }
            } catch (error) {
                showError('Terjadi kesalahan: ' + error.message);
            }
        }
        
        // Display prayer times
        function displayPrayerTimes(data) {
            const timings = data.timings;
            const prayers = [
                { name: 'Subuh', time: timings.Fajr, icon: '🌅' },
                { name: 'Dzuhur', time: timings.Dhuhr, icon: '☀️' },
                { name: 'Ashar', time: timings.Asr, icon: '🌤️' },
                { name: 'Maghrib', time: timings.Maghrib, icon: '🌆' },
                { name: 'Isya', time: timings.Isha, icon: '🌙' }
            ];
            
            const container = document.getElementById('prayer-times-container');
            container.innerHTML = prayers.map(prayer => `
                <div class="prayer-time-item">
                    <div class="icon">${prayer.icon}</div>
                    <div class="name">${prayer.name}</div>
                    <div class="time">${prayer.time.substring(0, 5)}</div>
                </div>
            `).join('');
        }
        
        // Update Hijri date
        function updateHijriDate(hijri) {
            const hijriText = `${hijri.day} ${hijri.month.en} ${hijri.year} H`;
            document.getElementById('hijri-date').textContent = hijriText;
            document.getElementById('hijri-date-stat').textContent = `${hijri.day} ${hijri.month.en}`;
        }
        
        // Update next prayer
        function updateNextPrayer(timings) {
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
                    document.getElementById('next-prayer').textContent = prayer.name;
                    calculateTimeRemaining(prayerTime - currentTime);
                    return;
                }
            }
            
            // If no prayer left today, show Subuh tomorrow
            document.getElementById('next-prayer').textContent = 'Subuh';
            const [hours, minutes] = prayers[0].time.split(':').map(Number);
            const prayerTime = hours * 60 + minutes;
            calculateTimeRemaining((24 * 60 - currentTime) + prayerTime);
        }
        
        // Calculate time remaining
        function calculateTimeRemaining(minutes) {
            const hours = Math.floor(minutes / 60);
            const mins = minutes % 60;
            document.getElementById('time-remaining').textContent = `${hours}j ${mins}m`;
        }
        
        // Update prayer times when city changes
        function updatePrayerTimes() {
            const city = document.getElementById('city-input').value;
            if (city) {
                document.getElementById('current-location').textContent = city;
                loadPrayerTimes(city);
            }
        }
        
        function showError(message) {
            document.getElementById('prayer-times-container').innerHTML = 
                `<div class="loading"><p style="color: white;">${message}</p></div>`;
        }
        
        // Initialize
        updateDateTime();
        setInterval(updateDateTime, 1000);
        loadPrayerTimes();
        
        // Update next prayer every minute
        setInterval(() => {
            if (prayerTimesData) {
                updateNextPrayer(prayerTimesData.timings);
            }
        }, 60000);
    </script>
</body>
</html>