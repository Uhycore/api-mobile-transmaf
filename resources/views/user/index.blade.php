@extends('layouts.app')

@section('title', 'Management Kendaraan')

@section('content')
    <div class="space-y-5">
        {{-- Header --}}
        <div class="flex items-start justify-between gap-4">
            <div>
                <h1 class="text-xl font-semibold text-gray-900">Management Kendaraan</h1>
                <p class="text-sm text-gray-500 mt-1">Kelola semua kendaraan</p>
            </div>
        </div>

        {{-- Card --}}
        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
            {{-- Table wrapper --}}
            <div class="overflow-x-auto">
                <table id="usersTable" class="min-w-full text-sm">
                    <thead>
                        <tr>
                            <th class="th-mini text-center w-[72px]">No</th>
                            <th class="th-mini min-w-[240px]">Pengguna</th>
                            <th class="th-mini min-w-[280px]">Email</th>
                            <th class="th-mini w-[140px]">Role</th>
                            <th class="th-mini w-[190px]">Tanggal Daftar</th>
                            <th class="th-mini text-right w-[120px]">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @foreach ($users as $user)
                            @php
                                $role = strtolower($user->role ?? '');
                                $roleClass = match ($role) {
                                    'admin' => 'badge-indigo',
                                    'user' => 'badge-emerald',
                                    default => 'badge-gray',
                                };
                            @endphp

                            <tr class="row-soft">
                                {{-- NO --}}
                                <td class="td-mini text-center text-gray-500">
                                    {{ $loop->iteration }}
                                </td>

                                {{-- PENGGUNA --}}
                                <td class="td-mini">
                                    <div class="flex items-center gap-3">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=3b82f6&color=fff"
                                            alt="{{ $user->name }}" class="h-9 w-9 rounded-full ring-1 ring-gray-200"
                                            loading="lazy">
                                        <div class="min-w-0">
                                            <div class="font-medium text-gray-900 truncate">{{ $user->name }}</div>
                                            <div class="text-xs text-gray-500 truncate">ID: {{ $user->id }}</div>
                                        </div>
                                    </div>
                                </td>

                                {{-- EMAIL --}}
                                <td class="td-mini text-gray-600">
                                    <span class="truncate block max-w-[360px]">{{ $user->email }}</span>
                                </td>

                                {{-- ROLE --}}
                                <td class="td-mini">
                                    <span class="badge {{ $roleClass }}">{{ $user->role ?? '-' }}</span>
                                </td>

                                {{-- TANGGAL --}}
                                <td class="td-mini text-gray-600 whitespace-nowrap">
                                    {{ $user->created_at?->format('d M Y H:i') }}
                                </td>

                                {{-- AKSI --}}
                                <td class="td-mini">
                                    <div class="flex items-center justify-end gap-2">
                                        <button type="button" class="icon-btn" title="Lihat" data-bs-toggle="modal"
                                            data-bs-target="#modalDetailUser{{ $user->id }}">
                                            <i class="fas fa-eye"></i>
                                        </button>

                                        <button type="button" class="icon-btn icon-btn-warn" title="Edit"
                                            data-bs-toggle="modal" data-bs-target="#modalEditUser{{ $user->id }}">
                                            <i class="fas fa-pen"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            @include('user.modal', ['user' => $user])
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
