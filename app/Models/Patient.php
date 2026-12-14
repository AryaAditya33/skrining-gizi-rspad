<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Patient extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'no_rm',
        'nama',
        'tgl_lahir',
        'jenis_kelamin',
    ];

    protected $casts = [
        'tgl_lahir' => 'date',
    ];

    public function screenings(): HasMany
    {
        return $this->hasMany(NutritionScreening::class);
    }
}