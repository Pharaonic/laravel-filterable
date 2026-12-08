<?php

declare(strict_types=1);

use Composer\InstalledVersions;
use Illuminate\Support\Facades\File;
use Laravel\Boost\Install\GuidelineComposer;
use Laravel\Boost\Install\GuidelineConfig;

/**
 * Boost 1.3+ (Laravel 10.49+ on this line) installs the package guideline. Boost 2,
 * which also installs skills, needs Laravel 11, so the skill is not used on 10.x.
 */
it('is discovered by Laravel Boost as a third-party guideline', function (): void {
    $version = InstalledVersions::isInstalled('laravel/boost') ? InstalledVersions::getVersion('laravel/boost') : null;

    if ($version === null || version_compare($version, '1.3.0', '<')) {
        $this->markTestSkipped('Laravel Boost '.($version ?? 'is not installed').': package guidelines install from Boost 1.3 (Laravel 10.49+).');
    }

    $fixture = sys_get_temp_dir().'/filterable-boost-'.bin2hex(random_bytes(4));
    $package = $fixture.'/vendor/pharaonic/laravel-filterable';
    File::copyDirectory(__DIR__.'/../../resources/boost', $package.'/resources/boost');
    File::ensureDirectoryExists($fixture.'/app');
    File::put($fixture.'/composer.json', (string) json_encode([
        'require' => ['pharaonic/laravel-filterable' => '^10.0'],
        'autoload' => ['psr-4' => ['App\\' => 'app/']],
    ]));

    $basePath = $this->app->basePath();
    $this->app->setBasePath($fixture);

    try {
        $config = new GuidelineConfig;
        $config->aiGuidelines = ['pharaonic/laravel-filterable'];

        $guidelines = $this->app->make(GuidelineComposer::class)->config($config)->guidelines();
        $composed = $this->app->make(GuidelineComposer::class)->config($config)->compose();
    } finally {
        $this->app->setBasePath($basePath);
        File::deleteDirectory($fixture);
    }

    // Boost keys the guideline by package name, or by package name and file ("…/core") from 2.11.
    $keys = $guidelines->keys()->filter(
        fn (string $key): bool => $key === 'pharaonic/laravel-filterable' || str_starts_with($key, 'pharaonic/laravel-filterable/')
    );

    expect($keys)->not->toBeEmpty()
        ->and($composed)->toContain('## Laravel Filterable')
        ->and($composed)->toContain('#[UseFilters(BranchFilter::class)]')
        ->and($composed)->not->toContain('@verbatim');
});
