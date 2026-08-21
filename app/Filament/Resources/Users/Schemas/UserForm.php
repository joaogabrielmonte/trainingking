<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nome')
                    ->required(),
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required(),
                DateTimePicker::make('email_verified_at')
                    ->label('Email verificado em'),
                TextInput::make('password')
                    ->label('Senha')
                    ->password()
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->dehydrated(fn (?string $state): bool => filled($state))
                    ->helperText('Deixe em branco para manter a senha atual.'),
                Select::make('role')
                    ->label('Perfil')
                    ->options([
                        'admin' => 'Admin',
                        'paciente' => 'Paciente',
                        'personal' => 'Personal',
                        'fisioterapeuta' => 'Fisioterapeuta',
                        'nutricionista' => 'Nutricionista',
                    ])
                    ->required(),
                TextInput::make('telefone')
                    ->label('Telefone')
                    ->tel(),
            ]);
    }
}
