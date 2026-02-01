<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use illuminate\Support\Str;
use illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    use HasFactory, SoftDeletes;
// membatasi kolom yang aman untuk diisi otomatis saat create/update data
    protected $fillable = [
        'name',
        'slug',
        'thumbnail',
        'about',
        'price',
        'stock',
        'is_popular',
        'category_id',
        'brand_id',
    ];
// mengisi kolom name sekaligus menghasilkan slug otomatis agar 
// data konsisten tanpa perlu diinput manual
    public function setNameAttribute($value): void
    {
        $this->attributes['name'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }
// mendefinisikan relasi many-to-one antara Produk dan Brand
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class,'brand_id');
    }
// mendefinisikan relasi many-to-one antara Produk dan Category
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class,'category_id');
    }
// mendefinisikan relasi one-to-many antara Produk dan ProdukPhoto
    public function photos(): HasMany
    {
        return $this->hasMany(ProdukPhoto::class);
    }
// mendefinisikan relasi one-to-many antara Produk dan ProdukSize
    public function sizes(): HasMany
    {
        return $this->hasMany(ProdukSize::class);
    }


}
