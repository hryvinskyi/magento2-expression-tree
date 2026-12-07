<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ExpressionTree\Model\Factory;

use Hryvinskyi\ExpressionTree\Api\Data\Aggregator;
use Hryvinskyi\ExpressionTree\Api\Data\ConditionInterface;
use Hryvinskyi\ExpressionTree\Api\Data\ConditionInterfaceFactory;
use Hryvinskyi\ExpressionTree\Api\Data\ExpressionInterface;
use Hryvinskyi\ExpressionTree\Api\Data\ExpressionInterfaceFactory;
use Hryvinskyi\ExpressionTree\Api\Data\GroupInterface;
use Hryvinskyi\ExpressionTree\Api\Data\GroupInterfaceFactory;
use Hryvinskyi\ExpressionTree\Model\NodeFactoryInterface;

/**
 * Delegates to the generated factories of the expression's data contracts
 */
class NodeFactoryAdapter implements NodeFactoryInterface
{
    /**
     * @param ExpressionInterfaceFactory $expressions
     * @param GroupInterfaceFactory $groups
     * @param ConditionInterfaceFactory $conditions
     */
    public function __construct(
        private readonly ExpressionInterfaceFactory $expressions,
        private readonly GroupInterfaceFactory $groups,
        private readonly ConditionInterfaceFactory $conditions
    ) {
    }

    /**
     * @inheritDoc
     */
    public function expression(string $groupType, GroupInterface $root): ExpressionInterface
    {
        return $this->expressions->create(['groupType' => $groupType, 'root' => $root]);
    }

    /**
     * @inheritDoc
     */
    public function group(Aggregator $aggregator, array $children): GroupInterface
    {
        return $this->groups->create(['aggregator' => $aggregator, 'children' => $children]);
    }

    /**
     * @inheritDoc
     */
    public function condition(
        string $field,
        ?string $attribute,
        string $operator,
        string $storedValue,
        ?bool $valueProcessed,
        bool $valueIsList
    ): ConditionInterface {
        return $this->conditions->create([
            'field' => $field,
            'attribute' => $attribute,
            'operator' => $operator,
            'storedValue' => $storedValue,
            'valueProcessed' => $valueProcessed,
            'valueIsList' => $valueIsList,
        ]);
    }
}
