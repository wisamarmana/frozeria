@extends('layouts.app')

@section('title')
    | Barang
@endsection

@section('content')
    <section class="section">

        <!-- HEADER -->
        <div class="section-header d-flex justify-content-between align-items-center">

            <div>
                <h1 class="mb-3">
                    Kategori
                </h1>
            </div>

            <div>
                <button class="btn btn-primary shadow-sm" onclick="modalAction(`{{ url('/kategoris/create') }}`)">

                    <i class="fas fa-plus mr-1"></i>
                    Tambah Kategori

                </button>
            </div>

        </div>
        <div class="section-body">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-striped dt-responsive nowrap"
                                id="table_kategoris" style="width:100%">
                                <thead class="thead-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Nama Kategori</th>
                                        <th>Deskripsi</th>
                                        <th>Tanggal Dibuat</th>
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
        var dataKategoris;

        // Inisialisasi saat dokumen siap
        $(document).ready(function() {
            dataKategoris = $('#table_kategoris').DataTable({
                processing: false,
                serverSide: true,
                responsive: true,
                ajax: {
                    url: "{{ url('/kategoris/list') }}",
                    type: "POST",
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
                        data: 'kategori_nama',
                        className: '',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'kategori_deskripsi',
                        className: '',
                        orderable: false,
                        searchable: true
                    },
                    {
                        data: 'created_at',
                        className: '',
                        orderable: true,
                        searchable: false
                    },
                    {
                        data: 'aksi',
                        className: 'text-center',
                        orderable: false,
                        searchable: false,
                        width: '120px'
                    }
                ],
            });

            $(document).on('change', function() {
                dataKategoris.ajax.reload();
            });

        });
    </script>
@endpush
