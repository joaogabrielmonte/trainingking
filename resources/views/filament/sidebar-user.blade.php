@php
    $user = filament()->auth()->user();
@endphp

<div class="tk-sidebar-user">
    <x-filament-panels::avatar.user
        size="md"
        :user="$user"
        loading="lazy"
    />

    <div class="tk-sidebar-user-info">
        <span class="tk-sidebar-user-name">{{ filament()->getUserName($user) }}</span>
        <span class="tk-sidebar-user-role">{{ ucfirst($user->role) }}</span>
    </div>

    <form action="{{ filament()->getLogoutUrl() }}" method="post">
        @csrf

        <button type="submit" class="tk-sidebar-user-logout" title="Sair">
            <x-filament::icon
                icon="heroicon-o-arrow-left-start-on-rectangle"
                class="h-5 w-5"
            />
        </button>
    </form>
</div>
