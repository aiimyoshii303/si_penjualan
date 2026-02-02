<?php

namespace App\Filament\Resources\ProductTransactions\Tables;

use App\Models\ProductTransaction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Notifications\Notification;

class ProductTransactionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
    ->columns([

        // ================= PRODUCT =================
        ImageColumn::make('produk.thumbnail'),   // Thumbnail produk dari relasi `produk`

        // ================= CUSTOMER =================
        TextColumn::make('name')                 // Nama customer
            ->searchable(),

        // ================= TRANSACTION =================
        TextColumn::make('booking_trx_id')       // ID booking transaksi
            ->label('Booking Trx ID')
            ->searchable(),

        // ================= PAYMENT STATUS =================
        IconColumn::make('is_paid')              // Status pembayaran
            ->boolean()
            ->trueColor('success')
            ->falseColor('danger')
            ->trueIcon('heroicon-o-check-circle')
            ->falseIcon('heroicon-o-x-circle')
            ->label('Paid'),

        // ================= META =================
        TextColumn::make('deleted_at')            // Waktu soft delete
            ->dateTime()
            ->sortable()
            ->toggleable(isToggledHiddenByDefault: true),

        TextColumn::make('created_at')            // Waktu dibuat
            ->dateTime()
            ->sortable()
            ->toggleable(isToggledHiddenByDefault: true),

        TextColumn::make('updated_at')            // Waktu terakhir diupdate
            ->dateTime()
            ->sortable()
            ->toggleable(isToggledHiddenByDefault: true),
    ])

    // ================= FILTER =================
    ->filters([
        SelectFilter::make('product_id')          // Filter berdasarkan produk
            ->relationship('produk', 'name')
            ->label('Product'),
    ])

    // ================= ROW ACTIONS =================
    ->recordActions([
        ViewAction::make(),                       // Lihat detail transaksi
        EditAction::make(),                       // Edit transaksi
        DeleteAction::make(),                     // Hapus transaksi

      

            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
