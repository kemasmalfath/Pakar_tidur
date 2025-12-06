<footer class="footer">
    <div class="container">
        <div class="row">
            <!-- Kolom 1: Tentang -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-moon-stars-fill me-2" style="color: #4cc9f0; font-size: 1.5rem;"></i>
                    <h5 class="text-white mb-0">SleepExpert</h5>
                </div>
                <p class="mb-3">
                    Sistem pakar untuk mendiagnosa gangguan tidur seperti Insomnia, Sleep Apnea, dan gangguan tidur lainnya menggunakan teknologi machine learning.
                </p>
                <div class="social-icons">
                    <a href="#" class="text-light me-3"><i class="bi bi-facebook" style="font-size: 1.2rem;"></i></a>
                    <a href="#" class="text-light me-3"><i class="bi bi-twitter" style="font-size: 1.2rem;"></i></a>
                    <a href="#" class="text-light me-3"><i class="bi bi-instagram" style="font-size: 1.2rem;"></i></a>
                    <a href="#" class="text-light"><i class="bi bi-github" style="font-size: 1.2rem;"></i></a>
                </div>
            </div>
            
            <!-- Kolom 2: Link Cepat -->
            <div class="col-lg-2 col-md-6 mb-4">
                <h5 class="text-white mb-3">Link Cepat</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ url('/') }}" class="text-decoration-none text-light">Beranda</a></li>
                    <li class="mb-2"><a href="{{ route('diagnosa.index') }}" class="text-decoration-none text-light">Diagnosa</a></li>
                    <li class="mb-2"><a href="{{ route('diagnosa.history') }}" class="text-decoration-none text-light">Riwayat</a></li>
                    <li class="mb-2"><a href="#tentang" class="text-decoration-none text-light">Tentang Kami</a></li>
                    <li><a href="#kontak" class="text-decoration-none text-light">Kontak</a></li>
                </ul>
            </div>
            
            <!-- Kolom 3: Gangguan Tidur -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="text-white mb-3">Gangguan Tidur</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><span class="text-light">• Insomnia</span></li>
                    <li class="mb-2"><span class="text-light">• Sleep Apnea</span></li>
                    <li class="mb-2"><span class="text-light">• Narcolepsy</span></li>
                    <li class="mb-2"><span class="text-light">• Restless Leg Syndrome</span></li>
                    <li><span class="text-light">• Sleep Paralysis</span></li>
                </ul>
            </div>
            
            <!-- Kolom 4: Kontak -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="text-white mb-3">Kontak Kami</h5>
                <ul class="list-unstyled">
                    <li class="mb-3">
                        <i class="bi bi-geo-alt me-2" style="color: #4cc9f0;"></i>
                        <span class="text-light">Jl. Contoh No. 123, Kota Bandar Lampung</span>
                    </li>
                    <li class="mb-3">
                        <i class="bi bi-envelope me-2" style="color: #4cc9f0;"></i>
                        <span class="text-light">info@sleepexpert.com</span>
                    </li>
                    <li>
                        <i class="bi bi-telephone me-2" style="color: #4cc9f0;"></i>
                        <span class="text-light">(0721) 123-4567</span>
                    </li>
                </ul>
            </div>
        </div>
        
        <hr class="bg-secondary my-4">
        
        <!-- Copyright -->
        <div class="row">
            <div class="col-md-6">
                <p class="mb-0 text-light">
                    &copy; {{ date('Y') }} SleepExpert. Hak Cipta Dilindungi.
                </p>
            </div>
            <div class="col-md-6 text-md-end">
                <a href="#privacy" class="text-light text-decoration-none me-3">Kebijakan Privasi</a>
                <a href="#terms" class="text-light text-decoration-none">Syarat & Ketentuan</a>
            </div>
        </div>
    </div>
</footer>