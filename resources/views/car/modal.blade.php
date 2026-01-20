{{-- ================= MODAL CREATE CAR ================= --}}
<div class="modal fade" id="modalCreateCar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow">

            <div class="modal-header border-0 pb-0">
                <div>
                    <h5 class="modal-title fw-semibold mb-0">Tambah Kendaraan Dinas</h5>
                    <p class="text-muted small mb-0">Lengkapi informasi kendaraan</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('car.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="modal-body pt-3">
                    {{-- Header card --}}
                    <div class="p-3 rounded-4 bg-light mb-3 d-flex align-items-center gap-3">
                        <div class="rounded-3 overflow-hidden border bg-white" style="width:72px;height:72px;">
                            <img id="createCarPreview" src="https://placehold.co/144x144?text=CAR" alt="Preview"
                                class="w-100 h-100 object-fit-cover">
                        </div>
                        <div class="min-w-0">
                            <div class="fw-semibold">Foto Kendaraan (opsional)</div>
                            <div class="text-muted small">Format gambar bebas, ukuran disarankan &lt; 2MB</div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small text-muted">NUP</label>
                            <input type="text" name="nup" class="form-control form-control-lg rounded-3"
                                value="{{ old('nup') }}" autocomplete="off">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small text-muted">Nama Kendaraan</label>
                            <input type="text" name="name" class="form-control form-control-lg rounded-3"
                                value="{{ old('name') }}" autocomplete="off">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small text-muted">Nomor Polisi</label>
                            <input type="text" name="plate_number" class="form-control form-control-lg rounded-3"
                                value="{{ old('plate_number') }}" autocomplete="off">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small text-muted">Tipe</label>
                            <input type="text" name="type" class="form-control form-control-lg rounded-3"
                                value="{{ old('type') }}" autocomplete="off">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small text-muted">Status</label>
                            <select name="status" class="form-select form-select-lg rounded-3">
                                <option value="available" @selected(old('status') === 'available')>Tersedia</option>
                                <option value="maintenance" @selected(old('status') === 'maintenance')>Perawatan</option>
                                <option value="booked" @selected(old('status') === 'booked')>Dipakai</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small text-muted">Upload Gambar</label>
                            <input id="createCarImage" type="file" name="image"
                                class="form-control form-control-lg rounded-3" accept="image/*">
                            <div class="text-muted small mt-1">Kosongkan jika tidak ada foto.</div>
                        </div>

                        <div class="col-12">
                            <label class="form-label small text-muted">Deskripsi</label>
                            <textarea name="description" class="form-control rounded-3" rows="3">{{ old('description') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="fa-solid fa-check me-2"></i> Simpan
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

{{-- ================= MODAL DETAIL CAR ================= --}}
<div class="modal fade" id="modalDetailCar{{ $car->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow">

            <div class="modal-header border-0 pb-0">
                <div>
                    <h5 class="modal-title fw-semibold mb-0">Detail Kendaraan</h5>
                    <p class="text-muted small mb-0">Informasi lengkap kendaraan dinas</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body pt-3">
                @php
                    $imageUrl = $car->image_url
                        ? asset('storage/' . $car->image_url)
                        : 'https://placehold.co/400x300?text=CAR';
                    $status = strtolower($car->status ?? '');
                    $statusBadge = match ($status) {
                        'available' => 'bg-success-subtle text-success',
                        'booked' => 'bg-warning-subtle text-warning',
                        'maintenance' => 'bg-danger-subtle text-danger',
                        default => 'bg-secondary-subtle text-secondary',
                    };
                    $statusLabel = match ($status) {
                        'available' => 'Tersedia',
                        'booked' => 'Dipakai',
                        'maintenance' => 'Perawatan',
                        default => ucfirst($car->status ?? '-'),
                    };
                @endphp

                <div class="d-flex gap-3 p-3 rounded-4 bg-light align-items-center">
                    <div class="rounded-3 overflow-hidden border bg-white" style="width:96px;height:72px;">
                        <img src="{{ $imageUrl }}" alt="{{ $car->name }}"
                            class="w-100 h-100 object-fit-cover">
                    </div>

                    <div class="min-w-0 flex-grow-1">
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <h6 class="fw-semibold mb-0 text-truncate">{{ $car->name }}</h6>

                            @if (!empty($car->type))
                                <span class="badge rounded-pill px-3 py-2 bg-primary-subtle text-primary">
                                    {{ $car->type }}
                                </span>
                            @endif

                            <span class="badge rounded-pill px-3 py-2 {{ $statusBadge }}">
                                {{ $statusLabel }}
                            </span>
                        </div>

                        <div class="text-muted small mt-1">
                            {{ $car->plate_number ?? '-' }}
                        </div>
                    </div>
                </div>

                <div class="row g-3 mt-2">
                    <div class="col-md-6">
                        <div class="p-3 rounded-4 border bg-white h-100">
                            <div class="text-muted small">NUP</div>
                            <div class="fw-semibold mt-1">{{ $car->nup ?? '-' }}</div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 rounded-4 border bg-white h-100">
                            <div class="text-muted small">Tanggal Input</div>
                            <div class="fw-semibold mt-1">{{ $car->created_at?->format('d M Y H:i') ?? '-' }}</div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="p-3 rounded-4 border bg-white">
                            <div class="text-muted small mb-1">Deskripsi</div>
                            <div class="text-gray-700">
                                {{ $car->description ?: '-' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">
                    Tutup
                </button>

                <button type="button" class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal"
                    data-bs-target="#modalEditCar{{ $car->id }}" data-bs-dismiss="modal">
                    <i class="fa-solid fa-pen me-2"></i> Edit
                </button>
            </div>

        </div>
    </div>
</div>

{{-- ================= MODAL EDIT CAR ================= --}}
<div class="modal fade" id="modalEditCar{{ $car->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 shadow">

            <div class="modal-header border-0 pb-0">
                <div>
                    <h5 class="modal-title fw-semibold mb-0">Edit Kendaraan</h5>
                    <p class="text-muted small mb-0">Perbarui data kendaraan</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('car.update', $car->id) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="modal-body pt-3">
                    @php
                        $imageUrl = $car->image_url
                            ? asset('storage/' . $car->image_url)
                            : 'https://placehold.co/400x300?text=CAR';
                    @endphp

                    <div class="p-3 rounded-4 bg-light mb-3 d-flex align-items-center gap-3">
                        <div class="rounded-3 overflow-hidden border bg-white" style="width:96px;height:72px;">
                            <img id="editCarPreview{{ $car->id }}" src="{{ $imageUrl }}"
                                alt="{{ $car->name }}" class="w-100 h-100 object-fit-cover">
                        </div>
                        <div class="min-w-0">
                            <div class="fw-semibold">Foto Kendaraan</div>
                            <div class="text-muted small">Upload untuk mengganti foto (opsional).</div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small text-muted">NUP</label>
                            <input type="text" name="nup" class="form-control form-control-lg rounded-3"
                                value="{{ old('nup', $car->nup) }}" autocomplete="off">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small text-muted">Nama Kendaraan</label>
                            <input type="text" name="name" class="form-control form-control-lg rounded-3"
                                value="{{ old('name', $car->name) }}" autocomplete="off">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small text-muted">Nomor Polisi</label>
                            <input type="text" name="plate_number" class="form-control form-control-lg rounded-3"
                                value="{{ old('plate_number', $car->plate_number) }}" autocomplete="off">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small text-muted">Tipe</label>
                            <input type="text" name="type" class="form-control form-control-lg rounded-3"
                                value="{{ old('type', $car->type) }}" autocomplete="off">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small text-muted">Status</label>
                            <select name="status" class="form-select form-select-lg rounded-3">
                                <option value="available" @selected($car->status === 'available')>Tersedia</option>
                                <option value="booked" @selected($car->status === 'booked')>Dipakai</option>
                                <option value="maintenance" @selected($car->status === 'maintenance')>Perawatan</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small text-muted">Upload Gambar</label>
                            <input id="editCarImage{{ $car->id }}" type="file" name="image"
                                class="form-control form-control-lg rounded-3" accept="image/*">
                            <div class="text-muted small mt-1">Kosongkan jika tidak mengubah foto.</div>

                            {{-- Info gambar lama untuk controller --}}
                            <input type="hidden" name="old_image_url" value="{{ $car->image_url }}">
                        </div>

                        <div class="col-12">
                            <label class="form-label small text-muted">Deskripsi</label>
                            <textarea name="description" class="form-control rounded-3" rows="3">{{ old('description', $car->description) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4"
                        data-bs-dismiss="modal">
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

{{-- ================= MODAL DELETE CAR ================= --}}
<div class="modal fade" id="modalDeleteCar{{ $car->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">

            <div class="modal-header border-0 pb-0">
                <div>
                    <h5 class="modal-title fw-semibold mb-0">Hapus Kendaraan</h5>
                    <p class="text-muted small mb-0">Tindakan ini tidak bisa dibatalkan</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('car.destroy', $car->id) }}" method="POST">
                @csrf
                @method('DELETE')

                <div class="modal-body pt-3">
                    <div class="p-3 rounded-4 bg-light border">
                        <div class="fw-semibold text-gray-900">{{ $car->name }}</div>
                        <div class="text-muted small">
                            Plat: {{ $car->plate_number ?? '-' }} • NUP: {{ $car->nup ?? '-' }}
                        </div>
                    </div>

                    <p class="mb-0 mt-3 text-muted">
                        Yakin ingin menghapus kendaraan ini?
                    </p>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4"
                        data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4">
                        <i class="fa-solid fa-trash me-2"></i> Hapus
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
