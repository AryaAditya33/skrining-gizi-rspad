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
            Schema::create('nutrition_screenings', function (Blueprint $table) {
        $table->id();
        $table->foreignId('patient_id')->constrained('patients')->restrictOnDelete();
        $table->foreignId('nutritionist_id')->nullable()->constrained('users')->restrictOnDelete();
        $table->string('nutritionist_name', 150);
        $table->dateTime('screening_at');
        $table->string('form_version', 50)->default('Rev.III/IX/2016/RM-006n.3');
        $table->enum('screening_type', ['obstetri', 'ginekologi_onkologi']);

        $table->boolean('obs_reduced_intake')->nullable();
        $table->boolean('obs_metabolic_disorder')->nullable();
        $table->string('obs_metabolic_detail', 255)->nullable();
        $table->boolean('obs_abnormal_weight_gain')->nullable();
        $table->boolean('obs_low_hb_hct')->nullable();

        // Bagian B: Ginekologi / Onkologi
        $table->enum('gyn_weight_loss_code', [
            'none',        
            'unsure',      
            'loss_1_5',    
            'loss_6_10',
            'loss_11_15',   
            'loss_gt_15',   
            'loss_unsure', 
        ])->nullable();
        $table->unsignedTinyInteger('gyn_weight_loss_score')->nullable();
        $table->boolean('gyn_reduced_intake')->nullable();
        $table->unsignedTinyInteger('gyn_reduced_intake_score')->nullable();
        $table->boolean('gyn_has_special_diagnosis')->nullable();
        $table->json('gyn_special_diagnoses')->nullable();
        $table->string('gyn_special_diagnosis_other', 255)->nullable();

        $table->unsignedTinyInteger('total_score')->default(0);
        $table->boolean('needs_ttg_followup')->default(false);
        $table->boolean('is_reported_to_ttg')->default(false);
        $table->dateTime('reported_to_ttg_at')->nullable();

        $table->timestamps();
        $table->softDeletes();

        $table->index('screening_at');
        $table->index(['needs_ttg_followup', 'is_reported_to_ttg']);
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nutrition_screenings');
    }
};
