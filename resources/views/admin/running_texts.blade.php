@extends('layouts.admin')

@section('title', 'Running Text')

@section('content')
<div class="top-header">
    <div>
        <h2>Running Text Ticker</h2>
        <p style="color: var(--text-muted); font-size: 0.9rem;">Kelola pengumuman & berita teks berjalan di bagian bawah TV.</p>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1.5rem;">
    <!-- Form Create / Edit Running Text -->
    <div class="card">
        <h3 id="form-title">+ Tambah Running Text</h3>
        <form id="running-text-form" action="{{ route('admin.running_text.store') }}" method="POST" style="margin-top: 1rem;">
            @csrf
            <div id="method-field"></div>

            <div class="form-group">
                <label>Judul Pengumuman</label>
                <input type="text" id="text_title" name="title" class="form-control" required placeholder="Pengumuman Diskon">
            </div>
            
            <div class="form-group">
                <label>Konten Teks Berjalan</label>
                <textarea id="text_content" name="content" class="form-control" rows="3" required placeholder="Selamat datang di SDMS. Dapatkan promo diskon menarik..."></textarea>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem;">
                <div class="form-group">
                    <label>Warna Teks</label>
                    <input type="color" id="font_color" name="font_color" class="form-control" value="#fbbf24" style="height: 42px; padding: 2px; cursor: pointer;">
                </div>
                <div class="form-group">
                    <label>Warna Background</label>
                    <input type="color" id="background_color" name="background_color" class="form-control" value="#0f172a" style="height: 42px; padding: 2px; cursor: pointer;">
                </div>
            </div>

            <div style="display: flex; gap: 0.5rem; margin-top: 0.5rem;">
                <button type="submit" id="btn-submit-text" class="btn-primary" style="flex: 1; justify-content: center;">+ Simpan Ticker</button>
                <button type="button" id="btn-cancel-edit" onclick="resetRunningTextForm()" class="btn-primary" style="background: rgba(255,255,255,0.1); display: none;">Batal</button>
            </div>
        </form>
    </div>

    <!-- Data List Running Text -->
    <div class="card">
        <h3>Daftar Ticker Berjalan Aktif</h3>
        <div style="margin-top: 1rem;">
            @forelse($texts as $t)
                <div style="background: rgba(15, 23, 42, 0.7); border: 1px solid var(--card-border); border-radius: 12px; padding: 1rem; margin-bottom: 1rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; gap: 1rem; margin-bottom: 0.5rem;">
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <h4 style="font-size: 1.05rem; color: #fff;">{{ $t->title }}</h4>
                            <span class="badge badge-success">AKTIF</span>
                        </div>

                        <div style="display: flex; gap: 0.4rem; align-items: center;">
                            <button type="button" class="badge badge-warning" style="border:none; cursor:pointer; padding: 0.3rem 0.6rem;" 
                                onclick="editRunningText({{ json_encode($t) }})">
                                ✏️ Edit
                            </button>

                            <form action="{{ route('admin.running_text.destroy', $t->id) }}" method="POST" onsubmit="return confirm('Hapus ticker running text ini?')" style="margin: 0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="badge badge-danger" style="border:none; cursor:pointer; padding: 0.3rem 0.6rem;">🗑️ Hapus</button>
                            </form>
                        </div>
                    </div>

                    <div style="background: {{ $t->background_color }}; color: {{ $t->font_color }}; padding: 0.6rem 1rem; border-radius: 8px; font-size: 0.9rem; overflow: hidden; white-space: nowrap; font-weight: 500; border: 1px solid rgba(255,255,255,0.1);">
                        📢 {{ $t->content }}
                    </div>
                </div>
            @empty
                <p style="color: var(--text-muted); text-align: center; padding: 2rem 0;">Belum ada ticker teks berjalan.</p>
            @endforelse
        </div>
    </div>
</div>

<script>
    function editRunningText(text) {
        document.getElementById('form-title').innerText = '✏️ Edit Running Text: ' + text.title;
        document.getElementById('running-text-form').action = '/admin/running-text/' + text.id;
        document.getElementById('method-field').innerHTML = '<input type="hidden" name="_method" value="PUT">';
        
        document.getElementById('text_title').value = text.title;
        document.getElementById('text_content').value = text.content;
        document.getElementById('font_color').value = text.font_color || '#fbbf24';
        document.getElementById('background_color').value = text.background_color || '#0f172a';

        document.getElementById('btn-submit-text').innerText = '💾 Perbarui Ticker';
        document.getElementById('btn-cancel-edit').style.display = 'block';
    }

    function resetRunningTextForm() {
        document.getElementById('form-title').innerText = '+ Tambah Running Text';
        document.getElementById('running-text-form').action = "{{ route('admin.running_text.store') }}";
        document.getElementById('method-field').innerHTML = '';
        
        document.getElementById('running-text-form').reset();
        document.getElementById('font_color').value = '#fbbf24';
        document.getElementById('background_color').value = '#0f172a';

        document.getElementById('btn-submit-text').innerText = '+ Simpan Ticker';
        document.getElementById('btn-cancel-edit').style.display = 'none';
    }
</script>
@endsection
