<?php

namespace App\Filament\Resources\Vinculos;

use App\Filament\Resources\Vinculos\Pages\CreateVinculo;
use App\Filament\Resources\Vinculos\Pages\EditVinculo;
use App\Filament\Resources\Vinculos\Pages\ListVinculos;
use App\Filament\Resources\Vinculos\Schemas\VinculoForm;
use App\Filament\Resources\Vinculos\Tables\VinculosTable;
use App\Models\Vinculo;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class VinculoResource extends Resource
{
    protected static ?string $model = Vinculo::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLink;

    protected static string|\UnitEnum|null $navigationGroup = 'Gestão';

    protected static ?string $modelLabel = 'vínculo';

    protected static ?string $pluralModelLabel = 'vínculos';

    protected static ?string $navigationLabel = 'Vínculos';

    public static function form(Schema $schema): Schema
    {
        return VinculoForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VinculosTable::configure($table);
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
            'index' => ListVinculos::route('/'),
            'create' => CreateVinculo::route('/create'),
            'edit' => EditVinculo::route('/{record}/edit'),
        ];
    }
}
