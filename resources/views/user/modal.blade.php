{{-- Modal DETAIL USER --}}
<div class="modal fade" id="modalDetailUser{{ $user->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow">

            {{-- Header --}}
            <div class="modal-header border-0 pb-0">
                <div>
                    <h5 class="modal-title fw-semibold mb-0">Detail Pengguna</h5>
                    <p class="text-muted small mb-0">Informasi lengkap akun</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            {{-- Body --}}
            <div class="modal-body pt-3">
                <div class="d-flex align-items-center gap-3 p-3 rounded-4 bg-light">
                    <img src="{{ $user->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=3b82f6&color=fff' }}"
                        class="rounded-circle shadow-sm" width="64" height="64" alt="{{ $user->name }}" />

                    <div class="flex-grow-1 min-w-0">
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <h6 class="fw-semibold mb-0 text-truncate">{{ $user->name }}</h6>

                            {{-- Role badge --}}
                            @php
                                $role = strtolower($user->role ?? 'user');
                                $roleBadge =
                                    $role === 'admin'
                                        ? 'bg-primary-subtle text-primary'
                                        : 'bg-success-subtle text-success';
                            @endphp
                            <span class="badge rounded-pill px-3 py-2 {{ $roleBadge }}">
                                {{ ucfirst($user->role) }}
                            </span>

                            {{-- Status badge (optional) --}}
                            @if (!empty($user->status))
                                @php
                                    $isActive = $user->status === 'active';
                                    $statusBadge = $isActive
                                        ? 'bg-success-subtle text-success'
                                        : 'bg-danger-subtle text-danger';
                                    $statusText = $isActive ? 'Aktif' : 'Tidak Aktif';
                                @endphp
                                <span class="badge rounded-pill px-3 py-2 {{ $statusBadge }}">
                                    {{ $statusText }}
                                </span>
                            @endif
                        </div>

                        <div class="text-muted small text-truncate mt-1">
                            {{ $user->email }}
                        </div>
                    </div>
                </div>

                {{-- Info grid --}}
                <div class="row g-3 mt-2">
                    <div class="col-md-6">
                        <div class="p-3 rounded-4 border bg-white">
                            <div class="text-muted small">Tanggal Daftar</div>
                            <div class="fw-semibold mt-1">
                                {{ $user->created_at?->format('d M Y H:i') }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 rounded-4 border bg-white">
                            <div class="text-muted small">User ID</div>
                            <div class="fw-semibold mt-1">#{{ $user->id }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">
                    Tutup
                </button>

                <button type="button" class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal"
                    data-bs-target="#modalEditUser{{ $user->id }}" data-bs-dismiss="modal">
                    <i class="fa-solid fa-pen me-2"></i> Edit
                </button>
            </div>

        </div>
    </div>
</div>
{{-- Modal EDIT USER --}}
<div class="modal fade" id="modalEditUser{{ $user->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow">

            <div class="modal-header border-0 pb-0">
                <div>
                    <h5 class="modal-title fw-semibold mb-0">Edit Pengguna</h5>
                    <p class="text-muted small mb-0">Perbarui informasi akun</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('user.update', $user->id) }}" method="POST">
                @csrf

                <div class="modal-body pt-3">
                    {{-- Header card --}}
                    <div class="d-flex align-items-center gap-3 p-3 rounded-4 bg-light mb-3">
                        <img src="{{ $user->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=3b82f6&color=fff' }}"
                            class="rounded-circle shadow-sm" width="56" height="56" alt="{{ $user->name }}" />
                        <div class="min-w-0">
                            <div class="fw-semibold text-truncate">{{ $user->name }}</div>
                            <div class="text-muted small text-truncate">{{ $user->email }}</div>
                        </div>
                    </div>

                    {{-- Form --}}
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small text-muted">Nama</label>
                            <input type="text" name="name" class="form-control form-control-lg rounded-3"
                                value="{{ $user->name }}" autocomplete="off">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small text-muted">Email</label>
                            <input type="email" name="email" class="form-control form-control-lg rounded-3"
                                value="{{ $user->email }}" autocomplete="off">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small text-muted">Role</label>
                            <select name="role" class="form-select form-select-lg rounded-3">
                                <option value="admin" @selected($user->role === 'admin')>Admin</option>
                                <option value="user" @selected($user->role === 'user')>User</option>
                            </select>
                        </div>

                        {{-- kalau kamu punya status, aktifin ini --}}
                        {{-- <div class="col-md-6">
                            <label class="form-label small text-muted">Status</label>
                            <select name="status" class="form-select form-select-lg rounded-3">
                                <option value="active" @selected($user->status === 'active')>Aktif</option>
                                <option value="inactive" @selected($user->status === 'inactive')>Tidak Aktif</option>
                            </select>
                        </div> --}}
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-success rounded-pill px-4">
                        <i class="fa-solid fa-check me-2"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
