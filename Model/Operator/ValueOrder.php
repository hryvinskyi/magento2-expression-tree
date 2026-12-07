<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ExpressionTree\Model\Operator;

/**
 * How a fact's values order against a condition's value: -1 below, 0 the same, 1 above
 *
 * Two numbers order as numbers, so "10" is above "9". When either side is not a number the two texts order as
 * text, which orders dates written as YYYY-MM-DD by day.
 */
class ValueOrder
{
    /**
     * The ordering of each of the fact's values against the condition's first value; none without a value
     *
     * @param list<string> $factValues
     * @param list<string> $conditionValues
     * @return list<int>
     */
    public function orderings(array $factValues, array $conditionValues): array
    {
        $value = $conditionValues[0] ?? null;
        if ($value === null) {
            return [];
        }

        return array_map(
            static fn (string $factValue): int => is_numeric($factValue) && is_numeric($value)
                ? (float) $factValue <=> (float) $value
                : strcmp($factValue, $value) <=> 0,
            $factValues
        );
    }
}
