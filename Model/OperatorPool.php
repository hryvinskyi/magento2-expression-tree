<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ExpressionTree\Model;

use Hryvinskyi\ExpressionTree\Api\OperatorInterface;
use Hryvinskyi\ExpressionTree\Api\OperatorPoolInterface;

/**
 * The operators listed in the container configuration, found by their own codes
 *
 * The name an item has in the configuration only lets another module replace or remove it; the code the stored form
 * writes is the operator's own.
 */
class OperatorPool implements OperatorPoolInterface
{
    /**
     * @var array<string, OperatorInterface>
     */
    private array $operators = [];

    /**
     * @param array<array-key,OperatorInterface> $operators
     */
    public function __construct(array $operators = [])
    {
        foreach ($operators as $operator) {
            $this->operators[$operator->getCode()] = $operator;
        }
    }

    /**
     * @inheritDoc
     */
    public function has(string $code): bool
    {
        return isset($this->operators[$code]);
    }

    /**
     * @inheritDoc
     */
    public function get(string $code): OperatorInterface
    {
        return $this->operators[$code]
            ?? throw new \InvalidArgumentException(sprintf('No operator has the code "%s".', $code));
    }
}
