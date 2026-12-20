<?php

namespace App\Providers\Filament;

use App\Filament\AdminDashboard;
use App\Filament\Resources\GalleryItemResource;
use App\Filament\Resources\GalleryItemResource\Pages\ListGalleryItems;
use App\Filament\Resources\PostResource;
use App\Filament\Resources\PostResource\Pages\ListPosts;
use App\Filament\Widgets\ActivityLogWidget;
use App\Filament\Widgets\ContentSummaryWidget;
use App\Filament\Widgets\RecentContentWidget;
use App\Filament\Widgets\WelcomeWidget;
use Filament\FontProviders\LocalFontProvider;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Tables\View\TablesRenderHook;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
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
            ->breadcrumbs()
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->login()
            ->brandName('Desa Singajaya, Kabupaten Tasikmalaya')
            ->brandLogo(fn () => new HtmlString(view('filament.brand')->render()))
            ->brandLogoHeight('3rem')
            ->font('Segoe UI', provider: LocalFontProvider::class)
            ->darkMode(false)
            ->themeSwitcher(false)
            ->colors([
                'primary' => Color::hex('#21683d'),
            ])
            ->navigationGroups([
                'Konten Situs',
                'Manajemen Pengguna',
            ])
            ->userMenu(false)
            ->renderHook(
                PanelsRenderHook::SIDEBAR_FOOTER,
                fn () => view('filament.sidebar-account'),
            )
            ->renderHook(
                TablesRenderHook::TOOLBAR_END,
                fn () => view('filament.tables.create-action', [
                    'url' => PostResource::getUrl('create'),
                    'label' => 'Tambah berita',
                ]),
                scopes: ListPosts::class,
            )
            ->renderHook(
                TablesRenderHook::TOOLBAR_END,
                fn () => view('filament.tables.create-action', [
                    'url' => GalleryItemResource::getUrl('create'),
                    'label' => 'Tambah foto',
                ]),
                scopes: ListGalleryItems::class,
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                AdminDashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                WelcomeWidget::class,
                ContentSummaryWidget::class,
                RecentContentWidget::class,
                ActivityLogWidget::class,
            ])
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
