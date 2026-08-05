@extends('layouts.admin')

@section('title', 'Media Manager')

@section('content')
<div class="top-header">
    <div>
        <h2>Media Manager</h2>
        <p style="color: var(--text-muted); font-size: 0.9rem;">Kelola video & gambar untuk playlist TV Signage.</p>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1.5rem;">
    <!-- Form Upload / Edit Media -->
    <div class="card">
        <h3 id="form-title">Upload / Tambah Media</h3>
        <form id="upload-form" action="{{ route('admin.media.store') }}" method="POST" enctype="multipart/form-data" style="margin-top: 1rem;">
            @csrf
            <div id="method-field"></div>

            <div class="form-group">
                <label>Judul Media / Video</label>
                <input type="text" id="media_title" name="title" class="form-control" required placeholder="Contoh: Video Profil PT. Gajah Angkasa Perkasa">
            </div>
            
            <div class="form-group">
                <label>Tipe Media</label>
                <select id="media_type" name="type" class="form-control" required>
                    <option value="video">Video (MP4 / WebM)</option>
                    <option value="image">Gambar (JPG / PNG)</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Durasi Tayang (Detik)</label>
                <input type="number" id="media_duration" name="duration" class="form-control" value="15" min="1" required>
            </div>

            <div class="form-group" style="background: rgba(15, 23, 42, 0.6); padding: 0.85rem; border-radius: 8px; border: 1px dashed var(--card-border);">
                <label style="color: #60a5fa; font-weight: 600;">Opsi 1: Upload Berkas (Kosongkan jika tidak ubah file)</label>
                <input type="file" id="file-input" name="file" class="form-control" accept="video/mp4,video/webm,video/quicktime,image/jpeg,image/png">
                <span style="font-size: 0.75rem; color: var(--text-muted);">Mendukung format MP4, WebM, MOV, PNG, JPG (Maksimal 300MB)</span>
            </div>

            <div class="form-group" style="margin-top: 0.5rem;">
                <label>Opsi 2: Atau Tempelkan Link / URL Video/Gambar</label>
                <input type="url" id="media_url" name="url" class="form-control" placeholder="https://domain.com/video-perusahaan.mp4">
            </div>

            <!-- Upload Progress Bar Component -->
            <div id="progress-container" style="display: none; margin-top: 1rem;">
                <div style="display: flex; justify-content: space-between; font-size: 0.85rem; margin-bottom: 0.35rem;">
                    <span id="progress-status" style="color: #60a5fa;">Mengunggah berkas...</span>
                    <span id="progress-percent" style="font-weight: 700; color: #34d399;">0%</span>
                </div>
                <div style="width: 100%; height: 10px; background: rgba(15, 23, 42, 0.8); border-radius: 999px; overflow: hidden; border: 1px solid var(--card-border);">
                    <div id="progress-bar" style="width: 0%; height: 100%; background: linear-gradient(90deg, #3b82f6, #10b981); transition: width 0.2s ease;"></div>
                </div>
            </div>

            <div style="display: flex; gap: 0.5rem; margin-top: 1rem;">
                <button type="submit" id="btn-submit" class="btn-primary" style="flex: 1; justify-content: center;">+ Simpan Media</button>
                <button type="button" id="btn-cancel-edit" onclick="resetMediaForm()" class="btn-primary" style="background: rgba(255,255,255,0.1); display: none;">Batal</button>
            </div>
        </form>

        <script>
            document.getElementById('upload-form').addEventListener('submit', function (e) {
                const fileInput = document.getElementById('file-input');
                if (fileInput.files.length === 0) return; // Standard submit if URL or text only

                e.preventDefault();
                const formData = new FormData(this);
                const xhr = new XMLHttpRequest();

                const progressContainer = document.getElementById('progress-container');
                const progressBar = document.getElementById('progress-bar');
                const progressPercent = document.getElementById('progress-percent');
                const progressStatus = document.getElementById('progress-status');
                const btnSubmit = document.getElementById('btn-submit');

                progressContainer.style.display = 'block';
                btnSubmit.disabled = true;
                btnSubmit.style.opacity = '0.5';

                xhr.upload.addEventListener('progress', function (evt) {
                    if (evt.lengthComputable) {
                        const percentComplete = Math.round((evt.loaded / evt.total) * 100);
                        progressBar.style.width = percentComplete + '%';
                        progressPercent.innerText = percentComplete + '%';
                        if (percentComplete === 100) {
                            progressStatus.innerText = 'Memproses & menyimpan di server...';
                        }
                    }
                });

                xhr.addEventListener('load', function () {
                    if (xhr.status >= 200 && xhr.status < 400) {
                        window.location.reload();
                    } else {
                        let errMsg = 'Gagal mengunggah berkas (Status: ' + xhr.status + ').';
                        try {
                            const errObj = JSON.parse(xhr.responseText);
                            if (errObj.message) errMsg += '\nDetail: ' + errObj.message;
                            if (errObj.errors) errMsg += '\n' + Object.values(errObj.errors).flat().join('\n');
                        } catch(e) {}
                        alert(errMsg);
                        btnSubmit.disabled = false;
                        btnSubmit.style.opacity = '1';
                        progressContainer.style.display = 'none';
                    }
                });

                xhr.addEventListener('error', function () {
                    alert('Terjadi kesalahan jaringan saat mengunggah.');
                    btnSubmit.disabled = false;
                    btnSubmit.style.opacity = '1';
                });

                xhr.open('POST', this.action, true);
                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                xhr.send(formData);
            });

            function editMedia(media) {
                document.getElementById('form-title').innerText = '✏️ Edit Media: ' + media.title;
                document.getElementById('upload-form').action = '/admin/media/' + media.id;
                document.getElementById('method-field').innerHTML = '<input type="hidden" name="_method" value="PUT">';
                
                document.getElementById('media_title').value = media.title;
                document.getElementById('media_type').value = media.type;
                document.getElementById('media_duration').value = media.duration;
                document.getElementById('media_url').value = media.file_path && media.file_path.startsWith('http') ? media.file_path : '';

                document.getElementById('btn-submit').innerText = '💾 Perbarui Media';
                document.getElementById('btn-cancel-edit').style.display = 'block';
            }

            function resetMediaForm() {
                document.getElementById('form-title').innerText = 'Upload / Tambah Media';
                document.getElementById('upload-form').action = "{{ route('admin.media.store') }}";
                document.getElementById('method-field').innerHTML = '';
                
                document.getElementById('upload-form').reset();
                document.getElementById('btn-submit').innerText = '+ Simpan Media';
                document.getElementById('btn-cancel-edit').style.display = 'none';
            }
        </script>
    </div>

    <!-- Data List Media -->
    <div class="card">
        <h3>Daftar Media Terdaftar</h3>
        <table>
            <thead>
                <tr>
                    <th>Preview</th>
                    <th>Judul</th>
                    <th>Tipe</th>
                    <th>Durasi</th>
                    <th>Aksi (CRUD)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($medias as $m)
                    <tr>
                        <td>
                            <img src="{{ $m->thumbnail }}" style="width: 60px; height: 40px; object-fit: cover; border-radius: 6px;" alt="thumb">
                        </td>
                        <td><strong>{{ $m->title }}</strong></td>
                        <td><span class="badge badge-warning">{{ strtoupper($m->type) }}</span></td>
                        <td>
                            <form action="{{ route('admin.media.update', $m->id) }}" method="POST" style="display: flex; align-items: center; gap: 0.3rem;">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="title" value="{{ $m->title }}">
                                <input type="number" name="duration" value="{{ $m->duration }}" min="1" style="width: 65px; background: rgba(15,23,42,0.8); border: 1px solid var(--card-border); color: #fff; padding: 0.25rem 0.4rem; border-radius: 6px; font-weight: 600;">
                                <span style="font-size: 0.8rem; color: var(--text-muted);">dtk</span>
                                <button type="submit" class="badge badge-success" style="border:none; cursor:pointer; padding: 0.3rem 0.5rem;" title="Simpan Durasi">💾 Simpan</button>
                            </form>
                        </td>
                        <td>
                            <div style="display: flex; gap: 0.4rem; align-items: center;">
                                <button type="button" class="badge badge-warning" style="border:none; cursor:pointer;" 
                                    onclick="editMedia({{ json_encode($m) }})">
                                    ✏️ Edit
                                </button>

                                <form action="{{ route('admin.media.destroy', $m->id) }}" method="POST" onsubmit="return confirm('Hapus media ini?')" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="badge badge-danger" style="border:none; cursor:pointer;">🗑️ Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: var(--text-muted);">Belum ada berkas media.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
