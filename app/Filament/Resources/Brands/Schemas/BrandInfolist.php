<?php

namespace App\Filament\Resources\Brands\Schemas;

use App\Models\Brand;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Infolists\Components\ImageEntry;
class BrandInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
        // Schema untuk menampilkan detail brand (nama, logo, dan informasi waktu)
            ->components([
                TextEntry::make('name'),
                ImageEntry::make('logo'),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (Brand $record): bool => $record->trashed()),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
