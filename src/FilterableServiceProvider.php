<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable;

use Illuminate\Support\ServiceProvider;
use Pharaonic\Laravel\Filterable\Actions\ApplyFiltersAction;
use Pharaonic\Laravel\Filterable\Support\FilterResolver;
use Pharaonic\Laravel\Filterable\Support\InputResolver;
use Pharaonic\Laravel\Filterable\Support\MethodInspector;
use Pharaonic\Laravel\Filterable\Support\ValueCaster;

final class FilterableServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Stateless: each resolves the request, Gate and validator when it runs,
        // so one instance is safe across requests and queued jobs.
        $this->app->singleton(MethodInspector::class);
        $this->app->singleton(ValueCaster::class);
        $this->app->singleton(InputResolver::class);
        $this->app->singleton(FilterResolver::class);
        $this->app->singleton(ApplyFiltersAction::class);
    }

    public function boot(): void
    {
        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'filterable');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../resources/lang' => lang_path('vendor/filterable'),
            ], ['pharaonic', 'laravel-filterable', 'pharaonic-translations', 'filterable-translations']);
        }
    }
}
