---
view: components.packages.quick-look
title: A quick look
subtitle: A filter class, the model that uses it, and a filtered, paginated query.
file: app/Filters/BranchFilter.php
language: php
code: |
  final class BranchFilter extends BaseFilter
  {
      public function cityId(int $value): void // ?city_id=5
      {
          $this->builder->where('city_id', $value);
      }

      public function status(BranchStatus $value): void // ?status=1
      {
          $this->builder->where('status', $value->value);
      }
  }

  #[UseFilters(BranchFilter::class)]
  class Branch extends Model
  {
      use Filterable;
  }

  Branch::query()->filter()->paginate();
---
