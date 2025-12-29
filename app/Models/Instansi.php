<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Instansi extends Model
{
    use HasFactory;

    protected $table = 'instansis';
    protected $primaryKey = 'id';

    protected $fillable = ['nama', 'gambar', 'tautan'];

    // Accessor: URL gambar publik
    public function getUrlGambarAttribute()
    {
        return $this->gambar ? Storage::url($this->gambar) : null;
    }
}
