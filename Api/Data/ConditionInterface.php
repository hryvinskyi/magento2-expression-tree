<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ExpressionTree\Api\Data;

/**
 * One comparison of a fact with a value; immutable
 *
 * A condition may be half built, as a person saved it: without an operator or without a value. Such a condition is
 * kept and printed back, and asks nothing when the expression is evaluated.
 *
 * @api
 */
interface ConditionInterface extends NodeInterface
{
    /**
     * The fact the condition is about, as the consumer's vocabulary names it
     *
     * @return string
     */
    public function getField(): string;

    /**
     * Which one of the field's facts, for a field that has several; null for a field that has one
     *
     * @return string|null
     */
    public function getAttribute(): ?string;

    /**
     * The operator's code; empty when the condition has none yet
     *
     * @return string
     */
    public function getOperator(): string;

    /**
     * The values the condition compares with
     *
     * Each value of a list for an operator that takes one, otherwise the one text; none for an empty value or a
     * condition without an operator.
     *
     * @return list<string>
     */
    public function getValues(): array;

    /**
     * The value as it is stored, a list joined by commas
     *
     * @return string
     */
    public function getStoredValue(): string;

    /**
     * The builder's own flag, kept so the stored text comes back unchanged
     *
     * @return bool|null
     */
    public function isValueProcessed(): ?bool;

    /**
     * Whether the condition asks something: it has a field, an operator and at least one value
     *
     * @return bool
     */
    public function isComplete(): bool;
}
