@extends('layouts.app')

@section('title', 'Trip Management')

@section('content')
    <div class="space-y-5">
        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-semibold text-gray-900">Manajemen Perjalanan</h1>
                <p class="text-sm text-gray-500 mt-1">Kelola semua perjalanan dinas kendaraan</p>
            </div>
        </div>

        {{-- Card --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table id="tripsTable" class=" text-sm">
                    <thead>
                        <tr>
                            <th class="th-mini text-center w-[60px]">No</th>
                            <th class="th-mini w-[22%]">Perjalanan</th>
                            <th class="th-mini w-[22%]">Tujuan</th>
                            <th class="th-mini w-[20%]">Kendaraan</th>
                            <th class="th-mini w-[14%]">Berangkat</th>
                            <th class="th-mini w-[12%]">Tahap</th>
                            <th class="th-mini text-right w-[10%]">Aksi</th>
                        </tr>
                    </thead>


                    <tbody class="divide-y divide-gray-100">
                        @foreach ($trips as $trip)
                            @php
                                $stage = strtolower($trip->current_stage ?? 'pending');

                                // label + warna badge (lebih konsisten & kalem)
                                [$label, $badgeClass] = match ($stage) {
                                    'pending' => ['Pending', 'badge-gray'],
                                    'departed' => ['Berangkat', 'badge-indigo'],
                                    'arrived_destination' => ['Sampai Tujuan', 'badge-emerald'],
                                    'arrived_office' => ['Sampai Kantor', 'badge-emerald'],
                                    'canceled' => ['Dibatalkan', 'badge-rose'],
                                    default => [ucwords(str_replace('_', ' ', $stage)), 'badge-gray'],
                                };
                            @endphp

                            <tr class="row-soft">
                                {{-- NO --}}
                                <td class="td-mini text-center text-gray-500">
                                    {{ $loop->iteration }}
                                </td>

                                {{-- NAMA PERJALANAN --}}
                                <td class="td-mini">
                                    <div class="min-w-0">
                                        <div class="font-medium text-gray-900 truncate">
                                            {{ $trip->name }}
                                        </div>
                                        <div class="text-xs text-gray-500 truncate">
                                            #{{ $trip->id }}
                                        </div>
                                    </div>
                                </td>

                                {{-- TUJUAN --}}
                                <td class="td-mini text-gray-600">
                                    <span class="block truncate max-w-[320px]">
                                        {{ $trip->travel_destination }}
                                    </span>
                                </td>
                                {{-- KENDARAAN --}}
                                <td class="td-mini">
                                    @if ($trip->car)
                                        <div class="min-w-0">
                                            <div class="font-medium text-gray-900 truncate">
                                                {{ $trip->car->name }}
                                            </div>
                                            <div class="text-xs text-gray-500 truncate">
                                                {{ $trip->car->plate_number }}
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-xs text-gray-400 italic">Tidak ada data kendaraan</span>
                                    @endif
                                </td>

                                {{-- WAKTU BERANGKAT --}}
                                <td class="td-mini text-gray-600 whitespace-nowrap">
                                    @if ($trip->depart_time)
                                        {{ optional($trip->depart_time)->format('d M Y H:i') }}
                                    @else
                                        <span class="text-xs text-gray-400 italic">Belum dijadwalkan</span>
                                    @endif
                                </td>

                                {{-- TAHAP --}}
                                <td class="td-mini">
                                    <span class="badge {{ $badgeClass }}">
                                        {{ $label }}
                                    </span>
                                </td>

                                {{-- AKSI --}}
                                <td class="td-mini">
                                    <div class="flex items-center justify-end gap-2">
                                        <button type="button" class="icon-btn" title="Lihat" data-bs-toggle="modal"
                                            data-bs-target="#modalDetailTrip{{ $trip->id }}">
                                            <i class="fas fa-eye"></i>
                                        </button>

                                        <button type="button" class="icon-btn icon-btn-warn" title="Edit"
                                            data-bs-toggle="modal" data-bs-target="#modalEditTrip{{ $trip->id }}">
                                            <i class="fas fa-pen"></i>
                                        </button>

                                        <button type="button" class="icon-btn icon-btn-danger" title="Hapus"
                                            data-bs-toggle="modal" data-bs-target="#modalDeleteTrip{{ $trip->id }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            @include('trip.modal', ['trip' => $trip])
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
