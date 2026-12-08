<?php

declare(strict_types=1);

use Pharaonic\Laravel\Filterable\Exceptions\InvalidFilterValueException;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\CastingFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters\EnumFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Models\PlainBranch;

it('translates messages into Arabic', function (): void {
    $this->app->setLocale('ar');

    expect(fn () => PlainBranch::query()->filter(['number' => 'x'], [CastingFilter::class]))
        ->toThrow(InvalidFilterValueException::class, 'الفلتر [number] يتوقع int؛ تم تمرير string.');
});

it('follows the locale of each call', function (): void {
    $this->app->setLocale('ar');
    $arabic = message(fn () => PlainBranch::query()->filter(['number' => 'x'], [CastingFilter::class]));

    $this->app->setLocale('en');
    $english = message(fn () => PlainBranch::query()->filter(['number' => 'x'], [CastingFilter::class]));

    expect($arabic)->toStartWith('الفلتر')
        ->and($english)->toStartWith('The [number] filter');
});

it('translates the expected-type fragments', function (): void {
    $this->app->setLocale('ar');

    expect(message(fn () => PlainBranch::query()->filter(['maybe_status' => 'x'], [EnumFilter::class])))
        ->toBe('الفلتر [maybe_status] يتوقع إحدى القيم 0, 1 أو null؛ تم تمرير string.');
});

it('uses application overrides', function (): void {
    $this->app['translator']->addLines(['exceptions.invalid_value' => 'Bad :key.'], 'en', 'filterable');

    expect(message(fn () => PlainBranch::query()->filter(['number' => 'x'], [CastingFilter::class])))->toBe('Bad number.');
});

it('has the same keys in every language', function (): void {
    $english = require __DIR__.'/../../resources/lang/en/exceptions.php';
    $arabic = require __DIR__.'/../../resources/lang/ar/exceptions.php';

    expect(array_keys($arabic))->toBe(array_keys($english));
});

function message(Closure $callback): string
{
    try {
        $callback();
    } catch (Throwable $exception) {
        return $exception->getMessage();
    }

    throw new RuntimeException('No exception was thrown.');
}
