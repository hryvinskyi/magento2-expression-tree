<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ExpressionTree\Api;

/**
 * The operators the shop has, by code
 *
 * A vocabulary offers a field's operators by code; only an operator this pool holds can be stored.
 *
 * @api
 */
interface OperatorPoolInterface
{
    /**
     * Whether an operator has this code
     *
     * @param string $code
     * @return bool
     */
    public function has(string $code): bool;

    /**
     * The operator with this code
     *
     * @param string $code
     * @return OperatorInterface
     * @throws \InvalidArgumentException when no operator has the code
     */
    public function get(string $code): OperatorInterface;
}
