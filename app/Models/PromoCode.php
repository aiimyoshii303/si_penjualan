<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use illuminate\Database\Eloquent\Factories\HasFactory;
use illuminate\Database\Eloquent\SoftDeletes;

class PromoCode extends Model
{
    use HasFactory, SoftDeletes;
// membatasi kolom yang aman untuk diisi otomatis saat create/update data
    protected $fillable = [
        'code',
        'discount_amount',
    ];
}
