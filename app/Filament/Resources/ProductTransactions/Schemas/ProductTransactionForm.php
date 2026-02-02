<?php

namespace App\Filament\Resources\ProductTransactions\Schemas;

use App\Models\Product;
use App\Models\Produk;
use App\Models\PromoCode;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;

class ProductTransactionForm
{
    public static function configure(Schema $schema): Schema
    {
       return $schema->components([
    // Wizard / multi-step form
    Wizard::make([

        // ================= STEP 1 =================
        // Pilih produk, size, quantity, dan hitung harga
        Step::make('Product & Price')
            ->schema([
                Grid::make(2)->schema([

                    // Pilih produk berdasarkan relasi `produk`
                    Select::make('produk_id')
                        ->label('Product')
                        ->relationship('produk', 'name')
                        ->required()
                        ->preload()
                        ->live() 
                        ->afterStateUpdated(function ($state, callable $get, callable $set) {
                            // Reset nilai jika produk dikosongkan
                            if (! $state) {
                                $set('price', 0);
                                $set('sub_total_amount', 0);
                                $set('grand_total_amount', 0);
                                $set('product_sizes', []);
                                return;
                            }

                            // Ambil data produk
                            $product  = Produk::find($state);
                            $price    = $product?->price ?? 0;
                            $quantity = $get('quantity') ?? 1;
                            $discount = $get('discount_amount') ?? 0;

                            // Hitung subtotal & grand total
                            $subTotal = $price * $quantity;

                            $set('price', $price);
                            $set('sub_total_amount', $subTotal);
                            $set('grand_total_amount', $subTotal - $discount);

                            // Set pilihan size berdasarkan produk
                            $set(
                                'product_sizes',
                                $product
                                    ? $product->sizes->pluck('size', 'id')->toArray()
                                    : []
                            );
                        }),

                    // Pilih ukuran produk
                    Select::make('produk_size')
                        ->label('Size')
                        ->options(fn (callable $get) => $get('product_sizes') ?? [])
                        ->required(),

                    // Input jumlah produk
                    TextInput::make('quantity')
                        ->label('Quantity')
                        ->numeric()
                        ->default(1)
                        ->required()
                        ->live()
                        ->afterStateUpdated(function ($state, callable $get, callable $set) {
                            // Recalculate subtotal & grand total saat quantity berubah
                            $price    = $get('price') ?? 0;
                            $discount = $get('discount_amount') ?? 0;

                            $subTotal = $price * $state;

                            $set('sub_total_amount', $subTotal);
                            $set('grand_total_amount', $subTotal - $discount);
                        }),

                    // Pilih promo code
                    Select::make('promo_code_id')
                        ->label('Promo Code')
                        ->relationship('promoCode', 'code')
                        ->preload()
                        ->live()
                        ->afterStateUpdated(function ($state, callable $get, callable $set) {
                            // Ambil nilai diskon dari promo
                            $promo    = PromoCode::find($state);
                            $discount = $promo?->discount_amount ?? 0;
                            $subTotal = $get('sub_total_amount') ?? 0;

                            $set('discount_amount', $discount);
                            $set('grand_total_amount', $subTotal - $discount);
                        }),

                    // Menampilkan subtotal (read-only)
                    TextInput::make('sub_total_amount')
                        ->label('Sub Total')
                        ->numeric()
                        ->readOnly()
                        ->prefix('IDR'),

                    // Menampilkan jumlah diskon
                    TextInput::make('discount_amount')
                        ->label('Discount')
                        ->numeric()
                        ->default(0)
                        ->prefix('IDR'),

                    // Menampilkan total akhir
                    TextInput::make('grand_total_amount')
                        ->label('Grand Total')
                        ->numeric()
                        ->readOnly()
                        ->prefix('IDR'),

                ]),
            ]),

        // ================= STEP 2 =================
        // Informasi customer
        Step::make('Customer Information')
            ->schema([
                Grid::make(2)->schema([
                    TextInput::make('name')->required()->maxLength(255),
                    TextInput::make('email')->email()->required()->maxLength(255),
                    TextInput::make('phone')->required()->maxLength(20),
                    TextInput::make('address')->required()->maxLength(500),
                    TextInput::make('city')->required()->maxLength(100),
                    TextInput::make('post_code')->required()->maxLength(20),
                ]),
            ]),

        // ================= STEP 3 =================
        // Informasi pembayaran
        Step::make('Payment Information')
            ->schema([
                TextInput::make('booking_trx_id')
                    ->required()
                    ->maxLength(200),

                // Status pembayaran (sudah / belum bayar)
                ToggleButtons::make('is_paid')
                    ->label('Have you paid')
                    ->boolean()
                    ->grouped()
                    ->icons([
                        true  => 'heroicon-o-check-circle',
                        false => 'heroicon-o-clock',
                    ])
                    ->required(),

                // Upload bukti pembayaran
                FileUpload::make('proof')
                    ->required()
                    ->image(),
                    ]),
            ])
            ->columnSpan('full')
            ->columns(1)
            ->skippable(),

        ]);
    }
}