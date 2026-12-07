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
use Hryvinskyi\ExpressionTree\Api\Exception\InvalidExpressionException;
use Hryvinskyi\ExpressionTree\Api\ExpressionParserInterface;
use Hryvinskyi\ExpressionTree\Api\OperatorInterface;
use Hryvinskyi\ExpressionTree\Api\OperatorPoolInterface;
use Hryvinskyi\ExpressionTree\Api\VocabularyInterface;

/**
 * Reads the stored form against a consumer's vocabulary, refusing the first fault it meets with its place
 *
 * An entry whose type is the vocabulary's group type is a group; any other type is a field. A key the stored form
 * does not name is not read, and is therefore not printed back. An absent attribute, operator, value or processed
 * flag reads as none; an operator that is present is checked against both the field's operators and the pool.
 */
class ExpressionParser implements ExpressionParserInterface
{
    private const JSON_FLAGS = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_LINE_TERMINATORS
        | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR;

    /**
     * @param NodeFactoryInterface $nodes
     * @param OperatorPoolInterface $operators
     * @param StoredFormWriter $writer
     */
    public function __construct(
        private readonly NodeFactoryInterface $nodes,
        private readonly OperatorPoolInterface $operators,
        private readonly StoredFormWriter $writer
    ) {
    }

    /**
     * @inheritDoc
     */
    public function parse(string $stored, VocabularyInterface $vocabulary): ExpressionInterface
    {
        try {
            $decoded = json_decode($stored, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new InvalidExpressionException(__('The rule is not valid JSON.'), '', $e);
        }
        if (!is_array($decoded)) {
            throw new InvalidExpressionException(__('The rule is not a group of conditions.'));
        }

        return $this->parseDecoded($decoded, $vocabulary);
    }

    /**
     * @inheritDoc
     */
    public function parseDecoded(array $decoded, VocabularyInterface $vocabulary): ExpressionInterface
    {
        $groupType = $vocabulary->getGroupType();
        if (($decoded['type'] ?? null) !== $groupType) {
            throw new InvalidExpressionException(__('The rule is not a group of type "%1".', $groupType), 'type');
        }

        return $this->nodes->expression($groupType, $this->group($decoded, '', 1, $vocabulary));
    }

    /**
     * @inheritDoc
     */
    public function print(ExpressionInterface $expression): string
    {
        return json_encode($this->writer->write($expression), self::JSON_FLAGS);
    }

    /**
     * @inheritDoc
     */
    public function toArray(ExpressionInterface $expression): array
    {
        return $this->writer->write($expression);
    }

    /**
     * A group and everything in it
     *
     * @param array<array-key,mixed> $entry
     * @param string $path
     * @param int $depth the group's level, the outermost being 1
     * @param VocabularyInterface $vocabulary
     * @return GroupInterface
     * @throws InvalidExpressionException
     */
    private function group(array $entry, string $path, int $depth, VocabularyInterface $vocabulary): GroupInterface
    {
        if ($depth > self::MAX_DEPTH) {
            throw new InvalidExpressionException(__('Groups nest at most %1 deep.', self::MAX_DEPTH), $path);
        }
        $written = $entry['aggregator'] ?? null;
        $aggregator = is_string($written) ? Aggregator::tryFrom($written) : null;
        if ($aggregator === null) {
            throw new InvalidExpressionException(
                __('A group joins its conditions by "all" or "any".'),
                $this->at($path, 'aggregator')
            );
        }
        $entries = $entry['conditions'] ?? null;
        if (!is_array($entries) || !array_is_list($entries)) {
            throw new InvalidExpressionException(
                __('A group lists its conditions.'),
                $this->at($path, 'conditions')
            );
        }
        $children = [];
        foreach ($entries as $index => $child) {
            $children[] = $this->node($child, $this->at($path, sprintf('conditions[%d]', $index)), $depth, $vocabulary);
        }

        return $this->nodes->group($aggregator, $children);
    }

    /**
     * An entry of a group: a group of the vocabulary's type, otherwise a condition
     *
     * @param mixed $entry
     * @param string $path
     * @param int $depth the level of the group holding the entry
     * @param VocabularyInterface $vocabulary
     * @return GroupInterface|ConditionInterface
     * @throws InvalidExpressionException
     */
    private function node(
        mixed $entry,
        string $path,
        int $depth,
        VocabularyInterface $vocabulary
    ): GroupInterface|ConditionInterface {
        if (!is_array($entry)) {
            throw new InvalidExpressionException(__('An entry is neither a group nor a condition.'), $path);
        }
        $type = $entry['type'] ?? null;
        if (!is_string($type) || $type === '') {
            throw new InvalidExpressionException(__('An entry names no type.'), $this->at($path, 'type'));
        }
        if ($type === $vocabulary->getGroupType()) {
            return $this->group($entry, $path, $depth + 1, $vocabulary);
        }

        return $this->condition($type, $entry, $path, $vocabulary);
    }

    /**
     * A condition, refused when its field or its operator is not one the vocabulary offers
     *
     * @param string $field
     * @param array<array-key,mixed> $entry
     * @param string $path
     * @param VocabularyInterface $vocabulary
     * @return ConditionInterface
     * @throws InvalidExpressionException
     */
    private function condition(
        string $field,
        array $entry,
        string $path,
        VocabularyInterface $vocabulary
    ): ConditionInterface {
        if (!$vocabulary->hasField($field)) {
            throw new InvalidExpressionException(__('The rule has no field "%1".', $field), $this->at($path, 'type'));
        }
        $attribute = $this->text($entry, 'attribute', $path);
        $operator = $this->text($entry, 'operator', $path) ?? '';
        $value = $this->text($entry, 'value', $path) ?? '';
        $processed = $entry['is_value_processed'] ?? null;
        if ($processed !== null && !is_bool($processed)) {
            throw new InvalidExpressionException(
                __('A condition\'s processed flag is true, false or nothing.'),
                $this->at($path, 'is_value_processed')
            );
        }
        $takesList = $operator !== ''
            && $this->offered($field, $operator, $this->at($path, 'operator'), $vocabulary)->takesList();

        return $this->nodes->condition($field, $attribute, $operator, $value, $processed, $takesList);
    }

    /**
     * The operator a field offers under this code
     *
     * @param string $field
     * @param string $operator
     * @param string $path
     * @param VocabularyInterface $vocabulary
     * @return OperatorInterface
     * @throws InvalidExpressionException when the field does not offer it, or no operator has the code
     */
    private function offered(
        string $field,
        string $operator,
        string $path,
        VocabularyInterface $vocabulary
    ): OperatorInterface {
        if (!in_array($operator, $vocabulary->getOperators($field), true) || !$this->operators->has($operator)) {
            throw new InvalidExpressionException(
                __('The field "%1" does not offer the operator "%2".', $field, $operator),
                $path
            );
        }

        return $this->operators->get($operator);
    }

    /**
     * A key of a condition that holds text or nothing
     *
     * @param array<array-key,mixed> $entry
     * @param string $key
     * @param string $path the condition's place
     * @return string|null
     * @throws InvalidExpressionException when the key holds something else
     */
    private function text(array $entry, string $key, string $path): ?string
    {
        $value = $entry[$key] ?? null;
        if ($value !== null && !is_string($value)) {
            throw new InvalidExpressionException(
                __('The "%1" of a condition is text.', $key),
                $this->at($path, $key)
            );
        }

        return $value;
    }

    /**
     * The place of a key below a place
     *
     * @param string $path
     * @param string $key
     * @return string
     */
    private function at(string $path, string $key): string
    {
        return $path === '' ? $key : $path . '.' . $key;
    }
}
