<?php
namespace App\Filament\Resources\Products\Tables;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Actions;


class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable(),
                TextColumn::make('category.name')->label('Category'),

                ImageColumn::make('image')
                ->label('Image')
                ->disk('public')
                ->getStateUsing(
                    fn ($record) => $record->images->first()?->image
                )
                ->circular()
                ->width(50)
                ->height(50),

                TextColumn::make('price')->money(''),
                TextColumn::make('discount_price')->money('')->label('Discount'),
                TextColumn::make('stock'),
                IconColumn::make('is_active')->boolean(),
                IconColumn::make('is_featured')->boolean()->label('Featured'),
            ])
            ->actions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make(),
            ]);
            
    }
}
