<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ExpressionTree\Api;

use Hryvinskyi\ExpressionTree\Api\Data\ExpressionInterface;
use Hryvinskyi\ExpressionTree\Api\Exception\InvalidExpressionException;

/**
 * Reads the stored form of an expression into a tree, and writes a tree back into the stored form
 *
 * A group is `{"type": <group type>, "aggregator": "all"|"any", "conditions": [...]}`; a condition is
 * `{"type": <field>, "attribute": <text or null>, "operator": <code>, "value": <text>, "is_value_processed": <bool or
 * null>}`, a list value being its values joined by commas. Parsing refuses, with the place of the fault, a text that
 * is not such a tree: a group type other than the vocabulary's, an aggregator other than "all" or "any", groups
 * nested deeper than MAX_DEPTH, a field the vocabulary does not have, an operator the field does not offer or no
 * operator implements. A condition without an operator or a value is kept: a person may save a rule half built.
 * Printing writes the keys in the order above, slashes and characters beyond ASCII as they are, so a stored text
 * comes back unchanged.
 *
 * @api
 */
interface ExpressionParserInterface
{
    /**
     * How many groups may nest, the outermost included
     */
    public const MAX_DEPTH = 5;

    /**
     * The expression a stored text holds
     *
     * @param string $stored
     * @param VocabularyInterface $vocabulary
     * @return ExpressionInterface
     * @throws InvalidExpressionException
     */
    public function parse(string $stored, VocabularyInterface $vocabulary): ExpressionInterface;

    /**
     * The expression the stored form holds, already decoded, as a document of the consumer's own embeds it
     *
     * @param array<array-key,mixed> $decoded the stored form, already decoded
     * @param VocabularyInterface $vocabulary
     * @return ExpressionInterface
     * @throws InvalidExpressionException
     */
    public function parseDecoded(array $decoded, VocabularyInterface $vocabulary): ExpressionInterface;

    /**
     * The stored text of an expression
     *
     * @param ExpressionInterface $expression
     * @return string
     */
    public function print(ExpressionInterface $expression): string;

    /**
     * The stored form of an expression, for a consumer that embeds it in a document of its own
     *
     * @param ExpressionInterface $expression
     * @return array<string, mixed>
     */
    public function toArray(ExpressionInterface $expression): array;
}
