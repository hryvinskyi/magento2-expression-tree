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
 * "Is not one of": holds when no value of the fact is in the condition's list, a fact given with no value included
 */
class NoneOfOperator implements OperatorInterface
{
    private const CODE = '!()';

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
        return true;
    }

    /**
     * @inheritDoc
     */
    public function holds(array $factValues, array $conditionValues): bool
    {
        return array_intersect($factValues, $conditionValues) === [];
    }
}
