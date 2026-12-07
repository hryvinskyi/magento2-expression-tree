<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ExpressionTree\Api\Data;

/**
 * How a group joins the answers of its children: every one must hold, or one is enough
 *
 * The case values are the words the stored form writes.
 *
 * @api
 */
enum Aggregator: string
{
    /** No child that answered said no */
    case All = 'all';

    /** Some child that answered said yes */
    case Any = 'any';
}
