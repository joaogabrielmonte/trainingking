<?php

namespace App\Filament\Resources\Vinculos\Pages;

use App\Filament\Resources\Vinculos\VinculoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVinculos extends ListRecords
{
    protected static string $resource = VinculoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
