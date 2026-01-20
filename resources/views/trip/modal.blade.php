{{-- ================= MODAL DETAIL TRIP (UI IMPROVED - BOOTSTRAP ONLY) ================= --}}
<div class="modal fade" id="modalDetailTrip{{ $trip->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">

            @php
                $stage = strtolower($trip->current_stage ?? 'pending');

                // Badge styling (Bootstrap-safe)
                [$stageLabel, $badgeClass] = match ($stage) {
                    'pending' => ['Pending', 'badge-soft-secondary'],
                    'departed' => ['Berangkat', 'badge-soft-primary'],
                    'arrived_destination' => ['Sampai Tujuan', 'badge-soft-success'],
                    'arrived_office' => ['Sampai Kantor', 'badge-soft-success'],
                    'canceled' => ['Dibatalkan', 'badge-soft-danger'],
                    default => [ucwords(str_replace('_', ' ', $stage)), 'badge-soft-secondary'],
                };

                $arrivalPhotoUrl = $trip->arrival_photo ? asset( $trip->arrival_photo) : null;
                $returnPhotoUrl = $trip->return_photo ? asset( $trip->return_photo) : null;

                $requesterName = $trip->user?->name;
                $carName = $trip->car?->name;
                $carPlate = $trip->car?->plate_number;

                // Helper: parse "lat,lon"
                $arrLat = null;
                $arrLon = null;
                if (!empty($trip->location_arrived) && str_contains($trip->location_arrived, ',')) {
                    [$arrLat, $arrLon] = array_map('trim', explode(',', $trip->location_arrived));
                }

                $retLat = null;
                $retLon = null;
                if (!empty($trip->location_return) && str_contains($trip->location_return, ',')) {
                    [$retLat, $retLon] = array_map('trim', explode(',', $trip->location_return));
                }

                $mapArrUrl =
                    $arrLat && $arrLon
                        ? "https://www.openstreetmap.org/?mlat={$arrLat}&mlon={$arrLon}#map=18/{$arrLat}/{$arrLon}"
                        : null;
                $mapRetUrl =
                    $retLat && $retLon
                        ? "https://www.openstreetmap.org/?mlat={$retLat}&mlon={$retLon}#map=18/{$retLat}/{$retLon}"
                        : null;
            @endphp

            {{-- Header --}}
            <div class="modal-header border-0 p-4 pb-2">
                <div class="w-100">
                    <div class="d-flex align-items-start justify-content-between gap-3">
                        <div class="min-w-0">
                            <h5 class="modal-title fw-bold mb-1 text-truncate">
                                Detail Perjalanan <span class="text-muted fw-normal">#{{ $trip->id }}</span>
                            </h5>

                            <div class="d-flex flex-wrap align-items-center gap-2 mt-2">
                                <span class="badge rounded-pill px-3 py-2 {{ $badgeClass }}">
                                    {{ $stageLabel }}
                                </span>

                                <span class="text-muted small">
                                    Diajukan oleh:
                                    @if ($requesterName)
                                        <span class="fw-semibold text-dark">{{ $requesterName }}</span>
                                        <span class="text-muted">(ID: {{ $trip->user_id }})</span>
                                    @else
                                        <span class="fst-italic">ID: {{ $trip->user_id }}</span>
                                    @endif
                                </span>

                                <span class="text-muted small">•</span>

                                <span class="text-muted small">
                                    Kendaraan:
                                    @if ($carName)
                                        <span class="fw-semibold text-dark">{{ $carName }}</span>
                                        <span class="text-muted">({{ $carPlate }})</span>
                                    @else
                                        <span class="fst-italic">ID: {{ $trip->car_id }}</span>
                                    @endif
                                </span>
                            </div>
                        </div>

                        <button type="button" class="btn-close mt-1" data-bs-dismiss="modal"
                            aria-label="Tutup"></button>
                    </div>

                    {{-- Title trip --}}
                    <div class="mt-3 p-3 rounded-4 bg-body-tertiary border">
                        <div class="fw-semibold text-dark">{{ $trip->name ?: '—' }}</div>
                        <div class="text-muted small">Ringkasan informasi perjalanan & bukti dokumentasi</div>
                    </div>
                </div>
            </div>

            {{-- Body --}}
            <div class="modal-body px-4 pb-4 pt-2">
                <div class="row g-3">
                    {{-- Info --}}
                    <div class="col-lg-6">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="text-uppercase small text-muted fw-semibold">Informasi Perjalanan</div>
                                </div>

                                <div class="list-group list-group-flush">
                                    {{-- helper row --}}
                                    @php
                                        $row = function ($label, $value, $rightExtra = null) {
                                            $value = $value ?: '—';
                                            return "
                                            <div class='list-group-item px-0 py-3'>
                                                <div class='d-flex justify-content-between gap-3'>
                                                    <div class='text-muted' style='min-width: 140px'>{$label}</div>
                                                    <div class='text-end'>
                                                        <div class='fw-semibold text-dark' style='word-break: break-word'>{$value}</div>
                                                        " .
                                                ($rightExtra ?: '') .
                                                "
                                                    </div>
                                                </div>
                                            </div>";
                                        };
                                    @endphp

                                    {!! $row('Tujuan', e($trip->travel_destination)) !!}
                                    {!! $row('Penumpang', e($trip->passenger)) !!}
                                    {!! $row('Waktu Berangkat', $trip->depart_time ? e($trip->depart_time->format('d M Y H:i')) : null) !!}

                                    {!! $row(
                                        'Lokasi Tiba',
                                        e($trip->location_arrived_address),
                                        $mapArrUrl
                                            ? "<a class='btn btn-sm btn-outline-primary rounded-pill mt-2' target='_blank' href='{$mapArrUrl}'>Buka Peta ↗</a>"
                                            : "<div class='text-muted small mt-1'>Koordinat belum tersedia</div>",
                                    ) !!}

                                    {!! $row('Waktu Tiba', $trip->arrived_time ? e($trip->arrived_time->format('d M Y H:i')) : null) !!}

                                    {!! $row(
                                        'Lokasi Kembali',
                                        e($trip->location_return_address),
                                        $mapRetUrl
                                            ? "<a class='btn btn-sm btn-outline-primary rounded-pill mt-2' target='_blank' href='{$mapRetUrl}'>Buka Peta ↗</a>"
                                            : "<div class='text-muted small mt-1'>Koordinat belum tersedia</div>",
                                    ) !!}

                                    {!! $row('Waktu Kembali', $trip->return_time ? e($trip->return_time->format('d M Y H:i')) : null) !!}
                                </div>

                                <div class="mt-3 pt-3 border-top">
                                    <div class="text-muted mb-1">Catatan</div>
                                    <div class="text-dark">
                                        {{ $trip->notes ?: 'Tidak ada catatan.' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Photos --}}
                    <div class="col-lg-6">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-4">
                                <div class="text-uppercase small text-muted fw-semibold mb-3">Bukti Perjalanan</div>

                                {{-- Photo block component --}}
                                @php
                                    $photoBlock = function ($title, $url) {
                                        if ($url) {
                                            return "
                                            <div class='mb-4'>
                                                <div class='d-flex align-items-center justify-content-between mb-2'>
                                                    <div class='text-muted small'>{$title}</div>
                                                    <a href='{$url}' target='_blank' class='small text-decoration-none'>Buka ↗</a>
                                                </div>
                                                <a href='{$url}' target='_blank' class='d-block text-decoration-none'>
                                                    <div class='photo-card rounded-4 border overflow-hidden bg-body-tertiary'>
                                                        <img src='{$url}' alt='{$title}' class='w-100 h-100' style='object-fit: cover;'>
                                                    </div>
                                                </a>
                                            </div>";
                                        }

                                        return "
                                        <div class='mb-4'>
                                            <div class='d-flex align-items-center justify-content-between mb-2'>
                                                <div class='text-muted small'>{$title}</div>
                                            </div>
                                            <div class='photo-card rounded-4 border bg-body-tertiary d-flex align-items-center justify-content-center'>
                                                <div class='text-center px-4'>
                                                    <div class='fw-semibold text-muted'>Belum ada foto</div>
                                                    <div class='text-muted small'>Silakan unggah bukti dokumentasi</div>
                                                </div>
                                            </div>
                                        </div>";
                                    };
                                @endphp

                                {!! $photoBlock('Foto Tiba di Tujuan', $arrivalPhotoUrl) !!}
                                {!! $photoBlock('Foto Kembali ke Kantor', $returnPhotoUrl) !!}
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Footer --}}
            <div class="modal-footer border-0 px-4 pb-4 pt-0">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>

        </div>
    </div>
</div>

{{-- Styles (boleh taruh di blade ini atau pindah ke CSS global) --}}
<style>
    .photo-card {
        height: 220px;
    }

    .photo-card img {
        transition: transform .25s ease;
    }

    .photo-card:hover img {
        transform: scale(1.03);
    }

    /* Soft badge styles (Bootstrap-safe) */
    .badge-soft-secondary {
        background: rgba(108, 117, 125, .14);
        color: #6c757d;
    }

    .badge-soft-primary {
        background: rgba(13, 110, 253, .14);
        color: #0d6efd;
    }

    .badge-soft-success {
        background: rgba(25, 135, 84, .14);
        color: #198754;
    }

    .badge-soft-danger {
        background: rgba(220, 53, 69, .14);
        color: #dc3545;
    }

    .badge-soft-emerald {
        background: rgba(16, 185, 129, .14);
        color: rgb(16, 185, 129);
    }
</style>
