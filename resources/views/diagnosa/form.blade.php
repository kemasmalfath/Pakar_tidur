@extends('layouts.app')

@section('title', 'Form Diagnosa Gangguan Tidur')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Header -->
            <div class="text-center mb-5">
                <h1 class="fw-bold mb-3">Diagnosa Gangguan Tidur</h1>
                <p class="lead text-muted">
                    Isi form berikut dengan data diri dan kebiasaan tidur Anda. 
                    Sistem akan menganalisa dan memberikan hasil diagnosa.
                </p>
            </div>

            <!-- Alert Component -->
            @include('components.alert')

            <!-- Form -->
            <div class="card card-custom">
                <div class="card-body p-4 p-md-5">
                    <form method="POST" action="{{ route('diagnosa.store') }}" id="diagnosaForm">
                        @csrf
                        
                        <!-- Data Pribadi -->
                        <div class="mb-5">
                            <h4 class="mb-4 border-bottom pb-2">
                                <i class="bi bi-person-circle me-2"></i> Data Pribadi
                            </h4>
                            
                            <div class="row g-3">
                                <!-- 1. Nama -->
                                <div class="col-md-6">
                                    <label for="nama_pasien" class="form-label fw-semibold">
                                        Nama Lengkap <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="nama_pasien" 
                                           name="nama_pasien" 
                                           required
                                           placeholder="Masukkan nama lengkap">
                                </div>
                                
                                <!-- 2. Gender -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        Jenis Kelamin <span class="text-danger">*</span>
                                    </label>
                                    <div class="d-flex gap-4">
                                        <div class="form-check">
                                            <input class="form-check-input" 
                                                   type="radio" 
                                                   name="gender" 
                                                   id="male" 
                                                   value="Male" 
                                                   required>
                                            <label class="form-check-label" for="male">
                                                <i class="bi bi-gender-male me-1"></i> Laki-laki
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" 
                                                   type="radio" 
                                                   name="gender" 
                                                   id="female" 
                                                   value="Female" 
                                                   required>
                                            <label class="form-check-label" for="female">
                                                <i class="bi bi-gender-female me-1"></i> Perempuan
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- 3. Usia -->
                                <div class="col-md-6">
                                    <label for="age" class="form-label fw-semibold">
                                        Usia (tahun) <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" 
                                           class="form-control" 
                                           id="age" 
                                           name="age" 
                                           min="1" 
                                           max="120" 
                                           required
                                           placeholder="Contoh: 27">
                                </div>
                                
                                <!-- 4. Pekerjaan -->
                                <div class="col-md-6">
                                    <label for="occupation" class="form-label fw-semibold">
                                        Pekerjaan <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select" id="occupation" name="occupation" required>
                                        <option value="" selected disabled>Pilih pekerjaan...</option>
                                        @foreach($occupations as $occupation)
                                        <option value="{{ $occupation }}">{{ $occupation }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Kebiasaan Tidur -->
                        <div class="mb-5">
                            <h4 class="mb-4 border-bottom pb-2">
                                <i class="bi bi-moon me-2"></i> Kebiasaan Tidur
                            </h4>
                            
                            <div class="row g-3">
                                <!-- 5. Durasi Tidur -->
                                <div class="col-md-6">
                                    <label for="sleep_duration" class="form-label fw-semibold">
                                        Durasi Tidur (jam/hari) <span class="text-danger">*</span>
                                        <small class="text-muted d-block">Contoh: 6.5 = 6 jam 30 menit</small>
                                    </label>
                                    <input type="number" 
                                           step="0.1" 
                                           class="form-control" 
                                           id="sleep_duration" 
                                           name="sleep_duration" 
                                           min="0" 
                                           max="24" 
                                           required
                                           placeholder="Contoh: 6.5">
                                    <div class="form-text">Rentang normal: 7-9 jam per hari</div>
                                </div>
                                
                                <!-- 6. Kualitas Tidur -->
                                <div class="col-md-6">
                                    <label for="quality_of_sleep" class="form-label fw-semibold">
                                        Kualitas Tidur (1-10) <span class="text-danger">*</span>
                                        <small class="text-muted d-block">1 = sangat buruk, 10 = sangat baik</small>
                                    </label>
                                    <input type="range" 
                                           class="form-range" 
                                           id="quality_of_sleep" 
                                           name="quality_of_sleep" 
                                           min="1" 
                                           max="10" 
                                           value="5"
                                           oninput="updateQualityValue(this.value)">
                                    <div class="d-flex justify-content-between">
                                        <small>Buruk</small>
                                        <span id="qualityValue" class="fw-bold">5</span>
                                        <small>Baik</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Gaya Hidup & Kesehatan -->
                        <div class="mb-5">
                            <h4 class="mb-4 border-bottom pb-2">
                                <i class="bi bi-heart-pulse me-2"></i> Gaya Hidup & Kesehatan
                            </h4>
                            
                            <div class="row g-3">
                                <!-- 7. Aktivitas Fisik -->
                                <div class="col-md-6">
                                    <label for="physical_activity" class="form-label fw-semibold">
                                        Aktivitas Fisik (menit/hari) <span class="text-danger">*</span>
                                        <small class="text-muted d-block">Total durasi aktivitas fisik sedang-berat</small>
                                    </label>
                                    <input type="number" 
                                           class="form-control" 
                                           id="physical_activity" 
                                           name="physical_activity" 
                                           min="0" 
                                           max="1440"
                                           required
                                           placeholder="Contoh: 45">
                                    <div class="form-text">Rekomendasi: minimal 30 menit per hari</div>
                                </div>
                                
                                <!-- 8. Tingkat Stres -->
                                <div class="col-md-6">
                                    <label for="stress_level" class="form-label fw-semibold">
                                        Tingkat Stres (1-10) <span class="text-danger">*</span>
                                        <small class="text-muted d-block">1 = sangat rendah, 10 = sangat tinggi</small>
                                    </label>
                                    <input type="range" 
                                           class="form-range" 
                                           id="stress_level" 
                                           name="stress_level" 
                                           min="1" 
                                           max="10" 
                                           value="5"
                                           oninput="updateStressValue(this.value)">
                                    <div class="d-flex justify-content-between">
                                        <small>Rendah</small>
                                        <span id="stressValue" class="fw-bold">5</span>
                                        <small>Tinggi</small>
                                    </div>
                                </div>
                                
                                <!-- 9. Kategori BMI -->
                                <div class="col-md-6">
                                    <label for="bmi_category" class="form-label fw-semibold">
                                        Kategori BMI <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select" id="bmi_category" name="bmi_category" required>
                                        <option value="" selected disabled>Pilih kategori...</option>
                                        <option value="Normal">Normal (18.5 - 24.9)</option>
                                        <option value="Underweight">Underweight (< 18.5)</option>
                                        <option value="Overweight">Overweight (25 - 29.9)</option>
                                        <option value="Obese">Obese (≥ 30)</option>
                                    </select>
                                </div>
                                
                                <!-- 10. Tekanan Darah -->
                                <div class="col-md-6">
                                    <label for="blood_pressure" class="form-label fw-semibold">
                                        Tekanan Darah <span class="text-danger">*</span>
                                        <small class="text-muted d-block">Format: sistolik/diastolik</small>
                                    </label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="blood_pressure" 
                                           name="blood_pressure" 
                                           pattern="\d{2,3}\/\d{2,3}"
                                           required
                                           placeholder="Contoh: 120/80">
                                    <div class="form-text">Normal: 120/80 mmHg atau kurang</div>
                                </div>
                            </div>
                            
                            <!-- 12 FEATURES UNTUK MODEL AI -->
                            <div class="row g-3 mt-4">
                                <!-- 11. Detak Jantung -->
                                <div class="col-md-6">
                                    <label for="heart_rate" class="form-label fw-semibold">
                                        Detak Jantung (bpm) <span class="text-danger">*</span>
                                        <small class="text-muted d-block">Denyut jantung per menit saat istirahat</small>
                                    </label>
                                    <input type="number" 
                                           class="form-control" 
                                           id="heart_rate" 
                                           name="heart_rate" 
                                           required
                                           min="30" 
                                           max="200" 
                                           value="70"
                                           placeholder="Contoh: 70">
                                    <div class="form-text">Normal: 60-100 bpm</div>
                                </div>
                                
                                <!-- 12. Langkah Harian -->
                                <div class="col-md-6">
                                    <label for="daily_steps" class="form-label fw-semibold">
                                        Langkah Harian <span class="text-danger">*</span>
                                        <small class="text-muted d-block">Jumlah langkah per hari</small>
                                    </label>
                                    <input type="number" 
                                           class="form-control" 
                                           id="daily_steps" 
                                           name="daily_steps" 
                                           required
                                           min="0" 
                                           value="8000"
                                           placeholder="Contoh: 8000">
                                    <div class="form-text">Target sehat: 7.000-10.000 langkah/hari</div>
                                </div>
                                
                                <!-- HAPUS FIELD INI (bukan bagian 12 variabel):
                                <div class="col-md-6">
                                    <label for="exercise" class="form-label fw-semibold">
                                        Level Olahraga (0-10) <span class="text-danger">*</span>
                                        <small class="text-muted d-block">0 = tidak olahraga, 10 = sangat aktif</small>
                                    </label>
                                    <input type="range" 
                                           class="form-range" 
                                           id="exercise" 
                                           name="exercise" 
                                           min="0" 
                                           max="10" 
                                           value="3"
                                           oninput="updateExerciseValue(this.value)">
                                    <div class="d-flex justify-content-between">
                                        <small>Pasif</small>
                                        <span id="exerciseValue" class="fw-bold">3</span>
                                        <small>Aktif</small>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="caffeine_intake" class="form-label fw-semibold">
                                        Konsumsi Kafein (gelas/hari)
                                        <small class="text-muted d-block">Kopi, teh, minuman energi</small>
                                    </label>
                                    <input type="number" 
                                           class="form-control" 
                                           id="caffeine_intake" 
                                           name="caffeine_intake" 
                                           min="0" 
                                           max="20" 
                                           value="2"
                                           placeholder="Contoh: 2">
                                    <div class="form-text">Rekomendasi: maksimal 3-4 gelas/hari</div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="alcohol_consumption" class="form-label fw-semibold">
                                        Konsumsi Alkohol (gelas/minggu)
                                        <small class="text-muted d-block">Minuman beralkohol</small>
                                    </label>
                                    <input type="number" 
                                           class="form-control" 
                                           id="alcohol_consumption" 
                                           name="alcohol_consumption" 
                                           min="0" 
                                           max="20" 
                                           value="1"
                                           placeholder="Contoh: 1">
                                    <div class="form-text">Batasan sehat: ≤7 gelas/minggu</div>
                                </div>
                                -->
                            </div>
                        </div>
                        
                        <!-- Submit Button -->
                        <div class="text-center mt-5">
                            <button type="submit" class="btn btn-primary btn-lg px-5">
                                <i class="bi bi-clipboard-check me-2"></i> Proses Diagnosa
                            </button>
                            <p class="text-muted mt-3">
                                <small>
                                    <i class="bi bi-shield-check me-1"></i> 
                                    Data Anda aman dan hanya digunakan untuk analisa medis
                                </small>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Info Tambahan -->
            <div class="alert alert-info mt-4">
                <div class="d-flex">
                    <i class="bi bi-info-circle-fill me-3" style="font-size: 1.5rem;"></i>
                    <div>
                        <h5 class="alert-heading">Perhatian</h5>
                        <p class="mb-0">
                            Hasil diagnosa ini merupakan prediksi berdasarkan <strong>model Machine Learning AI</strong> dan <strong>bukan pengganti diagnosis medis</strong>. 
                            Konsultasikan dengan dokter untuk diagnosis yang akurat dan penanganan yang tepat.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Update nilai kualitas tidur
    function updateQualityValue(value) {
        document.getElementById('qualityValue').textContent = value;
    }
    
    // Update nilai tingkat stres
    function updateStressValue(value) {
        document.getElementById('stressValue').textContent = value;
    }
    
    // HAPUS fungsi ini karena field exercise sudah dihapus
    // function updateExerciseValue(value) {
    //     document.getElementById('exerciseValue').textContent = value;
    // }
    
    // Validasi form sebelum submit
    document.getElementById('diagnosaForm').addEventListener('submit', function(e) {
        const bloodPressure = document.getElementById('blood_pressure').value;
        const bloodPressurePattern = /^\d{2,3}\/\d{2,3}$/;
        
        if (!bloodPressurePattern.test(bloodPressure)) {
            e.preventDefault();
            alert('Format tekanan darah tidak valid. Gunakan format: angka/angka (contoh: 120/80)');
            document.getElementById('blood_pressure').focus();
            return false;
        }
        
        // Validasi untuk field baru
        const heartRate = document.getElementById('heart_rate').value;
        if (heartRate < 30 || heartRate > 200) {
            e.preventDefault();
            alert('Detak jantung harus antara 30-200 bpm');
            document.getElementById('heart_rate').focus();
            return false;
        }
        
        const dailySteps = document.getElementById('daily_steps').value;
        if (dailySteps < 0) {
            e.preventDefault();
            alert('Langkah harian tidak boleh negatif');
            document.getElementById('daily_steps').focus();
            return false;
        }
        
        // Validasi gender (pastikan dipilih)
        const genderSelected = document.querySelector('input[name="gender"]:checked');
        if (!genderSelected) {
            e.preventDefault();
            alert('Pilih jenis kelamin terlebih dahulu');
            return false;
        }
        
        // Tampilkan loading
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i> Memproses dengan AI...';
        submitBtn.disabled = true;
        
        // Tampilkan notifikasi bahwa sedang menggunakan model AI
        alert('Sistem sedang menganalisa dengan model Machine Learning AI. Harap tunggu...');
    });
</script>
@endpush
@endsection