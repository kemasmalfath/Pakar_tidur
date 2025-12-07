@extends('layouts.app')

@section('title', 'Riwayat Diagnosa')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-5">
                <div>
                    <h1 class="fw-bold mb-2">
                        <i class="bi bi-clock-history me-2"></i> Riwayat Diagnosa
                    </h1>
                    <p class="text-muted mb-0">Lihat semua diagnosa yang telah Anda lakukan</p>
                </div>
                <a href="{{ route('diagnosa.index') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i> Diagnosa Baru
                </a>
            </div>

            <!-- Alert Component -->
            @include('components.alert')

            <!-- Filter Section -->
            <div class="card card-custom mb-4">
                <div class="card-body">
                    <form method="GET" action="{{ route('diagnosa.history') }}" class="row g-3">
                        <div class="col-md-3">
                            <label for="filter_date" class="form-label">Tanggal</label>
                            <input type="date" class="form-control" id="filter_date" name="date" value="{{ request('date') }}">
                        </div>
                        <div class="col-md-3">
                            <label for="filter_disorder" class="form-label">Hasil</label>
                            <select class="form-select" id="filter_disorder" name="disorder">
                                <option value="">Semua Hasil</option>
                                <option value="Insomnia" {{ request('disorder') == 'Insomnia' ? 'selected' : '' }}>Insomnia</option>
                                <option value="Sleep Apnea" {{ request('disorder') == 'Sleep Apnea' ? 'selected' : '' }}>Sleep Apnea</option>
                                <option value="None" {{ request('disorder') == 'None' ? 'selected' : '' }}>Normal</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="filter_gender" class="form-label">Jenis Kelamin</label>
                            <select class="form-select" id="filter_gender" name="gender">
                                <option value="">Semua</option>
                                <option value="Male" {{ request('gender') == 'Male' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Female" {{ request('gender') == 'Female' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <div class="d-flex gap-2 w-100">
                                <button type="submit" class="btn btn-primary flex-grow-1">
                                    <i class="bi bi-funnel me-2"></i> Filter
                                </button>
                                @if(request()->has('date') || request()->has('disorder') || request()->has('gender'))
                                <a href="{{ route('diagnosa.history') }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-x-circle"></i>
                                </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="card card-custom border-0 bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-subtitle mb-1">Total Diagnosa</h6>
                                    <h2 class="fw-bold mb-0">{{ $diagnosas->total() }}</h2>
                                </div>
                                <i class="bi bi-clipboard-data" style="font-size: 2rem; opacity: 0.8;"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-custom border-0 bg-warning text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-subtitle mb-1">Insomnia</h6>
                                    <h2 class="fw-bold mb-0">{{ $insomniaCount ?? 0 }}</h2>
                                </div>
                                <i class="bi bi-moon" style="font-size: 2rem; opacity: 0.8;"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-custom border-0 bg-danger text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-subtitle mb-1">Sleep Apnea</h6>
                                    <h2 class="fw-bold mb-0">{{ $sleepApneaCount ?? 0 }}</h2>
                                </div>
                                <i class="bi bi-wind" style="font-size: 2rem; opacity: 0.8;"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-custom border-0 bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-subtitle mb-1">Normal</h6>
                                    <h2 class="fw-bold mb-0">{{ $normalCount ?? 0 }}</h2>
                                </div>
                                <i class="bi bi-check-circle" style="font-size: 2rem; opacity: 0.8;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel Riwayat -->
            <div class="card card-custom">
                <div class="card-body p-0">
                    @if($diagnosas->isEmpty())
                        <div class="text-center py-5">
                            <i class="bi bi-clipboard-x" style="font-size: 4rem; color: #6c757d;"></i>
                            <h4 class="mt-3">Belum ada riwayat diagnosa</h4>
                            <p class="text-muted">Mulai dengan membuat diagnosa baru</p>
                            <a href="{{ route('diagnosa.index') }}" class="btn btn-primary mt-2">
                                <i class="bi bi-clipboard-pulse me-2"></i> Mulai Diagnosa Pertama
                            </a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th width="50">#</th>
                                        <th>Nama Pasien</th>
                                        <th>Tanggal</th>
                                        <th>Usia</th>
                                        <th>Jenis Kelamin</th>
                                        <th>Durasi Tidur</th>
                                        <th>Kualitas</th>
                                        <th>Hasil Diagnosa</th>
                                        <th>Confidence</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $counter = ($diagnosas->currentPage() - 1) * $diagnosas->perPage() + 1; @endphp
                                    @foreach($diagnosas as $diagnosa)
                                    <tr>
                                        <td>{{ $counter++ }}</td>
                                        <td class="fw-semibold">{{ $diagnosa->nama_pasien }}</td>
                                        <td>
                                            <small>{{ $diagnosa->created_at->format('d/m/Y') }}</small>
                                            <br>
                                            <small class="text-muted">{{ $diagnosa->created_at->format('H:i') }}</small>
                                        </td>
                                        <td>{{ $diagnosa->age }} tahun</td>
                                        <td>
                                            @if($diagnosa->gender == 'Male')
                                                <span class="badge bg-primary">
                                                    <i class="bi bi-gender-male me-1"></i> Laki-laki
                                                </span>
                                            @else
                                                <span class="badge bg-pink">
                                                    <i class="bi bi-gender-female me-1"></i> Perempuan
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="fw-semibold me-2">{{ $diagnosa->sleep_duration }}j</span>
                                                @php
                                                    $width = min(100, ($diagnosa->sleep_duration / 9) * 100);
                                                    $color = $diagnosa->sleep_duration >= 7 ? 'bg-success' : 
                                                            ($diagnosa->sleep_duration >= 5 ? 'bg-warning' : 'bg-danger');
                                                @endphp
                                                <div class="progress sleep-progress"
                                                     data-sleep-width="{{ $width }}"
                                                     style="width: 60px; height: 6px;">
                                                    <div class="progress-bar {{ $color }}"></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge 
                                                @if($diagnosa->quality_of_sleep >= 8) bg-success
                                                @elseif($diagnosa->quality_of_sleep >= 5) bg-warning
                                                @else bg-danger
                                                @endif">
                                                {{ $diagnosa->quality_of_sleep }}/10
                                            </span>
                                        </td>
                                        <td>
                                            @php
                                                $sleepDisorder = $diagnosa->hasil_prediksi ?? $diagnosa->sleep_disorder;
                                                $badgeColors = [
                                                    'Insomnia' => 'warning',
                                                    'Sleep Apnea' => 'danger',
                                                    'None' => 'success'
                                                ];
                                                $badgeIcons = [
                                                    'Insomnia' => 'bi-moon',
                                                    'Sleep Apnea' => 'bi-wind',
                                                    'None' => 'bi-check-circle'
                                                ];
                                                
                                                if($sleepDisorder && $sleepDisorder != 'NULL') {
                                                    $color = $badgeColors[$sleepDisorder] ?? 'secondary';
                                                    $icon = $badgeIcons[$sleepDisorder] ?? 'bi-question-circle';
                                                    $displayText = $sleepDisorder;
                                                } else {
                                                    $color = 'secondary';
                                                    $icon = 'bi-question-circle';
                                                    $displayText = 'Belum diproses';
                                                }
                                            @endphp
                                            <span class="badge bg-{{ $color }}">
                                                <i class="bi {{ $icon }} me-1"></i> {{ $displayText }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($diagnosa->confidence)
                                                <div class="d-flex align-items-center">
                                                    <div class="progress confidence-progress"
                                                         data-confidence="{{ $diagnosa->confidence * 100 }}"
                                                         style="width: 80px; height: 6px;">
                                                        <div class="progress-bar bg-{{ $color }}"></div>
                                                    </div>
                                                    <small class="ms-2">{{ number_format($diagnosa->confidence * 100, 0) }}%</small>
                                                </div>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <div class="btn-group">
                                                <a href="{{ route('diagnosa.show', $diagnosa->id) }}" 
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-eye"></i> Lihat
                                                </a>
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-danger"
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#deleteModal{{ $diagnosa->id }}">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                            
                                            <!-- Delete Modal -->
                                            <div class="modal fade" id="deleteModal{{ $diagnosa->id }}" tabindex="-1">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Hapus Diagnosa</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p>Apakah Anda yakin ingin menghapus diagnosa untuk <strong>{{ $diagnosa->nama_pasien }}</strong>?</p>
                                                            <p class="text-muted small">Tanggal: {{ $diagnosa->created_at->translatedFormat('d F Y') }}</p>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                            <form action="{{ route('diagnosa.destroy', $diagnosa->id) }}" method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-danger">Hapus</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Pagination & Export -->
            @if($diagnosas->isNotEmpty())
            <div class="d-flex justify-content-between align-items-center mt-4">
                <div>
                    <p class="text-muted mb-0">
                        Menampilkan {{ $diagnosas->firstItem() ?? $diagnosas->count() }} - {{ $diagnosas->lastItem() ?? $diagnosas->count() }} dari {{ $diagnosas->total() ?? $diagnosas->count() }} diagnosa
                    </p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-secondary" onclick="exportToCSV()">
                        <i class="bi bi-download me-2"></i> Export CSV
                    </button>
                    <button class="btn btn-outline-secondary" onclick="window.print()">
                        <i class="bi bi-printer me-2"></i> Cetak
                    </button>
                </div>
            </div>
            
            <!-- Pagination Links -->
            @if($diagnosas->hasPages())
            <div class="d-flex justify-content-center mt-4">
                <nav aria-label="Page navigation">
                    <ul class="pagination">
                        {{-- Previous Page Link --}}
                        @if($diagnosas->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link">&laquo;</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $diagnosas->previousPageUrl() }}" rel="prev">&laquo;</a>
                            </li>
                        @endif

                        {{-- Pagination Elements --}}
                        @for($page = 1; $page <= $diagnosas->lastPage(); $page++)
                            @if($page == $diagnosas->currentPage())
                                <li class="page-item active">
                                    <span class="page-link">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $diagnosas->url($page) }}">{{ $page }}</a>
                                </li>
                            @endif
                        @endfor

                        {{-- Next Page Link --}}
                        @if($diagnosas->hasMorePages())
                            <li class="page-item">
                                <a class="page-link" href="{{ $diagnosas->nextPageUrl() }}" rel="next">&raquo;</a>
                            </li>
                        @else
                            <li class="page-item disabled">
                                <span class="page-link">&raquo;</span>
                            </li>
                        @endif
                    </ul>
                </nav>
            </div>
            @endif
            @endif

            <!-- Chart Section -->
            @if($diagnosas->isNotEmpty() && $diagnosas->total() > 0)
            <div class="card card-custom mt-4">
                <div class="card-body">
                    <h5 class="card-title fw-bold mb-3">Statistik Diagnosa</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <canvas id="disorderChart" height="200"></canvas>
                        </div>
                        <div class="col-md-6">
                            <canvas id="genderChart" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

@php
    // Data untuk CSV
    $csvRows = $diagnosas->values()->map(function($diagnosa, $index) {
        return [
            $index + 1,
            $diagnosa->nama_pasien,
            $diagnosa->gender,
            $diagnosa->age,
            $diagnosa->occupation,
            $diagnosa->sleep_duration,
            $diagnosa->quality_of_sleep,
            $diagnosa->physical_activity,
            $diagnosa->stress_level,
            $diagnosa->bmi_category,
            $diagnosa->blood_pressure,
            $diagnosa->hasil_prediksi ?? $diagnosa->sleep_disorder,
            $diagnosa->confidence ? number_format($diagnosa->confidence * 100, 2) . '%' : '-',
            $diagnosa->created_at->format('d/m/Y H:i')
        ];
    })->toArray();

    // Data untuk chart
    $chartData = [
        'hasData'    => $diagnosas->isNotEmpty() && $diagnosas->total() > 0,
        'insomnia'   => $diagnosas->filter(function($item) {
            $hasil = $item->hasil_prediksi ?? $item->sleep_disorder;
            return $hasil == 'Insomnia';
        })->count(),
        'sleepApnea' => $diagnosas->filter(function($item) {
            $hasil = $item->hasil_prediksi ?? $item->sleep_disorder;
            return $hasil == 'Sleep Apnea';
        })->count(),
        'none'       => $diagnosas->filter(function($item) {
            $hasil = $item->hasil_prediksi ?? $item->sleep_disorder;
            return $hasil == 'None';
        })->count(),
        'male'       => $diagnosas->where('gender', 'Male')->count(),
        'female'     => $diagnosas->where('gender', 'Female')->count(),
    ];
@endphp

{{-- JSON murni untuk di-parse JS, tanpa @json di dalam script JS --}}
<script type="application/json" id="csv-data">
{!! json_encode($csvRows, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
</script>

<script type="application/json" id="chart-data">
{!! json_encode($chartData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
</script>

@push('styles')
<style>
.badge.bg-pink {
    background-color: #e83e8c !important;
    color: white !important;
}
</style>
@endpush

@push('scripts')
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    function getJsonFromScript(id, fallback) {
        const el = document.getElementById(id);
        if (!el) return fallback;
        try {
            return JSON.parse(el.textContent);
        } catch (e) {
            return fallback;
        }
    }

    // ====== EXPORT CSV ======
    function exportToCSV() {
        const csvRows = getJsonFromScript('csv-data', []);
        const csv = [];

        // Header
        csv.push([
            'No', 'Nama', 'Gender', 'Age', 'Occupation', 'Sleep Duration',
            'Quality of Sleep', 'Physical Activity', 'Stress Level',
            'BMI Category', 'Blood Pressure', 'Hasil Prediksi',
            'Confidence', 'Tanggal'
        ]);

        // Data
        csvRows.forEach(row => csv.push(row));

        const csvContent = "data:text/csv;charset=utf-8,\uFEFF" + csv.map(row =>
            row.map(cell => `"${cell}"`).join(",")
        ).join("\n");

        const encodedUri = encodeURI(csvContent);
        const link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", "riwayat_diagnosa_{{ date('Y-m-d_His') }}.csv");
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }

    // ====== INISIALISASI CHART & PROGRESS BAR ======
    document.addEventListener('DOMContentLoaded', function() {
        // Set width progress bar untuk durasi tidur
        document.querySelectorAll('.sleep-progress').forEach(function(el) {
            const bar = el.querySelector('.progress-bar');
            const width = parseFloat(el.dataset.sleepWidth || '0');
            if (bar && !isNaN(width)) {
                const safeWidth = Math.max(0, Math.min(width, 100));
                bar.style.width = safeWidth + '%';
            }
        });

        // Set width progress bar untuk confidence
        document.querySelectorAll('.confidence-progress').forEach(function(el) {
            const bar = el.querySelector('.progress-bar');
            const val = parseFloat(el.dataset.confidence || '0');
            if (bar && !isNaN(val)) {
                const safeVal = Math.max(0, Math.min(val, 100));
                bar.style.width = safeVal + '%';
            }
        });

        const chartData = getJsonFromScript('chart-data', { hasData: false });
        if (!chartData.hasData) return;

        // --- Chart 1: Disorder Distribution ---
        const ctx1 = document.getElementById('disorderChart');
        if (ctx1) {
            new Chart(ctx1, {
                type: 'doughnut',
                data: {
                    labels: ['Insomnia', 'Sleep Apnea', 'None'],
                    datasets: [{
                        data: [
                            chartData.insomnia,
                            chartData.sleepApnea,
                            chartData.none
                        ],
                        backgroundColor: [
                            'rgba(255, 193, 7, 0.8)',
                            'rgba(220, 53, 69, 0.8)',
                            'rgba(25, 135, 84, 0.8)'
                        ],
                        borderColor: [
                            'rgb(255, 193, 7)',
                            'rgb(220, 53, 69)',
                            'rgb(25, 135, 84)'
                        ],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 20,
                                font: { size: 12 }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.raw || 0;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = total > 0
                                        ? Math.round((value / total) * 100)
                                        : 0;
                                    return `${label}: ${value} (${percentage}%)`;
                                }
                            }
                        }
                    }
                }
            });
        }

        // --- Chart 2: Gender Distribution ---
        const ctx2 = document.getElementById('genderChart');
        if (ctx2) {
            new Chart(ctx2, {
                type: 'bar',
                data: {
                    labels: ['Laki-laki', 'Perempuan'],
                    datasets: [{
                        label: 'Jumlah Diagnosa',
                        data: [chartData.male, chartData.female],
                        backgroundColor: [
                            'rgba(13, 110, 253, 0.7)',
                            'rgba(232, 62, 140, 0.7)'
                        ],
                        borderColor: [
                            'rgb(13, 110, 253)',
                            'rgb(232, 62, 140)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1,
                                precision: 0
                            },
                            title: {
                                display: true,
                                text: 'Jumlah'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Jenis Kelamin'
                            }
                        }
                    },
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return `${context.dataset.label}: ${context.raw}`;
                                }
                            }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush
@endsection
