<?php

namespace App\Services;

class NutritionScreeningService
{
    public const WEIGHT_LOSS_SCORES = [
        'none'        => 0,
        'unsure'      => 2,
        'loss_1_5'    => 1,
        'loss_6_10'   => 2,
        'loss_11_15'  => 3,
        'loss_gt_15'  => 4,
        'loss_unsure' => 2,
    ];

    public const SPECIAL_DIAGNOSIS_OPTIONS = [
        'DM',
        'Ginjal',
        'Hati',
        'Jantung',
        'Paru',
        'Stroke',
        'Kanker',
        'Penurunan Imunitas',
        'Geriatri',
    ];

    public function preparePayload(array $data): array
    {
        $isReported = (bool) ($data['is_reported_to_ttg'] ?? false);

        $base = [
            'patient_id'         => $data['patient_id'],
            'nutritionist_id'    => $data['nutritionist_id'] ?? null,
            'nutritionist_name'  => $data['nutritionist_name'],
            'screening_at'       => $data['screening_at'],
            'screening_type'     => $data['screening_type'],
            'is_reported_to_ttg' => $isReported,
            'reported_to_ttg_at' => $isReported ? ($data['reported_to_ttg_at'] ?? now()) : null,
        ];

        if ($data['screening_type'] === 'obstetri') {
            $q1 = (bool) $data['obs_reduced_intake'];
            $q2 = (bool) $data['obs_metabolic_disorder'];
            $q3 = (bool) $data['obs_abnormal_weight_gain'];
            $q4 = (bool) $data['obs_low_hb_hct'];

            $totalYes = (int) $q1 + (int) $q2 + (int) $q3 + (int) $q4;

            return array_merge($base, [
                'obs_reduced_intake'          => $q1,
                'obs_metabolic_disorder'      => $q2,
                'obs_metabolic_detail'        => $q2 ? ($data['obs_metabolic_detail'] ?? null) : null,
                'obs_abnormal_weight_gain'    => $q3,
                'obs_low_hb_hct'              => $q4,
                // Reset kolom Jalur B agar data tetap bersih saat edit ganti jalur
                'gyn_weight_loss_code'        => null,
                'gyn_weight_loss_score'       => null,
                'gyn_reduced_intake'          => null,
                'gyn_reduced_intake_score'    => null,
                'gyn_has_special_diagnosis'   => null,
                'gyn_special_diagnoses'       => null,
                'gyn_special_diagnosis_other' => null,
                'total_score'                 => $totalYes,
                'needs_ttg_followup'          => $totalYes >= 1,
            ]);
        }

        // Jalur B: Ginekologi / Onkologi
        $weightCode     = $data['gyn_weight_loss_code'];
        $weightScore    = self::WEIGHT_LOSS_SCORES[$weightCode];
        $reducedIntake  = (bool) $data['gyn_reduced_intake'];
        $intakeScore    = $reducedIntake ? 1 : 0;
        $hasSpecialDiag = (bool) $data['gyn_has_special_diagnosis'];
        $totalScore     = $weightScore + $intakeScore;

        return array_merge($base, [
            // Reset kolom Jalur A
            'obs_reduced_intake'          => null,
            'obs_metabolic_disorder'      => null,
            'obs_metabolic_detail'        => null,
            'obs_abnormal_weight_gain'    => null,
            'obs_low_hb_hct'              => null,
            // Isi kolom Jalur B
            'gyn_weight_loss_code'        => $weightCode,
            'gyn_weight_loss_score'       => $weightScore,
            'gyn_reduced_intake'          => $reducedIntake,
            'gyn_reduced_intake_score'    => $intakeScore,
            'gyn_has_special_diagnosis'   => $hasSpecialDiag,
            'gyn_special_diagnoses'       => $hasSpecialDiag ? array_values($data['gyn_special_diagnoses'] ?? []) : null,
            'gyn_special_diagnosis_other' => $hasSpecialDiag ? ($data['gyn_special_diagnosis_other'] ?? null) : null,
            'total_score'                 => $totalScore,
            'needs_ttg_followup'          => ($totalScore >= 2) || $hasSpecialDiag,
        ]);
    }
}