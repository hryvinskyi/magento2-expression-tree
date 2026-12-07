<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ExpressionTree\Model;

use Hryvinskyi\ExpressionTree\Api\Data\ConditionInterface;
use Hryvinskyi\ExpressionTree\Api\Data\ExpressionInterface;
use Hryvinskyi\ExpressionTree\Api\Data\GroupInterface;
use Hryvinskyi\ExpressionTree\Api\NodeVisitorInterface;

/**
 * Writes an expression in its stored form, the keys of each node in the order the builder writes them
 *
 * Every group, empty ones included, is written as it was read, so a half-built rule comes back as it was saved.
 *
 * @implements NodeVisitorInterface<array<string, mixed>, string>
 */
class StoredFormWriter implements NodeVisitorInterface
{
    /**
     * The stored form of an expression
     *
     * @param ExpressionInterface $expression
     * @return array<string, mixed>
     */
    public function write(ExpressionInterface $expression): array
    {
        return $expression->getRoot()->accept($this, $expression->getGroupType());
    }

    /**
     * A group: its type, its aggregator, its children
     *
     * @param GroupInterface $group
     * @param string $context the group type the expression is stored with
     * @return array<string, mixed>
     */
    public function visitGroup(GroupInterface $group, mixed $context): array
    {
        $conditions = [];
        foreach ($group->getChildren() as $child) {
            $conditions[] = $child->accept($this, $context);
        }

        return [
            'type' => $context,
            'aggregator' => $group->getAggregator()->value,
            'conditions' => $conditions,
        ];
    }

    /**
     * A condition: its field, attribute, operator, value and the builder's processed flag
     *
     * @param ConditionInterface $condition
     * @param string $context unused: a condition is written without its group type
     * @return array<string, mixed>
     */
    public function visitCondition(ConditionInterface $condition, mixed $context): array
    {
        return [
            'type' => $condition->getField(),
            'attribute' => $condition->getAttribute(),
            'operator' => $condition->getOperator(),
            'value' => $condition->getStoredValue(),
            'is_value_processed' => $condition->isValueProcessed(),
        ];
    }
}
