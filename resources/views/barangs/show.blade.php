@push('css')
<style>
    .description-text {
        white-space: pre-wrap;
        overflow-wrap: anywhere;
        word-break: break-word;
        line-height: 1.6;
    }
</style>
@endpush

<div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content border-0 shadow">

        <!-- HEADER -->
        <div class="modal-header bg-white">

            <div>
                <h5 class="modal-title fw-bold">
                    Detail Barang
                </h5>
            </div>

            <button type="button" class="btn-close" data-bs-dismiss="modal">
            </button>

        </div>

        <!-- BODY -->
        <div class="modal-body">

            <!-- TOP ACTION -->
            <div class="d-flex justify-content-between align-items-start mb-4">

                <div class="d-flex gap-3">

                    <!-- GAMBAR -->
                    <div class="border rounded bg-light d-flex align-items-center justify-content-center"
                        style="width:110px; height:110px; overflow:hidden;">

                        @if ($barang->barang_gambar)
                            <img src="{{ asset('storage/' . $barang->barang_gambar) }}" class="img-fluid">
                        @else
                            <i class="bi bi-image text-secondary fs-1"></i>
                        @endif

                    </div>

                    <!-- INFO -->
                    <div>

                        <h3 class="fw-bold mb-1">
                            {{ $barang->barang_nama }}
                        </h3>

                        <span class="badge bg-secondary">
                            {{ $barang->kategori->kategori_nama ?? '-' }}
                        </span>

                    </div>

                </div>

                <!-- BUTTON -->
                <div class="d-flex gap-2">

                    <button class="btn btn-outline-primary btn-sm"
                        onclick="modalAction('{{ url('/barangs/' . $barang->id . '/edit') }}')">

                        Edit Barang

                    </button>

                    <button class="btn btn-outline-danger btn-sm"
                        onclick="modalAction('{{ url('/barangs/' . $barang->id . '/confirm') }}')">

                        Hapus

                    </button>

                </div>

            </div>

            <!-- DETAIL GRID -->
            <div class="row g-3">

                <div class="col-md-6">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted d-block">
                            Jumlah Stok
                        </small>

                        <h5 class="fw-bold mb-0">
                            {{ $barang->barang_stok }} {{ $barang->barang_satuan }}
                        </h5>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted d-block">
                            Stok Minimum
                        </small>

                        <h5 class="fw-bold mb-0">
                            {{ $barang->barang_stok_minimum }} {{ $barang->barang_satuan }}
                        </h5>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted d-block">
                            Harga Jual
                        </small>

                        <h5 class="fw-bold mb-0">
                            Rp {{ number_format($barang->barang_harga_jual, 0, ',', '.') }}
                        </h5>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted d-block">
                            Harga Beli
                        </small>

                        <h5 class="fw-bold mb-0">
                            Rp {{ number_format($barang->barang_harga_beli, 0, ',', '.') }}
                        </h5>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted d-block">
                            Berat / Ukuran
                        </small>

                        <h5 class="fw-bold mb-0">
                            {{ $barang->barang_berat_atau_ukuran }}
                        </h5>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="border rounded p-3 h-100">
                        <small class="text-muted d-block">
                            Lokasi Simpan
                        </small>

                        <h5 class="fw-bold mb-0">
                            {{ $barang->barang_lokasi_simpan }}
                        </h5>
                    </div>
                </div>

                <div class="col-12">
                    <div class="border rounded p-3">

                        <small class="text-muted d-block mb-2">
                            Deskripsi
                        </small>

                        <div class="description-text text-start">
                            {{ $barang->barang_deskripsi ?? '-' }}
                        </div>

                    </div>
                </div>

            </div>

        </div>

    </div>
</div>
