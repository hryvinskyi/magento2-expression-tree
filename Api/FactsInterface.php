<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ExpressionTree\Api;

/**
 * The facts an expression is asked about, supplied by its consumer
 *
 * A fact that is not given differs from a fact that is given with no value: a condition about the first is passed
 * over, a condition about the second is answered by its operator against an empty list.
 *
 * @api
 */
interface FactsInterface
{
    /**
     * The values of a fact; null when the fact is not given
     *
     * @param string $field
     * @param string|null $attribute
     * @return list<string>|null
     */
    public function valuesOf(string $field, ?string $attribute): ?array;
}
