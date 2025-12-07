<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('diagnosas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            
            // 12 VARIABEL INPUT
            $table->string('nama_pasien');
            $table->enum('gender', ['Male', 'Female']);
            $table->integer('age');
            $table->string('occupation');
            $table->decimal('sleep_duration', 3, 1); // 6.1 (jam)
            $table->integer('quality_of_sleep'); // 1-10
            $table->integer('physical_activity'); // menit per hari
            $table->integer('stress_level'); // 1-10
            $table->enum('bmi_category', ['Normal', 'Overweight', 'Obese', 'Underweight']);
            $table->string('blood_pressure'); // format: 120/80
            $table->integer('heart_rate'); // detak jantung (bpm)
            $table->integer('daily_steps'); // langkah harian
            
            // HASIL PREDIKSI (dari AI)
            $table->string('sleep_disorder')->nullable(); // 'Insomnia', 'Sleep Apnea', 'None'
            $table->decimal('confidence', 5, 2)->nullable(); // 0.00 - 1.00
            $table->decimal('score', 5, 2)->nullable(); // skor risiko 0-10
            $table->boolean('is_real_prediction')->default(false); // apakah dari AI atau fallback
            
            // HAPUS field berikut karena bukan bagian dari 12 variabel:
            // $table->integer('exercise')->nullable(); // jika ada, hapus
            // $table->integer('caffeine_intake')->nullable(); // jika ada, hapus
            // $table->integer('alcohol_consumption')->nullable(); // jika ada, hapus
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diagnosas');
    }
};