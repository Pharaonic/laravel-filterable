---
name: Filterable

action:
  label: View on Packagist
  href: "{package.packagistUrl}"

views: components.packages

breadcrumbs:
  - label: Home
    href: route:home
  - label: Packages
    href: route:packages.index
  - label: "{technology.name} Packages"
    href: "url:/packages/{technology.slug}"
  - label: "{package.name}"

card:
  topic: database
  icon: search
  tags: eloquent filter filterable query request search sort enum validation authorization ai-ready laravel-boost
  description: Model-bound Eloquent filtering where every public method of a filter class is a filter, with typed values, backed enums, input sources, validation and authorization.

seo:
  title: "{package.fullName} - Eloquent Filtering from Requests"
  description: "Filter Eloquent queries from requests with plain PHP filter classes: typed values, backed enums, input sources, validation and Gate checks."
  keywords: laravel filter, eloquent filter, query filter, request filtering, laravel search, laravel sort, backed enum, laravel boost, ai ready
  author: Pharaonic
  images:
    - "{package.cover}"
  openGraph:
    type: website
    siteName: Pharaonic
  twitter:
    card: summary_large_image

schema:
  "@type": SoftwareSourceCode
  name: "{package.name}"
  description: "{package.name} is a Laravel package that filters Eloquent queries from request input through plain PHP filter classes declared on the model."
  image: "{package.cover}"
  codeRepository: "{package.githubUrl}"
  programmingLanguage: "{package.language}"
  runtimePlatform: "{technology.name}"
  version: "{package.version}"
  datePublished: "{package.publishedAt}"
  dateModified: "{package.updatedAt}"
  license: "https://opensource.org/licenses/{package.license}"
  isAccessibleForFree: true
  sameAs:
    - "{package.githubUrl}"
    - "{package.packagistUrl}"
  author:
    "@id": url:/#organization
  publisher:
    "@id": url:/#organization
  interactionStatistic:
    "@type": InteractionCounter
    interactionType: https://schema.org/DownloadAction
    userInteractionCount: "{package.downloads}"
---
