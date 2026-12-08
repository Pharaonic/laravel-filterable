<?php

declare(strict_types=1);

use Composer\InstalledVersions;
use Illuminate\Support\Facades\File;
use Laravel\Boost\Install\GuidelineComposer;
use Laravel\Boost\Install\GuidelineConfig;
use Laravel\Boost\Install\SkillComposer;

/**
 * Boost 1.3+ installs the package guideline; Boost 2 also installs the skill.
 * The fixture is an application that requires the package directly, with it in
 * vendor/, a composer.lock (Boost 2 reads installed packages from it) and app/.
 */
function boostVersion(): ?string
{
    return InstalledVersions::isInstalled('laravel/boost') ? InstalledVersions::getVersion('laravel/boost') : null;
}

function boostConfig(): GuidelineConfig
{
    $config = new GuidelineConfig;
    $config->aiGuidelines = ['pharaonic/laravel-filterable'];

    return $config;
}

beforeEach(function (): void {
    $this->fixture = sys_get_temp_dir().'/filterable-boost-'.bin2hex(random_bytes(4));
    File::copyDirectory(__DIR__.'/../../resources/boost', $this->fixture.'/vendor/pharaonic/laravel-filterable/resources/boost');
    File::ensureDirectoryExists($this->fixture.'/app');
    File::put($this->fixture.'/composer.json', (string) json_encode([
        'require' => ['pharaonic/laravel-filterable' => '*'],
        'autoload' => ['psr-4' => ['App\\' => 'app/']],
    ]));
    File::put($this->fixture.'/composer.lock', (string) json_encode([
        'packages' => [['name' => 'pharaonic/laravel-filterable', 'version' => '1.0.0']],
        'packages-dev' => [],
    ]));

    $this->basePath = $this->app->basePath();
    $this->app->setBasePath($this->fixture);
});

afterEach(function (): void {
    $this->app->setBasePath($this->basePath);
    File::deleteDirectory($this->fixture);
});

it('is discovered by Laravel Boost as a third-party guideline', function (): void {
    $version = boostVersion();

    if ($version === null || version_compare($version, '1.3.0', '<')) {
        $this->markTestSkipped('Laravel Boost '.($version ?? 'is not installed').': package guidelines install from Boost 1.3.');
    }

    $guidelines = $this->app->make(GuidelineComposer::class)->config(boostConfig())->guidelines();

    // Boost keys the guideline by package name, or by package name and file ("…/core") from 2.11.
    $keys = $guidelines->keys()->filter(
        fn (string $key): bool => $key === 'pharaonic/laravel-filterable' || str_starts_with($key, 'pharaonic/laravel-filterable/')
    );

    expect($keys)->not->toBeEmpty();

    $content = $guidelines->get($keys->first())['content'];

    expect($content)->toContain('## Laravel Filterable')
        ->and($content)->toContain('#[UseFilters(BranchFilter::class)]')
        ->and($content)->not->toContain('@verbatim');
});

it('installs the filterable-development skill on Boost 2', function (): void {
    $version = boostVersion();

    if ($version === null || version_compare($version, '2.0.0', '<')) {
        $this->markTestSkipped('Laravel Boost '.($version ?? 'is not installed').': skills install from Boost 2.');
    }

    // Resolved from the container: the constructor takes a Roster before Boost 2.5 and a ProjectManager from 2.5.
    $skills = $this->app->make(SkillComposer::class)->config(boostConfig())->skills();

    expect($skills->keys()->all())->toContain('filterable-development')
        ->and($skills->get('filterable-development')->package)->toBe('pharaonic/laravel-filterable');
});
