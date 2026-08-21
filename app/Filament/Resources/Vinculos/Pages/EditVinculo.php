<?php

namespace App\Filament\Resources\Vinculos\Pages;

use App\Filament\Resources\Vinculos\VinculoResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditVinculo extends EditRecord
{
    protected static string $resource = VinculoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
