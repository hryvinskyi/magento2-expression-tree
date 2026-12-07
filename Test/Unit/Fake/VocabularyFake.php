<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ExpressionTree\Test\Unit\Fake;

use Hryvinskyi\ExpressionTree\Api\VocabularyInterface;

/**
 * A consumer's vocabulary given as a group type and the operator codes of each field
 */
class VocabularyFake implements VocabularyInterface
{
    /**
     * @param string $groupType
     * @param array<string, list<string>> $operators operator codes by field
     */
    public function __construct(
        private readonly string $groupType,
        private readonly array $operators
    ) {
    }

    public function getGroupType(): string
    {
        return $this->groupType;
    }

    public function hasField(string $field): bool
    {
        return isset($this->operators[$field]);
    }

    public function getOperators(string $field): array
    {
        return $this->operators[$field] ?? [];
    }
}
