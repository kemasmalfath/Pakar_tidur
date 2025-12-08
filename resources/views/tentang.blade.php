@extends('layouts.app')

@section('content')
<div class="bg-white py-5 mt-5">
    <div class="container text-center mt-4">
        <h6 class="text-primary fw-bold text-uppercase ls-1">Mengenal Kami</h6>
        <h1 class="fw-bold mb-3">Tentang SleepExpert</h1>
        <p class="text-muted fs-5 mx-auto" style="max-width: 800px;">
            Sistem pakar cerdas untuk mendiagnosa kualitas tidur Anda menggunakan algoritma <strong>Random Forest</strong>.
        </p>
    </div>
</div>

<div class="py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-md-5 text-center">
                <div class="bg-white p-5 rounded-circle shadow-sm d-inline-block">
                    <i class="bi bi-diagram-3-fill text-primary" style="font-size: 5rem;"></i>
                </div>
            </div>

            <div class="col-md-7">
                <h3 class="fw-bold mb-3">Bagaimana SleepExpert Bekerja?</h3>
                <p class="text-secondary lh-lg mb-4">
                    SleepExpert adalah aplikasi <strong>Sistem Pakar</strong> yang dirancang untuk mendeteksi dini gangguan tidur. 
                    Sistem ini dibangun menggunakan metode <strong>Random Forest</strong>, sebuah algoritma *Machine Learning* yang bekerja dengan membangun banyak "pohon keputusan" untuk menghasilkan diagnosa yang lebih akurat dan stabil dibandingkan metode klasifikasi biasa.
                </p>
                
                <h4 class="fw-bold h5 mb-3">Keunggulan Metode Random Forest</h4>
                <ul class="list-unstyled">
                    <li class="mb-2 d-flex align-items-center">
                        <i class="bi bi-check-circle-fill text-primary me-2"></i>
                        <span>Akurasi diagnosa yang lebih tinggi pada data gejala kompleks.</span>
                    </li>
                    <li class="mb-2 d-flex align-items-center">
                        <i class="bi bi-check-circle-fill text-primary me-2"></i>
                        <span>Mampu menangani berbagai variasi gejala gangguan tidur.</span>
                    </li>
                    <li class="mb-2 d-flex align-items-center">
                        <i class="bi bi-check-circle-fill text-primary me-2"></i>
                        <span>Meminimalisir kesalahan prediksi (overfitting).</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="bg-white py-5">
    <div class="container text-center">
        <h3 class="fw-bold mb-5">Tim Pengembang</h3>
        
        <div class="row justify-content-center g-4">
            
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 hover-shadow transition">
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <img src="https://ui-avatars.com/api/?name=Ketua+Tim&background=0D6EFD&color=fff&size=128" 
                                 class="rounded-circle border border-3 border-white shadow-sm" 
                                 alt="Developer 1" width="100">
                        </div>
                        <h5 class="card-title fw-bold">Nama Ketua</h5>
                        <p class="text-primary small fw-bold mb-2">Project Manager & Backend</p>
                        <p class="card-text text-muted small">
                            Mahasiswa Ilmu Komputer yang bertanggung jawab atas arsitektur sistem dan logika backend.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 hover-shadow transition">
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <img src="https://ui-avatars.com/api/?name=Anggota+Satu&background=20c997&color=fff&size=128" 
                                 class="rounded-circle border border-3 border-white shadow-sm" 
                                 alt="Developer 2" width="100">
                        </div>
                        <h5 class="card-title fw-bold">Nama Anggota 1</h5>
                        <p class="text-success small fw-bold mb-2">AI Engineer</p>
                        <p class="card-text text-muted small">
                            Mahasiswa Ilmu Komputer yang fokus pada implementasi model algoritma Random Forest.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 hover-shadow transition">
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <img src="https://ui-avatars.com/api/?name=Anggota+Dua&background=6f42c1&color=fff&size=128" 
                                 class="rounded-circle border border-3 border-white shadow-sm" 
                                 alt="Developer 3" width="100">
                        </div>
                        <h5 class="card-title fw-bold">Nama Anggota 2</h5>
                        <p class="text-info small fw-bold mb-2">Frontend Developer</p>
                        <p class="card-text text-muted small">
                            Mahasiswa Ilmu Komputer yang merancang antarmuka pengguna agar mudah dan nyaman digunakan.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    .ls-1 { letter-spacing: 2px; }
    .hover-shadow:hover { 
        transform: translateY(-5px); 
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important; 
        transition: 0.3s; 
    }
    body { padding-top: 0px; } 
</style>
@endsection