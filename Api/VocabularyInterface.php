<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ExpressionTree\Api;

/**
 * What one consumer's expressions may say: the type its groups are stored with, its fields and their operators
 *
 * The block knows no field: every consumer brings its own vocabulary to the parser.
 *
 * @api
 */
interface VocabularyInterface
{
    /**
     * The type the consumer's groups are stored with
     *
     * @return string
     */
    public function getGroupType(): string;

    /**
     * Whether a condition may be about this field
     *
     * @param string $field
     * @return bool
     */
    public function hasField(string $field): bool;

    /**
     * The operator codes this field accepts
     *
     * @param string $field
     * @return list<string>
     */
    public function getOperators(string $field): array;
}
