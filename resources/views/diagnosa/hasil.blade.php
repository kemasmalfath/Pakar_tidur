@extends('layouts.app')

@section('title', 'Hasil Diagnosa Gangguan Tidur')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Header -->
            <div class="text-center mb-5">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <a href="{{ route('diagnosa.index') }}" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left me-2"></i> Kembali
                    </a>
                    <h1 class="fw-bold mb-0">Hasil Diagnosa</h1>
                    <button onclick="window.print()" class="btn btn-outline-secondary">
                        <i class="bi bi-printer me-2"></i> Cetak
                    </button>
                </div>
                <p class="lead text-muted">Hasil analisa gangguan tidur berdasarkan data yang Anda berikan</p>
            </div>

            <!-- Alert Component -->
            @include('components.alert')

            <!-- Card Hasil Utama -->
            <div class="card card-custom border-0 mb-5">
                <div class="card-body p-4 p-md-5">
                    <!-- Info Pasien -->
                    <div class="row mb-5">
                        <div class="col-md-6">
                            <h5 class="fw-bold mb-3">
                                <i class="bi bi-person-badge me-2"></i> Informasi Pasien
                            </h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td width="40%" class="text-muted">Nama</td>
                                    <td><strong>{{ $diagnosa->nama_pasien }}</strong></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Jenis Kelamin</td>
                                    <td>
                                        @if($diagnosa->gender == 'Male')
                                            <span class="badge bg-primary">
                                                <i class="bi bi-gender-male me-1"></i> Laki-laki
                                            </span>
                                        @else
                                            <span class="badge bg-pink" style="background-color: #e83e8c;">
                                                <i class="bi bi-gender-female me-1"></i> Perempuan
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Usia</td>
                                    <td><strong>{{ $diagnosa->age }} tahun</strong></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Pekerjaan</td>
                                    <td>{{ $diagnosa->occupation }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Tanggal Diagnosa</td>
                                    <td>{{ $diagnosa->created_at->translatedFormat('d F Y, H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5 class="fw-bold mb-3">
                                <i class="bi bi-clipboard-data me-2"></i> Data Kesehatan
                            </h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td width="40%" class="text-muted">Durasi Tidur</td>
                                    <td><strong>{{ $diagnosa->sleep_duration }} jam/hari</strong></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Kualitas Tidur</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <strong>{{ $diagnosa->quality_of_sleep }}/10</strong>
                                            <div class="progress ms-2" style="width: 100px; height: 8px;">
                                                <div class="progress-bar bg-info" 
                                                     style="width: {{ $diagnosa->quality_of_sleep * 10 }}%"></div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Aktivitas Fisik</td>
                                    <td><strong>{{ $diagnosa->physical_activity }} menit/hari</strong></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Tingkat Stres</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <strong>{{ $diagnosa->stress_level }}/10</strong>
                                            <div class="progress ms-2" style="width: 100px; height: 8px;">
                                                <div class="progress-bar bg-warning" 
                                                     style="width: {{ $diagnosa->stress_level * 10 }}%"></div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Kategori BMI</td>
                                    <td>
                                        @php
                                            $bmiColors = [
                                                'Normal' => 'success',
                                                'Overweight' => 'warning',
                                                'Obese' => 'danger',
                                                'Underweight' => 'info'
                                            ];
                                        @endphp
                                        <span class="badge bg-{{ $bmiColors[$diagnosa->bmi_category] ?? 'secondary' }}">
                                            {{ $diagnosa->bmi_category }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Tekanan Darah</td>
                                    <td><strong>{{ $diagnosa->blood_pressure }} mmHg</strong></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Hasil Diagnosa -->
                    <div class="text-center mb-5">
                        @php
                            $disorderColors = [
                                'Insomnia' => 'warning',
                                'Sleep Apnea' => 'danger',
                                'None' => 'success'
                            ];
                            
                            $disorderIcons = [
                                'Insomnia' => 'bi-moon',
                                'Sleep Apnea' => 'bi-wind',
                                'None' => 'bi-check-circle'
                            ];
                            
                            $color = $disorderColors[$hasil['disorder']] ?? 'secondary';
                            $icon = $disorderIcons[$hasil['disorder']] ?? 'bi-question-circle';
                        @endphp
                        
                        <div class="alert alert-{{ $color }} border-0 py-4">
                            <div class="d-flex flex-column align-items-center">
                                <i class="bi {{ $icon }}" style="font-size: 4rem;"></i>
                                <h2 class="my-3">{{ $hasil['disorder'] }}</h2>
                                
                                <!-- Confidence Meter -->
                                <div class="mb-4" style="width: 80%; max-width: 400px;">
                                    <div class="d-flex justify-content-between mb-2">
                                        <small>Akurasi Prediksi</small>
                                        <strong>{{ number_format($hasil['confidence'] * 100, 1) }}%</strong>
                                    </div>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar bg-{{ $color }}" 
                                             style="width: {{ $hasil['confidence'] * 100 }}%"
                                             role="progressbar">
                                        </div>
                                    </div>
                                </div>
                                
                                <p class="lead mb-4">{{ $hasil['description'] }}</p>
                                
                                <!-- Score Ringkasan -->
                                <div class="row justify-content-center g-3 mt-3">
                                    <div class="col-auto">
                                        <div class="card border-0 bg-light">
                                            <div class="card-body text-center py-3 px-4">
                                                <h5 class="mb-1 fw-bold">{{ $hasil['score'] }}</h5>
                                                <small class="text-muted">Risk Score</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <div class="card border-0 bg-light">
                                            <div class="card-body text-center py-3 px-4">
                                                <h5 class="mb-1 fw-bold">{{ number_format($hasil['confidence'] * 100, 0) }}%</h5>
                                                <small class="text-muted">Confidence</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Rekomendasi -->
                    <div class="mb-5">
                        <h4 class="fw-bold mb-4 border-bottom pb-2">
                            <i class="bi bi-lightbulb me-2"></i> Rekomendasi & Saran
                        </h4>
                        
                        <div class="row g-4">
                            @foreach($hasil['recommendations'] as $index => $recommendation)
                            <div class="col-md-6">
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <span class="badge bg-primary rounded-circle d-flex align-items-center justify-content-center" 
                                              style="width: 30px; height: 30px;">
                                            {{ $index + 1 }}
                                        </span>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <p class="mb-0">{{ $recommendation }}</p>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Tips Tambahan -->
                    <div class="card bg-light border-0">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3">
                                <i class="bi bi-info-circle me-2"></i> Tips Tidur Sehat
                            </h5>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-clock me-3 text-primary" style="font-size: 1.5rem;"></i>
                                        <div>
                                            <h6 class="fw-bold mb-1">Jadwal Konsisten</h6>
                                            <p class="mb-0 small text-muted">Tidur dan bangun pada waktu yang sama setiap hari</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-cup-hot me-3 text-primary" style="font-size: 1.5rem;"></i>
                                        <div>
                                            <h6 class="fw-bold mb-1">Hindari Stimulan</h6>
                                            <p class="mb-0 small text-muted">Kurangi kafein, nikotin, dan alkohol sebelum tidur</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-phone me-3 text-primary" style="font-size: 1.5rem;"></i>
                                        <div>
                                            <h6 class="fw-bold mb-1">Digital Detox</h6>
                                            <p class="mb-0 small text-muted">Matikan gadget 1 jam sebelum tidur</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Disclaimer -->
                    <div class="alert alert-warning mt-4">
                        <div class="d-flex">
                            <i class="bi bi-exclamation-triangle-fill me-3"></i>
                            <div>
                                <h6 class="alert-heading">Disclaimer Medis</h6>
                                <p class="mb-0 small">
                                    Hasil diagnosa ini merupakan prediksi berdasarkan sistem pakar dan <strong>bukan pengganti konsultasi medis profesional</strong>. 
                                    Jika gejala terus berlanjut, segera konsultasikan dengan dokter spesialis tidur untuk diagnosis dan penanganan yang tepat.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-center gap-3 mt-5">
                        <a href="{{ route('diagnosa.index') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-2"></i> Diagnosa Baru
                        </a>
                        <a href="{{ route('diagnosa.history') }}" class="btn btn-outline-primary">
                            <i class="bi bi-clock-history me-2"></i> Lihat Riwayat
                        </a>
                        <button onclick="window.print()" class="btn btn-outline-secondary">
                            <i class="bi bi-printer me-2"></i> Cetak Hasil
                        </button>
                    </div>
                </div>
            </div>

            <!-- Informasi Gangguan -->
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card card-custom h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-moon text-warning me-3" style="font-size: 1.8rem;"></i>
                                <h5 class="card-title mb-0 fw-bold">Insomnia</h5>
                            </div>
                            <p class="card-text small">
                                Kesulitan untuk memulai atau mempertahankan tidur. Dapat disebabkan oleh stres, 
                                kecemasan, atau kebiasaan tidur yang buruk.
                            </p>
                            <ul class="small text-muted">
                                <li>Gejala: Sulit tidur, sering terbangun</li>
                                <li>Pengobatan: CBT, terapi perilaku</li>
                                <li>Durasi: Akut atau kronis</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-custom h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-wind text-danger me-3" style="font-size: 1.8rem;"></i>
                                <h5 class="card-title mb-0 fw-bold">Sleep Apnea</h5>
                            </div>
                            <p class="card-text small">
                                Gangguan pernapasan saat tidur yang ditandai dengan henti napas berulang. 
                                Dapat menyebabkan kantuk berlebihan di siang hari.
                            </p>
                            <ul class="small text-muted">
                                <li>Gejala: Mendengkur keras, tersedak</li>
                                <li>Pengobatan: CPAP, perubahan gaya hidup</li>
                                <li>Risiko: Hipertensi, penyakit jantung</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-custom h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-check-circle text-success me-3" style="font-size: 1.8rem;"></i>
                                <h5 class="card-title mb-0 fw-bold">Tidur Normal</h5>
                            </div>
                            <p class="card-text small">
                                Pola tidur yang sehat dengan durasi 7-9 jam per malam, bangun dengan perasaan segar, 
                                dan fungsi siang hari yang optimal.
                            </p>
                            <ul class="small text-muted">
                                <li>Durasi: 7-9 jam per malam</li>
                                <li>Kualitas: Bangun segar</li>
                                <li>Siang hari: Tidak mengantuk</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    @media print {
        .navbar, .footer, .btn {
            display: none !important;
        }
        .card {
            border: 1px solid #000 !important;
            box-shadow: none !important;
        }
    }
    
    .badge.bg-pink {
        background-color: #e83e8c !important;
    }
</style>
@endpush
@endsection