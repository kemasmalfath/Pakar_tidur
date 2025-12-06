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
            $table->string('nama_pasien');
            $table->enum('gender', ['Male', 'Female']);
            $table->integer('age');
            $table->string('occupation');
            $table->decimal('sleep_duration', 3, 1); // 6.1
            $table->integer('quality_of_sleep'); // 1-10
            $table->integer('physical_activity'); // menit per hari
            $table->integer('stress_level'); // 1-10
            $table->enum('bmi_category', ['Normal', 'Overweight', 'Obese', 'Underweight']);
            $table->string('blood_pressure'); // format: 126/83
            
            // Hasil prediksi (nanti dari ML)
            $table->string('hasil_prediksi')->nullable(); // 'Insomnia', 'Sleep Apnea', 'None'
            $table->decimal('confidence', 5, 2)->nullable(); // 0.00 - 1.00
            
            $table->timestamps();
            $table->softDeletes(); // optional: untuk soft delete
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
