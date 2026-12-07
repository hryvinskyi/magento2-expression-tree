<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ExpressionTree\Test\Unit\Fake;

use Hryvinskyi\ExpressionTree\Api\FactsInterface;

/**
 * Facts given as a map: the key is the field, or the field and the attribute joined by "|"
 */
class FactsFake implements FactsInterface
{
    /**
     * @param array<string, list<string>> $facts
     */
    public function __construct(private readonly array $facts)
    {
    }

    public function valuesOf(string $field, ?string $attribute): ?array
    {
        return $this->facts[$attribute === null ? $field : $field . '|' . $attribute] ?? null;
    }
}
