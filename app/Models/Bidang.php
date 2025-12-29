<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bidang extends Model
{
    use HasFactory;

    protected $fillable = ['bidang'];

    // Relasi ke Layanan
    public function layanans()
    {
        return $this->hasMany(Layanan::class);
    }
}
