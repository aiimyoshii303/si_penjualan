<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use illuminate\Support\Str;
class Category extends Model
{
    use HasFactory, SoftDeletes;
// membatasi kolom yang aman untuk diisi otomatis saat create/update data
    protected $fillable = [
        'name',
        'slug',
        'icon',
    ];
// mendefinisikan relasi one-to-many antara Category dan Produk
    public function produks(): HasMany
    {
        return $this->hasMany(Produk::class);
    }
// mengisi kolom name sekaligus menghasilkan slug otomatis agar 
// data konsisten tanpa perlu diinput manual
    public function setNameAttribute($value): void
    {
        $this->attributes['name'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }
}
