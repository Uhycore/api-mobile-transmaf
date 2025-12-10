@extends('layouts.app')

@section('title', 'Car Management')

@section('content')
    <div class="space-y-6">
        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Management Kendaraan</h1>
                <p class="text-gray-500 mt-1">Kelola semua kendaraan</p>
            </div>
            <button
                class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors"
                data-bs-toggle="modal" data-bs-target="#modalCreateCar">
                <i class="fas fa-plus"></i>
                <span>Tambah Kendaraan</span>
            </button>
        </div>

        <!-- Filters & Search -->
        {{-- <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <div class="flex flex-col sm:flex-row gap-4">
                <!-- Search -->
                <div class="flex-1 relative">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text" placeholder="Cari pengguna..."
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>
            </div>
        </div> --}}

        <!-- Users Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table id="dataTable" class="table table-striped w-full datatable">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                No
                            </th>
                            <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                Nama Kendaraan</th>
                            <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                NUP</th>
                            <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                Nomor Polisi</th>
                            <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                Tipe</th>
                            <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                Status</th>
                            <th class="text-right px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200">
                        @foreach ($cars as $car)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4">
                                    {{ $loop->iteration }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($car->name) }}&background=3b82f6&color=fff"
                                            alt="{{ $car->name }}" class="w-10 h-10 rounded-full">
                                        <div>
                                            <p class="font-medium text-gray-900">{{ $car->name }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $car->nup }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $car->plate_number }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $car->type }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $car->status }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <button
                                            class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                            title="Lihat" data-bs-toggle="modal"
                                            data-bs-target="#modalDetailCar{{ $car->id }}">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button
                                            class="p-2 text-gray-400 hover:text-yellow-600 hover:bg-yellow-50 rounded-lg transition-colors"
                                            title="Edit" data-bs-toggle="modal"
                                            data-bs-target="#modalEditCar{{ $car->id }}">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button
                                            class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors"
                                            title="Hapus" data-bs-toggle="modal"
                                            data-bs-target="#modalDeleteCar{{ $car->id }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            @include('car.modal', ['car' => $car])
                        @endforeach
                    </tbody>
                </table>
            </div>


        </div>
    </div>
@endsection
