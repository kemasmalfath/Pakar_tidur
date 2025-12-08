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

            <!-- Alert Component (flash message) -->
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
                                            <span class="badge bg-pink">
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

                        <!-- Data Variabel -->
                        <div class="col-md-6">
                            <h5 class="fw-bold mb-3">
                                <i class="bi bi-clipboard-data me-2"></i> Data Kesehatan (12 Variabel)
                            </h5>
                            <table class="table table-borderless">

                                <tr>
                                    <td width="40%" class="text-muted">Durasi Tidur</td>
                                    <td><strong>{{ $diagnosa->sleep_duration }} jam/hari</strong></td>
                                </tr>

                                {{-- Kualitas Tidur --}}
                                <tr>
                                    <td class="text-muted">Kualitas Tidur</td>
                                    <td>
                                        @php
                                            $qualityWidth = $diagnosa->quality_of_sleep * 10;
                                        @endphp
                                        <div class="d-flex align-items-center">
                                            <strong>{{ $diagnosa->quality_of_sleep }}/10</strong>
                                            <div class="progress ms-2" style="width: 100px; height: 8px;">
                                                <div class="progress-bar bg-info js-progress"
                                                     data-width="{{ $qualityWidth }}">
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <td class="text-muted">Aktivitas Fisik</td>
                                    <td><strong>{{ $diagnosa->physical_activity }} menit/hari</strong></td>
                                </tr>

                                {{-- Tingkat Stres --}}
                                <tr>
                                    <td class="text-muted">Tingkat Stres</td>
                                    <td>
                                        @php
                                            $stressWidth = $diagnosa->stress_level * 10;
                                        @endphp
                                        <div class="d-flex align-items-center">
                                            <strong>{{ $diagnosa->stress_level }}/10</strong>
                                            <div class="progress ms-2" style="width: 100px; height: 8px;">
                                                <div class="progress-bar bg-warning js-progress"
                                                     data-width="{{ $stressWidth }}">
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>

                                {{-- BMI --}}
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

                                <tr>
                                    <td class="text-muted">Detak Jantung</td>
                                    <td><strong>{{ $diagnosa->heart_rate }} bpm</strong></td>
                                </tr>

                                <tr>
                                    <td class="text-muted">Langkah Harian</td>
                                    <td><strong>{{ $diagnosa->daily_steps }} langkah</strong></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    {{-- Hasil Diagnosa --}}
                    @php
                        $disorderColors = [
                            'Insomnia' => 'warning',
                            'Sleep Apnea' => 'danger',
                            'None' => 'success',
                            'Unknown' => 'secondary'
                        ];

                        $disorderIcons = [
                            'Insomnia' => 'bi-moon',
                            'Sleep Apnea' => 'bi-wind',
                            'None' => 'bi-check-circle',
                            'Unknown' => 'bi-question-circle'
                        ];

                        $disorder = $hasil['disorder'] ?? 'Unknown';

                        if ($disorder == 'No Sleep Disorder' || $disorder == 'No Disorder') {
                            $disorder = 'None';
                        }

                        if ($disorder == 'Unknown' && isset($diagnosa->sleep_disorder)) {
                            $disorder = $diagnosa->sleep_disorder;
                            if ($disorder == 'No Sleep Disorder' || $disorder == 'No Disorder') {
                                $disorder = 'None';
                            }
                        }

                        $color = $disorderColors[$disorder] ?? 'secondary';
                        $icon = $disorderIcons[$disorder] ?? 'bi-question-circle';

                        $confidence = $hasil['confidence'] ?? $diagnosa->confidence ?? 0;
                        $confidencePercent = $confidence * 100;

                        $description = $hasil['description'] ?? 'Tidak ada deskripsi tersedia';
                        $score = $hasil['score'] ?? ($diagnosa->score ?? 'N/A');
                        $recommendations = $hasil['recommendations'] ?? ['Tidak ada rekomendasi tersedia'];
                    @endphp

                    <div class="text-center mb-5">
                        {{-- DI SINI DIUBAH: tidak pakai class "alert" lagi --}}
                        <div class="result-card result-card-{{ $color }} py-4">
                            <div class="d-flex flex-column align-items-center">

                                <i class="bi {{ $icon }}" style="font-size: 4rem;"></i>
                                <h2 class="my-3">{{ $disorder }}</h2>

                                {{-- Confidence --}}
                                <div class="mb-4" style="width: 80%; max-width: 400px;">
                                    <div class="d-flex justify-content-between mb-2">
                                        <small>Akurasi Prediksi</small>
                                        <strong>{{ number_format($confidencePercent, 1) }}%</strong>
                                    </div>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar bg-{{ $color }} js-progress"
                                             data-width="{{ $confidencePercent }}"
                                             role="progressbar">
                                        </div>
                                    </div>
                                </div>

                                <p class="lead mb-4">{{ $description }}</p>

                                {{-- Score --}}
                                <div class="row justify-content-center g-3 mt-3">
                                    <div class="col-auto">
                                        <div class="card border-0 bg-light">
                                            <div class="card-body text-center py-3 px-4">
                                                <h5 class="mb-1 fw-bold">{{ $score }}</h5>
                                                <small class="text-muted">Risk Score</small>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-auto">
                                        <div class="card border-0 bg-light">
                                            <div class="card-body text-center py-3 px-4">
                                                <h5 class="mb-1 fw-bold">{{ number_format($confidencePercent, 0) }}%</h5>
                                                <small class="text-muted">Confidence</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- AI Check --}}
                                @if(isset($hasil['is_real_ai']))
                                    <div class="mt-3">
                                        <span class="badge bg-{{ $hasil['is_real_ai'] ? 'success' : 'warning' }}">
                                            <i class="bi {{ $hasil['is_real_ai'] ? 'bi-robot' : 'bi-exclamation-triangle' }} me-1"></i>
                                            {{ $hasil['is_real_ai'] ? 'Prediksi AI Real' : 'Sistem Fallback' }}
                                        </span>

                                        @if(!$hasil['is_real_ai'] && isset($hasil['note']))
                                            <small class="text-muted d-block mt-1">{{ $hasil['note'] }}</small>
                                        @endif
                                    </div>
                                @endif

                            </div>
                        </div>
                    </div>

                    <!-- Rekomendasi -->
                    <div class="mb-5">
                        <h4 class="fw-bold mb-4 border-bottom pb-2">
                            <i class="bi bi-lightbulb me-2"></i> Rekomendasi & Saran
                        </h4>

                        <div class="row g-4">
                            @foreach($recommendations as $index => $recommendation)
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

                    <!-- Tips Tidur -->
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
                                    Hasil diagnosa ini merupakan prediksi berdasarkan sistem pakar dan 
                                    <strong>bukan pengganti konsultasi medis profesional</strong>. Jika gejala terus berlanjut, segera konsultasikan dengan dokter.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Buttons -->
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
                                Kesulitan tidur atau sering terbangun. Bisa disebabkan stres atau kebiasaan tidur yang buruk.
                            </p>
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
                                Gangguan pernapasan saat tidur dengan henti napas berulang.
                            </p>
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
                                Durasi 7–9 jam dengan kualitas tidur yang baik.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- Script untuk set width progress bar dari data-width --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var bars = document.querySelectorAll('.js-progress');
        bars.forEach(function (bar) {
            var w = bar.getAttribute('data-width');
            if (w !== null && w !== '') {
                bar.style.width = w + '%';
            }
        });
    });
</script>

{{-- PUSH CSS --}}
@push('styles')
<style>
    @media print {
        .navbar,
        .footer,
        .btn {
            display: none !important;
        }
        .card {
            border: 1px solid #000 !important;
            box-shadow: none !important;
        }
    }

    .badge.bg-pink {
        background-color: #e83e8c;
    }

    /* Kartu hasil utama (pengganti .alert) */
    .result-card {
        border-radius: 1rem;
        padding: 2.5rem 1.5rem;
    }

    .result-card-warning {
        background-color: #fff3cd; /* mirip alert-warning */
    }

    .result-card-danger {
        background-color: #f8d7da; /* mirip alert-danger */
    }

    .result-card-success {
        background-color: #d1e7dd; /* mirip alert-success */
    }

    .result-card-secondary {
        background-color: #e2e3e5; /* mirip alert-secondary */
    }
</style>
@endpush

@endsection
