@if(session('success'))
    <div class="alert alert-red-soft alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2 fs-5 align-middle" style="color: #D32F2F;"></i>
        <strong>Berhasil!</strong> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-red-soft alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2 fs-5 align-middle" style="color: #991B1B;"></i>
        <strong>Perhatian:</strong> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('warning'))
    <div class="alert alert-red-soft alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-exclamation-circle-fill me-2 fs-5 align-middle" style="color: #D32F2F;"></i>
        {{ session('warning') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('info'))
    <div class="alert alert-red-soft alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-info-circle-fill me-2 fs-5 align-middle" style="color: #D32F2F;"></i>
        {{ session('info') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Single-UMKM Conflict Modal Prompt (BR-004 & FR-023) -->
@if(session('conflict_modal'))
    @php $conflict = session('conflict_modal'); @endphp
    <div class="modal fade show d-block" id="conflictModal" tabindex="-1" style="background-color: rgba(127, 29, 29, 0.45);">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                <div class="modal-header text-white border-0" style="background-color: #D32F2F;">
                    <h5 class="modal-title fw-bold"><i class="bi bi-exclamation-triangle me-2"></i> Ganti Keranjang Toko?</h5>
                </div>
                <div class="modal-body p-4 bg-white">
                    <p class="text-secondary mb-3">{{ $conflict['message'] }}</p>
                    <div class="p-3 rounded-3 border" style="background-color: #FEF2F2; border-color: #FECACA !important;">
                        <small class="text-muted d-block">Toko yang baru Anda pilih:</small>
                        <strong style="color: #991B1B;">{{ $conflict['new_umkm_name'] }}</strong>
                    </div>
                    <p class="small text-muted mt-3 mb-0">Apakah Anda ingin mengosongkan keranjang sebelumnya dan menggantinya dengan produk dari toko ini?</p>
                </div>
                <div class="modal-footer border-0 bg-white px-4 pb-4">
                    <a href="{{ route('buyer.cart') }}" class="btn btn-outline-umc rounded-pill px-4">Lihat Keranjang Lama</a>
                    <form action="{{ route('buyer.cart.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $conflict['new_product_id'] }}">
                        <input type="hidden" name="quantity" value="{{ $conflict['new_quantity'] }}">
                        <input type="hidden" name="force_replace" value="1">
                        <button type="submit" class="btn btn-umc rounded-pill px-4">Ganti Keranjang Baru</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endif
