<x-filament-widgets::widget>
    <x-filament::section>
        <div>
            <h2 style="font-size: 1.25rem; font-weight: 700; display: flex; align-items: center; gap: 0.5rem;">
                <x-filament::icon icon="heroicon-o-sparkles" style="width: 1.25rem; height: 1.25rem; color: #f59e0b;" />
                {{ $this->getSaudacao() }}, {{ auth()->user()->name }}
            </h2>
            <p style="font-size: 0.875rem; color: #a1a1aa; margin-top: 0.25rem;">
                Bem-vindo(a) de volta ao painel da Training King.
            </p>
        </div>

        <div style="margin-top: 1.5rem; display: flex; gap: 1rem; flex-wrap: wrap;">
            <a
                href="{{ \App\Filament\Resources\Users\UserResource::getUrl() }}"
                style="flex: 1; min-width: 180px; border: 1px solid rgba(120,120,120,0.25); border-radius: 0.75rem; padding: 1rem; text-decoration: none;"
            >
                <p style="font-size: 0.8125rem; color: #a1a1aa; margin: 0;">Usuários cadastrados</p>
                <p style="font-size: 1.875rem; font-weight: 700; color: #f59e0b; margin: 0.25rem 0 0;">{{ $this->getTotalUsuarios() }}</p>
            </a>

            <a
                href="{{ \App\Filament\Resources\Vinculos\VinculoResource::getUrl() }}"
                style="flex: 1; min-width: 180px; border: 1px solid rgba(120,120,120,0.25); border-radius: 0.75rem; padding: 1rem; text-decoration: none;"
            >
                <p style="font-size: 0.8125rem; color: #a1a1aa; margin: 0;">Vínculos ativos</p>
                <p style="font-size: 1.875rem; font-weight: 700; color: #f59e0b; margin: 0.25rem 0 0;">{{ $this->getTotalVinculosAtivos() }}</p>
            </a>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
