<?php

namespace App\Filament\Resources\Sliders\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;

class SliderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->required()
                ->maxLength(255),

            TextInput::make('subtitle')
                ->maxLength(255),

            Textarea::make('description'),

            FileUpload::make('image_url')
            ->image()
            ->directory('sliders')
            ->disk('public') // ✅ REQUIRED
        ]);
    }
}
