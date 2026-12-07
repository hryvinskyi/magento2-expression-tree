<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ExpressionTree\Api\Data;

/**
 * A group of conditions and groups, joined by its aggregator; immutable
 *
 * @api
 */
interface GroupInterface extends NodeInterface
{
    /**
     * How the group joins the answers of its children
     *
     * @return Aggregator
     */
    public function getAggregator(): Aggregator;

    /**
     * The group's children in the order they are written
     *
     * @return list<GroupInterface|ConditionInterface>
     */
    public function getChildren(): array;
}
