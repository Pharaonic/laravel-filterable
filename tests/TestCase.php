<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Tests;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Orchestra\Testbench\TestCase as Orchestra;
use Pharaonic\Laravel\Filterable\BaseFilter;
use Pharaonic\Laravel\Filterable\FilterableServiceProvider;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Recorder;

abstract class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->app->singleton(Recorder::class);

        Schema::create('branches', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->unsignedTinyInteger('status');
            $table->string('kind');
            $table->unsignedInteger('country_id');
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->boolean('is_active');
            $table->timestamps();
        });

        DB::table('branches')->insert([
            ['id' => 1, 'name' => 'Cairo', 'email' => 'cairo@example.com', 'status' => 1, 'kind' => 'main', 'country_id' => 10, 'parent_id' => null, 'is_active' => true, 'created_at' => '2026-01-01 09:00:00', 'updated_at' => '2026-01-01 09:00:00'],
            ['id' => 2, 'name' => 'Giza', 'email' => 'giza@example.com', 'status' => 1, 'kind' => 'sub', 'country_id' => 10, 'parent_id' => 1, 'is_active' => true, 'created_at' => '2026-02-01 09:00:00', 'updated_at' => '2026-02-01 09:00:00'],
            ['id' => 3, 'name' => 'Alexandria', 'email' => 'alex@example.org', 'status' => 0, 'kind' => 'main', 'country_id' => 10, 'parent_id' => null, 'is_active' => false, 'created_at' => '2026-03-01 09:00:00', 'updated_at' => '2026-03-01 09:00:00'],
            ['id' => 4, 'name' => 'Riyadh', 'email' => 'riyadh@example.org', 'status' => 1, 'kind' => 'main', 'country_id' => 20, 'parent_id' => null, 'is_active' => true, 'created_at' => '2026-04-01 09:00:00', 'updated_at' => '2026-04-01 09:00:00'],
            ['id' => 5, 'name' => 'Jeddah', 'email' => 'jeddah@example.com', 'status' => 0, 'kind' => 'sub', 'country_id' => 20, 'parent_id' => 4, 'is_active' => false, 'created_at' => '2026-05-01 09:00:00', 'updated_at' => '2026-05-01 09:00:00'],
        ]);
    }

    protected function tearDown(): void
    {
        BaseFilter::flushMacros();

        parent::tearDown();
    }

    /**
     * @param  \Illuminate\Foundation\Application  $app
     * @return array<int, class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [
            FilterableServiceProvider::class,
        ];
    }

    /**
     * @param  \Illuminate\Foundation\Application  $app
     */
    protected function defineEnvironment($app): void
    {
        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
    }

    protected function recorder(): Recorder
    {
        return $this->app->make(Recorder::class);
    }
}
