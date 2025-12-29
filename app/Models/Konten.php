<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Konten extends Model
{
    use HasFactory;

    protected $table = 'kontens';

    protected $fillable = [
        'key',
        'value',
        'type',
    ];

    protected $casts = [
        'value' => 'array', // otomatis decode/encode JSON
    ];

    public function isImage(): bool
    {
        return $this->type === 'image' || $this->type === 'mixed';
    }

    public function isText(): bool
    {
        return $this->type === 'text';
    }
}
