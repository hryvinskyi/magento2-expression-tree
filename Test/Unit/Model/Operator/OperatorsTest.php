<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ExpressionTree\Test\Unit\Model\Operator;

use Hryvinskyi\ExpressionTree\Test\Unit\Fake\ExpressionTreeFixture as F;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Each shipped operator, found by the code the stored form writes, compares a fact's values with a condition's values
 */
class OperatorsTest extends TestCase
{
    /**
     * @return array<string, array{string, list<string>, list<string>, bool}>
     */
    public static function comparisons(): array
    {
        return [
            '"==" the same value' => ['==', ['5'], ['5'], true],
            '"==" another value' => ['==', ['6'], ['5'], false],
            '"!=" another value' => ['!=', ['6'], ['5'], true],
            '"!=" the same value' => ['!=', ['5'], ['5'], false],
            '"!=" a fact given with no value' => ['!=', [], ['5'], true],
            '"()" a value in the list' => ['()', ['9'], ['4', '9'], true],
            '"()" a value not in the list' => ['()', ['3'], ['4', '9'], false],
            '"()" a fact with several values, one in the list' => ['()', ['3', '9'], ['4', '9'], true],
            '"()" a fact given with no value' => ['()', [], ['4'], false],
            '"!()" no value in the list' => ['!()', ['3'], ['4', '9'], true],
            '"!()" a fact with several values, one in the list' => ['!()', ['3', '9'], ['4', '9'], false],
            '"!()" a fact given with no value' => ['!()', [], ['4'], true],
            '">=" the same value' => ['>=', ['5'], ['5'], true],
            '">=" a value below' => ['>=', ['4'], ['5'], false],
            '">" a value above' => ['>', ['6'], ['5'], true],
            '">" the same value' => ['>', ['5'], ['5'], false],
            '"<=" the same value' => ['<=', ['5'], ['5'], true],
            '"<=" a value above' => ['<=', ['6'], ['5'], false],
            '"<" a value below' => ['<', ['4'], ['5'], true],
            '"<" the same value' => ['<', ['5'], ['5'], false],
            '"{}" the text inside a value, in another case' => ['{}', ['Red', 'Dark Blue'], ['blue'], true],
            '"{}" the text in no value' => ['{}', ['Red'], ['blue'], false],
            '"!{}" the text in no value' => ['!{}', ['Red'], ['blue'], true],
            '"!{}" the text in one of several values' => ['!{}', ['Red', 'Dark Blue'], ['blue'], false],
            '"!{}" a fact given with no value' => ['!{}', [], ['blue'], true],
            'numbers on both sides order as numbers' => ['>', ['10'], ['9'], true],
            'a side that is not a number orders the sides as text' => ['>', ['9a'], ['10'], true],
            'dates written YYYY-MM-DD order by day' => ['<', ['2026-11-30'], ['2026-12-01'], true],
        ];
    }

    /**
     * @param list<string> $factValues
     * @param list<string> $conditionValues
     */
    #[DataProvider('comparisons')]
    public function testAnOperatorAnswersForTheFactsValues(
        string $code,
        array $factValues,
        array $conditionValues,
        bool $holds
    ): void {
        self::assertSame($holds, F::operators()->get($code)->holds($factValues, $conditionValues));
    }

    /**
     * @return array<string, array{string, bool}>
     */
    public static function codes(): array
    {
        return [
            '==' => ['==', false],
            '!=' => ['!=', false],
            '()' => ['()', true],
            '!()' => ['!()', true],
            '>=' => ['>=', false],
            '>' => ['>', false],
            '<=' => ['<=', false],
            '<' => ['<', false],
            '{}' => ['{}', false],
            '!{}' => ['!{}', false],
        ];
    }

    #[DataProvider('codes')]
    public function testOnlyTheListOperatorsTakeAList(string $code, bool $takesList): void
    {
        self::assertSame($takesList, F::operators()->get($code)->takesList());
    }

    public function testACodeNoOperatorHasIsRefused(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        F::operators()->get('~');
    }
}
