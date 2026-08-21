<?php

namespace App\Filament\Resources\Vinculos\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class VinculoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('paciente_id')
                    ->label('Paciente')
                    ->relationship(
                        'paciente',
                        'name',
                        fn ($query) => $query->where('role', 'paciente'),
                    )
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('profissional_id')
                    ->label('Profissional')
                    ->relationship(
                        'profissional',
                        'name',
                        fn ($query) => $query->whereIn('role', ['personal', 'fisioterapeuta', 'nutricionista']),
                    )
                    ->searchable()
                    ->preload()
                    ->required(),
                DateTimePicker::make('iniciado_em')
                    ->label('Iniciado em')
                    ->default(now())
                    ->required(),
                DateTimePicker::make('encerrado_em')
                    ->label('Encerrado em')
                    ->helperText('Deixe em branco enquanto o vínculo estiver ativo.'),
            ]);
    }
}
