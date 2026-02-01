<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProdukPhoto extends Model
{
    use HasFactory, SoftDeletes;
// membatasi kolom yang aman untuk diisi otomatis saat create/update data
    protected $fillable = [
        'photo',
        'produk_id',
    ];
}
