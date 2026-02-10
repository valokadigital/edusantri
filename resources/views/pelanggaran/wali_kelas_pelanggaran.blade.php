@extends('layouts.app')
@section('title', 'Pelanggaran Santri - Wali Kelas')

@section('content')
    <div class="container pt-5"> <!-- Tambah padding top -->
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card shadow-sm">

                    <div class="card-body">
                        <h5 class="fw-bold mb-0">
                            @if ($kelas)
                                Riwayat Pelanggaran Kelas {{ $kelas->nama_kelas }}
                            @else
                                Pelanggaran Santri - Wali Kelas
                            @endif
                        </h5>
                        @if (!$kelas)
                            <div class="alert alert-info text-center py-4">
                                <i class="ti ti-info-circle me-2"></i>
                                Saat ini Anda tidak menjadi wali kelas.
                            </div>
                        @else
                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            @if ($santriPelanggarans->isEmpty())
                                <div class="text-center py-5">
                                    <i class="ti ti-mood-smile fs-1 text-muted mb-3"></i>
                                    <p class="text-muted">Tidak ada pelanggaran di kelas ini.</p>
                                </div>
                            @else
                                <div class="table-responsive mt-3"> <!-- Tambah margin top -->
                                    <table class="table table-hover align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th>No</th>
                                                <th>Santri</th>
                                                <th>Kelas</th>
                                                <th class="text-center">Ringan</th>
                                                <th class="text-center">Sedang</th>
                                                <th class="text-center">Berat</th>
                                                <th>Total Poin</th>
                                                <th class="text-center">Total Surat</th>
                                                <th class="text-center">Status Verifikasi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($santriPelanggarans as $i => $santri)
                                                <tr>
                                                    <td>{{ $i + 1 }}</td>
                                                    <td>{{ $santri->nama_santri }}</td>
                                                    <td>{{ $santri->kelasAktif->nama_kelas ?? '-' }}</td>
                                                    <td class="text-center">
                                                        <span class="badge bg-success rounded-pill">
                                                            {{ $santri->ringan_count }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="badge bg-warning rounded-pill">
                                                            {{ $santri->sedang_count }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="badge bg-danger rounded-pill">
                                                            {{ $santri->berat_count }}
                                                        </span>
                                                    </td>
                                                    @php
                                                        $maxPoin = 100;
                                                        $percentage =
                                                            $santri->total_poin > $maxPoin
                                                                ? 100
                                                                : ($santri->total_poin / $maxPoin) * 100;
                                                        $color = 'success';
                                                        if ($percentage >= 70) {
                                                            $color = 'danger';
                                                        } elseif ($percentage >= 30) {
                                                            $color = 'warning';
                                                        }
                                                    @endphp

                                                    <td>
                                                        <div class="progress" style="height: 20px;">
                                                            <div class="progress-bar bg-{{ $color }}"
                                                                role="progressbar" style="width: {{ $percentage }}%;"
                                                                aria-valuenow="{{ $percentage }}" aria-valuemin="0"
                                                                aria-valuemax="100">
                                                                {{ $santri->total_poin }} Poin
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        @if ($santri->total_surat > 0)
                                                            <span class="badge bg-info rounded-pill">
                                                                {{ $santri->total_surat }}
                                                            </span>
                                                        @else
                                                            <span class="text-muted">0</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="d-flex flex-column gap-1">
                                                            @if ($santri->terverifikasi_count > 0)
                                                                <span
                                                                    class="badge bg-success d-flex align-items-center justify-content-between">
                                                                    <span>Terverifikasi:</span>
                                                                    <span
                                                                        class="badge bg-white text-success rounded-pill ms-2">
                                                                        {{ $santri->terverifikasi_count }}
                                                                    </span>
                                                                </span>
                                                            @endif
                                                            @if ($santri->ditolak_count > 0)
                                                                <span
                                                                    class="badge bg-danger d-flex align-items-center justify-content-between">
                                                                    <span>Ditolak:</span>
                                                                    <span
                                                                        class="badge bg-white text-danger rounded-pill ms-2">
                                                                        {{ $santri->ditolak_count }}
                                                                    </span>
                                                                </span>
                                                            @endif
                                                            @if ($santri->total_surat > 0 && $santri->terverifikasi_count == 0 && $santri->ditolak_count == 0)
                                                                <span class="badge bg-warning">
                                                                    <span>Menunggu Verifikasi:
                                                                        {{ $santri->total_surat }}</span>
                                                                </span>
                                                            @endif
                                                            @if ($santri->total_surat == 0)
                                                                <span class="text-muted">-</span>
                                                            @endif
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
