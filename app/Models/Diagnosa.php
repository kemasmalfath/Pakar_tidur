<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Diagnosa extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     * HANYA 12 VARIABEL + hasil
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'nama_pasien',
        'gender',
        'age',
        'occupation',
        'sleep_duration',
        'quality_of_sleep',
        'physical_activity',
        'stress_level',
        'bmi_category',
        'blood_pressure',
        // 2 VARIABEL TAMBAHAN untuk melengkapi 12
        'heart_rate',
        'daily_steps',
        // HASIL PREDIKSI
        'sleep_disorder',  // ganti dari 'hasil_prediksi'
        'confidence',
        'score',           // tambah ini
        'is_real_prediction',
        // HAPUS field berikut karena BUKAN bagian dari 12 variabel:
        // 'exercise',
        // 'caffeine_intake', 
        // 'alcohol_consumption',
        // 'predicted_at',
        // 'prediction_source',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'sleep_duration' => 'decimal:1',
        'quality_of_sleep' => 'integer',
        'physical_activity' => 'integer',
        'stress_level' => 'integer',
        // Field untuk 12 variabel
        'heart_rate' => 'integer',
        'daily_steps' => 'integer',
        // HAPUS cast untuk field yang dihapus:
        // 'exercise' => 'integer',
        // 'caffeine_intake' => 'integer',
        // 'alcohol_consumption' => 'integer',
        // Hasil prediksi
        'confidence' => 'decimal:2',
        'score' => 'decimal:2',  // tambah ini
        'is_real_prediction' => 'boolean',
        // Timestamps
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = [
        'sleep_disorder_display',
        'disorder_badge_color',
        'confidence_percent',
        'score_formatted',
        'prediction_source_label',
        'disorder_icon',
        'gender_label',
        'bmi_badge_color',
    ];

    /**
     * Relationship dengan User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope untuk prediksi AI real
     */
    public function scopeRealPrediction($query)
    {
        return $query->where('is_real_prediction', true);
    }

    /**
     * Scope untuk prediksi dummy/fallback
     */
    public function scopeDummyPrediction($query)
    {
        return $query->where('is_real_prediction', false);
    }

    /**
     * Get prediction source label
     * Diperbarui karena tidak ada prediction_source lagi
     */
    public function getPredictionSourceLabelAttribute()
    {
        return $this->is_real_prediction 
            ? '🤖 Model AI Python' 
            : '⚠️ Sistem Fallback';
    }

    /**
     * Auto set predicted_at saat simpan hasil (tidak perlu lagi)
     * Ganti dengan method untuk mengatur sleep_disorder
     */
    public function setSleepDisorderAttribute($value)
    {
        $this->attributes['sleep_disorder'] = $value;
        // Tidak perlu predicted_at karena tidak ada kolomnya
    }

    /**
     * Format confidence ke persen
     */
    public function getConfidencePercentAttribute()
    {
        return $this->confidence ? round($this->confidence * 100, 1) . '%' : 'N/A';
    }

    /**
     * Format score untuk display
     */
    public function getScoreFormattedAttribute()
    {
        return $this->score ? number_format($this->score, 1) : 'N/A';
    }

    /**
     * Check if this is AI prediction
     */
    public function isAIPrediction()
    {
        return $this->is_real_prediction;
    }

    /**
     * Get sleep disorder display text
     */
    public function getSleepDisorderDisplayAttribute()
    {
        $disorder = $this->sleep_disorder;
        
        if (empty($disorder) || $disorder == 'NULL' || $disorder == 'null') {
            return 'Belum diproses';
        }
        
        if ($disorder == 'No Sleep Disorder' || $disorder == 'No Disorder' || $disorder == 'Normal') {
            return 'None';
        }
        
        return $disorder ?? 'Belum diproses';
    }

    /**
     * Get disorder badge color
     */
    public function getDisorderBadgeColorAttribute()
    {
        $disorder = $this->sleep_disorder_display;
        
        return match($disorder) {
            'None' => 'success',
            'Insomnia' => 'warning',
            'Sleep Apnea' => 'danger',
            default => 'secondary'
        };
    }

    /**
     * Get disorder icon
     */
    public function getDisorderIconAttribute()
    {
        $disorder = $this->sleep_disorder_display;
        
        return match($disorder) {
            'Insomnia' => 'bi-moon',
            'Sleep Apnea' => 'bi-wind',
            'None' => 'bi-check-circle',
            default => 'bi-question-circle'
        };
    }

    /**
     * Get gender label in Bahasa
     */
    public function getGenderLabelAttribute()
    {
        return $this->gender === 'Male' ? 'Laki-laki' : 'Perempuan';
    }

    /**
     * Get BMI badge color
     */
    public function getBmiBadgeColorAttribute()
    {
        return match($this->bmi_category) {
            'Normal' => 'success',
            'Overweight' => 'warning',
            'Obese' => 'danger',
            'Underweight' => 'info',
            default => 'secondary'
        };
    }

    /**
     * Scope untuk filter berdasarkan sleep disorder
     */
    public function scopeFilterByDisorder($query, $disorder)
    {
        if (empty($disorder)) {
            return $query;
        }

        return $query->where('sleep_disorder', $disorder)
            ->orWhere('sleep_disorder', 'like', "%{$disorder}%");
    }

    /**
     * Scope untuk filter berdasarkan gender
     */
    public function scopeFilterByGender($query, $gender)
    {
        if (empty($gender)) {
            return $query;
        }

        return $query->where('gender', $gender);
    }

    /**
     * Scope untuk filter berdasarkan tanggal
     */
    public function scopeFilterByDate($query, $date)
    {
        if (empty($date)) {
            return $query;
        }

        return $query->whereDate('created_at', $date);
    }

    /**
     * Get quality of sleep badge color
     */
    public function getQualityBadgeColorAttribute()
    {
        if ($this->quality_of_sleep >= 8) {
            return 'success';
        } elseif ($this->quality_of_sleep >= 5) {
            return 'warning';
        } else {
            return 'danger';
        }
    }

    /**
     * Get sleep duration progress bar color
     */
    public function getSleepDurationColorAttribute()
    {
        if ($this->sleep_duration >= 7) {
            return 'success';
        } elseif ($this->sleep_duration >= 5) {
            return 'warning';
        } else {
            return 'danger';
        }
    }

    /**
     * Get sleep duration progress width
     */
    public function getSleepDurationWidthAttribute()
    {
        return min(100, ($this->sleep_duration / 9) * 100);
    }
}