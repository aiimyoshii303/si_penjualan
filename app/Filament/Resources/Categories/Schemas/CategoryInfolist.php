<?php

namespace App\Filament\Resources\Categories\Schemas;

use App\Models\Category;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Infolists\Components\ImageEntry;
class CategoryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
        // Schema untuk menampilkan detail kategori (nama, ikon, dan informasi waktu)
            ->components([
                TextEntry::make('name'),
                ImageEntry::make('icon'),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (Category $record): bool => $record->trashed()),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
