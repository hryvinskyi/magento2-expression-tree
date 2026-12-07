<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ExpressionTree\Test\Unit\Model;

use Hryvinskyi\ExpressionTree\Api\Data\ConditionInterface;
use Hryvinskyi\ExpressionTree\Test\Unit\Fake\ExpressionTreeFixture as F;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * A stored text is read into a tree and printed back unchanged, half-built conditions included; the tree lists its
 * complete conditions depth first
 */
class ExpressionRoundTripTest extends TestCase
{
    /**
     * @return array<string, array{string}>
     */
    public static function storedTexts(): array
    {
        return [
            'a group "all" holding a condition and a nested group "any"' => [
                '{"type":"test/combine","aggregator":"all","conditions":['
                . '{"type":"colour","attribute":null,"operator":"==","value":"red","is_value_processed":false},'
                . '{"type":"test/combine","aggregator":"any","conditions":['
                . '{"type":"size","attribute":"width","operator":">=","value":"10","is_value_processed":null},'
                . '{"type":"colour","attribute":null,"operator":"()","value":"blue,green","is_value_processed":true}'
                . ']}]}',
            ],
            'a condition saved without a value' => [
                '{"type":"test/combine","aggregator":"any","conditions":['
                . '{"type":"colour","attribute":null,"operator":"==","value":"","is_value_processed":null}]}',
            ],
            'slashes, letters beyond ASCII and line separators written as they are' => [
                '{"type":"test/combine","aggregator":"all","conditions":['
                . '{"type":"colour","attribute":null,"operator":"!=","value":"über/uns' . "\u{2028}"
                . '","is_value_processed":null}]}',
            ],
            'groups nested five deep, the most allowed' => [F::json(F::group('all', [F::group('any', [
                F::group('all', [F::group('any', [F::group('all', [F::condition('colour', '==', 'red')])])]),
            ])]))],
        ];
    }

    #[DataProvider('storedTexts')]
    public function testAStoredTextIsPrintedBackUnchanged(string $stored): void
    {
        $parser = F::parser();

        self::assertSame($stored, $parser->print($parser->parse($stored, F::vocabulary())));
    }

    public function testTheCompleteConditionsAreListedDepthFirstAndHalfBuiltOnesLeftOut(): void
    {
        $expression = F::parser()->parse(F::json(F::group('any', [
            F::condition('colour', '==', ''),
            F::group('all', [F::condition('size', '>=', '10'), F::condition('colour', '()', '')]),
            F::condition('colour', '!=', 'red'),
        ])), F::vocabulary());

        self::assertFalse($expression->isEmpty());
        self::assertSame(
            [['size', '>='], ['colour', '!=']],
            array_map(
                static fn (ConditionInterface $condition): array => [
                    $condition->getField(),
                    $condition->getOperator(),
                ],
                $expression->getConditions()
            )
        );
    }

    public function testAnExpressionOfHalfBuiltConditionsOnlyIsEmpty(): void
    {
        $expression = F::parser()->parse(F::json(F::group('all', [
            F::condition('colour', '==', ''),
            F::group('any', []),
        ])), F::vocabulary());

        self::assertTrue($expression->isEmpty());
    }
}
