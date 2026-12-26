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
 * "Does not contain": holds when no value of the fact has the condition's text in it, whatever the case of the letters,
 * and for a fact given with no value
 */
class NotContainsOperator implements OperatorInterface
{
    private const CODE = '!{}';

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
        foreach ($factValues as $value) {
            if (mb_stripos($value, $conditionValues[0] ?? '') !== false) {
                return false;
            }
        }

        return true;
    }
}
