<?php

namespace App\Http\Controllers;

use App\Models\Diagnosa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DiagnosaController extends Controller
{
    private $pythonApiUrl;
    
    public function __construct()
    {
        // Ambil URL API Python dari .env
        $this->pythonApiUrl = env('PYTHON_API_URL', 'http://localhost:5000');
    }
    
    /**
     * Menampilkan form diagnosa
     */
    public function index()
    {
        // DAFTAR PEKERJAAN DISESUAIKAN DENGAN MODEL/DATASET
        $occupations = [
            'Doctor',
            'Nurse',
            'Software Engineer',
            'Engineer',
            'Teacher',
            'Scientist',
            'Accountant',
            'Lawyer',
            'Sales Representative',
            'Salesperson',
            'Manager',
        ];
        
        $bmiCategories = ['Normal', 'Overweight', 'Obese', 'Underweight'];
        $genders = ['Male', 'Female'];

        return view('diagnosa.form', [
            'title' => 'Form Diagnosa Gangguan Tidur',
            'occupations' => $occupations,
            'bmi_categories' => $bmiCategories,
            'genders' => $genders
        ]);
    }

    /**
     * Menyimpan data diagnosa (HANYA 12 VARIABEL)
     */
    public function store(Request $request)
    {
        // Validasi HANYA 12 VARIABEL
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
            'blood_pressure' => 'required|string',
            'heart_rate' => 'required|integer|min:30|max:200',
            'daily_steps' => 'required|integer|min:0',
        ]);

        // Simpan ke database (HANYA 12 VARIABEL)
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
        // DEBUG: Log parameter untuk memastikan
        Log::info('DiagnosaController@show called', ['id' => $id, 'type' => gettype($id)]);
        
        // Jika $id adalah "history", redirect ke halaman history
        if ($id === 'history' || $id === 'diagnosa/history') {
            return redirect()->route('diagnosa.history');
        }
        
        $diagnosa = Diagnosa::findOrFail($id);
        
        // Jika belum ada hasil prediksi, panggil API Python
        if (!$diagnosa->sleep_disorder) {
            // Panggil API Python untuk prediksi REAL (gunakan 12 fitur)
            $hasil = $this->getPredictionFromPythonAPI($diagnosa); // ✅ BENAR: PythonAPI
            
            // Simpan hasil ke database
            $this->savePredictionToDatabase($diagnosa, $hasil);
            
            $diagnosa->refresh(); // Refresh data terbaru
        }
        
        return view('diagnosa.hasil', [
            'title' => 'Hasil Diagnosa',
            'diagnosa' => $diagnosa,
            'hasil' => $this->formatResultForView($diagnosa)
        ]);
    }

    /**
     * Menampilkan riwayat diagnosa dengan filter
     */
    public function history(Request $request)
    {
        $query = Diagnosa::query();
        
        // Filter berdasarkan tanggal
        if ($request->has('date') && $request->date) {
            $query->whereDate('created_at', $request->date);
        }
        
        // Filter berdasarkan gangguan tidur
        if ($request->has('disorder') && $request->disorder) {
            $disorder = $request->disorder;
            if ($disorder == 'None') {
                $query->where(function($q) {
                    $q->where('sleep_disorder', 'None')
                      ->orWhere('sleep_disorder', 'No Sleep Disorder')
                      ->orWhere('sleep_disorder', 'No Disorder')
                      ->orWhere('sleep_disorder', 'Normal');
                });
            } else {
                $query->where('sleep_disorder', $disorder);
            }
        }
        
        // Filter berdasarkan gender
        if ($request->has('gender') && $request->gender) {
            $query->where('gender', $request->gender);
        }
        
        $diagnosas = $query->latest()->paginate(10);
        
        // Count untuk stats cards
        $insomniaCount = Diagnosa::where('sleep_disorder', 'Insomnia')->count();
        $sleepApneaCount = Diagnosa::where('sleep_disorder', 'Sleep Apnea')->count();
        $normalCount = Diagnosa::where(function($query) {
            $query->where('sleep_disorder', 'None')
                  ->orWhere('sleep_disorder', 'No Sleep Disorder')
                  ->orWhere('sleep_disorder', 'No Disorder')
                  ->orWhere('sleep_disorder', 'Normal');
        })->count();
        
        return view('diagnosa.history', compact(
            'diagnosas', 
            'insomniaCount', 
            'sleepApneaCount', 
            'normalCount'
        ));
    }

    /**
     * Menghapus diagnosa
     */
    public function destroy($id)
    {
        $diagnosa = Diagnosa::findOrFail($id);
        $diagnosa->delete();
        
        return redirect()->route('diagnosa.history')
            ->with('success', 'Diagnosa berhasil dihapus');
    }

    /**
     * Simpan hasil prediksi ke database
     */
    private function savePredictionToDatabase($diagnosa, $hasil)
    {
        $disorder = $hasil['disorder'] ?? 'Unknown';
        
        // NORMALIZE: "No Sleep Disorder" -> "None"
        if ($disorder == 'No Sleep Disorder' || $disorder == 'No Disorder') {
            $disorder = 'None';
        }
        
        $diagnosa->update([
            'sleep_disorder' => $disorder,
            'confidence' => $hasil['confidence'] ?? 0,
            'score' => $hasil['score'] ?? rand(6, 9), // beri nilai default
            'is_real_prediction' => $hasil['is_real_ai'] ?? false,
        ]);
    }

    /**
     * Format hasil untuk view
     */
    private function formatResultForView($diagnosa)
    {
        return [
            'disorder' => $diagnosa->sleep_disorder_display,
            'confidence' => $diagnosa->confidence,
            'score' => $diagnosa->score,
            'is_real_ai' => $diagnosa->is_real_prediction,
            'prediction_source' => $diagnosa->prediction_source_label,
            'recommendations' => $this->getRecommendations($diagnosa->sleep_disorder_display, $diagnosa),
            'description' => $this->getDisorderDescription($diagnosa->sleep_disorder_display),
        ];
    }

    /**
     * Panggil API Python Flask untuk prediksi REAL (12 FITUR)
     */
    private function getPredictionFromPythonAPI($diagnosa) // ✅ NAMA METHOD YANG BENAR
    {
        try {
            // Siapkan data untuk API Python (12 FITUR SAJA)
            $data = [
                'age' => (int) $diagnosa->age,
                'gender' => $diagnosa->gender,
                'occupation' => $diagnosa->occupation,
                'sleep_duration' => (float) $diagnosa->sleep_duration,
                'sleep_quality' => (int) $diagnosa->quality_of_sleep,
                'physical_activity' => (int) $diagnosa->physical_activity,
                'bmi' => $diagnosa->bmi_category,
                'heart_rate' => (int) $diagnosa->heart_rate,
                'daily_steps' => (int) $diagnosa->daily_steps,
                'stress_level' => (int) $diagnosa->stress_level,
                'blood_pressure' => $this->parseBloodPressure($diagnosa->blood_pressure),
            ];
            
            Log::info('Sending 12 features to Python API:', $data);
            
            // Panggil API Python Flask
            $response = Http::timeout(30)
                ->post($this->pythonApiUrl . '/api/predict', $data);
            
            if ($response->successful()) {
                $result = $response->json();
                Log::info('Python API response:', $result);
                
                $disorder = $result['prediction'] ?? $result['disorder'] ?? 'None';
                
                // NORMALIZE: "No Sleep Disorder" -> "None"
                if ($disorder == 'No Sleep Disorder' || $disorder == 'No Disorder') {
                    $disorder = 'None';
                }
                
                // Format hasil untuk view
                return [
                    'disorder' => $disorder,
                    'confidence' => $result['confidence'] ?? 0.85,
                    'score' => $result['score'] ?? rand(6, 9), // beri nilai default
                    'success' => $result['success'] ?? true,
                    'features_used' => $result['features_used'] ?? 12,
                    'model_expected' => $result['model_expected'] ?? 12,
                    'is_real_ai' => true,
                    'recommendations' => $this->getRecommendations($disorder, $diagnosa),
                    'description' => $this->getDisorderDescription($disorder),
                ];
            } else {
                Log::error('Python API failed:', ['status' => $response->status(), 'body' => $response->body()]);
                throw new \Exception('Python API returned error: ' . $response->status());
            }
            
        } catch (\Exception $e) {
            Log::error('Failed to call Python API: ' . $e->getMessage());
            
            // Fallback ke dummy jika API error
            return $this->generateDummyResult($diagnosa);
        }
    }
    
    /**
     * Konversi blood pressure string ke numeric (ambil systolic)
     */
    private function parseBloodPressure($bp)
    {
        if (is_numeric($bp)) {
            return (int) $bp;
        }
        
        // Contoh: "120/80" -> ambil 120
        if (strpos($bp, '/') !== false) {
            $parts = explode('/', $bp);
            return (int) $parts[0];
        }
        
        return 120; // default
    }

    /**
     * Generate hasil dummy (fallback jika API error)
     */
    private function generateDummyResult($diagnosa)
    {
        // Logika sederhana untuk fallback
        $sleepDuration = $diagnosa->sleep_duration;
        $stressLevel = $diagnosa->stress_level;
        $quality = $diagnosa->quality_of_sleep;
        
        if ($sleepDuration < 6 && $stressLevel > 7) {
            $disorder = 'Insomnia';
            $confidence = 0.85;
        } elseif ($diagnosa->bmi_category == 'Obese' && $diagnosa->heart_rate > 90) {
            $disorder = 'Sleep Apnea';
            $confidence = 0.75;
        } elseif ($sleepDuration >= 7 && $sleepDuration <= 9 && $quality >= 7) {
            $disorder = 'None';
            $confidence = 0.90;
        } else {
            $disorder = 'Insomnia';
            $confidence = 0.65;
        }
        
        return [
            'disorder' => $disorder,
            'confidence' => $confidence,
            'score' => rand(6, 9),
            'is_real_ai' => false,
            'note' => 'Using fallback prediction (Python API unavailable)',
            'recommendations' => $this->getRecommendations($disorder, $diagnosa),
            'description' => $this->getDisorderDescription($disorder),
        ];
    }

    /**
     * Dapatkan rekomendasi berdasarkan gangguan
     */
    private function getRecommendations($disorder, $diagnosa)
    {
        $recommendations = [];
        
        // NORMALIZE: "No Sleep Disorder" -> "None"
        if ($disorder == 'No Sleep Disorder' || $disorder == 'No Disorder') {
            $disorder = 'None';
        }
        
        switch ($disorder) {
            case 'Insomnia':
                $recommendations = [
                    'Buat jadwal tidur yang konsisten, tidur dan bangun pada waktu yang sama setiap hari',
                    'Hindari kafein, nikotin, dan alkohol 4-6 jam sebelum tidur',
                    'Buat lingkungan kamar tidur yang nyaman, gelap, dan sejuk',
                    'Lakukan relaksasi sebelum tidur seperti meditasi atau peregangan ringan',
                    'Batasi penggunaan gadget 1 jam sebelum tidur',
                    'Jika tidak bisa tidur dalam 20 menit, bangun dan lakukan aktivitas relaksasi sampai mengantuk',
                ];
                break;
                
            case 'Sleep Apnea':
                $recommendations = [
                    'Konsultasi dengan dokter spesialis tidur untuk diagnosis yang akurat',
                    'Turunkan berat badan jika termasuk kategori overweight atau obese',
                    'Hindari alkohol dan obat penenang sebelum tidur',
                    'Coba tidur miring untuk mengurangi dengkuran',
                    'Gunakan bantal khusus untuk sleep apnea jika direkomendasikan dokter',
                    'Pertimbangkan penggunaan CPAP (Continuous Positive Airway Pressure) jika diresepkan dokter',
                ];
                break;
                
            case 'None':
                $recommendations = [
                    'Pertahankan kebiasaan tidur sehat yang sudah Anda miliki',
                    'Lanjutkan aktivitas fisik rutin minimal 30 menit per hari',
                    'Kelola stres dengan baik melalui hobi atau meditasi',
                    'Jaga pola makan sehat dan berat badan ideal',
                    'Lakukan pemeriksaan kesehatan rutin setiap tahun',
                    'Batasi screen time sebelum tidur untuk menjaga kualitas tidur',
                ];
                break;
                
            default:
                $recommendations = [
                    'Konsultasikan dengan dokter spesialis tidur untuk evaluasi lebih lanjut',
                    'Jaga pola hidup sehat dengan diet seimbang dan olahraga teratur',
                    'Ciptakan rutinitas tidur yang konsisten',
                    'Kelola stres dengan teknik relaksasi atau konseling',
                ];
        }
        
        // Tambahkan rekomendasi berdasarkan data spesifik
        if ($diagnosa->physical_activity < 30) {
            $recommendations[] = 'Tingkatkan aktivitas fisik minimal 30 menit per hari';
        }
        
        if ($diagnosa->stress_level > 7) {
            $recommendations[] = 'Pertimbangkan teknik manajemen stres seperti yoga atau meditasi';
        }
        
        return $recommendations;
    }

    /**
     * Deskripsi gangguan
     */
    private function getDisorderDescription($disorder)
    {
        // NORMALIZE: "No Sleep Disorder" -> "None"
        if ($disorder == 'No Sleep Disorder' || $disorder == 'No Disorder') {
            $disorder = 'None';
        }
        
        $descriptions = [
            'Insomnia' => 'Insomnia adalah gangguan tidur yang ditandai dengan kesulitan untuk memulai atau mempertahankan tidur. Dapat disebabkan oleh stres, kecemasan, atau kebiasaan tidur yang buruk.',
            'Sleep Apnea' => 'Sleep Apnea adalah gangguan pernapasan saat tidur yang ditandai dengan henti napas berulang selama tidur. Dapat menyebabkan kantuk berlebihan di siang hari dan meningkatkan risiko hipertensi.',
            'None' => 'Tidak terdeteksi gangguan tidur yang signifikan. Pola tidur Anda dalam rentang normal dengan durasi dan kualitas yang cukup baik.',
        ];
        
        return $descriptions[$disorder] ?? 'Gangguan tidur yang memerlukan evaluasi lebih lanjut oleh dokter spesialis.';
    }
}
