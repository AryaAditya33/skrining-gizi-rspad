<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNutritionScreeningRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Identitas Pasien
            'no_rm'             => ['required', 'string', 'max:30'],
            'nama'              => ['required', 'string', 'max:150'],
            'tgl_lahir'         => ['required', 'date'],
            'jenis_kelamin'     => ['required', 'in:L,P'],

            // Meta Skrining
            'screening_at'      => ['required', 'date'],
            'nutritionist_name' => ['required', 'string', 'max:150'],
            'screening_type'    => ['required', 'in:obstetri,ginekologi_onkologi'],

            // Jalur A: Obstetri
            'obs_reduced_intake'       => ['required_if:screening_type,obstetri', 'nullable', 'boolean'],
            'obs_metabolic_disorder'   => ['required_if:screening_type,obstetri', 'nullable', 'boolean'],
            'obs_metabolic_detail'     => ['nullable', 'string', 'max:255'],
            'obs_abnormal_weight_gain' => ['required_if:screening_type,obstetri', 'nullable', 'boolean'],
            'obs_low_hb_hct'           => ['required_if:screening_type,obstetri', 'nullable', 'boolean'],

            // Jalur B: Ginekologi / Onkologi
            'gyn_weight_loss_code'        => ['required_if:screening_type,ginekologi_onkologi', 'nullable', 'in:none,unsure,loss_1_5,loss_6_10,loss_11_15,loss_gt_15,loss_unsure'],
            'gyn_reduced_intake'          => ['required_if:screening_type,ginekologi_onkologi', 'nullable', 'boolean'],
            'gyn_has_special_diagnosis'   => ['required_if:screening_type,ginekologi_onkologi', 'nullable', 'boolean'],
            'gyn_special_diagnoses'       => ['nullable', 'array'],
            'gyn_special_diagnoses.*'     => ['string', 'max:50'],
            'gyn_special_diagnosis_other' => ['nullable', 'string', 'max:255'],

            // Pelaporan TTG
            'is_reported_to_ttg' => ['nullable', 'boolean'],
            'reported_to_ttg_at' => ['nullable', 'date'],
        ];
    }
}