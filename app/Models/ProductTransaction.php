<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductTransaction extends Model
{
    use HasFactory, SoftDeletes;
// membatasi kolom yang aman untuk diisi otomatis saat create/update data
    protected $fillable = [
        'name',
        'phone',
        'email',
        'booking_trx_id',
        'city',
        'post_code',
        'address',
        'quantity',
        'sub_total_amount',
        'grand_total_amount',
        'discount_amount',
        'is_paid',
        'produk_id',
        'produk_size',
        'promo_code_id',
        'proof',
    ];
// menghasilkan booking_trx_id unik secara otomatis
    public function generateUniqueTrxId(): string
    {
        $prefix = 'TJH';
        do {
            $randomString = $prefix . mt_rand(10001,99999);
        } while(self::where('booking_trx_id',$randomString)->exists());
        return $randomString;
    }
// mendefinisikan relasi many-to-one antara ProductTransaction dan Produk
    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }
// mendefinisikan relasi many-to-one antara ProductTransaction dan PromoCode
    public function promoCode(): BelongsTo
    {
        return $this->belongsTo(PromoCode::class,'promo_code_id');
    }
}

