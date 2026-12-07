<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ExpressionTree\Api\Data;

/**
 * A rule a person built from conditions: its outermost group and the group type of the vocabulary it was read with
 *
 * @api
 */
interface ExpressionInterface
{
    /**
     * The group type the expression's groups are stored with
     *
     * @return string
     */
    public function getGroupType(): string;

    /**
     * The outermost group
     *
     * @return GroupInterface
     */
    public function getRoot(): GroupInterface;

    /**
     * Whether no complete condition stands anywhere in the expression
     *
     * @return bool
     */
    public function isEmpty(): bool;

    /**
     * Every complete condition, depth first in the order they are written
     *
     * @return list<ConditionInterface>
     */
    public function getConditions(): array;
}
