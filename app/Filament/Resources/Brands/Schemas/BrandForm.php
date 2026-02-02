<?php

namespace App\Filament\Resources\Brands\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Forms\Components\FileUpload;
class BrandForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
        // Form schema untuk input data brand: nama brand dan upload logo
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                FileUpload::make('logo')
                    ->image()
                    ->directory('brands')
                    ->maxSize(1024)
                    ->required(),
            ]);
    }
}
