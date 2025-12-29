<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    use HasFactory;

    protected $fillable = ['bidang_id', 'name'];

    // Relasi ke Bidang
    public function bidang()
    {
        return $this->belongsTo(Bidang::class);
    }

    // Relasi ke Persyaratan
    public function persyaratans()
    {
        return $this->hasMany(Persyaratan::class);
    }
}
