<?php

namespace App\Filament\Resources\Bottles\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BottleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('description'),
                FileUpload::make('img_url')
                    ->label('Image')
                    ->image()
                    ->disk('bottles')
                    ->visibility('public')
                    ->required(),
            ]);
    }
}
