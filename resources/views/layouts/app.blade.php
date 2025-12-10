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
            @include('layouts.navbar')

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

    {{-- FLASH MESSAGE TOAST --}}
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

    {{-- ... konten ... --}}

    {{-- jQuery + Bootstrap JS (kalau belum ada) --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    {{-- DataTables --}}
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

    {{-- Global JS kamu --}}
    <script src="{{ asset('js/app.js') }}"></script>

</body>

</html>
