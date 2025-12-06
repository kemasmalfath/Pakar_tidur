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
        'hasil_prediksi',
        'confidence',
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
        'confidence' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Relationship dengan User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}