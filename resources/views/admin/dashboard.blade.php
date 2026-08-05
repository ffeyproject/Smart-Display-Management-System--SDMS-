@extends('layouts.admin')

@section('title', 'Dashboard Overview')

@section('content')
<div class="top-header">
    <div>
        <h2>Dashboard Utama</h2>
        <p style="color: var(--text-muted); font-size: 0.9rem;">Monitoring real-time TV Signage & media digital.</p>
    </div>
    <a href="{{ route('player.index') }}" target="_blank" onclick="openFullscreenPlayer(this.href); return false;" class="btn-primary">📺 Buka Player Digital Signage</a>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">📺</div>
        <div>
            <div class="stat-val">{{ $stats['total_devices'] }}</div>
            <div class="stat-lbl">Total Device TV</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(16, 185, 129, 0.2);">🟢</div>
        <div>
            <div class="stat-val" style="color: #34d399;">{{ $stats['online_devices'] }}</div>
            <div class="stat-lbl">TV Online</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(245, 158, 11, 0.2);">🎬</div>
        <div>
            <div class="stat-val">{{ $stats['total_media'] }}</div>
            <div class="stat-lbl">Total Berkas Media</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(139, 92, 246, 0.2);">🛒</div>
        <div>
            <div class="stat-val">{{ $stats['total_products'] }}</div>
            <div class="stat-lbl">Produk Display</div>
        </div>
    </div>
</div>

<div class="card">
    <h3 style="margin-bottom: 1rem;">Status Device Signage Terdaftar</h3>
    <table>
        <thead>
            <tr>
                <th>Nama TV Device</th>
                <th>Kode Pairing</th>
                <th>Grup Area</th>
                <th>Playlist Aktif</th>
                <th>Status Realtime</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recent_devices as $dev)
                <tr>
                    <td><strong>{{ $dev->device_name }}</strong></td>
                    <td><code style="background: rgba(255,255,255,0.1); padding: 0.2rem 0.4rem; border-radius: 4px;">{{ $dev->device_code }}</code></td>
                    <td>{{ $dev->group->name ?? 'Default' }}</td>
                    <td>{{ $dev->playlist->name ?? 'Belum Di-assign' }}</td>
                    <td>
                        @if($dev->status === 'online')
                            <span class="badge badge-success">🟢 Online</span>
                        @else
                            <span class="badge badge-danger">🔴 Offline</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: var(--text-muted);">Belum ada TV yang terhubung.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
