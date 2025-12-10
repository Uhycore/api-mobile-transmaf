{{-- ================= MODAL CREATE CAR ================= --}}
<div class="modal fade" id="modalCreateCar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4">

            <div class="modal-header">
                <h5 class="modal-title">Tambah Kendaraan Dinas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('car.store') }}" method="POST">
                @csrf

                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">NUP</label>
                            <input type="text" name="nup" class="form-control" value="{{ old('nup') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nama Kendaraan</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nomor Polisi</label>
                            <input type="text" name="plate_number" class="form-control"
                                value="{{ old('plate_number') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tipe</label>
                            <input type="text" name="type" class="form-control" value="{{ old('type') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="available" @selected(old('status') === 'available')>Tersedia</option>
                                <option value="maintenance" @selected(old('status') === 'maintenance')>Perawatan</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">URL Gambar</label>
                            <input type="text" name="image_url" class="form-control" value="{{ old('image_url') }}">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ================= MODAL DETAIL CAR ================= --}}
<div class="modal fade" id="modalDetailCar{{ $car->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4">

            <div class="modal-header">
                <h5 class="modal-title">Detail Kendaraan Dinas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">

                <div class="text-center mb-4">
                    <img src="{{ $car->image_url ?: 'https://ui-avatars.com/api/?name=' . urlencode($car->name) . '&background=3b82f6&color=fff' }}"
                        class="rounded-circle mb-3" width="96" height="96" alt="{{ $car->name }}">

                    <h5 class="mb-0">{{ $car->name }}</h5>
                    <p class="text-muted mb-1">
                        {{ $car->plate_number }}
                    </p>

                    {{-- Badge tipe --}}
                    @if (!empty($car->type))
                        <span class="badge bg-primary me-1">
                            {{ $car->type }}
                        </span>
                    @endif

                    {{-- Badge status --}}
                    @if (!empty($car->status))
                        @if ($car->status === 'available')
                            <span class="badge bg-success">Tersedia</span>
                        @elseif($car->status === 'booked')
                            <span class="badge bg-warning text-dark">Dipakai</span>
                        @elseif($car->status === 'maintenance')
                            <span class="badge bg-danger">Perawatan</span>
                        @else
                            <span class="badge bg-secondary">{{ ucfirst($car->status) }}</span>
                        @endif
                    @endif
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="border rounded p-3 h-100">
                            <small class="text-muted d-block">NUP</small>
                            <div class="fw-semibold">
                                {{ $car->nup ?? '-' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="border rounded p-3 h-100">
                            <small class="text-muted d-block">Tanggal Input</small>
                            <div class="fw-semibold">
                                {{ $car->created_at?->format('d M Y H:i') ?? '-' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="border rounded p-3">
                            <small class="text-muted d-block mb-1">Deskripsi / Keterangan</small>
                            <div>
                                {{ $car->description ?: '-' }}
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button class="btn btn-primary" data-bs-toggle="modal"
                    data-bs-target="#modalEditCar{{ $car->id }}" data-bs-dismiss="modal">
                    Edit
                </button>
            </div>

        </div>
    </div>
</div>

{{-- ================= MODAL EDIT CAR ================= --}}
<div class="modal fade" id="modalEditCar{{ $car->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4">

            <div class="modal-header">
                <h5 class="modal-title">Edit Data Kendaraan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('car.update', $car->id) }}" method="POST">
                @csrf

                <div class="modal-body">
                    <div class="text-center mb-3">
                        <img src="{{ $car->image_url ?: 'https://ui-avatars.com/api/?name=' . urlencode($car->name) . '&background=3b82f6&color=fff' }}"
                            class="rounded-circle mb-2" width="80" height="80" alt="{{ $car->name }}">
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">NUP</label>
                            <input type="text" name="nup" class="form-control"
                                value="{{ old('nup', $car->nup) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nama Kendaraan</label>
                            <input type="text" name="name" class="form-control"
                                value="{{ old('name', $car->name) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nomor Polisi</label>
                            <input type="text" name="plate_number" class="form-control"
                                value="{{ old('plate_number', $car->plate_number) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tipe</label>
                            <input type="text" name="type" class="form-control"
                                value="{{ old('type', $car->type) }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="available" @selected($car->status === 'available')>Tersedia</option>
                                <option value="maintenance" @selected($car->status === 'maintenance')>Perawatan</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">URL Gambar</label>
                            <input type="text" name="image_url" class="form-control"
                                value="{{ old('image_url', $car->image_url) }}">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="description" class="form-control" rows="3">{{ old('description', $car->description) }}</textarea>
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

{{-- ================= MODAL DELETE CAR ================= --}}
<div class="modal fade" id="modalDeleteCar{{ $car->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4">

            <div class="modal-header">
                <h5 class="modal-title">Hapus Kendaraan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('car.destroy', $car->id) }}" method="POST">
                @csrf
                @method('DELETE')

                <div class="modal-body">
                    <p>Yakin ingin menghapus data kendaraan berikut?</p>
                    <ul class="mb-0">
                        <li><strong>{{ $car->name }}</strong> ({{ $car->plate_number }})</li>
                        <li>NUP: {{ $car->nup ?? '-' }}</li>
                    </ul>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </div>
            </form>

        </div>
    </div>
</div>
