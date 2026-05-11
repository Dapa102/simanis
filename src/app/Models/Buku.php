<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'buku';

    protected $fillable = [
        'pustakawan_id',
        'judul',
        'penulis',
        'stok',
    ];

    public function pustakawan()
    {
        return $this->belongsTo(Pustakawan::class);
    }
}
