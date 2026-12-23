
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>QIBLAT AI - Islamic Assistant</title>

    <link rel="stylesheet" href="assets/css/style.css">

    <link rel="stylesheet"
    href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
</head>

<body>

<div class="app">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">☪</div>
            <div>
                <h2>QIBLAT AI</h2>
                <small>Islamic Assistant</small>
            </div>
        </div>

        <p class="menu-title">MENU UTAMA</p>

        <nav>
            <a href="#dashboard" class="nav-link active">
                ▦ Dashboard
            </a>

            <a href="#kiblat" class="nav-link">
                🧭 Arah Kiblat
            </a>

            <a href="#jadwal" class="nav-link">
                ◷ Jadwal Sholat
            </a>

            <a href="#masjid" class="nav-link">
                🕌 Masjid Terdekat
            </a>

            
<a href="javascript:void(0)" class="nav-link" id="openChatMenu">
    ✦ AI Assistant
</a>
        </nav>

        <div class="sidebar-bottom">
            <p>QIBLAT AI</p>
            <small>Smart Islamic Technology</small>
        </div>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main-content">

        <header class="topbar">

            <button class="menu-toggle" onclick="toggleSidebar()">
                ☰
            </button>

            <div>
                <h3>Dashboard</h3>
                <small>Selamat datang di Qiblat AI</small>
            </div>

            <div class="profile">
                <div class="avatar">U</div>
                Pengunjung
            </div>

        </header>

        <!-- DASHBOARD -->
        <section id="dashboard" class="welcome">

            <div>
                <span class="welcome-label">
                    ISLAMIC SMART ASSISTANT
                </span>

                <h1>Assalamu'alaikum!</h1>

                <p>
                    Temukan arah kiblat, jadwal sholat,
                    dan masjid terdekat dengan mudah.
                </p>

                <button
                    type="button"
                    onclick="deteksiLokasi()"
                    class="btn-lokasi">

                    <i class="fas fa-location-crosshairs"></i>
                    Deteksi Lokasi Saya

                </button>

                <p id="lokasi">
                    Lokasi belum terdeteksi
                </p>

            </div>

            <div class="welcome-decoration">☪</div>

        </section>

        <div class="location-info">
            📍 Lokasi Anda:
            <strong id="namaLokasi">Belum terdeteksi</strong>
        </div>

        <!-- KARTU INFORMASI -->
        <section class="dashboard-grid">

            <!-- ARAH KIBLAT -->
            <div class="info-card" id="kiblat">

                <div class="card-heading">
                    <span>🧭</span>
                    <small>ARAH KIBLAT</small>
                </div>

                <div class="compass">
                    <span class="north">N</span>
                    <div id="jarum">▲</div>
                    <span class="compass-center">☪</span>
                </div>

                <h2 id="derajat">--°</h2>
                <p id="arahInfo">Menunggu lokasi</p>

            </div>

            <!-- JADWAL SHOLAT -->
            <div class="info-card" id="jadwal">

                <div class="card-heading">
                    <span>◷</span>
                    <small>JADWAL SHOLAT</small>
                </div>

                <h3 id="tanggal">Tanggal: --</h3>

                <div id="jadwalSholat">
                    <p>Belum ada data jadwal.</p>
                </div>

            </div>

        </section>


<!-- FLOATING QIBLAT AI CHATBOT -->

<button
    type="button"
    class="chat-toggle"
    id="chatToggle"
    aria-label="Buka QIBLAT AI Assistant"
    aria-expanded="false">
    ✦
</button>

<section class="floating-chat" id="floatingChat">

    <div class="floating-chat-header">
        <div class="chat-header-info">
            <div class="chat-header-icon">☪</div>
            <div>
                <strong>QIBLAT AI Assistant</strong>
                <small>Asisten Islami</small>
            </div>
        </div>

        <button
            type="button"
            class="chat-close"
            id="chatClose"
            aria-label="Tutup chat">
            ×
        </button>
    </div>

    <div class="chat-container">

        <div class="chat-messages" id="chatMessages">

            <div class="chat-message ai-message">
                <div class="chat-avatar">☪</div>

                <div class="message-content">
                    Assalamu'alaikum!

                    Saya QIBLAT AI Assistant.
                    Silakan tanyakan sesuatu seputar Islam.
                </div>
            </div>

        </div>

        <div class="chat-input-area">

            <textarea
                id="chatInput"
                placeholder="Tulis pertanyaan..."
                rows="1"
                maxlength="4000">
            </textarea>

            <button
                type="button"
                id="sendChat"
                aria-label="Kirim pesan">
                ➤
            </button>

        </div>

        <p class="chat-disclaimer">
            Periksa kembali informasi keagamaan
            dari sumber tepercaya.
        </p>

    </div>

</section>

        <!-- MASJID TERDEKAT -->
        <section class="content-card" id="masjid">

            <div class="section-heading">
                <div>
                    <h2>Masjid Terdekat</h2>
                    <p>
                        Temukan tempat ibadah di sekitar Anda.
                    </p>
                </div>
            </div>

            <div id="daftarMasjid">
                <p>Silakan deteksi lokasi terlebih dahulu.</p>
            </div>

        </section>

        <!-- PETA -->
        <section class="content-card">

            <h2>Peta Lokasi</h2>
            <p>Lokasi pengguna dan masjid di sekitar.</p>

            <div id="map"></div>

        </section>

        <footer>
            QIBLAT AI © 2026 | Smart Islamic Assistant
        </footer>

    </main>

</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script src="assets/js/script.js?v=6"></script>

</body>
</html>
