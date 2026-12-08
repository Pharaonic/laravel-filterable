:::badges
- Laravel Package {color=blue}
- {release.label} {color=green}
- {package.license} License {color=purple}
- AI Ready {color=violet}
:::

# Filterable

Filterable turns request input into Eloquent constraints through ordinary PHP classes. A model lists its filter classes with `#[UseFilters]`; each public method of a filter class is one filter, read from the input under its snake_case name. `Branch::query()->filter()` runs every filter whose key is present, or that has a fallback: it casts the value to the method's type, validates it, checks the Gate, and calls the method, which changes the query through `$this->builder`.

:::features
### Plain PHP Filters {icon="code"}
Public methods are filters; protected and private methods stay helpers.

### Model-Bound {icon="database"}
Declare classes with `#[UseFilters]` and add more for a single call.

### Typed Values {icon="check-circle"}
`int`, `float`, `bool`, `array`, nullable types and backed enums.

### Input Sources {icon="switch"}
Query, body, route or header, under any key, with `#[From]`.

### Validation and Gates {icon="shield-check"}
`#[Validate]` and `#[Authorize]` run only for filters in use.

### AI Ready {icon="bot"}
A Laravel Boost guideline for your AI agent.
:::

:::success AI Ready
Install Laravel Boost and run `php artisan boost:install`: your AI agent gets the package guideline, and the `filterable-development` skill on Boost 2. See [AI Ready](#ai-ready).
:::

:::info Quick Tip
Request keys with no filter, such as `page` or `per_page`, are ignored, so `filter()` sits safely next to pagination.
:::
