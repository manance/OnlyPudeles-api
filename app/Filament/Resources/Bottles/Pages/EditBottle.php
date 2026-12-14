<?php

namespace App\Filament\Resources\Bottles\Pages;

use App\Filament\Resources\Bottles\BottleResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBottle extends EditRecord
{
    protected static string $resource = BottleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
