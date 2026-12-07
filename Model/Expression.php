<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ExpressionTree\Model;

use Hryvinskyi\ExpressionTree\Api\Data\ExpressionInterface;
use Hryvinskyi\ExpressionTree\Api\Data\GroupInterface;

/**
 * An expression: its outermost group and the group type it is stored with, immutable
 */
class Expression implements ExpressionInterface
{
    /**
     * @param string $groupType
     * @param GroupInterface $root
     */
    public function __construct(
        private readonly string $groupType,
        private readonly GroupInterface $root
    ) {
    }

    /**
     * @inheritDoc
     */
    public function getGroupType(): string
    {
        return $this->groupType;
    }

    /**
     * @inheritDoc
     */
    public function getRoot(): GroupInterface
    {
        return $this->root;
    }

    /**
     * @inheritDoc
     */
    public function isEmpty(): bool
    {
        return $this->root->getConditions() === [];
    }

    /**
     * @inheritDoc
     */
    public function getConditions(): array
    {
        return $this->root->getConditions();
    }
}
