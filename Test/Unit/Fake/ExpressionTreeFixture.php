<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ExpressionTree\Test\Unit\Fake;

use Hryvinskyi\ExpressionTree\Model\ExpressionEvaluator;
use Hryvinskyi\ExpressionTree\Model\ExpressionParser;
use Hryvinskyi\ExpressionTree\Model\Operator\AtLeastOperator;
use Hryvinskyi\ExpressionTree\Model\Operator\AtMostOperator;
use Hryvinskyi\ExpressionTree\Model\Operator\ContainsOperator;
use Hryvinskyi\ExpressionTree\Model\Operator\EqualsOperator;
use Hryvinskyi\ExpressionTree\Model\Operator\LessThanOperator;
use Hryvinskyi\ExpressionTree\Model\Operator\MoreThanOperator;
use Hryvinskyi\ExpressionTree\Model\Operator\NoneOfOperator;
use Hryvinskyi\ExpressionTree\Model\Operator\NotContainsOperator;
use Hryvinskyi\ExpressionTree\Model\Operator\NotEqualsOperator;
use Hryvinskyi\ExpressionTree\Model\Operator\OneOfOperator;
use Hryvinskyi\ExpressionTree\Model\Operator\ValueOrder;
use Hryvinskyi\ExpressionTree\Model\OperatorPool;
use Hryvinskyi\ExpressionTree\Model\StoredFormWriter;

/**
 * The block's services built as the container builds them, a test vocabulary, and builders of the stored form
 *
 * The vocabulary's group type is `test/combine`. `colour` takes the equality and list operators, `size` equality and
 * the orderings, and `brand` offers `~`, an operator no class implements.
 */
class ExpressionTreeFixture
{
    public const GROUP_TYPE = 'test/combine';

    /**
     * The eight operators the block ships, in a pool
     *
     * @return OperatorPool
     */
    public static function operators(): OperatorPool
    {
        $order = new ValueOrder();

        return new OperatorPool([
            new EqualsOperator(),
            new NotEqualsOperator(),
            new OneOfOperator(),
            new NoneOfOperator(),
            new AtLeastOperator($order),
            new MoreThanOperator($order),
            new AtMostOperator($order),
            new LessThanOperator($order),
            new ContainsOperator(),
            new NotContainsOperator(),
        ]);
    }

    public static function parser(): ExpressionParser
    {
        return new ExpressionParser(new NodeFactoryFake(), self::operators(), new StoredFormWriter());
    }

    public static function evaluator(): ExpressionEvaluator
    {
        return new ExpressionEvaluator(self::operators());
    }

    public static function vocabulary(): VocabularyFake
    {
        return new VocabularyFake(self::GROUP_TYPE, [
            'colour' => ['==', '!=', '()', '!()'],
            'size' => ['==', '>=', '>', '<=', '<'],
            'brand' => ['==', '~'],
        ]);
    }

    /**
     * A group in the stored form
     *
     * @param string $aggregator
     * @param list<array<array-key, mixed>|string> $conditions
     * @return array<string, mixed>
     */
    public static function group(string $aggregator, array $conditions): array
    {
        return ['type' => self::GROUP_TYPE, 'aggregator' => $aggregator, 'conditions' => $conditions];
    }

    /**
     * A condition in the stored form
     *
     * @param string $field
     * @param string $operator
     * @param string $value
     * @param string|null $attribute
     * @return array<string, mixed>
     */
    public static function condition(string $field, string $operator, string $value, ?string $attribute = null): array
    {
        return [
            'type' => $field,
            'attribute' => $attribute,
            'operator' => $operator,
            'value' => $value,
            'is_value_processed' => null,
        ];
    }

    /**
     * The stored text of a decoded form
     *
     * @param array<array-key, mixed>|string $decoded
     * @return string
     */
    public static function json(array|string $decoded): string
    {
        return json_encode($decoded, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    }
}
