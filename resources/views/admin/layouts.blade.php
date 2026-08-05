@extends('layouts.admin')

@section('title', 'Layout Manager')

@section('content')
<div class="top-header">
    <div>
        <h2>Layout Manager Display</h2>
        <p style="color: var(--text-muted); font-size: 0.9rem;">Kelola & desain tata letak (layout grid) khusus untuk masing-masing TV Signage.</p>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 2.2fr; gap: 1.5rem;">
    <!-- Form Create / Edit Layout Preset -->
    <div class="card">
        <h3 id="form-title">+ Buat Layout Preset Baru</h3>
        <form id="layout-form" action="{{ route('admin.layouts.store') }}" method="POST" style="margin-top: 1rem;">
            @csrf
            <div id="method-field"></div>

            <div class="form-group">
                <label>Nama Layout</label>
                <input type="text" id="layout_name" name="name" class="form-control" required placeholder="Contoh: Layout Showroom Utama">
            </div>

            <div class="form-group">
                <label>Tipe Preset Grid Layout</label>
                <select id="layout_preset" name="preset" class="form-control" required>
                    <option value="standard">Standard Landscape (Media 70% + Sidebar 30% + Ticker Bawah)</option>
                    <option value="fullscreen">Full Screen Cinema (Media 100% + Floating Ticker & QR)</option>
                    <option value="split_equal">Dual Split (Media 50% + Showcase Produk 50% + Ticker)</option>
                    <option value="portrait">Totem Vertikal 9:16 (Media Atas 60% + Produk 35% + Ticker 5%)</option>
                </select>
            </div>

            <div class="form-group">
                <label>Warna Background Player</label>
                <input type="color" id="layout_background" name="background" class="form-control" value="#090d16" style="height: 42px; padding: 2px; cursor: pointer;">
            </div>

            <div class="form-group" style="background: rgba(15, 23, 42, 0.6); padding: 0.85rem; border-radius: 8px; border: 1px solid var(--card-border);">
                <label style="color: #60a5fa; font-weight: 600; margin-bottom: 0.5rem;">Komponen Layar Aktif (Checklist):</label>
                
                <label style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.4rem; cursor: pointer; font-size: 0.85rem;">
                    <input type="checkbox" id="show_sidebar" name="show_sidebar" value="1" checked>
                    <span>Tampilkan Sidebar Produk & QR</span>
                </label>

                <label style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.4rem; cursor: pointer; font-size: 0.85rem;">
                    <input type="checkbox" id="show_ticker" name="show_ticker" value="1" checked>
                    <span>Tampilkan Running Text Ticker Bawah</span>
                </label>

                <label style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.4rem; cursor: pointer; font-size: 0.85rem;">
                    <input type="checkbox" id="show_products" name="show_products" value="1" checked>
                    <span>Tampilkan Highlight Katalog Produk</span>
                </label>

                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; font-size: 0.85rem;">
                    <input type="checkbox" id="show_qr" name="show_qr" value="1" checked>
                    <span>Tampilkan QR Code Scan Widget</span>
                </label>
            </div>

            <div style="display: flex; gap: 0.5rem; margin-top: 1rem;">
                <button type="submit" id="btn-submit-layout" class="btn-primary" style="flex: 1; justify-content: center;">+ Simpan Layout</button>
                <button type="button" id="btn-cancel-edit" onclick="resetLayoutForm()" class="btn-primary" style="background: rgba(255,255,255,0.1); display: none;">Batal</button>
            </div>
        </form>
    </div>

    <!-- Layout Preset Grid Display -->
    <div class="card">
        <h3>Daftar Desain Layout Terdaftar</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.25rem; margin-top: 1rem;">
            @forelse($layouts as $ly)
                @php
                    $cfg = is_array($ly->json_layout) ? $ly->json_layout : json_decode($ly->json_layout, true) ?? [];
                    $presetType = $cfg['preset'] ?? 'standard';
                @endphp
                <div style="background: rgba(15, 23, 42, 0.75); border: 1px solid var(--card-border); border-radius: 14px; padding: 1.25rem; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 0.75rem;">
                            <div>
                                <h4 style="font-size: 1.05rem; color: #fff;">{{ $ly->name }}</h4>
                                <span style="font-size: 0.75rem; color: var(--text-muted);">Terhubung ke {{ $ly->devices_count ?? 0 }} TV Device</span>
                            </div>
                            <span class="badge badge-warning">{{ strtoupper($presetType) }}</span>
                        </div>

                        <!-- Mini Wireframe Visual Blueprint -->
                        <div style="background: {{ $ly->background ?: '#090d16' }}; border: 1px solid rgba(255,255,255,0.15); border-radius: 8px; padding: 6px; height: 120px; margin-bottom: 1rem; position: relative; overflow: hidden;">
                            @if($presetType === 'fullscreen')
                                <div style="width: 100%; height: 100%; background: rgba(59, 130, 246, 0.25); border: 1px dashed #3b82f6; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; color: #93c5fd;">
                                    🎬 Media 100% Fullscreen
                                </div>
                                <div style="position: absolute; bottom: 10px; left: 10px; right: 10px; background: rgba(245, 158, 11, 0.4); height: 16px; border-radius: 4px; font-size: 0.6rem; color: #fff; display: flex; align-items: center; padding: 0 5px;">📢 Ticker Overlay</div>
                            @elseif($presetType === 'split_equal')
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 4px; height: 90px;">
                                    <div style="background: rgba(59, 130, 246, 0.25); border: 1px dashed #3b82f6; border-radius: 4px; display: flex; align-items: center; justify-content: center; font-size: 0.65rem; color: #93c5fd;">Media 50%</div>
                                    <div style="background: rgba(16, 185, 129, 0.25); border: 1px dashed #10b981; border-radius: 4px; display: flex; align-items: center; justify-content: center; font-size: 0.65rem; color: #6ee7b7;">Katalog 50%</div>
                                </div>
                                <div style="background: rgba(245, 158, 11, 0.4); height: 16px; border-radius: 4px; margin-top: 4px; font-size: 0.6rem; color: #fff; display: flex; align-items: center; padding: 0 5px;">📢 Ticker</div>
                            @elseif($presetType === 'portrait')
                                <div style="display: flex; flex-direction: column; gap: 3px; height: 100%;">
                                    <div style="height: 60%; background: rgba(59, 130, 246, 0.25); border: 1px dashed #3b82f6; border-radius: 4px; display: flex; align-items: center; justify-content: center; font-size: 0.65rem; color: #93c5fd;">Media Top 60%</div>
                                    <div style="height: 25%; background: rgba(16, 185, 129, 0.25); border: 1px dashed #10b981; border-radius: 4px; display: flex; align-items: center; justify-content: center; font-size: 0.6rem; color: #6ee7b7;">Katalog 35%</div>
                                    <div style="height: 15%; background: rgba(245, 158, 11, 0.4); border-radius: 3px; font-size: 0.55rem; color: #fff; display: flex; align-items: center; padding: 0 4px;">📢 Ticker</div>
                                </div>
                            @else
                                <!-- Standard 70:30 -->
                                <div style="display: grid; grid-template-columns: 2.2fr 1fr; gap: 4px; height: 90px;">
                                    <div style="background: rgba(59, 130, 246, 0.25); border: 1px dashed #3b82f6; border-radius: 4px; display: flex; align-items: center; justify-content: center; font-size: 0.65rem; color: #93c5fd;">Media 70%</div>
                                    <div style="background: rgba(16, 185, 129, 0.25); border: 1px dashed #10b981; border-radius: 4px; display: flex; align-items: center; justify-content: center; font-size: 0.65rem; color: #6ee7b7;">Sidebar 30%</div>
                                </div>
                                <div style="background: rgba(245, 158, 11, 0.4); height: 16px; border-radius: 4px; margin-top: 4px; font-size: 0.6rem; color: #fff; display: flex; align-items: center; padding: 0 5px;">📢 Ticker Bawah</div>
                            @endif
                        </div>
                    </div>

                    <div style="display: flex; gap: 0.4rem; justify-content: space-between; align-items: center; pt-2; border-top: 1px solid var(--card-border);">
                        <button type="button" class="badge badge-warning" style="border:none; cursor:pointer; flex: 1; padding: 0.35rem;" 
                            onclick="editLayout({{ json_encode($ly) }})">
                            ✏️ Edit Layout
                        </button>

                        <form action="{{ route('admin.layouts.destroy', $ly->id) }}" method="POST" onsubmit="return confirm('Hapus layout preset ini?')" style="margin: 0; flex: 1;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="badge badge-danger" style="border:none; cursor:pointer; width: 100%; padding: 0.35rem;">🗑️ Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <p style="color: var(--text-muted); text-align: center; grid-column: 1/-1; padding: 2rem 0;">Belum ada layout preset.</p>
            @endforelse
        </div>
    </div>
</div>

<script>
    function editLayout(layout) {
        document.getElementById('form-title').innerText = '✏️ Edit Layout: ' + layout.name;
        document.getElementById('layout-form').action = '/admin/layouts/' + layout.id;
        document.getElementById('method-field').innerHTML = '<input type="hidden" name="_method" value="PUT">';
        
        document.getElementById('layout_name').value = layout.name;
        document.getElementById('layout_background').value = layout.background || '#090d16';

        const cfg = layout.json_layout || {};
        if (cfg.preset) {
            document.getElementById('layout_preset').value = cfg.preset;
        }

        document.getElementById('show_sidebar').checked = cfg.show_sidebar !== false;
        document.getElementById('show_ticker').checked = cfg.show_ticker !== false;
        document.getElementById('show_products').checked = cfg.show_products !== false;
        document.getElementById('show_qr').checked = cfg.show_qr !== false;

        document.getElementById('btn-submit-layout').innerText = '💾 Perbarui Layout';
        document.getElementById('btn-cancel-edit').style.display = 'block';
    }

    function resetLayoutForm() {
        document.getElementById('form-title').innerText = '+ Buat Layout Preset Baru';
        document.getElementById('layout-form').action = "{{ route('admin.layouts.store') }}";
        document.getElementById('method-field').innerHTML = '';
        
        document.getElementById('layout-form').reset();
        document.getElementById('layout_background').value = '#090d16';

        document.getElementById('btn-submit-layout').innerText = '+ Simpan Layout';
        document.getElementById('btn-cancel-edit').style.display = 'none';
    }
</script>
@endsection
