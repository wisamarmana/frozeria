@extends('layouts.app')

@section('title')
    | Barang
@endsection

@push('css')
    <!-- DataTables Bootstrap 4 CSS -->
    <style>
        .stock-card {
            cursor: pointer;
            transition: all 0.2s ease;
            border: 2px solid transparent !important;
        }

        .stock-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
            border-color: #0d6efd !important;
        }

        .stock-card.active {
            border: 2px solid #0d6efd !important;
            background-color: #eef5ff;
            transform: scale(1.02);
        }
    </style>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
@endpush

@section('content')
    <section class="section">

        <!-- HEADER -->
        <div class="section-header d-flex justify-content-between align-items-center">

            <div>
                <h1 class="mb-3">
                    Dashboard
                </h1>
            </div>

            <div>
                <button class="btn btn-primary shadow-sm" onclick="modalAction(`{{ url('/barangs/create') }}`)">

                    <i class="fas fa-plus mr-1"></i>
                    Tambah Barang

                </button>
            </div>

        </div>

        <div class="row mb-4">

            <div class="col-md-3 mb-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6>Total Barang</h6>
                        <h2>{{ $totalBarangs }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6>Total Kategori</h6>
                        <h2>{{ $totalKategoris }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div id="cardLowStock" class="card shadow-sm border-0 stock-card" style="cursor:pointer;"
                    onclick="toggleStockFilter('low')">

                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">

                            <h6 class="mb-0">
                                Stok Menipis
                            </h6>

                            <i class="fas fa-filter text-primary"></i>

                        </div>

                        <h2>{{ $lowStock }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div id="cardOutStock" class="card shadow-sm border-0 stock-card" style="cursor:pointer;"
                    onclick="toggleStockFilter('out')">

                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">

                            <h6 class="mb-0">
                                Stok Habis
                            </h6>

                            <i class="fas fa-filter text-danger"></i>

                        </div>

                        <h2>{{ $outOfStock }}</h2>
                    </div>
                </div>
            </div>

        </div>
        <div class="section-body">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-striped dt-responsive nowrap"
                                id="table_barangs" style="width:100%">
                                <thead class="thead-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Nama Barang</th>
                                        <th>Kategori</th>
                                        <th>Stok</th>
                                        <th>Satuan</th>
                                        <th>Harga Jual</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- Data dimuat dinamis via DataTables --}}
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="card-footer text-right">
                        {{-- Pagination otomatis oleh DataTables --}}
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div id="myModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true"></div>
@endsection
@push('js')
    <script>
        // Konfigurasi CSRF token untuk Ajax
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Fungsi untuk menampilkan modal dinamis
        function modalAction(url = '') {

            $('#myModal').load(url, function() {

                const modal = new bootstrap.Modal(document.getElementById('myModal'));

                modal.show();

            });

        }

        // Deklarasi variabel global datatable
        var dataBarang;
        let currentStockFilter = '';

        function toggleStockFilter(type) {

            // reset jika klik card yang sama
            if (currentStockFilter === type) {
                currentStockFilter = '';

                $('#cardLowStock').removeClass('active');
                $('#cardOutStock').removeClass('active');

            } else {

                currentStockFilter = type;

                $('.stock-card').removeClass('active');

                if (type === 'low') {
                    $('#cardLowStock').addClass('active');
                }

                if (type === 'out') {
                    $('#cardOutStock').addClass('active');
                }
            }

            dataBarang.ajax.reload();
        }

        // Inisialisasi saat dokumen siap
        $(document).ready(function() {
            dataBarang = $('#table_barangs').DataTable({
                processing: false,
                serverSide: true,
                responsive: true,
                ajax: {
                    url: "{{ url('/barangs/list') }}",
                    type: "POST",
                    data: function(d) {
                        d.kategori_id = $('#filter_kategori').val();
                        d.stock_filter = currentStockFilter;
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        className: 'text-center',
                        orderable: false,
                        searchable: false,
                        width: '40px'
                    },
                    {
                        data: 'barang_nama',
                        className: '',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'kategori',
                        className: '',
                        orderable: false,
                        searchable: true
                    },
                    {
                        data: 'barang_stok',
                        className: '',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'barang_satuan',
                        className: '',
                        orderable: false,
                        searchable: true
                    },
                    {
                        data: 'barang_harga_jual',
                        className: 'text-end',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'aksi',
                        className: 'text-center',
                        orderable: false,
                        searchable: false,
                        width: '120px'
                    }
                ],

                initComplete: function() {

                    $('.dataTables_filter').addClass(
                        'd-flex align-items-center justify-content-end gap-2');

                    $('.dataTables_filter').append(`
                <select id="filter_kategori"
                    class="form-select form-select-sm"
                    style="width:200px">

                    <option value="">Semua Kategori</option>

                    @foreach ($kategoris as $kategori)
                        <option value="{{ $kategori->id }}">
                            {{ $kategori->kategori_nama }}
                        </option>
                    @endforeach

                </select>
            `);

                }
            });

            $(document).on('change', '#filter_kategori', function() {
                dataBarang.ajax.reload();
            });

        });
    </script>
@endpush
