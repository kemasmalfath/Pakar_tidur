<?php

namespace App\Http\Controllers;

use App\Models\Diagnosa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DiagnosaController extends Controller
{
    /**
     * Menampilkan form diagnosa
     */
    public function index()
    {
        $occupations = [
            'Software Engineer',
            'Doctor',
            'Nurse',
            'Teacher',
            'Student',
            'Business Owner',
            'Freelancer',
            'Government Employee',
            'Retired',
            'Other'
        ];

        return view('diagnosa.form', [
            'title' => 'Form Diagnosa Gangguan Tidur',
            'occupations' => $occupations
        ]);
    }

    /**
     * Menyimpan data diagnosa
     */
    public function store(Request $request)
    {
        // Validasi
        $validated = $request->validate([
            'nama_pasien' => 'required|string|max:100',
            'gender' => 'required|in:Male,Female',
            'age' => 'required|integer|min:1|max:120',
            'occupation' => 'required|string|max:50',
            'sleep_duration' => 'required|numeric|min:0|max:24',
            'quality_of_sleep' => 'required|integer|min:1|max:10',
            'physical_activity' => 'required|integer|min:0',
            'stress_level' => 'required|integer|min:1|max:10',
            'bmi_category' => 'required|in:Normal,Overweight,Obese,Underweight',
            'blood_pressure' => 'required|regex:/^\d{2,3}\/\d{2,3}$/',
        ]);

        // Simpan ke database
        $diagnosa = Diagnosa::create($validated);

        // Redirect ke halaman hasil
        return redirect()->route('diagnosa.show', $diagnosa->id)
            ->with('success', 'Data diagnosa berhasil disimpan!');
    }

    /**
     * Menampilkan hasil diagnosa
     */
    public function show($id)
    {
        $diagnosa = Diagnosa::findOrFail($id);
        
        // Panggil API internal untuk prediksi
        $hasil = $this->getPredictionFromAPI($diagnosa);
        
        return view('diagnosa.hasil', [
            'title' => 'Hasil Diagnosa',
            'diagnosa' => $diagnosa,
            'hasil' => $hasil
        ]);
    }

    /**
     * Panggil API predict untuk mendapatkan hasil
     */
    private function getPredictionFromAPI($diagnosa)
    {
        try {
            // Siapkan data untuk API
            $data = [
                'gender' => $diagnosa->gender,
                'age' => $diagnosa->age,
                'occupation' => $diagnosa->occupation,
                'sleep_duration' => $diagnosa->sleep_duration,
                'quality_of_sleep' => $diagnosa->quality_of_sleep,
                'physical_activity' => $diagnosa->physical_activity,
                'stress_level' => $diagnosa->stress_level,
                'bmi_category' => $diagnosa->bmi_category,
                'blood_pressure' => $diagnosa->blood_pressure,
            ];
            
            // Panggil API internal (gunakan localhost dengan port 8000)
            $response = Http::timeout(10)->post('http://localhost:8000/api/predict', $data);
            
            if ($response->successful()) {
                $result = $response->json();
                
                // Update database dengan hasil dari API
                $diagnosa->update([
                    'hasil_prediksi' => $result['data']['prediction'] ?? $result['data']['disorder'] ?? 'Unknown',
                    'confidence' => $result['data']['confidence'] ?? 0.0
                ]);
                
                return $result['data'];
            }
            
        } catch (\Exception $e) {
            // Fallback ke dummy jika API error
            Log::error('API call failed: ' . $e->getMessage());
        }
        
        // Fallback ke fungsi dummy
        return $this->generateDummyResult($diagnosa);
    }

    /**
     * Generate hasil dummy (fallback jika API error)
     */
    private function generateDummyResult($diagnosa)
    {
        // Logika dummy sederhana
        $score = 0;
        
        // Hitung score berdasarkan data
        if ($diagnosa->sleep_duration < 6) $score += 30;
        if ($diagnosa->quality_of_sleep <= 5) $score += 25;
        if ($diagnosa->stress_level >= 7) $score += 20;
        if ($diagnosa->physical_activity < 30) $score += 15;
        if ($diagnosa->bmi_category == 'Obese') $score += 10;
        
        // Tentukan hasil berdasarkan score
        if ($score >= 70) {
            $disorder = 'Insomnia';
            $confidence = rand(75, 95) / 100;
        } elseif ($score >= 50) {
            $disorder = 'Sleep Apnea';
            $confidence = rand(70, 90) / 100;
        } else {
            $disorder = 'None';
            $confidence = rand(85, 98) / 100;
        }
        
        // Update database dengan hasil dummy
        $diagnosa->update([
            'hasil_prediksi' => $disorder,
            'confidence' => $confidence
        ]);
        
        // Rekomendasi berdasarkan hasil
        $recommendations = $this->getRecommendations($disorder, $diagnosa);
        
        return [
            'disorder' => $disorder,
            'confidence' => $confidence,
            'score' => $score,
            'recommendations' => $recommendations,
            'description' => $this->getDisorderDescription($disorder),
            'prediction' => $disorder  // alias untuk compatibility
        ];
    }

    /**
     * Dapatkan rekomendasi berdasarkan gangguan
     */
    private function getRecommendations($disorder, $diagnosa)
    {
        $recommendations = [];
        
        switch ($disorder) {
            case 'Insomnia':
                $recommendations = [
                    'Coba tidur dan bangun pada waktu yang sama setiap hari',
                    'Hindari kafein dan alkohol sebelum tidur',
                    'Buat lingkungan tidur yang nyaman dan gelap',
                    'Lakukan relaksasi sebelum tidur seperti meditasi atau membaca',
                    'Batasi penggunaan gadget 1 jam sebelum tidur'
                ];
                break;
                
            case 'Sleep Apnea':
                $recommendations = [
                    'Konsultasi dengan dokter spesialis tidur',
                    'Pertimbangkan penggunaan CPAP machine',
                    'Turunkan berat badan jika mengalami kelebihan berat badan',
                    'Hindari alkohol dan obat penenang',
                    'Coba tidur dengan posisi miring'
                ];
                break;
                
            default:
                $recommendations = [
                    'Pertahankan durasi tidur 7-9 jam per hari',
                    'Lakukan aktivitas fisik rutin minimal 30 menit per hari',
                    'Kelola stres dengan teknik relaksasi',
                    'Pertahankan pola makan sehat dan berat badan ideal',
                    'Buat jadwal tidur yang konsisten'
                ];
        }
        
        // Tambahkan rekomendasi berdasarkan data spesifik
        if ($diagnosa->physical_activity < 30) {
            $recommendations[] = 'Tingkatkan aktivitas fisik minimal 30 menit per hari';
        }
        
        if ($diagnosa->stress_level >= 7) {
            $recommendations[] = 'Coba teknik manajemen stres seperti yoga atau meditasi';
        }
        
        return $recommendations;
    }

    /**
     * Deskripsi gangguan
     */
    private function getDisorderDescription($disorder)
    {
        $descriptions = [
            'Insomnia' => 'Kesulitan untuk memulai tidur, mempertahankan tidur, atau bangun terlalu pagi dengan perasaan tidak segar.',
            'Sleep Apnea' => 'Gangguan pernapasan saat tidur yang ditandai dengan henti napas berulang selama tidur.',
            'None' => 'Tidak terdeteksi gangguan tidur yang signifikan. Pertahankan pola hidup sehat.'
        ];
        
        return $descriptions[$disorder] ?? 'Gangguan tidur tidak spesifik.';
    }
}