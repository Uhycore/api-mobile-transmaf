<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>

    {{-- Tailwind & Bootstrap --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- ... CSS lain ... --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    {{-- SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- dataTables --}}
    <style>
        /* bungkus datatable biar mirip card yang rapi */
        .dataTables_wrapper {
            padding: 0.75rem 1rem;
            border-radius: 0.75rem;
        }

        .dataTables_wrapper .dt-top,
        .dataTables_wrapper .dt-bottom {
            gap: 0.75rem;
        }

        /* text "Tampilkan X data" */
        .dataTables_length label {
            font-size: 0.875rem;
            color: #6b7280;
            /* gray-500 */
        }

        /* info di kiri bawah */
        .dataTables_info {
            font-size: 0.8rem;
            color: #6b7280;
        }

        /* search label “Cari:” supaya nggak terlalu mepet */
        .dataTables_filter label {
            font-size: 0.875rem;
            color: #6b7280;
        }

        /* hapus garis bawah default link pagination */
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            border: none !important;
            box-shadow: none !important;
        }

        /* hover pagination */
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background-color: #e5e7eb !important;
            /* gray-200 */
            color: #111827 !important;
            /* gray-900 */
        }

        /* current page */
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            border-radius: 9999px;
        }

        /* row hover biar soft (kamu sudah pakai Tailwind, ini hanya backup) */
        table.dataTable tbody tr:hover {
            background-color: #f9fafb;
            /* gray-50 */
        }

        /* ===== Table atoms ===== */
        .th-mini {
            background: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
            padding: .85rem 1.25rem;
            font-size: .70rem;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #6b7280;
            font-weight: 700;
            text-align: left;
            white-space: nowrap;
        }

        .td-mini {
            padding: .75rem 1.25rem;
            vertical-align: middle;
        }

        .row-soft {
            background: #fff;
        }

        .row-soft:hover {
            background: #f9fafb;
        }

        /* ===== Badge ===== */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: .25rem .6rem;
            border-radius: 9999px;
            font-size: .70rem;
            font-weight: 700;
            border: 1px solid transparent;
        }

        .badge-indigo {
            background: #eef2ff;
            color: #4338ca;
            border-color: #e0e7ff;
        }

        .badge-emerald {
            background: #ecfdf5;
            color: #047857;
            border-color: #d1fae5;
        }

        .badge-gray {
            background: #f9fafb;
            color: #374151;
            border-color: #f3f4f6;
        }

        /* ===== Icon buttons ===== */
        .icon-btn {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
            background: #fff;
            color: #6b7280;
            transition: .15s ease;
        }

        .icon-btn:hover {
            background: #f9fafb;
            color: #111827;
            border-color: #d1d5db;
        }

        .icon-btn-warn:hover {
            background: #fffbeb;
            border-color: #fde68a;
            color: #b45309;
        }
    </style>
    {{-- dataTables end --}}
</head>

<body class="bg-gray-100">

    <div class="min-h-screen flex">
        <!-- Sidebar -->
        @include('layouts.sidebar')

        <!-- Main Content -->
        <div class="flex-1 flex flex-col ml-64">
            <!-- Navbar -->
            {{-- @include('layouts.navbar') --}}

            <!-- Page Content -->
            <main class="flex-1 p-6">
                @yield('content')
            </main>
        </div>
    </div>

    {{-- Script Bootstrap --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Toggle Sidebar --}}
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('-translate-x-full');
        }
    </script>

    {{-- SweetAlert2 Toast Setup (DIDEFINISIKAN DULU) --}}
    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
        });
    </script>


    @if (session('success'))
        <script>
            Toast.fire({
                icon: 'success',
                title: @json(session('success'))
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            Toast.fire({
                icon: 'error',
                title: @json(session('error'))
            });
        </script>
    @endif

    @if ($errors->any())
        <script>
            Toast.fire({
                icon: 'error',
                title: @json($errors->first())
            });
        </script>
    @endif


    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

    {{-- Global JS kamu --}}
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const table = document.querySelector("#usersTable");
            if (!table) return; // kalau halaman lain, skip

            new DataTable(table, {
                paging: true,
                searching: true,
                ordering: true,
                pageLength: 10,
                columnDefs: [{
                        orderable: false,
                        searchable: false,
                        targets: [0, 5]
                    },
                    // 0 = No, 5 = Aksi (sesuaikan kolom)
                ],
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    zeroRecords: "Data tidak ditemukan",
                    paginate: {
                        previous: "‹",
                        next: "›",
                    },
                },
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const table = document.querySelector("#carsTable");
            if (!table) return; // kalau halaman lain, skip

            new DataTable(table, {
                paging: true,
                searching: true,
                ordering: true,
                pageLength: 10,
                columnDefs: [{
                        orderable: false,
                        searchable: false,
                        targets: [0, 6]
                    },
                    // 0 = No, 5 = Aksi (sesuaikan kolom)
                ],
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    zeroRecords: "Data tidak ditemukan",
                    paginate: {
                        previous: "‹",
                        next: "›",
                    },
                },
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const table = document.querySelector("#tripsTable");
            if (!table) return; // kalau halaman lain, skip

            new DataTable(table, {
                paging: true,
                searching: true,
                ordering: true,
                pageLength: 10,
                columnDefs: [{
                        orderable: false,
                        searchable: false,
                        targets: [0, 6]
                    },
                    // 0 = No, 5 = Aksi (sesuaikan kolom)
                ],
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    zeroRecords: "Data tidak ditemukan",
                    paginate: {
                        previous: "‹",
                        next: "›",
                    },
                },
            });
        });
    </script>

</body>

</html>
