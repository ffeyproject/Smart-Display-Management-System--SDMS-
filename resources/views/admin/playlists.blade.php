@extends('layouts.admin')

@section('title', 'Playlist Manager')

@section('content')
<div class="top-header">
    <div>
        <h2>Playlist Manager</h2>
        <p style="color: var(--text-muted); font-size: 0.9rem;">Susun gabungan gambar & video untuk diputar berurutan (loop) di TV.</p>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1.5rem;">
    <!-- Form Create / Edit Playlist -->
    <div class="card">
        <h3 id="form-title">+ Buat Playlist Baru</h3>
        <form id="playlist-form" action="{{ route('admin.playlists.store') }}" method="POST" style="margin-top: 1rem;">
            @csrf
            <div id="method-field"></div>

            <div class="form-group">
                <label>Nama Playlist</label>
                <input type="text" id="playlist_name" name="name" class="form-control" required placeholder="Playlist Promosi Pagi">
            </div>
            
            <div class="form-group">
                <label>Deskripsi Singkat</label>
                <input type="text" id="playlist_description" name="description" class="form-control" placeholder="Promosi produk jam 08.00-12.00">
            </div>
            
            <div class="form-group">
                <label>Pilih Media Tayang (Checklist):</label>
                <div style="max-height: 200px; overflow-y: auto; background: rgba(15, 23, 42, 0.6); padding: 0.75rem; border-radius: 8px; border: 1px solid var(--card-border);">
                    @foreach($medias as $m)
                        <label style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem; cursor: pointer; font-size: 0.85rem;">
                            <input type="checkbox" name="media_ids[]" value="{{ $m->id }}" class="media-checkbox">
                            <span>{{ $m->title }} ({{ $m->duration }}d)</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div style="display: flex; gap: 0.5rem;">
                <button type="submit" id="btn-submit-playlist" class="btn-primary" style="flex: 1; justify-content: center;">+ Simpan Playlist</button>
                <button type="button" id="btn-cancel-edit" onclick="resetPlaylistForm()" class="btn-primary" style="background: rgba(255,255,255,0.1); display: none;">Batal</button>
            </div>
        </form>
    </div>

    <!-- Data List Playlists -->
    <div class="card">
        <h3>Daftar Playlist Aktif</h3>
        <div style="margin-top: 1rem;">
            @forelse($playlists as $pl)
                <div style="background: rgba(15, 23, 42, 0.7); border: 1px solid var(--card-border); border-radius: 12px; padding: 1rem; margin-bottom: 1rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 1rem; margin-bottom: 0.5rem;">
                        <div>
                            <h4 style="font-size: 1.1rem; color: #fff; display: inline-block; margin-right: 0.5rem;">{{ $pl->name }}</h4>
                            <span class="badge badge-success">LOOPING ACTIVE</span>
                        </div>
                        
                        <!-- CRUD Actions -->
                        <div style="display: flex; gap: 0.4rem; align-items: center;">
                            <button type="button" class="badge badge-warning" style="border:none; cursor:pointer; padding: 0.3rem 0.6rem;" 
                                onclick="editPlaylist({{ json_encode($pl) }})">
                                ✏️ Edit
                            </button>

                            <form action="{{ route('admin.playlists.destroy', $pl->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus Playlist ini?')" style="margin:0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="badge badge-danger" style="border:none; cursor:pointer; padding: 0.3rem 0.6rem;">🗑️ Hapus</button>
                            </form>
                        </div>
                    </div>

                    <p style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 0.75rem;">{{ $pl->description ?: 'Tidak ada deskripsi' }}</p>
                    
                    <div style="display: flex; gap: 0.5rem; overflow-x: auto; padding-bottom: 0.5rem;">
                        @forelse($pl->items as $item)
                            <div style="background: rgba(30, 41, 59, 0.8); border: 1px solid var(--card-border); border-radius: 6px; padding: 0.5rem; min-width: 130px;">
                                <img src="{{ $item->media->thumbnail ?? '' }}" style="width: 100%; height: 60px; object-fit: cover; border-radius: 4px;" alt="media">
                                <p style="font-size: 0.75rem; margin-top: 0.3rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; color: #cbd5e1;">{{ $item->media->title ?? '-' }}</p>
                            </div>
                        @empty
                            <p style="font-size: 0.8rem; color: var(--text-muted);">Belum ada media di assign ke playlist ini.</p>
                        @endforelse
                    </div>
                </div>
            @empty
                <p style="color: var(--text-muted); text-align: center; padding: 2rem 0;">Belum ada playlist tersimpan.</p>
            @endforelse
        </div>
    </div>
</div>

<script>
    function editPlaylist(playlist) {
        document.getElementById('form-title').innerText = '✏️ Edit Playlist: ' + playlist.name;
        document.getElementById('playlist-form').action = '/admin/playlists/' + playlist.id;
        document.getElementById('method-field').innerHTML = '<input type="hidden" name="_method" value="PUT">';
        
        document.getElementById('playlist_name').value = playlist.name;
        document.getElementById('playlist_description').value = playlist.description || '';

        // Extract assigned media IDs
        const selectedMediaIds = playlist.items ? playlist.items.map(item => item.media_id) : [];

        // Check/uncheck checkboxes
        const checkboxes = document.querySelectorAll('.media-checkbox');
        checkboxes.forEach(cb => {
            cb.checked = selectedMediaIds.includes(parseInt(cb.value));
        });

        document.getElementById('btn-submit-playlist').innerText = '💾 Perbarui Playlist';
        document.getElementById('btn-cancel-edit').style.display = 'block';
    }

    function resetPlaylistForm() {
        document.getElementById('form-title').innerText = '+ Buat Playlist Baru';
        document.getElementById('playlist-form').action = "{{ route('admin.playlists.store') }}";
        document.getElementById('method-field').innerHTML = '';
        
        document.getElementById('playlist-form').reset();
        
        const checkboxes = document.querySelectorAll('.media-checkbox');
        checkboxes.forEach(cb => cb.checked = false);

        document.getElementById('btn-submit-playlist').innerText = '+ Simpan Playlist';
        document.getElementById('btn-cancel-edit').style.display = 'none';
    }
</script>
@endsection
