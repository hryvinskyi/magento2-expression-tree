<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ExpressionTree\Api;

/**
 * One way of comparing a fact's values with a condition's values
 *
 * Operators fill the pool of `OperatorPoolInterface` through the container configuration; another module adds one
 * with an item of its own. The code is what the stored form writes.
 *
 * @api
 */
interface OperatorInterface
{
    /**
     * The code the stored form writes (`==`, `()`, `>=` …)
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Whether the condition's value is a list, its values joined by commas
     *
     * @return bool
     */
    public function takesList(): bool;

    /**
     * Whether the condition holds for a fact with these values
     *
     * @param list<string> $factValues the fact's values; empty when the fact is given with none
     * @param list<string> $conditionValues the condition's values, at least one
     * @return bool
     */
    public function holds(array $factValues, array $conditionValues): bool;
}
