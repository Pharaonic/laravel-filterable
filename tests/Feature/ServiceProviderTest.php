<?php

declare(strict_types=1);

use Illuminate\Support\ServiceProvider;
use Pharaonic\Laravel\Filterable\Actions\ApplyFiltersAction;
use Pharaonic\Laravel\Filterable\FilterableServiceProvider;

it('registers the service provider', function (): void {
    expect($this->app->getProviders(FilterableServiceProvider::class))->not->toBeEmpty();
});

it('shares one stateless action', function (): void {
    expect(app(ApplyFiltersAction::class))->toBe(app(ApplyFiltersAction::class));
});

it('publishes the translations under the four tags', function (string $tag): void {
    $paths = ServiceProvider::pathsToPublish(FilterableServiceProvider::class, $tag);

    expect(array_values($paths))->toBe([lang_path('vendor/filterable')]);
})->with(['pharaonic', 'laravel-filterable', 'pharaonic-translations', 'filterable-translations']);
