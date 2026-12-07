<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ExpressionTree\Api\Data;

use Hryvinskyi\ExpressionTree\Api\NodeVisitorInterface;

/**
 * One node of an expression: a group of nodes or a single condition
 *
 * Whatever walks the tree (evaluating it, printing it) is a visitor: the node calls the visitor's method for its own
 * kind, so a walk never asks a node what it is.
 *
 * @api
 */
interface NodeInterface
{
    /**
     * Hand the node to the visitor's method for its kind
     *
     * @param NodeVisitorInterface $visitor
     * @param mixed $context what the visitor needs besides the node
     * @return mixed
     * @template TResult
     * @template TContext
     * @phpstan-param NodeVisitorInterface<TResult, TContext> $visitor
     * @phpstan-param TContext $context
     * @phpstan-return TResult
     */
    public function accept(NodeVisitorInterface $visitor, mixed $context): mixed;

    /**
     * The complete conditions at and below the node, depth first in the order they are written
     *
     * @return list<ConditionInterface>
     */
    public function getConditions(): array;
}
