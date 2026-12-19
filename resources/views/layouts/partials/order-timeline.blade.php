@if($histories->count() > 0)
    <div class="ps-2">
        @foreach($histories as $hist)
            <div class="d-flex gap-3 position-relative {{ !$loop->last ? 'pb-3 mb-3 border-bottom' : '' }}" style="border-color: #FEE2E2 !important;">
                <!-- Timestamp Column (No awkward wrapping) -->
                <div class="flex-shrink-0 text-muted small" style="width: 135px; white-space: nowrap;">
                    <div class="fw-semibold text-dark">{{ $hist->created_at->format('d M Y') }}</div>
                    <div style="font-size: 0.78rem;"><i class="bi bi-clock me-1 text-danger"></i>{{ $hist->created_at->format('H:i') }} WIB</div>
                </div>

                <!-- Vertical Indicator Dot -->
                <div class="d-flex flex-column align-items-center pt-1 flex-shrink-0">
                    <span class="rounded-circle d-inline-block" style="width: 10px; height: 10px; background-color: {{ $loop->first ? '#D32F2F' : '#FCA5A5' }};"></span>
                    @if(!$loop->last)
                        <span class="flex-grow-1 mt-1" style="width: 2px; background-color: #FEE2E2;"></span>
                    @endif
                </div>

                <!-- Status Badge & Clean Aligned Note -->
                <div class="flex-grow-1 min-w-0">
                    <span class="badge rounded-pill px-3 py-1 mb-1 fw-semibold" style="background: #FEF2F2; color: #B71C1C; border: 1px solid #FECACA; font-size: 0.76rem;">
                        {{ $hist->new_status }}
                    </span>
                    <p class="mb-0 text-secondary small" style="line-height: 1.5;">
                        {{ $hist->note }}
                    </p>
                </div>
            </div>
        @endforeach
    </div>
@else
    <p class="text-muted small mb-0">Belum ada riwayat perubahan status.</p>
@endif
