<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Diagnosa;
use Carbon\Carbon;

class DiagnosaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [];
        
        // Generate 20 data dummy
        $names = ['John Doe', 'Jane Smith', 'Robert Johnson', 'Maria Garcia', 'David Brown', 
                  'Sarah Wilson', 'Michael Taylor', 'Emily Anderson', 'James Thomas', 'Lisa Martin',
                  'Daniel Lee', 'Jennifer White', 'Paul Harris', 'Karen Clark', 'Mark Lewis',
                  'Susan Walker', 'Steven Hall', 'Jessica Young', 'Kevin King', 'Nancy Scott'];
        
        $occupations = ['Software Engineer', 'Doctor', 'Nurse', 'Teacher', 'Student', 
                       'Business Owner', 'Freelancer', 'Government Employee', 'Retired', 'Other'];
        
        $bmiCategories = ['Normal', 'Overweight', 'Obese', 'Underweight'];
        $disorders = ['Insomnia', 'Sleep Apnea', 'None'];
        
        for ($i = 0; $i < 20; $i++) {
            $gender = $i % 2 == 0 ? 'Male' : 'Female';
            $age = rand(20, 65);
            $sleepDuration = rand(50, 90) / 10; // 5.0 - 9.0
            $quality = rand(3, 9);
            $activity = rand(20, 120);
            $stress = rand(3, 9);
            $bmi = $bmiCategories[array_rand($bmiCategories)];
            $bpSystolic = rand(110, 150);
            $bpDiastolic = rand(70, 95);
            
            // Tentukan hasil berdasarkan data
            if ($sleepDuration < 6 && $stress > 7) {
                $disorder = 'Insomnia';
                $confidence = rand(75, 95) / 100;
            } elseif ($sleepDuration < 6 && $bmi == 'Obese') {
                $disorder = 'Sleep Apnea';
                $confidence = rand(70, 90) / 100;
            } else {
                $disorder = 'None';
                $confidence = rand(85, 98) / 100;
            }
            
            $data[] = [
                'nama_pasien' => $names[$i],
                'gender' => $gender,
                'age' => $age,
                'occupation' => $occupations[array_rand($occupations)],
                'sleep_duration' => $sleepDuration,
                'quality_of_sleep' => $quality,
                'physical_activity' => $activity,
                'stress_level' => $stress,
                'bmi_category' => $bmi,
                'blood_pressure' => $bpSystolic . '/' . $bpDiastolic,
                'hasil_prediksi' => $disorder,
                'confidence' => $confidence,
                'created_at' => Carbon::now()->subDays(rand(0, 30)),
                'updated_at' => Carbon::now()->subDays(rand(0, 30)),
            ];
        }
        
        // Hapus data lama
        Diagnosa::truncate();
        
        // Insert data baru
        foreach ($data as $item) {
            Diagnosa::create($item);
        }
        
        $this->command->info('✅ Data dummy diagnosa berhasil dibuat!');
        $this->command->info('📊 Total data: ' . count($data));
    }
}