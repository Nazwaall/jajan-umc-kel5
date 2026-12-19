@extends('layouts.app')

@section('title', 'Edit Produk - ' . $product->product_name)

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card card-custom p-4 p-md-5 border">
                <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                    <div>
                        <h4 class="fw-bold text-dark mb-0">Edit Produk</h4>
                        <small class="text-muted">{{ $product->product_name }}</small>
                    </div>
                    <a href="{{ route('seller.products') }}" class="btn btn-sm btn-outline-secondary rounded-pill">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>

                <form action="{{ route('seller.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Produk <span class="text-danger">*</span></label>
                        <input type="text" name="product_name" class="form-control" value="{{ old('product_name', $product->product_name) }}" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Harga Satuan (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="price" class="form-control" min="0" value="{{ old('price', (int)$product->price) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Jumlah Stok Tersisa <span class="text-danger">*</span></label>
                            <input type="number" name="stock" class="form-control" min="0" value="{{ old('stock', $product->stock) }}" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Kategori Produk <span class="text-danger">*</span></label>
                            <input type="text" name="category" class="form-control" value="{{ old('category', $product->category) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Status Ketersediaan <span class="text-danger">*</span></label>
                            <select name="availability_status" class="form-select" required>
                                <option value="available" {{ $product->availability_status === 'available' ? 'selected' : '' }}>Tersedia (Bisa Dipesan)</option>
                                <option value="unavailable" {{ $product->availability_status === 'unavailable' ? 'selected' : '' }}>Tidak Tersedia / Habis</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Deskripsi Produk</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description', $product->description) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Ganti Foto Produk (Opsional)</label>
                        <input type="file" name="product_photo" class="form-control" accept="image/*">
                        <small class="text-muted">Biarkan kosong jika tidak ingin mengubah foto</small>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('seller.products') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-umc rounded-pill px-4">Perbarui Produk</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
