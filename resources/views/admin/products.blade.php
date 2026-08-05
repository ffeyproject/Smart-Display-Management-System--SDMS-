@extends('layouts.admin')

@section('title', 'Product Showcase')

@section('content')
<div class="top-header">
    <div>
        <h2>Katalog & Produk Display</h2>
        <p style="color: var(--text-muted); font-size: 0.9rem;">Kelola produk, menu, dan harga yang tampil di TV.</p>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1.5rem;">
    <!-- Form Create / Edit Product -->
    <div class="card">
        <h3 id="form-title">+ Tambah Produk Baru</h3>
        <form id="product-form" action="{{ route('admin.products.store') }}" method="POST" style="margin-top: 1rem;">
            @csrf
            <div id="method-field"></div>

            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" id="product_name" name="name" class="form-control" required placeholder="Espresso Single Shot">
            </div>
            
            <div class="form-group">
                <label>Kategori</label>
                <select id="product_category_id" name="category_id" class="form-control">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="form-group">
                <label>Harga Normal (Rp)</label>
                <input type="number" id="product_price" name="price" class="form-control" required placeholder="25000">
            </div>
            
            <div class="form-group">
                <label>Diskon / Potongan (Rp)</label>
                <input type="number" id="product_discount" name="discount" class="form-control" placeholder="0">
            </div>
            
            <div class="form-group">
                <label>URL Foto Produk</label>
                <input type="url" id="product_photo_url" name="photo_url" class="form-control" placeholder="https://images.unsplash.com/...">
            </div>

            <div style="display: flex; gap: 0.5rem;">
                <button type="submit" id="btn-submit-product" class="btn-primary" style="flex: 1; justify-content: center;">+ Simpan Produk</button>
                <button type="button" id="btn-cancel-edit" onclick="resetProductForm()" class="btn-primary" style="background: rgba(255,255,255,0.1); display: none;">Batal</button>
            </div>
        </form>
    </div>

    <!-- Data Table Products -->
    <div class="card">
        <h3>Daftar Produk Display</h3>
        <table>
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Diskon</th>
                    <th>Aksi (CRUD)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $p)
                    <tr>
                        <td>
                            <img src="{{ $p->photo }}" style="width: 45px; height: 45px; object-fit: cover; border-radius: 8px;" alt="p">
                        </td>
                        <td><strong>{{ $p->name }}</strong></td>
                        <td>{{ $p->category->name ?? '-' }}</td>
                        <td>Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                        <td>
                            @if($p->discount > 0)
                                <span class="badge badge-success">-Rp {{ number_format($p->discount, 0, ',', '.') }}</span>
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            <div style="display: flex; gap: 0.4rem; align-items: center;">
                                <button type="button" class="badge badge-warning" style="border:none; cursor:pointer;" 
                                    onclick="editProduct({{ json_encode($p) }})">
                                    ✏️ Edit
                                </button>

                                <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="badge badge-danger" style="border:none; cursor:pointer;">🗑️ Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: var(--text-muted);">Belum ada produk terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    function editProduct(product) {
        document.getElementById('form-title').innerText = '✏️ Edit Produk: ' + product.name;
        document.getElementById('product-form').action = '/admin/products/' + product.id;
        document.getElementById('method-field').innerHTML = '<input type="hidden" name="_method" value="PUT">';
        
        document.getElementById('product_name').value = product.name;
        document.getElementById('product_category_id').value = product.category_id || '';
        document.getElementById('product_price').value = product.price;
        document.getElementById('product_discount').value = product.discount || 0;
        document.getElementById('product_photo_url').value = product.photo || '';

        document.getElementById('btn-submit-product').innerText = '💾 Perbarui Produk';
        document.getElementById('btn-cancel-edit').style.display = 'block';
    }

    function resetProductForm() {
        document.getElementById('form-title').innerText = '+ Tambah Produk Baru';
        document.getElementById('product-form').action = "{{ route('admin.products.store') }}";
        document.getElementById('method-field').innerHTML = '';
        
        document.getElementById('product-form').reset();
        document.getElementById('btn-submit-product').innerText = '+ Simpan Produk';
        document.getElementById('btn-cancel-edit').style.display = 'none';
    }
</script>
@endsection
