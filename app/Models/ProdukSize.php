<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use illuminate\Database\Eloquent\SoftDeletes;

class ProdukSize extends Model
{
    use HasFactory, SoftDeletes;
// membatasi kolom yang aman untuk diisi otomatis saat create/update data
    protected $fillable = [
        'size',
        'produk_id',
    ];


}
