<?php

declare(strict_types=1);

namespace Pharaonic\Laravel\Filterable\Tests\Fixtures\Filters;

use Pharaonic\Laravel\Filterable\Attributes\Validate;
use Pharaonic\Laravel\Filterable\BaseFilter;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Enums\BranchKind;
use Pharaonic\Laravel\Filterable\Tests\Fixtures\Enums\BranchStatus;

final class BranchFilter extends BaseFilter
{
    /**
     * @param  array<mixed>  $value
     */
    public function ids(array $value): void
    {
        $this->builder->whereIn('id', $value);
    }

    public function search(string $value): void
    {
        $this->applySearch($this->normalize($value), ['name', 'email']);
    }

    public function status(BranchStatus $value): void
    {
        $this->builder->where('status', $value->value);
    }

    public function kind(BranchKind $value): void
    {
        $this->builder->where('kind', $value->value);
    }

    #[Validate('date')]
    public function createdFrom(string $value): void
    {
        $this->applyDateFrom('created_at', $value);
    }

    #[Validate('date')]
    public function createdTo(string $value): void
    {
        $this->applyDateTo('created_at', $value);
    }

    public function sort(string $value): void
    {
        $this->applySort($value, [
            'name',
            'country_id',
            'registered_at' => 'created_at',
        ]);
    }

    protected function normalize(string $value): string
    {
        return mb_strtolower($value);
    }
}
