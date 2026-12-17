# 0002. Money as integer cents with an explicit decimal separator

Status: accepted, 2026-12-16

## Context

Floats cannot represent most decimal amounts exactly, and the errors show up later as totals that differ by a cent. Bank files make it worse: the same export can write `1.234,56` or `1234.56` depending on the bank, and a parser that guesses the separator reads `1.234` as R$ 1,23 in one file and R$ 1.234,00 in another.

## Decision

- Amounts are `int` cents in PHP, `bigint` in PostgreSQL and integers in JSON (`{"amount_cents": 101650, "currency": "BRL"}`).
- `Contrapartida\Money\Money` is the only way amounts move through the code. It is immutable and carries its currency.
- `Money::parse()` requires the caller to say which character is the decimal separator. The other character is accepted only as a thousands separator in groups of three. Anything it cannot read exactly is rejected: more decimals than the currency has, spaces, currency symbols.
- Arithmetic checks its bounds and throws `MoneyOverflow`, because an overflowing PHP `int` silently becomes a float.
- `allocate()` splits by integer ratios and gives leftover cents to the first parts, so parts always add back to the total.

## Consequences

- Every reader has to know its separator. The OFX reader detects it once per file; CNAB amounts have an implied decimal point.
- The largest amount is about R$ 92 quadrillion, far beyond any bank file.
- Property tests (100k random values through `format()` and back, 10k random allocations) guard the rules.

## Alternatives considered

- `moneyphp/money` or `brick/money`: both are solid. The parsing rules here are stricter than either library's defaults, and the package needs very little API, so a small dependency-free type was simpler to control and test.
- `numeric(15,2)` columns: correct in the database, but PDO returns strings and every read would need converting.
