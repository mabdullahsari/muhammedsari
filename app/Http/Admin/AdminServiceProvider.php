<?php declare(strict_types=1);

namespace App\Http\Admin;

use Illuminate\Support\AggregateServiceProvider;

final class AdminServiceProvider extends AggregateServiceProvider
{
    protected $providers = [
        AdminPanelProvider::class,

        \App\AppServiceProvider::class,
        \Blogging\BloggingServiceProvider::class,
        \Contacting\ContactingServiceProvider::class,
        \Monitoring\MonitoringServiceProvider::class,
        \PreservingData\PreservingDataServiceProvider::class,
        \Publishing\PublishingServiceProvider::class,
        \Scheduling\SchedulingServiceProvider::class,

        \BladeUI\Icons\BladeIconsServiceProvider::class,
        \BladeUI\Heroicons\BladeHeroiconsServiceProvider::class,
        \Kirschbaum\PowerJoins\PowerJoinsServiceProvider::class,
        \Filament\FilamentServiceProvider::class,
        \Filament\Actions\ActionsServiceProvider::class,
        \Filament\Forms\FormsServiceProvider::class,
        \Filament\Infolists\InfolistsServiceProvider::class,
        \Filament\Notifications\NotificationsServiceProvider::class,
        \Filament\QueryBuilder\QueryBuilderServiceProvider::class,
        \Filament\Schemas\SchemasServiceProvider::class,
        \Filament\Support\SupportServiceProvider::class,
        \Filament\Tables\TablesServiceProvider::class,
        \Livewire\LivewireServiceProvider::class,
        \Filament\Widgets\WidgetsServiceProvider::class,
        \RyanChandler\BladeCaptureDirective\BladeCaptureDirectiveServiceProvider::class,
        \ShuvroRoy\FilamentSpatieLaravelHealth\FilamentSpatieLaravelHealthServiceProvider::class,

        \App\Http\RouteServiceProvider::class,
    ];
}
