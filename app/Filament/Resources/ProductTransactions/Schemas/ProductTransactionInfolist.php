<?php

namespace App\Filament\Resources\ProductTransactions\Schemas;

use App\Models\ProductTransaction;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Infolists\Components\ImageEntry;

class ProductTransactionInfolist
{
    public static function configure(Schema $schema): Schema
    {
      return $schema
    ->components([

        // ================= CUSTOMER INFO =================
        TextEntry::make('name'),              // Nama customer
        TextEntry::make('phone'),             // Nomor telepon
        TextEntry::make('email')              // Email customer
            ->label('Email address'),
        TextEntry::make('booking_trx_id'),    // ID booking transaksi
        TextEntry::make('city'),              // Kota
        TextEntry::make('post_code'),         // Kode pos

        // ================= PAYMENT =================
        ImageEntry::make('proof'),             // Bukti pembayaran (image)

        // ================= PRODUCT INFO =================
        TextEntry::make('produk_size')         // Ukuran produk
            ->numeric(),

        TextEntry::make('address')             // Alamat lengkap
            ->columnSpanFull(),

        TextEntry::make('quantity')            // Jumlah produk
            ->numeric(),

        // ================= PRICE INFO =================
        TextEntry::make('sub_total_amount')    // Total harga sebelum diskon
            ->numeric(),

        TextEntry::make('grand_total_amount')  // Total harga setelah diskon
            ->numeric(),

        // ================= STATUS =================
        IconEntry::make('is_paid')              // Status pembayaran
            ->boolean(),

        // ================= RELATIONSHIP =================
        TextEntry::make('produk.name')          // Nama produk (relasi)
            ->label('Produk'),

        TextEntry::make('promoCode.id')         // Promo code (relasi)
            ->label('Promo code')
            ->placeholder('-'),

        // ================= META =================
        TextEntry::make('deleted_at')           // Waktu data dihapus (soft delete)
            ->dateTime()
            ->visible(fn (ProductTransaction $record): bool => $record->trashed()),

        TextEntry::make('created_at')           // Waktu dibuat
            ->dateTime()
            ->placeholder('-'),

        TextEntry::make('updated_at')           // Waktu terakhir diupdate
            ->dateTime()
            ->placeholder('-'),
    ]);

    }
}
