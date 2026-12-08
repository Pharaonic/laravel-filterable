<?php

declare(strict_types=1);

return [
    'invalid_input' => 'Filter input must be a request, an array or null; :type given.',
    'class_not_found' => 'Filter class [:class] does not exist.',
    'not_a_filter' => 'Filter class [:class] must be a concrete class that extends :base.',
    'duplicate_class' => 'Filter class [:class] is registered more than once.',
    'duplicate_key' => 'Filters :first and :second both read the input key [:key]; give one of them another key with #[From].',
    'builder_parameter' => 'Filter :filter must not accept the query builder; use $this->builder instead.',
    'too_many_parameters' => 'Filter :filter must accept at most one value parameter; :count given.',
    'unsupported_type' => 'Filter :filter has an unsupported value type [:type]; use string, int, float, bool, array, a backed enum, their nullable forms, or no type.',
    'empty_key' => 'Filter :filter must not use an empty input key.',
    'fallback_presence' => 'Filter :filter takes no value, so it cannot have a #[Fallback].',
    'fallback_authorize' => 'Filter :filter cannot have both #[Fallback] and #[Authorize]: the fallback runs on requests that send nothing.',
    'invalid_fallback' => 'The #[Fallback] value of filter :filter is invalid: :reason',
    'invalid_value' => 'The [:key] filter expects :expected; :received given.',
    'one_of' => 'one of :values',
    'nullable' => ':type or null',
];
