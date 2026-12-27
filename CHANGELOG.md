# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.1.0] - 2026-12-27

### Added
- Two operators for a part of a text: `{}` (contains) and `!{}` (does not contain). The case of the letters does not
  matter.

### Changed
- The package requires the `mbstring` extension of PHP.

## [1.0.0] - 2026-12-22

### Added
- The stored form of a condition as a tree of groups and comparisons, read by `ExpressionParserInterface` and printed
  back unchanged. A group joins its children with `all` or `any` and nests at most five deep. A text that is not a
  rule tree is refused with the place of the fault (`InvalidExpressionException::getPath()`): broken JSON, another
  aggregator, deeper nesting, a field or an operator the consumer's vocabulary does not offer.
- A condition left half built (no operator or no value) is kept and printed back.
- Evaluation against the facts a consumer supplies (`ExpressionEvaluatorInterface`, `FactsInterface`): a condition
  without an operator or a value, a condition about a fact that is not given and a group left with nothing to ask are
  passed over, and a rule with nothing to ask holds.
- The vocabulary a consumer brings (`VocabularyInterface`): its group type, its fields and the operators of each.
- Eight operators in the pool `Model\OperatorPool` (argument `operators`): `==`, `!=`, `()`, `!()`, `>=`, `>`, `<=`
  and `<`. Another module adds one by registering an `OperatorInterface` in that pool.
