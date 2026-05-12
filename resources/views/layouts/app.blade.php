<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Frozeria</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @stack('css')
</head>


<body class="bg-light">

    <div class="d-flex">

        <!-- SIDEBAR -->
        <aside class="bg-dark text-white shadow-lg position-fixed top-0 start-0 vh-100" style="width: 260px;">

            <!-- Logo -->
            <div class="p-4 border-bottom border-secondary">

                <div class="d-flex align-items-center gap-2">

                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center"
                        style="width: 45px; height: 45px;">
                        <i class="bi bi-snow text-white"></i>
                    </div>

                    <div>
                        <h4 class="mb-0 fw-bold">FrozeriaStok</h4>
                        <small class="text-light opacity-75">
                            Stock Management
                        </small>
                    </div>

                </div>

            </div>

            <!-- Menu -->
            <div class="p-3">

                <small class="text-secondary text-uppercase fw-semibold">
                    Main Menu
                </small>

                <ul class="nav flex-column mt-3 gap-2">

                    <li class="nav-item">

                        <a href="/"
                            class="nav-link text-white rounded px-3 py-2 d-flex align-items-center gap-2
                        {{ request()->is('/') ? 'bg-primary' : 'hover-menu' }}">
                            <i class="bi bi-grid-fill"></i>
                            Dashboard
                        </a>

                    </li>

                    <li class="nav-item">

                        <a href="{{ route('kategoris.index') }}"
                            class="nav-link text-white rounded px-3 py-2 d-flex align-items-center gap-2
                        {{ request()->routeIs('kategoris.*') ? 'bg-primary' : 'hover-menu' }}">
                            <i class="bi bi-tags-fill"></i>
                            Kategori
                        </a>

                    </li>

                    <li class="nav-item">

                        <a href="{{ route('help') }}"
                            class="nav-link text-white rounded px-3 py-2 d-flex align-items-center gap-2
                        {{ request()->routeIs('help') ? 'bg-primary' : 'hover-menu' }}">
                            <i class="bi bi-question-circle-fill"></i>
                            Bantuan
                        </a>

                    </li>

                </ul>

            </div>

        </aside>

        <!-- MAIN -->
        <main class="flex-grow-1" style="margin-left: 260px;">

            <!-- NAVBAR -->
            <nav class="navbar navbar-expand-lg bg-white shadow-sm px-4 py-3">

                <div class="container-fluid">

                    <div>
                        <h4 class="mb-0 fw-bold">
                            Sistem Stok Frozen Food
                        </h4>

                        <small class="text-muted">
                            Kelola stok frozen food dengan mudah
                        </small>
                    </div>

                    <div class="d-flex align-items-center gap-3">

                        <div class="text-end">

                            <h6 class="mb-0 fw-semibold">
                                Admin
                            </h6>

                            <small class="text-muted">
                                Staff Frozeria
                            </small>

                        </div>

                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 42px; height: 42px;">
                            <i class="bi bi-person-fill"></i>
                        </div>

                    </div>

                </div>

            </nav>

            <!-- CONTENT -->
            <div class="p-4">

                @yield('content')

            </div>

        </main>

    </div>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
        }

        .hover-menu {
            transition: 0.2s;
        }

        .hover-menu:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .pagination {
            margin-bottom: 0 !important;
        }

        .pagination-wrapper nav>div:first-child {
            margin-right: 24px;
        }
    </style>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @stack('js')

</body>

</body>

</html>
