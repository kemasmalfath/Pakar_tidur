<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Diagnosa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class PredictController extends Controller
{
    /**
     * Endpoint untuk prediksi gangguan tidur
     * API: POST /api/predict
     */
    public function predict(Request $request)
    {
        try {
            // Validasi input
            $validated = $request->validate([
                'gender' => 'required|in:Male,Female',
                'age' => 'required|integer|min:1|max:120',
                'occupation' => 'required|string|max:50',
                'sleep_duration' => 'required|numeric|min:0|max:24',
                'quality_of_sleep' => 'required|integer|min:1|max:10',
                'physical_activity' => 'required|integer|min:0',
                'stress_level' => 'required|integer|min:1|max:10',
                'bmi_category' => 'required|in:Normal,Overweight,Obese,Underweight',
                'blood_pressure' => 'required|string|max:10',
            ]);

            // Simpan ke database (opsional)
            $diagnosa = Diagnosa::create([
                'nama_pasien' => 'API User',
                'gender' => $validated['gender'],
                'age' => $validated['age'],
                'occupation' => $validated['occupation'],
                'sleep_duration' => $validated['sleep_duration'],
                'quality_of_sleep' => $validated['quality_of_sleep'],
                'physical_activity' => $validated['physical_activity'],
                'stress_level' => $validated['stress_level'],
                'bmi_category' => $validated['bmi_category'],
                'blood_pressure' => $validated['blood_pressure'],
            ]);

            // OPTIONAL: Kirim request ke Python ML API
            // $pythonResponse = $this->callPythonAPI($validated);
            
            // Untuk sementara, return hasil dummy
            $result = $this->generateDummyPrediction($validated);
            
            // Update database dengan hasil
            $diagnosa->update([
                'hasil_prediksi' => $result['disorder'],
                'confidence' => $result['confidence']
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Prediksi berhasil',
                'data' => [
                    'diagnosa_id' => $diagnosa->id,
                    'prediction' => $result['disorder'],
                    'confidence' => $result['confidence'],
                    'recommendations' => $result['recommendations'],
                    'description' => $result['description']
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('API Predict Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada server',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate prediksi dummy (nanti diganti dengan panggilan ke Python)
     */
    private function generateDummyPrediction($data)
    {
        // Logika dummy sederhana
        $score = 0;
        
        // Hitung score berdasarkan data
        if ($data['sleep_duration'] < 6) $score += 30;
        if ($data['quality_of_sleep'] <= 5) $score += 25;
        if ($data['stress_level'] >= 7) $score += 20;
        if ($data['physical_activity'] < 30) $score += 15;
        if ($data['bmi_category'] == 'Obese') $score += 10;
        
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
        
        // Rekomendasi
        $recommendations = $this->getRecommendations($disorder, $data);
        
        // Deskripsi
        $description = $this->getDisorderDescription($disorder);
        
        return [
            'disorder' => $disorder,
            'confidence' => $confidence,
            'score' => $score,
            'recommendations' => $recommendations,
            'description' => $description
        ];
    }

    /**
     * Contoh: Panggil API Python
     */
    private function callPythonAPI($data)
    {
        // URL API Python (nanti diisi oleh teman Anda)
        $pythonApiUrl = env('PYTHON_API_URL', 'http://localhost:5000/predict');
        
        try {
            $response = Http::timeout(30)->post($pythonApiUrl, [
                'features' => $data
            ]);
            
            if ($response->successful()) {
                return $response->json();
            } else {
                throw new \Exception('Python API error: ' . $response->status());
            }
        } catch (\Exception $e) {
            Log::error('Python API call failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Dapatkan rekomendasi
     */
    private function getRecommendations($disorder, $data)
    {
        $recommendations = [];
        
        switch ($disorder) {
            case 'Insomnia':
                $recommendations = [
                    'Tidur dan bangun pada waktu yang sama setiap hari',
                    'Hindari kafein dan alkohol sebelum tidur',
                    'Buat lingkungan tidur yang nyaman',
                    'Lakukan relaksasi sebelum tidur'
                ];
                break;
                
            case 'Sleep Apnea':
                $recommendations = [
                    'Konsultasi dengan dokter spesialis tidur',
                    'Pertimbangkan penggunaan CPAP machine',
                    'Turunkan berat badan jika perlu',
                    'Hindari alkohol dan obat penenang'
                ];
                break;
                
            default:
                $recommendations = [
                    'Pertahankan durasi tidur 7-9 jam per hari',
                    'Lakukan aktivitas fisik rutin',
                    'Kelola stres dengan teknik relaksasi',
                    'Pertahankan pola makan sehat'
                ];
        }
        
        if ($data['physical_activity'] < 30) {
            $recommendations[] = 'Tingkatkan aktivitas fisik minimal 30 menit per hari';
        }
        
        if ($data['stress_level'] >= 7) {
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
            'Insomnia' => 'Kesulitan untuk memulai tidur, mempertahankan tidur, atau bangun terlalu pagi.',
            'Sleep Apnea' => 'Gangguan pernapasan saat tidur dengan henti napas berulang.',
            'None' => 'Tidak terdeteksi gangguan tidur yang signifikan.'
        ];
        
        return $descriptions[$disorder] ?? 'Gangguan tidur tidak spesifik.';
    }

    /**
     * Endpoint untuk test koneksi
     * API: GET /api/health
     */
    public function health()
    {
        return response()->json([
            'success' => true,
            'message' => 'API Sistem Pakar Gangguan Tidur',
            'version' => '1.0.0',
            'status' => 'operational',
            'timestamp' => now()->toISOString()
        ]);
    }

    /**
     * Endpoint untuk mendapatkan semua data diagnosa (untuk training ML)
     * API: GET /api/diagnosas
     */
    public function getAllDiagnosas()
    {
        $diagnosas = Diagnosa::select([
            'gender', 'age', 'occupation', 'sleep_duration', 'quality_of_sleep',
            'physical_activity', 'stress_level', 'bmi_category', 'blood_pressure',
            'hasil_prediksi as sleep_disorder'
        ])->get();
        
        return response()->json([
            'success' => true,
            'count' => $diagnosas->count(),
            'data' => $diagnosas
        ]);
    }
}