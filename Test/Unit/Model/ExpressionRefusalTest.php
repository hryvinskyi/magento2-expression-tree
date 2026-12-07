<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ExpressionTree\Test\Unit\Model;

use Hryvinskyi\ExpressionTree\Api\Exception\InvalidExpressionException;
use Hryvinskyi\ExpressionTree\Test\Unit\Fake\ExpressionTreeFixture as F;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * A text that is not an expression tree of the consumer's vocabulary is refused, and the refusal names the place of
 * the fault in the stored form
 */
class ExpressionRefusalTest extends TestCase
{
    /**
     * @return array<string, array{string, string}>
     */
    public static function faults(): array
    {
        $red = F::condition('colour', '==', 'red');
        $condition = static fn (array $changes): array => array_merge($red, $changes);

        return [
            'broken JSON' => ['{"type":"test/combine","aggregator":', ''],
            'JSON that is not an object' => ['"all"', ''],
            'an outermost group of another consumer\'s group type' => [
                F::json(['type' => 'other/combine'] + F::group('all', [$red])),
                'type',
            ],
            'an aggregator other than "all" or "any"' => [
                F::json(F::group('all', [$red, ['aggregator' => 'some'] + F::group('any', [$red])])),
                'conditions[1].aggregator',
            ],
            'a group without conditions' => [
                F::json(F::group('all', [$red, ['type' => F::GROUP_TYPE, 'aggregator' => 'any']])),
                'conditions[1].conditions',
            ],
            'groups nested six deep' => [
                F::json(F::group('all', [F::group('any', [F::group('all', [F::group('any', [
                    F::group('all', [F::group('any', [$red])]),
                ])])])])),
                'conditions[0].conditions[0].conditions[0].conditions[0].conditions[0]',
            ],
            'an entry that is neither a group nor a condition' => [
                F::json(F::group('all', ['colour'])),
                'conditions[0]',
            ],
            'a condition without a type' => [
                F::json(F::group('all', [array_diff_key($red, ['type' => true])])),
                'conditions[0].type',
            ],
            'a field the vocabulary does not have' => [
                F::json(F::group('all', [$condition(['type' => 'weight'])])),
                'conditions[0].type',
            ],
            'an operator the field does not offer' => [
                F::json(F::group('all', [$red, F::group('any', [$condition(['operator' => '>='])])])),
                'conditions[1].conditions[0].operator',
            ],
            'an operator the field offers and no operator implements' => [
                F::json(F::group('all', [F::condition('brand', '{}', 'acme')])),
                'conditions[0].operator',
            ],
            'an attribute that is not text' => [
                F::json(F::group('all', [$condition(['attribute' => 7])])),
                'conditions[0].attribute',
            ],
            'an operator that is not text' => [
                F::json(F::group('all', [$condition(['operator' => ['==']])])),
                'conditions[0].operator',
            ],
            'a value that is not text' => [
                F::json(F::group('all', [$condition(['value' => 5])])),
                'conditions[0].value',
            ],
            'a processed flag that is not true, false or null' => [
                F::json(F::group('all', [$condition(['is_value_processed' => 'yes'])])),
                'conditions[0].is_value_processed',
            ],
        ];
    }

    #[DataProvider('faults')]
    public function testATextThatIsNotATreeIsRefusedWithThePlaceOfTheFault(string $stored, string $path): void
    {
        try {
            F::parser()->parse($stored, F::vocabulary());
        } catch (InvalidExpressionException $refusal) {
            self::assertSame($path, $refusal->getPath());

            return;
        }

        self::fail('The text was accepted.');
    }
}
