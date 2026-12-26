# Expression tree for Magento 2

A condition built from groups and comparisons ("all of these", "any of these", "customer group is one of …"), kept as text, read into a tree, printed back unchanged and evaluated against facts that the caller supplies. It knows no field and no fact: each consumer brings its own vocabulary (the fields its conditions may name and the operators each field offers) and its own facts. A rule engine, a visibility rule or a pricing condition can all use it, and it names none of them.

It has no admin page, no setting, no table and no command. It is a block other packages build on.

## What it does

- **Parses** the stored text of a rule into an immutable tree, and refuses a text that is not a rule tree. The refusal names the place of the fault.
- **Prints** a tree back into the stored text. A text that was parsed and printed again comes back unchanged.
- **Evaluates** a tree against facts and answers yes or no.
- **Compares** with ten operators, and takes more from any module.

A rule a person saved half built is kept as it is: a condition may lack its operator or its value. Such a condition is printed back and asks nothing when the rule is evaluated.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.x. The family is built and tested on 2.4.9.
- PHP 8.1 to 8.5 with the `mbstring` extension.
- `magento/framework`.

## Installation

Run from the Magento root. A module that uses the block requires it.

```bash
composer require hryvinskyi/magento2-expression-tree
bin/magento module:enable Hryvinskyi_ExpressionTree
bin/magento setup:upgrade
bin/magento setup:di:compile  # production mode only
bin/magento cache:flush
```

Verify: `bin/magento module:status Hryvinskyi_ExpressionTree` prints `Hryvinskyi_ExpressionTree : Module is enabled`.

## Configuration

None.

## The stored form

A rule is a group. A group holds conditions and other groups.

```json
{
  "type": "vendor/combine",
  "aggregator": "all",
  "conditions": [
    {"type": "customer_group", "attribute": null, "operator": "()", "value": "2,3", "is_value_processed": false},
    {
      "type": "vendor/combine",
      "aggregator": "any",
      "conditions": [
        {"type": "date", "attribute": null, "operator": ">=", "value": "2026-12-01", "is_value_processed": false},
        {"type": "page_type", "attribute": null, "operator": "==", "value": "home", "is_value_processed": false}
      ]
    }
  ]
}
```

- A **group** has `type` (the group type of the consumer's vocabulary, such as `vendor/combine` above), `aggregator` and `conditions`. The aggregator is `all` or `any`.
- A **condition** has `type` (the name of a field of the vocabulary), `attribute` (which one of the field's facts, for a field that has several; `null` for a field that has one), `operator` (a code from the table below), `value` (text) and `is_value_processed` (a flag of the rule builder the stored text keeps, `true`, `false` or `null`).
- A value is text or nothing. A number or a list in the stored form is refused. For an operator that takes a list (`()` and `!()`), the value is the items joined by commas; each item is trimmed and an empty item is dropped.
- Groups nest at most five deep, the outermost included (`ExpressionParserInterface::MAX_DEPTH`).
- Printing writes the keys in the order above, and writes slashes and characters beyond ASCII as they are.

### Refusals

`ExpressionParserInterface::parse()` throws `Hryvinskyi\ExpressionTree\Api\Exception\InvalidExpressionException`, whose `getPath()` is the place of the fault in the stored form: `conditions[1].conditions[0].operator` is the operator of the first condition in the second child of the outermost group, and an empty path is the whole text. It refuses:

- text that is not JSON, or JSON that is not a group;
- an aggregator other than `all` or `any`;
- groups nested deeper than five;
- a field the vocabulary does not have;
- an operator the field does not offer, or that no operator in the pool implements;
- a `value`, `attribute` or `operator` that is not text, and an `is_value_processed` that is not `true`, `false` or `null`.

## Operators

| Code | Name in the pool | Takes a list | Holds when |
|---|---|---|---|
| `==` | `equals` | No | the fact has a value equal to the condition's value (exact text) |
| `!=` | `not_equals` | No | the fact has no value equal to it |
| `()` | `one_of` | Yes | the fact has at least one of the listed values |
| `!()` | `none_of` | Yes | the fact has none of the listed values |
| `>=` | `at_least` | No | the fact has a value that is not below it |
| `>` | `more_than` | No | the fact has a value above it |
| `<=` | `at_most` | No | the fact has a value that is not above it |
| `<` | `less_than` | No | the fact has a value below it |
| `{}` | `contains` | No | the fact has a value with the condition's text in it, whatever the case of the letters |
| `!{}` | `not_contains` | No | the fact has no value with the condition's text in it |

The four orderings compare two numbers as numbers (`10` is above `9`). When either side is not a number they compare the two texts, which orders dates written as `YYYY-MM-DD` by day.

## Evaluation

`ExpressionEvaluatorInterface::holds($expression, $facts)` works in three values inside. A condition has no answer when it has no operator or no value, or when its fact is not given. A group has no answer when all its children had none.

- A group `all` holds when no child that answered said no.
- A group `any` holds when some child that answered said yes.
- A rule with no answer holds, so a rule with nothing to ask lets everything through.

A fact that is not given differs from a fact given with no value. `FactsInterface::valuesOf()` answers `null` for the first: its conditions are passed over. It answers an empty list for the second: its conditions are answered by their operator against no values, so `()` fails and `!=` and `!()` hold.

## Registrations

| Where | What |
|---|---|
| Preferences | `Api\ExpressionParserInterface`, `Api\ExpressionEvaluatorInterface`, `Api\OperatorPoolInterface`, the three data interfaces (`Api\Data\ExpressionInterface`, `GroupInterface`, `ConditionInterface`) and the internal `Model\NodeFactoryInterface` (adapter `Model\Factory\NodeFactoryAdapter`). |
| Pool `Hryvinskyi\ExpressionTree\Model\OperatorPool` | Argument `operators`: the ten operators above. |

The package registers no route, layout, template, command, event, cron job, table or permission.

## Extension points

Every interface in `Api/` is `@api`.

### Use the block in a consumer

A consumer implements two interfaces and hands both to the parser and the evaluator.

1. `Api\VocabularyInterface`: `getGroupType()` (the `type` its groups are stored with), `hasField(string $field)` and `getOperators(string $field)` (the operator codes a field accepts).
2. `Api\FactsInterface`: `valuesOf(string $field, ?string $attribute): ?array`, the values of a fact for the thing the rule is asked about, or `null` when the fact is not given.

```php
$expression = $this->parser->parse($storedText, $this->vocabulary);
$stored = $this->parser->print($expression);
$holds = $this->evaluator->holds($expression, $this->facts);
```

`parseDecoded()` takes a rule already decoded, and `toArray()` returns the stored form as an array, for a consumer that keeps the rule inside a document of its own. `ExpressionInterface::getConditions()` lists every complete condition, depth first, and `isEmpty()` tells whether any complete condition stands in the rule. `NodeInterface::accept()` with an `Api\NodeVisitorInterface` walks the tree.

### Add an operator

Implement `Hryvinskyi\ExpressionTree\Api\OperatorInterface` (`getCode()`, `takesList()`, `holds(array $factValues, array $conditionValues)`) and add it to the pool in your module's **global** `etc/di.xml`:

This package registers its ten operators like this (two of them shown), and another module adds an item of its own to the same argument:

```xml
<type name="Hryvinskyi\ExpressionTree\Model\OperatorPool">
    <arguments>
        <argument name="operators" xsi:type="array">
            <item name="equals" xsi:type="object">Hryvinskyi\ExpressionTree\Model\Operator\EqualsOperator</item>
            <item name="not_equals" xsi:type="object">Hryvinskyi\ExpressionTree\Model\Operator\NotEqualsOperator</item>
        </argument>
    </arguments>
</type>
```

The pool finds an operator by its own `getCode()`; the item name only lets another module replace or remove it. A vocabulary offers an operator for a field by listing its code in `getOperators()`: the parser accepts an operator only when the field offers it and the pool has it.

An area `di.xml` (`etc/frontend/di.xml`, `etc/adminhtml/di.xml`) that names `operators` replaces the whole list in that area instead of adding to it.

## Versioning

The package follows [Semantic Versioning](https://semver.org/spec/v2.0.0.html). What changed in each version is in [CHANGELOG.md](CHANGELOG.md).

## Tests

Run from the Magento root.

- Unit: `vendor/bin/phpunit -c app/code/Hryvinskyi/ExpressionTree/phpunit.xml.dist`.
- Static analysis: `vendor/bin/phpstan analyse -c app/code/Hryvinskyi/ExpressionTree/phpstan.neon.dist` and `vendor/bin/phpcs --standard=app/code/Hryvinskyi/ExpressionTree/phpcs.xml.dist app/code/Hryvinskyi/ExpressionTree`. The package's `phpstan.neon.dist` already sets level 10, which needs PHPStan 2.x: PHPStan 1.x has no level 10 and stops with `Level config file … config.level10.neon was not found`.

## Translations

The wording ships in `en_US` and 25 more locales: the official languages of the European Union, Norwegian Bokmål and Ukrainian. The translations are machine-made and no native speaker has read them. Override a phrase in a theme or a language pack. The only wording is the text of a refusal.
