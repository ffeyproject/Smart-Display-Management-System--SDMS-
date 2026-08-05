@extends('layouts.admin')

@section('title', 'QR Manager')

@section('content')
<div class="top-header">
    <div>
        <h2>QR Code Management</h2>
        <p style="color: var(--text-muted); font-size: 0.9rem;">Generate QR Code untuk WiFi, WhatsApp, Menu PDF, Sosmed, & Payment.</p>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1.5rem;">
    <!-- Form Create / Edit QR Code -->
    <div class="card">
        <h3 id="form-title">+ Generate QR Code Baru</h3>
        <form id="qr-form" action="{{ route('admin.qr.store') }}" method="POST" style="margin-top: 1rem;">
            @csrf
            <div id="method-field"></div>

            <div class="form-group">
                <label>Judul / Label QR</label>
                <input type="text" id="qr_title" name="title" class="form-control" required placeholder="Contoh: WiFi Guest Lobby">
            </div>
            
            <div class="form-group">
                <label>Jenis QR Code</label>
                <select id="qr_type" name="type" class="form-control" onchange="toggleQrTypeForm()" required>
                    <option value="wifi">📶 WiFi Network (Auto Join WiFi)</option>
                    <option value="whatsapp">💬 WhatsApp Direct Chat</option>
                    <option value="website">🌐 Website Link</option>
                    <option value="instagram">📸 Instagram Profile</option>
                    <option value="facebook">📘 Facebook Page</option>
                    <option value="tiktok">🎵 TikTok Channel</option>
                    <option value="gmaps">📍 Google Maps Location</option>
                    <option value="pdf">📄 PDF Digital Menu</option>
                    <option value="payment">💳 QRIS / Payment Link</option>
                    <option value="custom">✏️ Custom Text / Raw String</option>
                </select>
            </div>

            <!-- Fields Khusus WiFi Network -->
            <div id="wifi-form-fields" style="background: rgba(15, 23, 42, 0.6); padding: 1rem; border-radius: 10px; border: 1px dashed #3b82f6; margin-bottom: 1rem;">
                <h4 style="font-size: 0.9rem; color: #60a5fa; margin-bottom: 0.75rem;">📶 Form Khusus WiFi Network (Standar HP / iOS / Android)</h4>
                
                <div class="form-group">
                    <label>Nama WiFi (SSID)</label>
                    <input type="text" id="wifi_ssid" name="wifi_ssid" class="form-control" placeholder="Contoh: GAP_Guest_WiFi" oninput="buildWifiString()">
                </div>

                <div class="form-group">
                    <label>Jenis Keamanan WiFi</label>
                    <select id="wifi_type" name="wifi_type" class="form-control" onchange="buildWifiString()">
                        <option value="WPA">WPA / WPA2 / WPA3 (Umum)</option>
                        <option value="WEP">WEP (Lama)</option>
                        <option value="nopass">Tanpa Password (Open)</option>
                    </select>
                </div>

                <div class="form-group" id="wifi-password-group">
                    <label>Password WiFi</label>
                    <input type="text" id="wifi_password" name="wifi_password" class="form-control" placeholder="Contoh: Password123" oninput="buildWifiString()">
                </div>
            </div>
            
            <!-- Standard Content / URL Field -->
            <div class="form-group" id="content-form-group">
                <label id="content-label">Isi Content / Link / String Payload</label>
                <textarea id="qr_content" name="content" class="form-control" rows="3" placeholder="WIFI:S:NamaSSID;T:WPA;P:Password;; atau https://..."></textarea>
                <span id="content-hint" style="font-size: 0.75rem; color: var(--text-muted); display: block; margin-top: 0.35rem;">Format akan otomatis dibuat sesuai standar scanner kamera HP.</span>
            </div>

            <div style="display: flex; gap: 0.5rem;">
                <button type="submit" id="btn-submit-qr" class="btn-primary" style="flex: 1; justify-content: center;">⚡ Generate QR</button>
                <button type="button" id="btn-cancel-edit" onclick="resetQrForm()" class="btn-primary" style="background: rgba(255,255,255,0.1); display: none;">Batal</button>
            </div>
        </form>
    </div>

    <!-- Data Grid QR Codes -->
    <div class="card">
        <h3>Daftar QR Code Terdaftar</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem; margin-top: 1rem;">
            @forelse($qrs as $q)
                <div style="background: rgba(15, 23, 42, 0.7); border: 1px solid var(--card-border); border-radius: 12px; padding: 1rem; text-align: center; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <img src="{{ $q->image }}" style="width: 140px; height: 140px; border-radius: 8px; background: #fff; padding: 5px; box-shadow: 0 4px 12px rgba(0,0,0,0.3);" alt="qr">
                        <h4 style="margin: 0.75rem 0 0.25rem 0; font-size: 0.95rem; color: #fff;">{{ $q->title }}</h4>
                        <span class="badge badge-warning" style="margin-bottom: 0.5rem;">{{ strtoupper($q->type) }}</span>
                        
                        <div style="font-size: 0.75rem; color: var(--text-muted); word-break: break-all; background: rgba(0,0,0,0.3); padding: 0.4rem; border-radius: 6px; margin-bottom: 0.75rem;">
                            <code>{{ Str::limit($q->content, 45) }}</code>
                        </div>
                    </div>

                    <div style="display: flex; gap: 0.4rem; justify-content: center; margin-top: 0.5rem;">
                        <button type="button" class="badge badge-warning" style="border:none; cursor:pointer; flex: 1; padding: 0.35rem;" 
                            onclick="editQr({{ json_encode($q) }})">
                            ✏️ Edit
                        </button>

                        <form action="{{ route('admin.qr.destroy', $q->id) }}" method="POST" onsubmit="return confirm('Hapus QR ini?')" style="margin: 0; flex: 1;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="badge badge-danger" style="border:none; cursor:pointer; width: 100%; padding: 0.35rem;">🗑️ Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <p style="color: var(--text-muted); text-align: center; grid-column: 1/-1; padding: 2rem 0;">Belum ada QR code terdaftar.</p>
            @endforelse
        </div>
    </div>
</div>

<script>
    function toggleQrTypeForm() {
        const qrType = document.getElementById('qr_type').value;
        const wifiFields = document.getElementById('wifi-form-fields');
        const contentHint = document.getElementById('content-hint');
        const contentLabel = document.getElementById('content-label');
        const qrContent = document.getElementById('qr-content');

        if (qrType === 'wifi') {
            wifiFields.style.display = 'block';
            contentLabel.innerText = 'String Payload WiFi (Otomatis Terisi)';
            contentHint.innerText = 'Format standar WiFi scanner HP: WIFI:S:NamaSSID;T:WPA;P:Password;;';
            buildWifiString();
        } else {
            wifiFields.style.display = 'none';
            contentLabel.innerText = 'Isi Content / Link URL Target';
            
            if (qrType === 'whatsapp') {
                contentHint.innerText = 'Format link WhatsApp: https://wa.me/6281234567890?text=Halo';
                if (!qrContent.value) qrContent.value = 'https://wa.me/6281234567890';
            } else if (qrType === 'website' || qrType === 'pdf') {
                contentHint.innerText = 'Format URL web: https://domain.com/menu.pdf';
            } else {
                contentHint.innerText = 'Akan di-scan langsung oleh kamera HP.';
            }
        }
    }

    function buildWifiString() {
        const qrType = document.getElementById('qr_type').value;
        if (qrType !== 'wifi') return;

        const ssid = document.getElementById('wifi_ssid').value.trim();
        const encType = document.getElementById('wifi_type').value;
        const pass = document.getElementById('wifi_password').value;
        const passGroup = document.getElementById('wifi-password-group');

        if (encType === 'nopass') {
            passGroup.style.display = 'none';
        } else {
            passGroup.style.display = 'block';
        }

        if (!ssid) {
            document.getElementById('qr_content').value = '';
            return;
        }

        let wifiStr = '';
        if (encType === 'nopass') {
            wifiStr = `WIFI:S:${ssid};T:nopass;;`;
        } else {
            wifiStr = `WIFI:S:${ssid};T:${encType};P:${pass};;`;
        }

        document.getElementById('qr_content').value = wifiStr;
    }

    function parseWifiString(wifiStr) {
        if (!wifiStr || !wifiStr.startsWith('WIFI:')) return null;
        try {
            const ssidMatch = wifiStr.match(/S:([^;]+)/);
            const typeMatch = wifiStr.match(/T:([^;]+)/);
            const passMatch = wifiStr.match(/P:([^;]+)/);

            return {
                ssid: ssidMatch ? ssidMatch[1] : '',
                type: typeMatch ? typeMatch[1] : 'WPA',
                password: passMatch ? passMatch[1] : ''
            };
        } catch(e) {
            return null;
        }
    }

    function editQr(qr) {
        document.getElementById('form-title').innerText = '✏️ Edit QR Code: ' + qr.title;
        document.getElementById('qr-form').action = '/admin/qr-codes/' + qr.id;
        document.getElementById('method-field').innerHTML = '<input type="hidden" name="_method" value="PUT">';
        
        document.getElementById('qr_title').value = qr.title;
        document.getElementById('qr_type').value = qr.type;
        document.getElementById('qr_content').value = qr.content;

        toggleQrTypeForm();

        if (qr.type === 'wifi') {
            const parsed = parseWifiString(qr.content);
            if (parsed) {
                document.getElementById('wifi_ssid').value = parsed.ssid;
                document.getElementById('wifi_type').value = parsed.type;
                document.getElementById('wifi_password').value = parsed.password;
            } else {
                document.getElementById('wifi_ssid').value = qr.content.replace('WIFI:S:', '').split(';')[0] || '';
            }
            buildWifiString();
        }

        document.getElementById('btn-submit-qr').innerText = '💾 Perbarui QR Code';
        document.getElementById('btn-cancel-edit').style.display = 'block';
    }

    function resetQrForm() {
        document.getElementById('form-title').innerText = '+ Generate QR Code Baru';
        document.getElementById('qr-form').action = "{{ route('admin.qr.store') }}";
        document.getElementById('method-field').innerHTML = '';
        
        document.getElementById('qr-form').reset();
        toggleQrTypeForm();

        document.getElementById('btn-submit-qr').innerText = '⚡ Generate QR';
        document.getElementById('btn-cancel-edit').style.display = 'none';
    }

    // Run on page load
    document.addEventListener('DOMContentLoaded', () => {
        toggleQrTypeForm();
    });
</script>
@endsection
