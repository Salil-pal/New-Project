<?php

namespace App\Filament\Resources\Sliders\Tables;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions;
class SlidersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->label('Slidebar Title'),
                Tables\Columns\TextColumn::make('subtitle'),
                Tables\Columns\ImageColumn::make('image'),
                Tables\Columns\TextColumn::make('link'),
                Tables\Columns\TextColumn::make('created_at')->dateTime(),
            ])
            ->actions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make(),
            ]);
            
    }
}
