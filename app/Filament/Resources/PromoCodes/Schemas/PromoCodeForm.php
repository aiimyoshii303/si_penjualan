<?php

namespace App\Filament\Resources\PromoCodes\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PromoCodeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
        // Schema form promo code: input kode promo dan jumlah diskon
            ->components([
                TextInput::make('code')
                    ->required(),
                TextInput::make('discount_amount')
                    ->required()
                    ->prefix('IDR')
                    ->currencyMask()
                    ->numeric(),
            ]);
    }
}
