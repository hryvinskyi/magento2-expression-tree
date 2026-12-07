<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ExpressionTree\Model;

use Hryvinskyi\ExpressionTree\Api\Data\ConditionInterface;
use Hryvinskyi\ExpressionTree\Api\NodeVisitorInterface;

/**
 * One condition, immutable, with the values its stored value names
 *
 * A list value is split at its commas, spaces around each value left out and empty values dropped; any other value
 * is the one text. A condition without an operator names no value, so it asks nothing. Whether the field and the
 * operator are ones the consumer offers is the parser's to check: a condition on its own knows no vocabulary.
 */
class Condition implements ConditionInterface
{
    private const LIST_SEPARATOR = ',';

    /**
     * @var list<string>
     */
    private readonly array $values;

    /**
     * @param string $field
     * @param string|null $attribute
     * @param string $operator the operator's code; empty for none
     * @param string $storedValue
     * @param bool|null $valueProcessed
     * @param bool $valueIsList whether the operator takes a list, its values joined by commas
     */
    public function __construct(
        private readonly string $field,
        private readonly ?string $attribute,
        private readonly string $operator,
        private readonly string $storedValue,
        private readonly ?bool $valueProcessed,
        bool $valueIsList
    ) {
        $this->values = $this->named($valueIsList);
    }

    /**
     * @inheritDoc
     */
    public function accept(NodeVisitorInterface $visitor, mixed $context): mixed
    {
        return $visitor->visitCondition($this, $context);
    }

    /**
     * @inheritDoc
     */
    public function getConditions(): array
    {
        return $this->isComplete() ? [$this] : [];
    }

    /**
     * @inheritDoc
     */
    public function getField(): string
    {
        return $this->field;
    }

    /**
     * @inheritDoc
     */
    public function getAttribute(): ?string
    {
        return $this->attribute;
    }

    /**
     * @inheritDoc
     */
    public function getOperator(): string
    {
        return $this->operator;
    }

    /**
     * @inheritDoc
     */
    public function getValues(): array
    {
        return $this->values;
    }

    /**
     * @inheritDoc
     */
    public function getStoredValue(): string
    {
        return $this->storedValue;
    }

    /**
     * @inheritDoc
     */
    public function isValueProcessed(): ?bool
    {
        return $this->valueProcessed;
    }

    /**
     * @inheritDoc
     */
    public function isComplete(): bool
    {
        return $this->values !== [];
    }

    /**
     * The values the stored value names; none without an operator
     *
     * @param bool $valueIsList
     * @return list<string>
     */
    private function named(bool $valueIsList): array
    {
        if ($this->operator === '') {
            return [];
        }
        if (!$valueIsList) {
            return $this->storedValue === '' ? [] : [$this->storedValue];
        }

        return array_values(array_filter(
            array_map('trim', explode(self::LIST_SEPARATOR, $this->storedValue)),
            static fn (string $value): bool => $value !== ''
        ));
    }
}
