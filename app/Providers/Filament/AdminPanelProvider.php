<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use App\Filament\Pages\Home;
use Filament\Panel;
use Filament\PanelProvider;
use App\Filament\Widgets\WelcomeWidget;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->profile(isSimple: false)
            ->spa()
            ->sidebarCollapsibleOnDesktop()
            ->darkMode()
            ->themeSwitcher()
            ->brandLogo(asset('images/tk-logo-dark.svg'))
            ->darkModeBrandLogo(asset('images/tk-logo-dark.svg'))
            ->brandLogoHeight('1.75rem')
            ->favicon(asset('images/tk-favicon.svg'))
            ->colors([
                'primary' => Color::Amber,
            ])
            ->navigationGroups([
                NavigationGroup::make('Gestão'),
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): HtmlString => new HtmlString(<<<'HTML'
                    <style>
                        /* Dark theme: near-black topbar/sidebar */
                        .dark .fi-topbar {
                            background-color: #18181b;
                            border-color: transparent;
                        }
                        .dark .fi-topbar svg {
                            color: #d4d4d8;
                        }
                        .dark .fi-topbar-open-sidebar-btn:hover,
                        .dark .fi-topbar-close-sidebar-btn:hover,
                        .dark .fi-topbar-collapse-sidebar-btn-ctn button:hover {
                            background-color: #27272a;
                        }
                        .dark #fi-main-sidebar {
                            background-color: #18181b;
                            border-inline-end: none;
                        }
                        .dark #fi-main-sidebar .fi-sidebar-group-label,
                        .dark #fi-main-sidebar .fi-sidebar-item-label {
                            color: #d4d4d8;
                        }
                        .dark #fi-main-sidebar .fi-sidebar-item-icon,
                        .dark #fi-main-sidebar .fi-sidebar-group-btn svg {
                            color: #a1a1aa;
                        }
                        .dark #fi-main-sidebar .fi-sidebar-item-btn:hover,
                        .dark #fi-main-sidebar .fi-sidebar-group-btn:hover {
                            background-color: #27272a;
                        }
                        .dark #fi-main-sidebar .fi-sidebar-item.fi-active .fi-sidebar-item-btn {
                            background-color: rgba(245, 158, 11, 0.12);
                        }
                        .dark #fi-main-sidebar .fi-sidebar-item.fi-active .fi-sidebar-item-label,
                        .dark #fi-main-sidebar .fi-sidebar-item.fi-active .fi-sidebar-item-icon {
                            color: #f59e0b;
                        }
                        .dark .tk-sidebar-user {
                            border-top: 1px solid #27272a;
                        }
                        .dark .tk-sidebar-user-name {
                            color: #fafafa;
                        }
                        .dark .tk-sidebar-user-role {
                            color: #a1a1aa;
                        }
                        .dark .tk-sidebar-user-logout {
                            color: #a1a1aa;
                        }
                        .dark .tk-sidebar-user-logout:hover {
                            color: #f59e0b;
                            background-color: #27272a;
                        }

                        /* Light theme: warm off-white topbar/sidebar that reads as one surface with the brand amber */
                        html:not(.dark) .fi-topbar {
                            background-color: #fffbeb;
                            border-color: #fde8c7;
                        }
                        html:not(.dark) .fi-topbar svg {
                            color: #92702c;
                        }
                        html:not(.dark) .fi-topbar-open-sidebar-btn:hover,
                        html:not(.dark) .fi-topbar-close-sidebar-btn:hover,
                        html:not(.dark) .fi-topbar-collapse-sidebar-btn-ctn button:hover {
                            background-color: #fef3c7;
                        }
                        html:not(.dark) #fi-main-sidebar {
                            background-color: #fffbeb;
                            border-inline-end: 1px solid #fde8c7;
                        }
                        html:not(.dark) #fi-main-sidebar .fi-sidebar-group-label,
                        html:not(.dark) #fi-main-sidebar .fi-sidebar-item-label {
                            color: #57534e;
                        }
                        html:not(.dark) #fi-main-sidebar .fi-sidebar-item-icon,
                        html:not(.dark) #fi-main-sidebar .fi-sidebar-group-btn svg {
                            color: #92702c;
                        }
                        html:not(.dark) #fi-main-sidebar .fi-sidebar-item-btn:hover,
                        html:not(.dark) #fi-main-sidebar .fi-sidebar-group-btn:hover {
                            background-color: #fef3c7;
                        }
                        html:not(.dark) #fi-main-sidebar .fi-sidebar-item.fi-active .fi-sidebar-item-btn {
                            background-color: rgba(245, 158, 11, 0.16);
                        }
                        html:not(.dark) #fi-main-sidebar .fi-sidebar-item.fi-active .fi-sidebar-item-label,
                        html:not(.dark) #fi-main-sidebar .fi-sidebar-item.fi-active .fi-sidebar-item-icon {
                            color: #b45309;
                        }
                        html:not(.dark) .tk-sidebar-user {
                            border-top: 1px solid #fde8c7;
                        }
                        html:not(.dark) .tk-sidebar-user-name {
                            color: #292524;
                        }
                        html:not(.dark) .tk-sidebar-user-role {
                            color: #92702c;
                        }
                        html:not(.dark) .tk-sidebar-user-logout {
                            color: #92702c;
                        }
                        html:not(.dark) .tk-sidebar-user-logout:hover {
                            color: #b45309;
                            background-color: #fef3c7;
                        }

                        #fi-main-sidebar .fi-sidebar-nav-groups {
                            gap: 0.25rem;
                        }
                        .tk-sidebar-user {
                            display: flex;
                            align-items: center;
                            gap: 0.625rem;
                            padding: 0.75rem 1rem;
                        }
                        .tk-sidebar-user-info {
                            display: flex;
                            flex-direction: column;
                            min-width: 0;
                            flex: 1;
                        }
                        .tk-sidebar-user-name {
                            font-size: 0.8125rem;
                            font-weight: 600;
                            white-space: nowrap;
                            overflow: hidden;
                            text-overflow: ellipsis;
                        }
                        .tk-sidebar-user-role {
                            font-size: 0.75rem;
                        }
                        .tk-sidebar-user-logout {
                            padding: 0.375rem;
                            border-radius: 0.375rem;
                        }
                        .tk-loading-overlay {
                            position: fixed;
                            inset: 0;
                            z-index: 9999;
                            display: none;
                            align-items: center;
                            justify-content: center;
                            background-color: rgba(0, 0, 0, 0.5);
                            backdrop-filter: blur(1px);
                        }
                        .tk-loading-overlay.tk-loading-overlay-visible {
                            display: flex;
                        }
                        .tk-loading-spinner {
                            width: 2.5rem;
                            height: 2.5rem;
                            border-radius: 9999px;
                            border: 3px solid rgba(245, 158, 11, 0.25);
                            border-top-color: #f59e0b;
                            animation: tk-spin 0.7s linear infinite;
                        }
                        @keyframes tk-spin {
                            to {
                                transform: rotate(360deg);
                            }
                        }
                    </style>
                    HTML),
            )
            ->renderHook(
                PanelsRenderHook::SIDEBAR_FOOTER,
                fn (): \Illuminate\Contracts\View\View => view('filament.sidebar-user'),
            )
            ->renderHook(
                PanelsRenderHook::BODY_END,
                fn (): HtmlString => new HtmlString(<<<'HTML'
                    <div class="tk-loading-overlay" id="tk-loading-overlay">
                        <div class="tk-loading-spinner"></div>
                    </div>
                    <script>
                        (function () {
                            let tkActiveRequests = 0;

                            function tkShowOverlay() {
                                tkActiveRequests++;
                                document.getElementById('tk-loading-overlay')?.classList.add('tk-loading-overlay-visible');
                            }

                            function tkHideOverlay() {
                                tkActiveRequests = Math.max(0, tkActiveRequests - 1);
                                if (tkActiveRequests === 0) {
                                    document.getElementById('tk-loading-overlay')?.classList.remove('tk-loading-overlay-visible');
                                }
                            }

                            // Cobre navegação entre páginas (wire:navigate)
                            document.addEventListener('livewire:navigating', tkShowOverlay);
                            document.addEventListener('livewire:navigated', tkHideOverlay);

                            // Cobre ações do Livewire (submits de formulário, ex: login)
                            document.addEventListener('livewire:init', () => {
                                Livewire.hook('request', ({ succeed, fail }) => {
                                    tkShowOverlay();
                                    succeed(() => tkHideOverlay());
                                    fail(() => tkHideOverlay());
                                });
                            });
                        })();
                    </script>
                    HTML),
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Home::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                WelcomeWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
