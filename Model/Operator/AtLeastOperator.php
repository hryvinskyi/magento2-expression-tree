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
 * "Is on or after", "equals or greater than": holds when a value of the fact is the condition's value or above it
 */
class AtLeastOperator implements OperatorInterface
{
    private const CODE = '>=';

    /**
     * @param ValueOrder $order
     */
    public function __construct(private readonly ValueOrder $order)
    {
    }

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
        return array_filter(
            $this->order->orderings($factValues, $conditionValues),
            static fn (int $ordering): bool => $ordering >= 0
        ) !== [];
    }
}
