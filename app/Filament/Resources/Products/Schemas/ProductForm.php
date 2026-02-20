<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\FileUpload;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\Select::make('category_id')
                ->relationship('category', 'name')
                ->required(),

            Forms\Components\TextInput::make('name')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('slug')
                ->required()
                ->unique(ignoreRecord: true),

            Forms\Components\TextInput::make('price')
                ->numeric()
                ->required(),

            Forms\Components\TextInput::make('discount_price')
                ->numeric()
                ->lt('price')
                ->label('Discount Price'),

            Forms\Components\TextInput::make('stock')
                ->numeric()
                ->required(),

            Forms\Components\Textarea::make('description'),

            Forms\Components\Toggle::make('is_active')
                ->default(true),
                
            Forms\Components\Toggle::make('is_featured')
                ->label('Featured Product'),

            // Repeater for product images
            Repeater::make('images')
                ->relationship('images') // links to Product->images() relation
                ->schema([
                    FileUpload::make('image')
                        ->image()
                        ->directory('products')
                        ->disk('public') // important
                        ->required(),
                ])
                ->columns(1)
                ->label('Images'),

                

        ]);
    }
}
