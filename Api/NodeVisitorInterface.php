<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ExpressionTree\Api;

use Hryvinskyi\ExpressionTree\Api\Data\ConditionInterface;
use Hryvinskyi\ExpressionTree\Api\Data\GroupInterface;

/**
 * A walk over an expression, with one method per kind of node
 *
 * A group's method decides whether and how to walk the group's children; the walk carries a context of its own
 * choosing (the facts asked about, for instance), so one visitor serves every call.
 *
 * @api
 * @template TResult
 * @template TContext
 */
interface NodeVisitorInterface
{
    /**
     * Visit a group
     *
     * @param GroupInterface $group
     * @param TContext $context
     * @return TResult
     */
    public function visitGroup(GroupInterface $group, mixed $context): mixed;

    /**
     * Visit a condition
     *
     * @param ConditionInterface $condition
     * @param TContext $context
     * @return TResult
     */
    public function visitCondition(ConditionInterface $condition, mixed $context): mixed;
}
