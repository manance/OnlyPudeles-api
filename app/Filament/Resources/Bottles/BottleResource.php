<?php

namespace App\Filament\Resources\Bottles;

use App\Filament\Resources\Bottles\Pages\CreateBottle;
use App\Filament\Resources\Bottles\Pages\EditBottle;
use App\Filament\Resources\Bottles\Pages\ListBottles;
use App\Filament\Resources\Bottles\Schemas\BottleForm;
use App\Filament\Resources\Bottles\Tables\BottlesTable;
use App\Models\Bottle;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BottleResource extends Resource
{
    protected static ?string $model = Bottle::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Bottle';

    public static function form(Schema $schema): Schema
    {
        return BottleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BottlesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBottles::route('/'),
            'create' => CreateBottle::route('/create'),
            'edit' => EditBottle::route('/{record}/edit'),
        ];
    }
}
