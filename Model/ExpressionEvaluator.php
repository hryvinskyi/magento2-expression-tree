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
use Hryvinskyi\ExpressionTree\Api\ExpressionEvaluatorInterface;
use Hryvinskyi\ExpressionTree\Api\FactsInterface;
use Hryvinskyi\ExpressionTree\Api\NodeVisitorInterface;
use Hryvinskyi\ExpressionTree\Api\OperatorPoolInterface;

/**
 * Evaluates an expression against facts: true or false for a node that asks something, null for one that does not
 *
 * @implements NodeVisitorInterface<bool|null, FactsInterface>
 */
class ExpressionEvaluator implements ExpressionEvaluatorInterface, NodeVisitorInterface
{
    /**
     * @param OperatorPoolInterface $operators
     */
    public function __construct(private readonly OperatorPoolInterface $operators)
    {
    }

    /**
     * @inheritDoc
     */
    public function holds(ExpressionInterface $expression, FactsInterface $facts): bool
    {
        return $expression->getRoot()->accept($this, $facts) ?? true;
    }

    /**
     * The answer of a group: the answers of its children joined by its aggregator; none when no child answered
     *
     * @param GroupInterface $group
     * @param FactsInterface $context
     * @return bool|null
     */
    public function visitGroup(GroupInterface $group, mixed $context): ?bool
    {
        $answers = [];
        foreach ($group->getChildren() as $child) {
            $answer = $child->accept($this, $context);
            if ($answer !== null) {
                $answers[] = $answer;
            }
        }
        if ($answers === []) {
            return null;
        }

        return match ($group->getAggregator()) {
            Aggregator::All => !in_array(false, $answers, true),
            Aggregator::Any => in_array(true, $answers, true),
        };
    }

    /**
     * The answer of a condition; none when it is incomplete or its fact is not given
     *
     * @param ConditionInterface $condition
     * @param FactsInterface $context
     * @return bool|null
     */
    public function visitCondition(ConditionInterface $condition, mixed $context): ?bool
    {
        if (!$condition->isComplete()) {
            return null;
        }
        $factValues = $context->valuesOf($condition->getField(), $condition->getAttribute());
        if ($factValues === null) {
            return null;
        }

        return $this->operators->get($condition->getOperator())->holds($factValues, $condition->getValues());
    }
}
