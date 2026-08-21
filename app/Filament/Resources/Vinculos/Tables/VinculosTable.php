<?php

namespace App\Filament\Resources\Vinculos\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VinculosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('paciente.name')
                    ->label('Paciente')
                    ->searchable(),
                TextColumn::make('profissional.name')
                    ->label('Profissional')
                    ->searchable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->state(fn ($record): string => $record->encerrado_em ? 'Encerrado' : 'Ativo')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'Ativo' ? 'success' : 'gray'),
                TextColumn::make('iniciado_em')
                    ->label('Iniciado em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                TextColumn::make('encerrado_em')
                    ->label('Encerrado em')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('—')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Criado em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Atualizado em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
