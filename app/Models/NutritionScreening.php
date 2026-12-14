<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class NutritionScreening extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'patient_id',
        'nutritionist_id',
        'nutritionist_name',
        'screening_at',
        'form_version',
        'screening_type',
        'obs_reduced_intake',
        'obs_metabolic_disorder',
        'obs_metabolic_detail',
        'obs_abnormal_weight_gain',
        'obs_low_hb_hct',
        'gyn_weight_loss_code',
        'gyn_weight_loss_score',
        'gyn_reduced_intake',
        'gyn_reduced_intake_score',
        'gyn_has_special_diagnosis',
        'gyn_special_diagnoses',
        'gyn_special_diagnosis_other',
        'total_score',
        'needs_ttg_followup',
        'is_reported_to_ttg',
        'reported_to_ttg_at',
    ];

    protected $casts = [
        'screening_at' => 'datetime',
        'obs_reduced_intake' => 'boolean',
        'obs_metabolic_disorder' => 'boolean',
        'obs_abnormal_weight_gain' => 'boolean',
        'obs_low_hb_hct' => 'boolean',
        'gyn_reduced_intake' => 'boolean',
        'gyn_has_special_diagnosis' => 'boolean',
        'gyn_special_diagnoses' => 'array',
        'needs_ttg_followup' => 'boolean',
        'is_reported_to_ttg' => 'boolean',
        'reported_to_ttg_at' => 'datetime',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function nutritionist(): BelongsTo
    {
        return $this->belongsTo(User::class, 'nutritionist_id');
    }
}