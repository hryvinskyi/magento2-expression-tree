<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ExpressionTree\Test\Unit\Model;

use Hryvinskyi\ExpressionTree\Test\Unit\Fake\ExpressionTreeFixture as F;
use Hryvinskyi\ExpressionTree\Test\Unit\Fake\FactsFake;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * A rule holds or not for a set of facts: each complete condition about a given fact answers by its operator, what
 * has nothing to ask is passed over, and a rule with nothing to ask holds
 */
class ExpressionEvaluatorTest extends TestCase
{
    /**
     * @return array<string, array{array<string, mixed>, array<string, list<string>>, bool}>
     */
    public static function rules(): array
    {
        $red = F::condition('colour', '==', 'red');
        $blue = F::condition('colour', '==', 'blue');
        $large = F::condition('size', '>=', '10');

        return [
            'a condition about a given fact that answers yes' => [F::group('all', [$red]), ['colour' => ['red']], true],
            'a condition about a given fact that answers no' => [
                F::group('all', [$red]),
                ['colour' => ['blue']],
                false,
            ],
            'a condition with an attribute asks the fact of that attribute' => [
                F::group('all', [F::condition('size', '>=', '10', 'width')]),
                ['size' => ['1'], 'size|width' => ['12']],
                true,
            ],
            'a list value is split at its commas, spaces around each value left out' => [
                F::group('all', [F::condition('colour', '()', 'blue, green')]),
                ['colour' => ['green']],
                true,
            ],
            '"all" with one no among yes' => [
                F::group('all', [$red, $large]),
                ['colour' => ['red'], 'size' => ['2']],
                false,
            ],
            '"any" with one yes among no' => [
                F::group('any', [$blue, $red, $large]),
                ['colour' => ['red'], 'size' => ['2']],
                true,
            ],
            'a rule with nothing to ask holds' => [
                F::group('any', [F::condition('colour', '==', ''), F::group('all', [])]),
                ['colour' => ['red']],
                true,
            ],
        ];
    }

    /**
     * @param array<string, mixed> $rule
     * @param array<string, list<string>> $facts
     */
    #[DataProvider('rules')]
    public function testARuleHoldsByTheAnswersOfItsConditions(array $rule, array $facts, bool $holds): void
    {
        $expression = F::parser()->parseDecoded($rule, F::vocabulary());

        self::assertSame($holds, F::evaluator()->holds($expression, new FactsFake($facts)));
    }

    /**
     * @return array<string, array{array<string, mixed>}>
     */
    public static function nodesWithNothingToAsk(): array
    {
        return [
            'a condition without a value' => [F::condition('colour', '==', '')],
            'a condition without an operator' => [F::condition('colour', '', 'red')],
            'a condition about a fact that is not given' => [F::condition('size', '>=', '10')],
            'a nested group with nothing in it' => [F::group('all', [])],
        ];
    }

    /**
     * A node passed over is neither a yes, which would make "any" hold, nor a no, which would make "all" fail
     *
     * @param array<string, mixed> $node
     */
    #[DataProvider('nodesWithNothingToAsk')]
    public function testANodeWithNothingToAskIsPassedOver(array $node): void
    {
        $facts = new FactsFake(['colour' => ['red']]);
        $parser = F::parser();
        $evaluator = F::evaluator();

        self::assertTrue($evaluator->holds(
            $parser->parseDecoded(F::group('all', [$node, F::condition('colour', '==', 'red')]), F::vocabulary()),
            $facts
        ));
        self::assertFalse($evaluator->holds(
            $parser->parseDecoded(F::group('any', [$node, F::condition('colour', '==', 'blue')]), F::vocabulary()),
            $facts
        ));
    }
}
