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
use Hryvinskyi\ExpressionTree\Api\Data\GroupInterface;
use Hryvinskyi\ExpressionTree\Api\NodeVisitorInterface;

/**
 * A group of conditions and groups, immutable
 */
class Group implements GroupInterface
{
    /**
     * @param Aggregator $aggregator
     * @param list<GroupInterface|ConditionInterface> $children
     */
    public function __construct(
        private readonly Aggregator $aggregator,
        private readonly array $children = []
    ) {
    }

    /**
     * @inheritDoc
     */
    public function accept(NodeVisitorInterface $visitor, mixed $context): mixed
    {
        return $visitor->visitGroup($this, $context);
    }

    /**
     * @inheritDoc
     */
    public function getConditions(): array
    {
        $conditions = [];
        foreach ($this->children as $child) {
            array_push($conditions, ...$child->getConditions());
        }

        return $conditions;
    }

    /**
     * @inheritDoc
     */
    public function getAggregator(): Aggregator
    {
        return $this->aggregator;
    }

    /**
     * @inheritDoc
     */
    public function getChildren(): array
    {
        return $this->children;
    }
}
