@extends('layouts.app')

@section('title', 'Riwayat Diagnosa')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-5">
                <div>
                    <h1 class="fw-bold mb-2">Riwayat Diagnosa</h1>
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
                            <input type="date" class="form-control" id="filter_date" name="date">
                        </div>
                        <div class="col-md-3">
                            <label for="filter_disorder" class="form-label">Hasil</label>
                            <select class="form-select" id="filter_disorder" name="disorder">
                                <option value="">Semua Hasil</option>
                                <option value="Insomnia">Insomnia</option>
                                <option value="Sleep Apnea">Sleep Apnea</option>
                                <option value="None">Normal</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="filter_gender" class="form-label">Jenis Kelamin</label>
                            <select class="form-select" id="filter_gender" name="gender">
                                <option value="">Semua</option>
                                <option value="Male">Laki-laki</option>
                                <option value="Female">Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-funnel me-2"></i> Filter
                            </button>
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
                                    <h2 class="fw-bold mb-0">{{ $diagnosas->count() }}</h2>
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
                                    <h2 class="fw-bold mb-0">{{ $diagnosas->where('hasil_prediksi', 'Insomnia')->count() }}</h2>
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
                                    <h2 class="fw-bold mb-0">{{ $diagnosas->where('hasil_prediksi', 'Sleep Apnea')->count() }}</h2>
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
                                    <h2 class="fw-bold mb-0">{{ $diagnosas->where('hasil_prediksi', 'None')->count() }}</h2>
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
                            <p class="text-muted">Lakukan diagnosa pertama Anda untuk melihat riwayat di sini.</p>
                            <a href="{{ route('diagnosa.index') }}" class="btn btn-primary">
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
                                        <th>Durasi Tidur</th>
                                        <th>Kualitas</th>
                                        <th>Hasil</th>
                                        <th>Confidence</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($diagnosas as $index => $diagnosa)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($diagnosa->gender == 'Male')
                                                    <i class="bi bi-gender-male text-primary me-2"></i>
                                                @else
                                                    <i class="bi bi-gender-female text-pink me-2"></i>
                                                @endif
                                                <span class="fw-semibold">{{ $diagnosa->nama_pasien }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <small>{{ $diagnosa->created_at->format('d/m/Y') }}</small>
                                            <br>
                                            <small class="text-muted">{{ $diagnosa->created_at->format('H:i') }}</small>
                                        </td>
                                        <td>{{ $diagnosa->age }} tahun</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="fw-semibold me-2">{{ $diagnosa->sleep_duration }}j</span>
                                                <div class="progress" style="width: 60px; height: 6px;">
                                                    @php
                                                        $width = min(100, ($diagnosa->sleep_duration / 9) * 100);
                                                        $color = $diagnosa->sleep_duration >= 7 ? 'bg-success' : 
                                                                ($diagnosa->sleep_duration >= 5 ? 'bg-warning' : 'bg-danger');
                                                    @endphp
                                                    <div class="progress-bar {{ $color }}" style="width: {{ $width }}%"></div>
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
                                                $color = $badgeColors[$diagnosa->hasil_prediksi] ?? 'secondary';
                                                $icon = $badgeIcons[$diagnosa->hasil_prediksi] ?? 'bi-question-circle';
                                            @endphp
                                            <span class="badge bg-{{ $color }}">
                                                <i class="bi {{ $icon }} me-1"></i> {{ $diagnosa->hasil_prediksi }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <small class="me-2">{{ number_format($diagnosa->confidence * 100, 0) }}%</small>
                                                <div class="progress" style="width: 80px; height: 6px;">
                                                    <div class="progress-bar bg-{{ $color }}" 
                                                         style="width: {{ $diagnosa->confidence * 100 }}%"></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            <div class="btn-group">
                                                <a href="{{ route('diagnosa.show', $diagnosa->id) }}" 
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-eye"></i>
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
                                                            <p class="text-muted small">Tanggal: {{ $diagnosa->created_at->format('d F Y') }}</p>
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
                        Menampilkan {{ $diagnosas->count() }} dari {{ $totalDiagnosas ?? $diagnosas->count() }} diagnosa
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
            @endif

            <!-- Chart Section -->
            @if($diagnosas->isNotEmpty())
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

@push('scripts')
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Function untuk export CSV
    function exportToCSV() {
        let csv = [];
        
        // Header
        csv.push(['Nama', 'Gender', 'Age', 'Occupation', 'Sleep Duration', 'Quality of Sleep', 
                  'Physical Activity', 'Stress Level', 'BMI Category', 'Blood Pressure', 
                  'Hasil Prediksi', 'Confidence', 'Tanggal']);
        
        // Data rows
        @foreach($diagnosas as $diagnosa)
        csv.push([
            '{{ $diagnosa->nama_pasien }}',
            '{{ $diagnosa->gender }}',
            '{{ $diagnosa->age }}',
            '{{ $diagnosa->occupation }}',
            '{{ $diagnosa->sleep_duration }}',
            '{{ $diagnosa->quality_of_sleep }}',
            '{{ $diagnosa->physical_activity }}',
            '{{ $diagnosa->stress_level }}',
            '{{ $diagnosa->bmi_category }}',
            '{{ $diagnosa->blood_pressure }}',
            '{{ $diagnosa->hasil_prediksi }}',
            '{{ $diagnosa->confidence }}',
            '{{ $diagnosa->created_at }}'
        ]);
        @endforeach
        
        // Convert ke CSV string
        let csvContent = "data:text/csv;charset=utf-8," + csv.map(row => row.join(",")).join("\n");
        
        // Download
        let encodedUri = encodeURI(csvContent);
        let link = document.createElement("a");
        link.setAttribute("href", encodedUri);
        link.setAttribute("download", "riwayat_diagnosa_{{ date('Y-m-d') }}.csv");
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
    
    // Initialize charts jika ada data
    document.addEventListener('DOMContentLoaded', function() {
        @if($diagnosas->isNotEmpty())
            // Data untuk chart
            const disorders = {
                'Insomnia': {{ $diagnosas->where('hasil_prediksi', 'Insomnia')->count() }},
                'Sleep Apnea': {{ $diagnosas->where('hasil_prediksi', 'Sleep Apnea')->count() }},
                'None': {{ $diagnosas->where('hasil_prediksi', 'None')->count() }}
            };
            
            const genders = {
                'Male': {{ $diagnosas->where('gender', 'Male')->count() }},
                'Female': {{ $diagnosas->where('gender', 'Female')->count() }}
            };
            
            // Chart 1: Disorder Distribution
            const ctx1 = document.getElementById('disorderChart').getContext('2d');
            new Chart(ctx1, {
                type: 'doughnut',
                data: {
                    labels: Object.keys(disorders),
                    datasets: [{
                        data: Object.values(disorders),
                        backgroundColor: [
                            'rgb(255, 193, 7)',    // Insomnia - warning
                            'rgb(220, 53, 69)',    // Sleep Apnea - danger
                            'rgb(25, 135, 84)'     // None - success
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        },
                        title: {
                            display: true,
                            text: 'Distribusi Hasil Diagnosa'
                        }
                    }
                }
            });
            
            // Chart 2: Gender Distribution
            const ctx2 = document.getElementById('genderChart').getContext('2d');
            new Chart(ctx2, {
                type: 'bar',
                data: {
                    labels: Object.keys(genders),
                    datasets: [{
                        label: 'Jumlah Diagnosa',
                        data: Object.values(genders),
                        backgroundColor: [
                            'rgb(13, 110, 253)',   // Male - primary
                            'rgb(232, 62, 140)'    // Female - pink
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    },
                    plugins: {
                        title: {
                            display: true,
                            text: 'Distribusi Berdasarkan Gender'
                        }
                    }
                }
            });
        @endif
    });
</script>
@endpush
@endsection