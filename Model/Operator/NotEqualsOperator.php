<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ExpressionTree\Model\Operator;

use Hryvinskyi\ExpressionTree\Api\OperatorInterface;

/**
 * "Is not": holds when the fact's value is not the condition's value, and for a fact given with no value
 */
class NotEqualsOperator implements OperatorInterface
{
    private const CODE = '!=';

    /**
     * @inheritDoc
     */
    public function getCode(): string
    {
        return self::CODE;
    }

    /**
     * @inheritDoc
     */
    public function takesList(): bool
    {
        return false;
    }

    /**
     * @inheritDoc
     */
    public function holds(array $factValues, array $conditionValues): bool
    {
        return !in_array($conditionValues[0] ?? null, $factValues, true);
    }
}
