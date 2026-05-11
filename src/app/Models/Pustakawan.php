<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pustakawan extends Model
{
    protected $table = 'pustakawan';
    protected $fillable = [
        'nama',
        'shift',
    ];

    public function buku()
    {
        return $this->hasMany(Buku::class);
    }
}
