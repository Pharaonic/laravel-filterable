# Maintaining This Package

This file records package-specific maintainer facts that are safe to keep in the public repository.

## Purpose

Model-bound Eloquent filtering: a model declares filter classes with `#[UseFilters]`, and the `filter()` scope runs every filter whose input key is present, after casting, validation, and authorization.

## Supported Laravel lines

One branch per Laravel major, from `10.x` to the newest major, each following the Pharaonic Laravel line table.

The package starts at `10.x` (PHP 8.1), the floor of `pharaonic/php-smart-enum`: filter methods hydrate native backed enums, and `Source` is a native enum. No release ever supported Laravel 6 to 9.

## Core library

None. Every part of the package is Laravel glue (Eloquent scopes, requests, validation, Gate). `pharaonic/php-smart-enum` backs the `Source` enum.

## Public API invariants

The package has no configuration. The translation namespace `filterable`, its keys (`filterable::exceptions.*`), and the publish tags `pharaonic`, `laravel-filterable`, `pharaonic-translations` and `filterable-translations` are public API.

- Public API: `BaseFilter` (the `$builder` property and the protected `apply*` helpers), `Concerns\Filterable` (the `filter` scope), `Attributes\UseFilters`, `Attributes\From`, `Attributes\Validate`, `Attributes\Authorize`, `Attributes\Fallback`, `Enums\Source`, and the three exceptions in `Exceptions\`.
- `BaseFilter` uses `Illuminate\Support\Traits\Macroable` (`illuminate/macroable`, required directly). Macros are helpers for every filter class, never filters: discovery reads only methods written in the filter class. The macro registry is static and shared by all subclasses; tests flush it in `TestCase::tearDown()`.
- `BaseFilter::setBuilder()` is public only so the package can bind the query; it is `@internal` and `final`.
- Everything in `Actions\`, `Support\` and `Data\` is internal (`@internal`) and may change in any release.
- The exposure rule is fixed: a filter is a public, non-static, non-magic method written in the filter class itself. Inherited methods and trait methods are never filters. Widening the rule would expose methods in existing applications.
- The default input key is `Str::snake()` of the method name. `Source::Any` reads query, body, then route, never headers: Symfony matches `snake_case` keys to dashed headers, so standard request headers (`Priority`, `Date`, `User-Agent`) would reach same-named filters. Route values that are bound models are passed as their route key. Changing either rule changes which input applies.
- Filters run in model-declared class order, then runtime classes, each in method declaration order. A model without `#[UseFilters]` uses the nearest declaration in its parent classes.
- Duplicate input keys and duplicate classes always throw; no filter silently overrides another.
- Execution order for a present key: cast, validate (the cast value, or the enum's backing value), authorize, call.
- `#[Fallback]` applies only to a missing key, never to a present one (`null` included), and runs cast, validate, call. A fallback that fails casting or validation throws `InvalidFilterException` (a code error, not a 422). It is rejected on presence filters and together with `#[Authorize]`, which would answer 403 to requests that send nothing; allowing either later is compatible, forbidding it later would not be.
- In `#[Validate]`, string-keyed entries of an array of rules are the rules of the value's child keys (`key.child`); list entries and a rule string apply to the value itself.
- `InvalidFilterValueException` is an HTTP 422 exception whose message is shown to clients, so it names only the input key, the expected type (enum values, not the enum class) and the received type; the filter method and the value are in `context()`. `InvalidFilterException` and `DuplicateFilterException` are `LogicException`s and name classes and methods.
- `applySort()` sorts by each allowed name once, so the number of `ORDER BY` clauses is bounded by the allow-list. `applySearch()` keeps `%` and `_` as LIKE wildcards (documented).

## Package-specific constraints

- Definitions are reflected on every `filter()` call; nothing is cached across calls. A cache, if one is added, belongs behind `FilterResolver` without changing the public API.
- Request field names never become SQL identifiers: search columns and sort names come from the filter class, and values stay bindings.
- The `Body` source reads the JSON payload or the form body, and treats the body as empty when Laravel points the request bag at the query bag.
- Only the `Illuminate\Contracts` validation factory, Gate and translator are used, so `illuminate/validation`, `illuminate/auth` and `illuminate/translation` are not required. `Illuminate\Routing\Route` is only checked with `instanceof`, so `illuminate/routing` is not required either.
- `Symfony\Component\HttpKernel\Exception\HttpException` comes through `illuminate/http`, which requires it on every Laravel line (`10.x` and `11.x` also use `Symfony\Component\HttpFoundation\ParameterBag`); it is not declared separately so the Symfony range always follows the line's Laravel release.
- The use case lives in `Actions\ApplyFiltersAction` (`handle()`), called by the `filter` scope; it is internal and needs no `pharaonic/laravel-architecture` dependency.
- The internal services and the action are singletons: none keeps state, and each resolves the request, Gate, validator and translator through `Container::getInstance()` when it runs, so they are safe under Octane and queue workers.
- PHPStan also analyses `tests/Fixtures/Models`, because the `Filterable` trait is only analysed inside a class that uses it.
- `laravel/boost` is a development dependency (`^1.0 || ^2.0` on 11.x and 12.x, `^2.0` on 13.x) for `tests/Feature/BoostDiscoveryTest.php`, which composes the guideline and the skill through Boost's own classes in a fixture application with a `composer.lock` (Boost 2 reads installed packages from it). The guideline test skips below Boost 1.3 and the skill test below Boost 2; highest dependencies run both. `SkillComposer` is resolved from the container because its constructor changed in Boost 2.5.

## Branch notes

Fixes land on the oldest affected line (`10.x`) and are ported to every later line and `develop`.

Line differences, all compatible with the shared code:

- From `11.x`, Eloquent `Builder` is generic, so package signatures carry `Builder<Model>` PHPDoc; `10.x` cannot, because its `Builder` is not generic.
- On `12.x` and `13.x`, `Request::json()` returns an `InputBag`, so `InputResolver::body()` reads it without the `ParameterBag` check `10.x` and `11.x` need.
- `InputResolver::routeParameters()` reads the route through `Request::getRouteResolver()`: Laravel 12 types `route()` as never null, so PHPStan rejects the null check that requests without a matched route need.
- `10.x` has Boost 1 only, so its discovery test checks the guideline alone.

## Documentation

https://pharaonic.dev/packages/laravel/filterable

Keep this file factual and package-specific. General Pharaonic engineering policy belongs in the private engineering repository, not here.
