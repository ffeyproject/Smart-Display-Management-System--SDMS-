<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Signage Player - SDMS</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Outfit', sans-serif; }
        body, html { width: 100%; height: 100%; overflow: hidden; background: #000; color: #fff; }

        /* Pairing Overlay */
        #pairing-overlay {
            position: fixed;
            inset: 0;
            background: linear-gradient(135deg, #090d16, #1e1b4b);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .pairing-card {
            background: rgba(30, 41, 59, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 3rem;
            text-align: center;
            max-width: 500px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
        }

        .pairing-code {
            font-size: 3.5rem;
            font-weight: 800;
            letter-spacing: 4px;
            color: #3b82f6;
            background: rgba(59, 130, 246, 0.15);
            border: 2px dashed #3b82f6;
            padding: 0.75rem 1.5rem;
            border-radius: 16px;
            margin: 1.5rem 0;
        }

        /* Signage Main Layout Grid */
        #signage-viewport {
            width: 100vw;
            height: 100vh;
            display: grid;
            grid-template-columns: 1fr auto;
            grid-template-rows: calc(100vh - 60px) 60px;
            background: #090d16;
            transition: all 0.4s ease;
        }

        /* Main Media Player Zone (Auto Full Width with Premium Frame) */
        .zone-media {
            grid-column: 1;
            grid-row: 1;
            background: #000;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-right: 1px solid rgba(255,255,255,0.1);
            transition: all 0.4s ease;
            padding: 1.25rem;
        }

        .media-frame-wrapper {
            width: 100%;
            height: 100%;
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 
                0 20px 50px rgba(0, 0, 0, 0.8),
                0 0 0 1px rgba(255, 255, 255, 0.12),
                inset 0 0 20px rgba(255, 255, 255, 0.05);
            background: linear-gradient(145deg, rgba(30, 41, 59, 0.6), rgba(15, 23, 42, 0.9));
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Subtle glowing frame edge accent */
        .media-frame-wrapper::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 20px;
            padding: 2px;
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.4), rgba(245, 158, 11, 0.2), transparent 70%);
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none;
            z-index: 10;
        }

        .media-frame-wrapper img, .media-frame-wrapper video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 18px;
        }

        /* Sidebar Showcase & QR Zone (Premium Glassmorphism Design) */
        .zone-sidebar {
            grid-column: 2;
            grid-row: 1;
            background: linear-gradient(180deg, rgba(15, 23, 42, 0.95) 0%, rgba(9, 13, 22, 0.98) 100%);
            backdrop-filter: blur(20px);
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 1.25rem;
            overflow: hidden;
            width: 340px;
            border-left: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: -10px 0 35px rgba(0, 0, 0, 0.6);
            transition: width 0.4s cubic-bezier(0.4, 0, 0.2, 1), padding 0.4s ease;
            position: relative;
        }

        .zone-sidebar.collapsed {
            width: 60px;
            padding: 1.25rem 0.5rem;
        }

        .zone-sidebar.collapsed .product-list,
        .zone-sidebar.collapsed .qr-widget,
        .zone-sidebar.collapsed .widget-header span:first-child {
            display: none !important;
        }

        .zone-sidebar.collapsed .widget-header {
            justify-content: center;
            border-bottom: none;
            background: transparent;
            border: none;
        }

        .widget-header {
            font-size: 0.85rem;
            font-weight: 700;
            color: #93c5fd;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.75rem;
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.2), rgba(16, 185, 129, 0.15));
            border: 1px solid rgba(59, 130, 246, 0.35);
            padding: 0.65rem 0.9rem;
            border-radius: 12px;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.1);
        }

        .product-list {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            flex-grow: 1;
            overflow-y: auto;
            max-height: calc(100vh - 270px);
            padding-right: 2px;
        }

        .product-list::-webkit-scrollbar {
            width: 4px;
        }
        .product-list::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 4px;
        }

        .product-item {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.65), rgba(15, 23, 42, 0.8));
            border-radius: 14px;
            padding: 0.75rem 0.85rem;
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
        }

        .product-item:hover {
            border-color: rgba(59, 130, 246, 0.4);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.5), 0 0 12px rgba(59, 130, 246, 0.2);
        }

        .product-item img {
            width: 52px;
            height: 52px;
            border-radius: 10px;
            object-fit: cover;
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.4);
        }

        .product-info h4 { 
            font-size: 0.9rem; 
            font-weight: 600; 
            color: #f8fafc;
            margin-bottom: 0.2rem;
            line-height: 1.25;
        }
        .product-info p { 
            font-size: 0.825rem; 
            color: #34d399; 
            font-weight: 700; 
            display: inline-block;
            background: rgba(16, 185, 129, 0.15);
            padding: 0.15rem 0.5rem;
            border-radius: 6px;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }

        .qr-widget {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.9), rgba(15, 23, 42, 0.95));
            border: 1px solid rgba(59, 130, 246, 0.35);
            border-radius: 18px;
            padding: 0.85rem 1rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .qr-widget::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; height: 2px;
            background: linear-gradient(90deg, #3b82f6, #10b981, #f59e0b);
        }

        .qr-widget:hover {
            border-color: rgba(59, 130, 246, 0.6);
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.6), 0 0 15px rgba(59, 130, 246, 0.25);
        }

        .qr-widget img {
            width: 82px;
            height: 82px;
            background: #ffffff;
            padding: 5px;
            border-radius: 12px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Bottom Running Text Ticker */
        .zone-ticker {
            grid-column: 1 / -1;
            grid-row: 2;
            background: #0f172a;
            color: #fbbf24;
            display: flex;
            align-items: center;
            overflow: hidden;
            border-top: 2px solid #3b82f6;
            font-size: 1.25rem;
            font-weight: 600;
            padding: 0 1rem;
        }

        .ticker-text {
            white-space: nowrap;
            animation: marquee 25s linear infinite;
        }

        @keyframes marquee {
            0% { transform: translateX(100vw); }
            100% { transform: translateX(-100%); }
        }
    </style>
</head>
<body>

    <!-- Pairing Screen (Tampil jika device belum/membutuhkan pairing code) -->
    <div id="pairing-overlay" style="display: {{ $deviceCode ? 'none' : 'flex' }};">
        <div class="pairing-card">
            <h1 style="font-size: 1.8rem; margin-bottom: 0.5rem;">Smart Display TV Player</h1>
            <p style="color: #94a3b8; font-size: 0.9rem;">Masukkan Pairing Code di bawah pada Dashboard Admin SDMS:</p>
            
            <div class="pairing-code" id="code-display">{{ $deviceCode ?: 'TV-LOBBY-01' }}</div>

            <p style="color: #64748b; font-size: 0.8rem;">Status: Menunggu Konfigurasi Realtime SDMS...</p>
        </div>
    </div>

    <!-- Signage Screen Viewport -->
    <div id="signage-viewport">
        <!-- Zone 1: Main Media Player Zone (with Premium Frame Wrapper) -->
        <div class="zone-media" id="media-container">
            <div class="media-frame-wrapper">
                <img id="media-img" src="/logo/logo_gap.jpg" alt="PT. Gajah Angkasa Perkasa">
                <video id="media-video" style="display:none;" autoplay muted playsinline webkit-playsinline></video>
                
                <!-- Audio Sound & Fullscreen Toggle Buttons -->
                <div style="position: absolute; top: 15px; left: 15px; right: 15px; z-index: 100; display: flex; justify-content: space-between; pointer-events: none;">
                    <button id="btn-sound-toggle" onclick="toggleAudioSound()" style="pointer-events: auto; background: rgba(15, 23, 42, 0.85); color: #fff; border: 1px solid rgba(255,255,255,0.2); padding: 0.6rem 1rem; border-radius: 10px; font-weight: 600; cursor: pointer; backdrop-filter: blur(10px); display: flex; align-items: center; gap: 0.5rem;">
                        🔇 Tap / Klik untuk Aktifkan Suara Audio
                    </button>
                    
                    <button id="btn-fullscreen-toggle" onclick="toggleFullscreen()" style="pointer-events: auto; background: rgba(15, 23, 42, 0.85); color: #fff; border: 1px solid rgba(255,255,255,0.2); padding: 0.6rem 1rem; border-radius: 10px; font-weight: 600; cursor: pointer; backdrop-filter: blur(10px); display: flex; align-items: center; gap: 0.5rem;" title="Klik untuk Layar Penuh (F11)">
                        ⛶ Layar Penuh
                    </button>
                </div>
            </div>
        </div>

        <!-- Zone 2: Sidebar Products & QR -->
        <div class="zone-sidebar">
            <div>
                <div class="widget-header" id="product-widget-header" onclick="toggleProductCollapse(event)" style="cursor: pointer; display: flex; justify-content: space-between; align-items: center; user-select: none;">
                    <span>🛍️ Katalog Produk & Akses QR Code</span>
                    <span id="collapse-icon" style="font-size: 0.9rem; transition: transform 0.3s ease; transform: rotate(0deg);">▼</span>
                </div>
                <div class="product-list" id="product-list">
                    <!-- Dynamic Product List -->
                </div>
            </div>

            <div class="qr-widget" onclick="openQrModal(event)" style="cursor: pointer;" title="Klik untuk Perbesar QR Code">
                <img id="qr-img" src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=SDMS" alt="qr">
                <div>
                    <h5 style="font-size: 0.95rem; font-weight: 700;" id="qr-title">Scan QR Code</h5>
                    <p style="font-size: 0.8rem; color: #94a3b8;" id="qr-desc">Klik untuk Perbesar 🔍</p>
                </div>
            </div>
        </div>

        <!-- QR Code Modal Popup (Center Screen) -->
        <div id="qr-modal-overlay" onclick="closeQrModal()" style="display: none; position: fixed; inset: 0; background: rgba(9, 13, 22, 0.85); backdrop-filter: blur(16px); z-index: 2000; align-items: center; justify-content: center;">
            <div onclick="event.stopPropagation()" style="background: rgba(30, 41, 59, 0.95); border: 1px solid rgba(255, 255, 255, 0.15); border-radius: 24px; padding: 2.5rem; text-align: center; max-width: 450px; width: 90%; box-shadow: 0 25px 50px rgba(0,0,0,0.6); position: relative; animation: modalPop 0.3s ease;">
                
                <!-- Close Button (X) -->
                <button onclick="closeQrModal()" style="position: absolute; top: 15px; right: 15px; background: rgba(239, 68, 68, 0.2); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.4); width: 36px; height: 36px; border-radius: 50%; font-size: 1.2rem; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center;">✕</button>

                <h3 id="modal-qr-title" style="font-size: 1.35rem; font-weight: 700; margin-bottom: 1rem; color: #fff;">Scan QR Code</h3>
                
                <div style="background: #ffffff; padding: 15px; border-radius: 16px; display: inline-block; box-shadow: 0 10px 30px rgba(0,0,0,0.4); margin-bottom: 1.25rem;">
                    <img id="modal-qr-img" src="" alt="qr-large" style="width: 250px; height: 250px; display: block;">
                </div>

                <p id="modal-qr-desc" style="color: #94a3b8; font-size: 0.9rem; margin-bottom: 1.5rem;">Arahkan Kamera Smartphone / HP Anda untuk memindai QR Code.</p>

                <button onclick="closeQrModal()" style="background: linear-gradient(135deg, #3b82f6, #2563eb); color: #fff; border: none; padding: 0.75rem 2rem; border-radius: 10px; font-weight: 600; cursor: pointer; width: 100%;">Tutup (Close)</button>
            </div>
        </div>

        <style>
            @keyframes modalPop {
                from { transform: scale(0.8); opacity: 0; }
                to { transform: scale(1); opacity: 1; }
            }
        </style>

        <!-- Zone 3: Running Text Ticker -->
        <div class="zone-ticker" id="ticker-bar">
            <div class="ticker-text" id="ticker-content">
                Selamat datang di Smart Display Management System (SDMS)! Dapatkan diskon 20% untuk semua menu kopi di area Lobby.
            </div>
        </div>
    </div>

    <script>
        const deviceCode = "{{ $deviceCode ?: 'TV-LOBBY-01' }}";
        let playlist = [];
        let currentPlaylistJson = '';
        let currentMediaIdx = 0;
        let mediaTimer = null;

        async function fetchPlayerConfig() {
            try {
                const response = await fetch(`/api/v1/player/config?device_code=${deviceCode}`);
                if (!response.ok) {
                    document.getElementById('pairing-overlay').style.display = 'flex';
                    return;
                }
                const data = await response.json();
                
                if (data.status === 'success') {
                    document.getElementById('pairing-overlay').style.display = 'none';

                    // Apply Dynamic Layout Preset assigned to this TV
                    if (data.layout) {
                        applyLayoutDesign(data.layout);
                    }

                    // Update Playlist Media (only restart if playlist changed or not running)
                    if (data.playlist && data.playlist.length > 0) {
                        const newPlaylistJson = JSON.stringify(data.playlist);
                        if (currentPlaylistJson !== newPlaylistJson) {
                            currentPlaylistJson = newPlaylistJson;
                            playlist = data.playlist;
                            currentMediaIdx = 0;
                            playNextMedia();
                        }
                    }

                    // Update Products
                    if (data.products && data.products.length > 0) {
                        renderProducts(data.products);
                    }

                    // Update QR
                    if (data.qr_codes && data.qr_codes.length > 0) {
                        const qr = data.qr_codes[0];
                        document.getElementById('qr-img').src = qr.image;
                        document.getElementById('qr-title').innerText = qr.title;
                    }

                    // Update Running Text
                    if (data.running_text) {
                        document.getElementById('ticker-content').innerText = data.running_text.content;
                        if(data.running_text.font_color) {
                            document.getElementById('ticker-bar').style.color = data.running_text.font_color;
                        }
                    }
                }
            } catch (err) {
                console.error("Config fetch error:", err);
            }
        }

        let currentLayoutPreset = '';
        function applyLayoutDesign(layout) {
            if (!layout) return;

            const viewport = document.getElementById('signage-viewport');
            const sidebar = document.querySelector('.zone-sidebar');
            const ticker = document.getElementById('ticker-bar');
            const productsEl = document.getElementById('product-list');
            const qrEl = document.querySelector('.qr-widget');
            const mediaZone = document.querySelector('.zone-media');

            let cfg = layout.config || layout.json_layout || layout;
            if (typeof cfg === 'string') {
                try { cfg = JSON.parse(cfg); } catch(e) { cfg = {}; }
            }

            const preset = cfg.preset || 'standard';
            if (layout.background) {
                viewport.style.background = layout.background;
            }

            // Component Visibility Toggles
            if (cfg.show_ticker === false) {
                ticker.style.display = 'none';
            } else {
                ticker.style.display = 'flex';
            }

            if (cfg.show_sidebar === false) {
                sidebar.style.display = 'none';
            } else {
                sidebar.style.display = 'flex';
            }

            if (cfg.show_products === false) {
                if (productsEl) productsEl.style.display = 'none';
                const hdr = document.getElementById('product-widget-header');
                if (hdr) hdr.style.display = 'none';
            } else {
                if (productsEl) productsEl.style.display = 'flex';
                const hdr = document.getElementById('product-widget-header');
                if (hdr) hdr.style.display = 'flex';
            }

            if (cfg.show_qr === false) {
                if (qrEl) qrEl.style.display = 'none';
            } else {
                if (qrEl) qrEl.style.display = 'flex';
            }

            // Grid Preset Switcher
            if (currentLayoutPreset === preset) return;
            currentLayoutPreset = preset;

            if (preset === 'fullscreen') {
                viewport.style.gridTemplateColumns = '100vw';
                viewport.style.gridTemplateRows = (cfg.show_ticker !== false) ? 'calc(100vh - 60px) 60px' : '100vh';
                sidebar.style.display = 'none';
                if (mediaZone) {
                    mediaZone.style.gridColumn = '1';
                    mediaZone.style.gridRow = '1';
                }
            } else if (preset === 'split_equal') {
                viewport.style.gridTemplateColumns = '1fr 1fr';
                viewport.style.gridTemplateRows = (cfg.show_ticker !== false) ? 'calc(100vh - 60px) 60px' : '100vh';
                sidebar.style.gridColumn = '2';
                sidebar.style.gridRow = '1';
                sidebar.style.width = '100%';
                sidebar.classList.remove('collapsed');
                if (mediaZone) {
                    mediaZone.style.gridColumn = '1';
                    mediaZone.style.gridRow = '1';
                }
            } else if (preset === 'portrait') {
                viewport.style.gridTemplateColumns = '100vw';
                viewport.style.gridTemplateRows = (cfg.show_ticker !== false) ? '55vh 40vh 5vh' : '60vh 40vh';
                if (mediaZone) {
                    mediaZone.style.gridColumn = '1';
                    mediaZone.style.gridRow = '1';
                }
                sidebar.style.gridColumn = '1';
                sidebar.style.gridRow = '2';
                sidebar.style.width = '100%';
                sidebar.classList.remove('collapsed');
            } else {
                // Standard 70:30
                viewport.style.gridTemplateColumns = '1fr auto';
                viewport.style.gridTemplateRows = (cfg.show_ticker !== false) ? 'calc(100vh - 60px) 60px' : '100vh';
                if (mediaZone) {
                    mediaZone.style.gridColumn = '1';
                    mediaZone.style.gridRow = '1';
                }
                sidebar.style.gridColumn = '2';
                sidebar.style.gridRow = '1';
                sidebar.style.width = '320px';
                sidebar.classList.remove('collapsed');
            }
        }

        function playNextMedia() {
            if (playlist.length === 0) return;
            clearTimeout(mediaTimer);

            const media = playlist[currentMediaIdx];
            const imgEl = document.getElementById('media-img');
            const videoEl = document.getElementById('media-video');

            // Remove existing ended listener
            videoEl.onended = null;

            if (media.type === 'video') {
                imgEl.style.display = 'none';
                videoEl.style.display = 'block';
                if (videoEl.src !== media.url) {
                    videoEl.src = media.url;
                    videoEl.load();
                }
                const playPromise = videoEl.play();
                if (playPromise !== undefined) {
                    playPromise.catch(error => {
                        console.log("Autoplay error or user interaction needed:", error);
                    });
                }

                // If single video in playlist, let it play continuously
                if (playlist.length === 1) {
                    videoEl.loop = true;
                } else {
                    videoEl.loop = false;
                    // Switch to next media when video naturally finishes or after set duration
                    videoEl.onended = function() {
                        currentMediaIdx = (currentMediaIdx + 1) % playlist.length;
                        playNextMedia();
                    };
                    mediaTimer = setTimeout(function() {
                        currentMediaIdx = (currentMediaIdx + 1) % playlist.length;
                        playNextMedia();
                    }, (media.duration || 190) * 1000);
                }
            } else {
                videoEl.pause();
                videoEl.style.display = 'none';
                imgEl.style.display = 'block';
                imgEl.src = media.url;

                currentMediaIdx = (currentMediaIdx + 1) % playlist.length;
                mediaTimer = setTimeout(playNextMedia, (media.duration || 10) * 1000);
            }
        }

        function renderProducts(products) {
            const listEl = document.getElementById('product-list');
            listEl.innerHTML = '';
            products.slice(0, 4).forEach(p => {
                const item = document.createElement('div');
                item.className = 'product-item';
                item.innerHTML = `
                    <img src="${p.photo}" alt="p">
                    <div class="product-info">
                        <h4>${p.name}</h4>
                        <p>Rp ${Number(p.price).toLocaleString('id-ID')}</p>
                    </div>
                `;
                listEl.appendChild(item);
            });
        }

        function openQrModal() {
            const qrImg = document.getElementById('qr-img').src;
            const qrTitle = document.getElementById('qr-title').innerText;
            
            document.getElementById('modal-qr-img').src = qrImg;
            document.getElementById('modal-qr-title').innerText = qrTitle;
            document.getElementById('qr-modal-overlay').style.display = 'flex';
        }

        function closeQrModal() {
            document.getElementById('qr-modal-overlay').style.display = 'none';

            // Automatically collapse sidebar after closing QR Modal
            const sidebar = document.querySelector('.zone-sidebar');
            const iconEl = document.getElementById('collapse-icon');
            if (!sidebar.classList.contains('collapsed')) {
                sidebar.classList.add('collapsed');
                if (iconEl) iconEl.style.transform = 'rotate(-90deg)';
            }
        }

        function toggleProductCollapse() {
            const sidebar = document.querySelector('.zone-sidebar');
            const iconEl = document.getElementById('collapse-icon');
            if (sidebar.classList.contains('collapsed')) {
                sidebar.classList.remove('collapsed');
                iconEl.style.transform = 'rotate(0deg)';
            } else {
                sidebar.classList.add('collapsed');
                iconEl.style.transform = 'rotate(-90deg)';
            }
        }

        function toggleAudioSound() {
            const videoEl = document.getElementById('media-video');
            const btn = document.getElementById('btn-sound-toggle');
            if (videoEl.muted) {
                videoEl.muted = false;
                btn.innerHTML = '🔊 Suara Audio Aktif';
                btn.style.borderColor = '#10b981';
                btn.style.color = '#34d399';
            } else {
                videoEl.muted = true;
                btn.innerHTML = '🔇 Tap / Klik untuk Aktifkan Suara Audio';
                btn.style.borderColor = 'rgba(255,255,255,0.2)';
                btn.style.color = '#fff';
            }
        }

        // Fullscreen Logic
        function requestFullscreenMode() {
            const docEl = document.documentElement;
            if (!document.fullscreenElement && !document.webkitFullscreenElement && !document.msFullscreenElement) {
                if (docEl.requestFullscreen) {
                    docEl.requestFullscreen().catch(err => console.log("Auto fullscreen request:", err));
                } else if (docEl.webkitRequestFullscreen) {
                    docEl.webkitRequestFullscreen();
                } else if (docEl.msRequestFullscreen) {
                    docEl.msRequestFullscreen();
                }
            }
        }

        function toggleFullscreen() {
            if (!document.fullscreenElement && !document.webkitFullscreenElement && !document.msFullscreenElement) {
                requestFullscreenMode();
            } else {
                if (document.exitFullscreen) {
                    document.exitFullscreen();
                } else if (document.webkitExitFullscreen) {
                    document.webkitExitFullscreen();
                }
            }
        }

        // QR Code Modal & Sidebar Collapse Handlers
        function openQrModal(e) {
            if (e) e.stopPropagation();
            const qrImg = document.getElementById('qr-img');
            const qrTitle = document.getElementById('qr-title');
            const modalOverlay = document.getElementById('qr-modal-overlay');
            
            if (modalOverlay) {
                if (qrImg) document.getElementById('modal-qr-img').src = qrImg.src;
                if (qrTitle) document.getElementById('modal-qr-title').innerText = qrTitle.innerText;
                modalOverlay.style.display = 'flex';
            }
        }

        function closeQrModal(e) {
            if (e) e.stopPropagation();
            const modalOverlay = document.getElementById('qr-modal-overlay');
            if (modalOverlay) {
                modalOverlay.style.display = 'none';
            }
        }

        function toggleProductCollapse(e) {
            if (e) e.stopPropagation();
            const sidebar = document.querySelector('.zone-sidebar');
            const icon = document.getElementById('collapse-icon');
            if (sidebar) {
                sidebar.classList.toggle('collapsed');
                if (icon) {
                    icon.style.transform = sidebar.classList.contains('collapsed') ? 'rotate(-90deg)' : 'rotate(0deg)';
                }
            }
        }

        // Auto trigger Fullscreen on load or first user click/touch anywhere on screen
        window.addEventListener('DOMContentLoaded', () => {
            requestFullscreenMode();
        });

        document.addEventListener('click', function autoFullscreenOnFirstClick() {
            requestFullscreenMode();
        }, { once: true });

        document.addEventListener('touchstart', function autoFullscreenOnFirstTouch() {
            requestFullscreenMode();
        }, { once: true });

        // Poll config every 10 seconds (Heartbeat & Realtime Update Sync)
        fetchPlayerConfig();
        setInterval(fetchPlayerConfig, 10000);
    </script>
</body>
</html>
