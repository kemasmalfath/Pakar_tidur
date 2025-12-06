@extends('layouts.app')

@section('title', 'Beranda - Sistem Pakar Gangguan Tidur')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-3">Diagnosa Gangguan Tidur dengan Akurat</h1>
                    <p class="lead mb-4">
                        Sistem pakar berbasis machine learning untuk mendeteksi insomnia, sleep apnea, dan gangguan tidur lainnya. 
                        Dapatkan hasil diagnosa dan rekomendasi personal dalam hitungan menit.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('diagnosa.index') }}" class="btn btn-light btn-lg fw-semibold">
                            <i class="bi bi-clipboard-pulse me-2"></i> Mulai Diagnosa
                        </a>
                        <a href="#tentang" class="btn btn-outline-light btn-lg">
                            <i class="bi bi-info-circle me-2"></i> Pelajari Lebih Lanjut
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <img src="https://cdn-icons-png.flaticon.com/512/3022/3022801.png" 
                         alt="Sleep Illustration" 
                         class="img-fluid" 
                         style="max-height: 300px;">
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold mb-3">Mengapa Memilih SleepExpert?</h2>
                <p class="text-muted">Solusi komprehensif untuk kesehatan tidur Anda</p>
            </div>
            
            <div class="row g-4">
                @foreach($features as $feature)
                <div class="col-md-6 col-lg-3">
                    <div class="card card-custom h-100 border-0">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon mb-3">
                                <i class="bi {{ $feature['icon'] }}" style="font-size: 2.5rem; color: #4361ee;"></i>
                            </div>
                            <h5 class="card-title fw-bold">{{ $feature['title'] }}</h5>
                            <p class="card-text text-muted">{{ $feature['description'] }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Gangguan Tidur Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold mb-3">Jenis Gangguan Tidur</h2>
                <p class="text-muted">Kenali gejala dan penanganannya</p>
            </div>
            
            <div class="row g-4">
                @foreach($disorders as $disorder)
                <div class="col-md-4">
                    <div class="card card-custom h-100">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi {{ $disorder['icon'] }} me-3" style="font-size: 1.8rem; color: #3a0ca3;"></i>
                                <h5 class="card-title mb-0 fw-bold">{{ $disorder['name'] }}</h5>
                            </div>
                            <p class="card-text">{{ $disorder['description'] }}</p>
                            <a href="#" class="btn btn-outline-primary btn-sm">Pelajari lebih lanjut <i class="bi bi-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <div class="card card-custom border-primary">
                        <div class="card-body p-5">
                            <h2 class="fw-bold mb-3">Siap untuk Memperbaiki Kualitas Tidur Anda?</h2>
                            <p class="lead mb-4">
                                Lakukan diagnosa sekarang dan dapatkan rekomendasi personal untuk tidur yang lebih sehat.
                            </p>
                            <a href="{{ route('diagnosa.index') }}" class="btn btn-primary btn-lg px-5">
                                <i class="bi bi-clipboard-pulse me-2"></i> Mulai Diagnosa Gratis
                            </a>
                            <p class="text-muted mt-3 mb-0">Tidak perlu registrasi untuk mencoba</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 col-6 mb-4">
                    <h2 class="fw-bold text-primary">500+</h2>
                    <p class="text-muted mb-0">Diagnosa Berhasil</p>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <h2 class="fw-bold text-primary">95%</h2>
                    <p class="text-muted mb-0">Tingkat Akurasi</p>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <h2 class="fw-bold text-primary">24/7</h2>
                    <p class="text-muted mb-0">Layanan Tersedia</p>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <h2 class="fw-bold text-primary">100%</h2>
                    <p class="text-muted mb-0">Gratis</p>
                </div>
            </div>
        </div>
    </section>
@endsection