<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ExpressionTree\Model;

use Hryvinskyi\ExpressionTree\Api\Data\Aggregator;
use Hryvinskyi\ExpressionTree\Api\Data\ConditionInterface;
use Hryvinskyi\ExpressionTree\Api\Data\ExpressionInterface;
use Hryvinskyi\ExpressionTree\Api\Data\GroupInterface;

/**
 * Creates the nodes of an expression
 */
interface NodeFactoryInterface
{
    /**
     * An expression around its outermost group
     *
     * @param string $groupType
     * @param GroupInterface $root
     * @return ExpressionInterface
     */
    public function expression(string $groupType, GroupInterface $root): ExpressionInterface;

    /**
     * A group
     *
     * @param Aggregator $aggregator
     * @param list<GroupInterface|ConditionInterface> $children
     * @return GroupInterface
     */
    public function group(Aggregator $aggregator, array $children): GroupInterface;

    /**
     * A condition
     *
     * @param string $field
     * @param string|null $attribute
     * @param string $operator the operator's code; empty for none
     * @param string $storedValue
     * @param bool|null $valueProcessed
     * @param bool $valueIsList whether the operator takes a list, its values joined by commas
     * @return ConditionInterface
     */
    public function condition(
        string $field,
        ?string $attribute,
        string $operator,
        string $storedValue,
        ?bool $valueProcessed,
        bool $valueIsList
    ): ConditionInterface;
}
