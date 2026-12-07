<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ExpressionTree\Api\Exception;

use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Phrase;

/**
 * A text or an array that is not an expression tree, refused with the place of the fault
 *
 * The place is a path into the stored form: `conditions[1].conditions[0].operator` names the operator of the first
 * condition of the second child of the outermost group; the outermost group itself is the empty path.
 *
 * @api
 */
class InvalidExpressionException extends LocalizedException
{
    /**
     * @param Phrase $phrase what is wrong, in words a person reads
     * @param string $path the place of the fault in the stored form; empty for the whole text
     * @param \Exception|null $cause
     */
    public function __construct(Phrase $phrase, private readonly string $path = '', ?\Exception $cause = null)
    {
        parent::__construct($phrase, $cause);
    }

    /**
     * The place of the fault in the stored form; empty for the whole text
     *
     * @return string
     */
    public function getPath(): string
    {
        return $this->path;
    }
}
