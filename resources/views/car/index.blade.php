@extends('layouts.app')

@section('title', 'Car Management')

@section('content')
    <div class="space-y-5">
        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-semibold text-gray-900">Management Kendaraan</h1>
                <p class="text-sm text-gray-500 mt-1">Kelola semua kendaraan</p>
            </div>

            <button
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-blue-600 text-white text-sm font-semibold
                   hover:bg-blue-700 active:bg-blue-800 transition shadow-sm"
                data-bs-toggle="modal" data-bs-target="#modalCreateCar">
                <i class="fas fa-plus text-sm"></i>
                <span>Tambah Kendaraan</span>
            </button>
        </div>

        {{-- Card --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table id="carsTable" class="min-w-full text-sm">
                    <thead>
                        <tr>
                            <th class="th-mini text-center w-[72px]">No</th>
                            <th class="th-mini min-w-[220px]">Nama Kendaraan</th>
                            <th class="th-mini w-[140px]">NUP</th>
                            <th class="th-mini w-[170px]">Nomor Polisi</th>
                            <th class="th-mini w-[140px]">Tipe</th>
                            <th class="th-mini w-[140px]">Status</th>
                            <th class="th-mini text-right w-[140px]">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @foreach ($cars as $car)
                            @php
                                $status = strtolower($car->status ?? '');
                                $statusClass = match ($status) {
                                    'available', 'tersedia' => 'badge-emerald',
                                    'used', 'dipakai' => 'badge-indigo',
                                    'maintenance', 'servis' => 'badge-amber',
                                    'broken', 'rusak' => 'badge-rose',
                                    default => 'badge-gray',
                                };
                            @endphp

                            <tr class="row-soft">
                                {{-- NO --}}
                                <td class="td-mini text-center text-gray-500">
                                    {{ $loop->iteration }}
                                </td>

                                {{-- NAMA --}}
                                <td class="td-mini">
                                    <div class="min-w-0">
                                        <div class="font-medium text-gray-900 truncate">{{ $car->name }}</div>
                                        <div class="text-xs text-gray-500 truncate">ID: {{ $car->id }}</div>
                                    </div>
                                </td>

                                {{-- NUP --}}
                                <td class="td-mini text-gray-600 whitespace-nowrap">
                                    {{ $car->nup ?? '-' }}
                                </td>

                                {{-- PLAT --}}
                                <td class="td-mini text-gray-600 whitespace-nowrap">
                                    {{ $car->plate_number ?? '-' }}
                                </td>

                                {{-- TIPE --}}
                                <td class="td-mini text-gray-600 whitespace-nowrap">
                                    {{ $car->type ?? '-' }}
                                </td>

                                {{-- STATUS --}}
                                <td class="td-mini">
                                    <span class="badge {{ $statusClass }}">
                                        {{ $car->status ?? '-' }}
                                    </span>
                                </td>

                                {{-- AKSI --}}
                                <td class="td-mini">
                                    <div class="flex items-center justify-end gap-2">
                                        <button type="button" class="icon-btn" title="Lihat" data-bs-toggle="modal"
                                            data-bs-target="#modalDetailCar{{ $car->id }}">
                                            <i class="fas fa-eye"></i>
                                        </button>

                                        <button type="button" class="icon-btn icon-btn-warn" title="Edit"
                                            data-bs-toggle="modal" data-bs-target="#modalEditCar{{ $car->id }}">
                                            <i class="fas fa-pen"></i>
                                        </button>

                                        <button type="button" class="icon-btn icon-btn-danger" title="Hapus"
                                            data-bs-toggle="modal" data-bs-target="#modalDeleteCar{{ $car->id }}">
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
