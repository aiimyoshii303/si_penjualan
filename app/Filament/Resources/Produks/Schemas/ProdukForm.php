<?php

namespace App\Filament\Resources\Produks\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Repeater;



class ProdukForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
        // Schema form produk: input detail produk (nama, harga, thumbnail,
        // foto tambahan, ukuran, deskripsi, status populer, kategori, brand, dan stok)
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('price')
                    ->numeric()
                    ->prefix('Rp')
                    ->currencyMask()
                    ->required(),
                FileUpload::make('thumbnail')
                    ->image()
                    ->required(),
                Repeater::make('photos')
                    ->relationship('photos')
                    ->schema([
                        FileUpload::make('photo')
                            ->image()
                            ->required()
                            ->directory('produk_photos'),
                    ])->addActionLabel('Add Photo'),
                Repeater::make('sizes')
                    ->relationship('sizes')
                    ->schema([
                        TextInput::make('size')
                            ->required(),
                    ])->addActionLabel('Add Size'),
                Textarea::make('about')
                    ->rows(4)
                    ->required(),
                Toggle::make('is_popular') ->label('Is Popular') ->inline(false),
                Select::make('category_id')
                    ->relationship('category', 'name')
                    ->required(),
                Select::make('brand_id')
                    ->relationship('brand', 'name')
                    ->required(),
                TextInput::make('stock')
                    ->numeric()
                    ->prefix('pcs')
                    ->required(),
            ]);
    }
}
