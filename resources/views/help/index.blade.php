@extends('layouts.app')

@section('content')
    <section class="section">

        <!-- HEADER -->
        <div class="section-header">
            <h4>Petunjuk Penggunaan Sistem</h4>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <div class="row g-4">
                    <!-- CARD 1 -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100 rounded-4">
                            <div class="card-body p-4">

                                <h5 class="fw-bold mb-4 text-primary">
                                    Cara Menambah Barang
                                </h5>

                                <div class="d-flex mb-3">
                                    <div class="me-3">
                                        <span class="badge bg-primary rounded-circle p-2">
                                            1
                                        </span>
                                    </div>

                                    <div class="text-muted">
                                        Buka halaman <b>Dashboard</b>, lalu klik tombol
                                        <b>+ Tambah Barang</b> di kanan atas.
                                    </div>
                                </div>

                                <div class="d-flex mb-3">
                                    <div class="me-3">
                                        <span class="badge bg-primary rounded-circle p-2">
                                            2
                                        </span>
                                    </div>

                                    <div class="text-muted">
                                        Unggah foto (opsional) dan isi formulir data barang
                                        seperti nama, kategori, satuan, stok, harga, dan lainnya.
                                    </div>
                                </div>

                                <div class="d-flex">
                                    <div class="me-3">
                                        <span class="badge bg-primary rounded-circle p-2">
                                            3
                                        </span>
                                    </div>

                                    <div class="text-muted">
                                        Klik <b>Simpan Barang</b>.
                                        Barang akan otomatis muncul di dashboard.
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- CARD 2 -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100 rounded-4">
                            <div class="card-body p-4">

                                <h5 class="fw-bold mb-4 text-success">
                                    Cara Update Stok Barang
                                </h5>

                                <div class="d-flex mb-3">
                                    <div class="me-3">
                                        <span class="badge bg-success rounded-circle p-2">
                                            1
                                        </span>
                                    </div>

                                    <div class="text-muted">
                                        Cari barang melalui kolom pencarian
                                        atau filter kategori.
                                    </div>
                                </div>

                                <div class="d-flex mb-3">
                                    <div class="me-3">
                                        <span class="badge bg-success rounded-circle p-2">
                                            2
                                        </span>
                                    </div>

                                    <div class="text-muted">
                                        Klik tombol <b>Edit</b>
                                        pada barang yang dipilih.
                                    </div>
                                </div>

                                <div class="d-flex">
                                    <div class="me-3">
                                        <span class="badge bg-success rounded-circle p-2">
                                            3
                                        </span>
                                    </div>

                                    <div class="text-muted">
                                        Ubah <b>Jumlah Stok</b> sesuai kondisi terbaru,
                                        lalu klik <b>Simpan Barang</b>.
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- CARD 3 -->
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100 rounded-4">
                            <div class="card-body p-4">

                                <h5 class="fw-bold mb-4 text-warning">
                                    Cara Mengelola Kategori
                                </h5>

                                <div class="d-flex mb-3">
                                    <div class="me-3">
                                        <span class="badge bg-warning text-dark rounded-circle p-2">
                                            1
                                        </span>
                                    </div>

                                    <div class="text-muted">
                                        Buka halaman <b>Kategori</b>
                                        melalui navigasi atas.
                                    </div>
                                </div>

                                <div class="d-flex mb-3">
                                    <div class="me-3">
                                        <span class="badge bg-warning text-dark rounded-circle p-2">
                                            2
                                        </span>
                                    </div>

                                    <div class="text-muted">
                                        Tambah, edit, atau hapus kategori
                                        sesuai kebutuhan toko.
                                    </div>
                                </div>

                                <div class="d-flex">
                                    <div class="me-3">
                                        <span class="badge bg-warning text-dark rounded-circle p-2">
                                            3
                                        </span>
                                    </div>

                                    <div class="text-muted">
                                        Menghapus kategori tidak akan menghapus barang,
                                        barang hanya menjadi
                                        tidak berkategori.
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- TIPS -->
                    <div class="col-12">
                        <div class="card border-0 shadow-sm rounded-4 bg-light">
                            <div class="card-body p-4">

                                <div class="d-flex align-items-center gap-2 mb-2">

                                    <i class="fas fa-lightbulb text-warning"></i>

                                    <h5 class="fw-bold mb-0">
                                        Tips
                                    </h5>

                                </div>

                                <p class="text-muted mb-0">
                                    Satuan barang bebas diisi sesuai kebutuhan -- misalnya:
                                    <b>pcs, pack, box, kg, liter</b>, dan lain-lain.
                                </p>

                            </div>
                        </div>
                    </div>

                </div>

                <!-- INFORMASI MAHASISWA -->
                <div class="row mt-4">
                    <h5 class="fw-bold mb-4">
                        Tentang Saya
                    </h5>

                    <div class="table-responsive">
                        <table class="table table-bordered">

                            <tr>
                                <th width="220">Nama</th>
                                <td>Wisam Ahmad Risqi Armana</td>
                            </tr>

                            <tr>
                                <th>NIM</th>
                                <td>2241760056</td>
                            </tr>

                            <tr>
                                <th>Kelas</th>
                                <td>SIB 4B</td>
                            </tr>

                            <tr>
                                <th>Alamat</th>
                                <td>Jl. Dr Sutomo No 60, Kota Blitar, Jawa Timur, Indonesia</td>
                            </tr>

                            <tr>
                                <th>Nomor Telepon</th>
                                <td>+62 812-3164-0399</td>
                            </tr>

                            <tr>
                                <th>Email</th>
                                <td>thomasthamrin11@gmail.com</td>
                            </tr>

                        </table>
                    </div>
                </div>
            </div>

    </section>
@endsection
