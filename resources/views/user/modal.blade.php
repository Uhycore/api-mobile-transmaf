{{-- Modal DETAIL USER --}}
<div class="modal fade" id="modalDetailUser{{ $user->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4">

            <div class="modal-header">
                <h5 class="modal-title">Detail Pengguna</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">

                <div class="text-center mb-4">
                    <img src="{{ $user->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=3b82f6&color=fff' }}"
                        class="rounded-circle mb-3" width="96" height="96" alt="{{ $user->name }}">
                    <h5>{{ $user->name }}</h5>
                    <p class="text-muted mb-1">{{ $user->email }}</p>

                    {{-- Role badge --}}
                    <span class="badge bg-primary me-1">
                        {{ ucfirst($user->role) }}
                    </span>

                    {{-- Status badge (kalau punya kolom status) --}}
                    @if (!empty($user->status))
                        @if ($user->status === 'active')
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-danger">Tidak Aktif</span>
                        @endif
                    @endif
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="border rounded p-3">
                            <small class="text-muted d-block">Tanggal Daftar</small>
                            <div class="fw-semibold">
                                {{ $user->created_at?->format('d M Y H:i') }}
                            </div>
                        </div>
                    </div>


                </div>

            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button class="btn btn-primary" data-bs-toggle="modal"
                    data-bs-target="#modalEditUser{{ $user->id }}" data-bs-dismiss="modal">
                    Edit
                </button>
            </div>

        </div>
    </div>
</div>

{{-- Modal EDIT USER --}}
<div class="modal fade" id="modalEditUser{{ $user->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4">

            <div class="modal-header">
                <h5 class="modal-title">Edit Pengguna</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('user.update', $user->id) }}" method="POST">
                @csrf

                <div class="modal-body">
                    <div class="text-center mb-3">
                        <img src="{{ $user->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=3b82f6&color=fff' }}"
                            class="rounded-circle mb-2" width="80" height="80" alt="{{ $user->name }}">
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Nama</label>
                        <input type="text" name="name" class="form-control" value="{{ $user->name }}">
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ $user->email }}">
                    </div>

                    <div class="row">
                        <div class="col">
                            <label class="form-label">Role</label>
                            <select name="role" class="form-select">
                                <option value="admin" @selected($user->role === 'admin')>Admin</option>
                                <option value="user" @selected($user->role === 'user')>User</option>
                            </select>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>


        </div>
    </div>
</div>
