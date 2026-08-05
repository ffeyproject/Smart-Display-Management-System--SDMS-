@extends('layouts.admin')

@section('title', 'Device TV Manager')

@section('content')
<div class="top-header">
    <div>
        <h2>Device TV Management</h2>
        <p style="color: var(--text-muted); font-size: 0.9rem;">Kelola (CRUD) Smart TV / Android TV, Grup Area, serta Assign Layout & Playlist.</p>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 2.2fr; gap: 1.5rem;">
    <!-- Form Create / Edit Device -->
    <div class="card">
        <h3 id="form-title">+ Registrasi Device TV Baru</h3>
        <form id="device-form" action="{{ route('admin.devices.store') }}" method="POST" style="margin-top: 1rem;">
            @csrf
            <div id="method-field"></div>
            
            <div class="form-group">
                <label>Nama Device / Lokasi TV</label>
                <input type="text" id="device_name" name="device_name" class="form-control" required placeholder="Smart TV Showroom Tekstil Utama">
            </div>
            
            <div class="form-group">
                <label>Kode Pairing TV (Unik)</label>
                <input type="text" id="device_code" name="device_code" class="form-control" required placeholder="TV-LOBBY-01">
            </div>

            <div class="form-group">
                <label>Grup / Area Lokasi</label>
                <select id="device_group_id" name="device_group_id" class="form-control">
                    <option value="">-- Pilih Grup Area --</option>
                    @foreach($groups as $g)
                        <option value="{{ $g->id }}">{{ $g->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Assign Playlist Media</label>
                <select id="playlist_id" name="playlist_id" class="form-control">
                    <option value="">-- Pilih Playlist --</option>
                    @foreach($playlists as $pl)
                        <option value="{{ $pl->id }}">{{ $pl->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Assign Layout Display</label>
                <select id="layout_id" name="layout_id" class="form-control">
                    <option value="">-- Pilih Layout --</option>
                    @foreach($layouts as $ly)
                        <option value="{{ $ly->id }}">{{ $ly->name }}</option>
                    @endforeach
                </select>
            </div>

            <div style="display: flex; gap: 0.5rem;">
                <button type="submit" id="btn-submit-device" class="btn-primary" style="flex: 1; justify-content: center;">+ Simpan Device</button>
                <button type="button" id="btn-cancel-edit" onclick="resetDeviceForm()" class="btn-primary" style="background: rgba(255,255,255,0.1); display: none;">Batal</button>
            </div>
        </form>
    </div>

    <!-- Data Table Devices -->
    <div class="card">
        <h3>Daftar TV / Player Terdaftar</h3>
        <table>
            <thead>
                <tr>
                    <th>Device Name</th>
                    <th>Pairing Code</th>
                    <th>Link Akses Device</th>
                    <th>Grup Area</th>
                    <th>Playlist</th>
                    <th>Status</th>
                    <th>Aksi (CRUD)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($devices as $d)
                    <tr>
                        <td><strong>{{ $d->device_name }}</strong></td>
                        <td><code style="background: rgba(255,255,255,0.1); padding: 0.2rem 0.5rem; border-radius: 4px;">{{ $d->device_code }}</code></td>
                        <td>
                            <a href="{{ route('player.index', ['device_code' => $d->device_code]) }}" target="_blank" onclick="openFullscreenPlayer(this.href); return false;" class="badge" style="background: rgba(59, 130, 246, 0.2); color: #60a5fa; text-decoration: none; display: inline-flex; align-items: center; gap: 0.35rem;" title="Buka Tampilan Player Device">
                                🔗 <code>{{ url('/player?device_code=' . $d->device_code) }}</code> ↗
                            </a>
                        </td>
                        <td>{{ $d->group->name ?? '-' }}</td>
                        <td>{{ $d->playlist->name ?? 'Belum ada' }}</td>
                        <td>
                            @if($d->status === 'online')
                                <span class="badge badge-success">🟢 ONLINE</span>
                            @else
                                <span class="badge badge-danger">🔴 OFFLINE</span>
                            @endif
                        </td>
                        <td>
                            <div style="display: flex; gap: 0.4rem; align-items: center;">
                                <!-- Player Quick Link Button -->
                                <a href="{{ route('player.index', ['device_code' => $d->device_code]) }}" target="_blank" onclick="openFullscreenPlayer(this.href); return false;" class="badge" style="background: rgba(16, 185, 129, 0.2); color: #34d399; text-decoration: none;" title="Buka Player TV">
                                    📺 Player
                                </a>

                                <!-- Edit Button -->
                                <button type="button" class="badge badge-warning" style="border:none; cursor:pointer;" 
                                    onclick="editDevice({{ json_encode($d) }})">
                                    ✏️ Edit
                                </button>

                                <!-- Delete Form -->
                                <form action="{{ route('admin.devices.destroy', $d->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus Device TV ini?')" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="badge badge-danger" style="border:none; cursor:pointer;">🗑️ Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: var(--text-muted);">Belum ada TV yang terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    function editDevice(device) {
        document.getElementById('form-title').innerText = '✏️ Edit Device TV: ' + device.device_name;
        document.getElementById('device-form').action = '/admin/devices/' + device.id;
        document.getElementById('method-field').innerHTML = '<input type="hidden" name="_method" value="PUT">';
        
        document.getElementById('device_name').value = device.device_name;
        document.getElementById('device_code').value = device.device_code;
        document.getElementById('device_group_id').value = device.device_group_id || '';
        document.getElementById('playlist_id').value = device.playlist_id || '';
        document.getElementById('layout_id').value = device.layout_id || '';

        document.getElementById('btn-submit-device').innerText = '💾 Perbarui Device';
        document.getElementById('btn-cancel-edit').style.display = 'block';
    }

    function resetDeviceForm() {
        document.getElementById('form-title').innerText = '+ Registrasi Device TV Baru';
        document.getElementById('device-form').action = "{{ route('admin.devices.store') }}";
        document.getElementById('method-field').innerHTML = '';
        
        document.getElementById('device-form').reset();
        document.getElementById('btn-submit-device').innerText = '+ Simpan Device';
        document.getElementById('btn-cancel-edit').style.display = 'none';
    }
</script>
@endsection
