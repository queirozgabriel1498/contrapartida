# contrapartida/money

Money as an integer number of cents. No floats anywhere, including parsing.

```php
use Contrapartida\Money\Money;

$paid = Money::parse('1.020,00', decimalSeparator: ',');   // 102000 cents
$fee  = Money::parse('3.50', decimalSeparator: '.');       // 350 cents

$paid->minus($fee)->format();                              // "1.016,50"
Money::ofCents(10000)->allocate([1, 1, 1]);                // 33,34 + 33,33 + 33,33
```

- `parse()` needs the decimal separator. It never guesses, and it rejects anything it cannot read exactly: three decimals, broken thousands groups, spaces, currency symbols.
- Arithmetic throws `MoneyOverflow` instead of letting PHP turn an overflowing int into a float.
- `allocate()` never loses or creates a cent. Leftover cents go to the first parts.

```bash
composer install
composer check   # pint --test, phpstan (max), pest
```

Property tests use a random seed and print it on failure. `CONTRAPARTIDA_SEED=<seed> composer test` replays the same inputs.
