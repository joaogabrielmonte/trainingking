<?php

namespace App\Filament\Widgets;

use App\Models\User;
use App\Models\Vinculo;
use Filament\Widgets\Widget;

class WelcomeWidget extends Widget
{
    protected string $view = 'filament.widgets.welcome-widget';

    protected int|string|array $columnSpan = 'full';

    public function getSaudacao(): string
    {
        $hora = now()->hour;

        return match (true) {
            $hora < 12 => 'Bom dia',
            $hora < 18 => 'Boa tarde',
            default => 'Boa noite',
        };
    }

    public function getTotalUsuarios(): int
    {
        return User::count();
    }

    public function getTotalVinculosAtivos(): int
    {
        return Vinculo::whereNull('encerrado_em')->count();
    }
}
