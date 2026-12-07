<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ExpressionTree\Api;

use Hryvinskyi\ExpressionTree\Api\Data\ExpressionInterface;

/**
 * Decides whether an expression holds for a set of facts
 *
 * Evaluation is three-valued inside: a condition without an operator or a value, a condition about a fact that is
 * not given, and a group whose children all had no answer have no answer. A group "all" holds when no child that
 * answered said no; "any" holds when some child that answered said yes. An expression with no answer holds.
 *
 * @api
 */
interface ExpressionEvaluatorInterface
{
    /**
     * Whether the expression holds for the facts
     *
     * @param ExpressionInterface $expression
     * @param FactsInterface $facts
     * @return bool
     */
    public function holds(ExpressionInterface $expression, FactsInterface $facts): bool;
}
