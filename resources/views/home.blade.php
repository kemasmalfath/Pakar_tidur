@extends('layouts.app')

@section('title', 'Beranda - Sistem Pakar Gangguan Tidur')

@section('content')
    <section class="hero-section bg-primary bg-gradient text-white py-5">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <h1 class="display-4 fw-bold mb-4">Diagnosa Gangguan Tidur dengan Akurat</h1>
                    <p class="lead mb-5 opacity-75">
                        Sistem pakar berbasis machine learning untuk mendeteksi insomnia, sleep apnea, dan gangguan tidur lainnya. 
                        Dapatkan hasil diagnosa dan rekomendasi personal dalam hitungan menit.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('diagnosa.index') }}" class="btn btn-light btn-lg fw-bold rounded-pill shadow-sm text-primary px-4">
                            <i class="bi bi-clipboard-pulse me-2"></i> Mulai Diagnosa
                        </a>
                        <a href="#tentang" class="btn btn-outline-light btn-lg rounded-pill px-4">
                            <i class="bi bi-info-circle me-2"></i> Pelajari Lebih Lanjut
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <img src="https://raw.githubusercontent.com/Tarikul-Islam-Anik/Animated-Fluent-Emojis/master/Emojis/People/Person%20in%20Bed.png" 
                         alt="Ilustrasi Tidur 3D" 
                         class="img-fluid drop-shadow" 
                         style="max-height: 400px; filter: drop-shadow(0 10px 20px rgba(0,0,0,0.2));">
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container py-4">
            <div class="text-center mb-5">
                <h2 class="fw-bold mb-3 text-dark">Mengapa Memilih SleepExpert?</h2>
                <p class="text-muted">Solusi komprehensif untuk kesehatan tidur Anda</p>
            </div>
            
            <div class="row g-4">
                @foreach($features as $feature)
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm rounded-4">
                        <div class="card-body text-center p-4">
                            <div class="mb-3">
                                <i class="bi {{ $feature['icon'] }} text-primary" style="font-size: 2.5rem;"></i>
                            </div>
                            <h5 class="card-title fw-bold text-dark">{{ $feature['title'] }}</h5>
                            <p class="card-text text-muted small">{{ $feature['description'] }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container py-4">
            <div class="text-center mb-5">
                <h2 class="fw-bold mb-3 text-dark">Jenis Gangguan Tidur</h2>
                <p class="text-muted">Kenali gejala dan penanganannya</p>
            </div>
            
            <div class="row g-4">
                @foreach($disorders as $disorder)
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi {{ $disorder['icon'] }} me-3 text-primary" style="font-size: 2rem;"></i>
                                <h5 class="card-title mb-0 fw-bold text-dark">{{ $disorder['name'] }}</h5>
                            </div>
                            <p class="card-text text-muted small mb-4">{{ $disorder['description'] }}</p>
                            <a href="#" class="btn btn-outline-primary rounded-pill w-100 btn-sm">Pelajari lebih lanjut</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center">
                    <div class="card border-0 bg-primary bg-gradient text-white shadow-lg rounded-5">
                        <div class="card-body p-5">
                            <h2 class="fw-bold mb-3">Siap untuk Memperbaiki Kualitas Tidur Anda?</h2>
                            <p class="lead mb-4 opacity-75">
                                Lakukan diagnosa sekarang dan dapatkan rekomendasi personal untuk tidur yang lebih sehat.
                            </p>
                            <a href="{{ route('diagnosa.index') }}" class="btn btn-light btn-lg px-5 rounded-pill fw-bold text-primary shadow-sm">
                                <i class="bi bi-clipboard-pulse me-2"></i> Mulai Diagnosa Gratis
                            </a>
                            <p class="text-white-50 mt-3 mb-0 small">Tidak perlu registrasi untuk mencoba</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-white border-top">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3 col-6 mb-4">
                    <h2 class="fw-bold text-primary display-5">500+</h2>
                    <p class="text-muted mb-0 fw-semibold text-uppercase small">Diagnosa Berhasil</p>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <h2 class="fw-bold text-primary display-5">95%</h2>
                    <p class="text-muted mb-0 fw-semibold text-uppercase small">Tingkat Akurasi</p>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <h2 class="fw-bold text-primary display-5">24/7</h2>
                    <p class="text-muted mb-0 fw-semibold text-uppercase small">Layanan Tersedia</p>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <h2 class="fw-bold text-primary display-5">100%</h2>
                    <p class="text-muted mb-0 fw-semibold text-uppercase small">Gratis</p>
                </div>
            </div>
        </div>
    </section>
@endsection