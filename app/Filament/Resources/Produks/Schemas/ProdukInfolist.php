<?php

namespace App\Filament\Resources\Produks\Schemas;

use App\Models\Produk;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Infolists\Components\ImageEntry;

class ProdukInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
        // Schema untuk menampilkan detail produk: nama, thumbnail, deskripsi,
        // harga, stok, status populer, kategori, brand, serta informasi waktu (dibuat, diupdate, dihapus)
            ->components([
                TextEntry::make('name'),
                ImageEntry::make('thumbnail'),
                TextEntry::make('about')
                    ->columnSpanFull(),
                TextEntry::make('price')
                    ->money(),
                TextEntry::make('stock')
                    ->numeric(),
                IconEntry::make('is_popular')
                    ->boolean(),
                TextEntry::make('category.name')
                    ->label('Category'),
                TextEntry::make('brand.name')
                    ->label('Brand'),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (Produk $record): bool => $record->trashed()),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
