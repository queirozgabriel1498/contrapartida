# contrapartida/br-documents

CPF and CNPJ validation, normalization, formatting and generation, including the alphanumeric CNPJ that Receita Federal started issuing in July 2026 (IN RFB 2.229/2024).

```php
use Contrapartida\BrDocuments\Cnpj;
use Contrapartida\BrDocuments\Cpf;

Cnpj::isValid('12.ABC.345/01DE-35');          // true (example from the Receita Federal manual)
Cnpj::fromString('12.abc.345/01de-35')->value; // "12ABC34501DE35"
Cpf::fromString('52998224725')->format();      // "529.982.247-25"

$random = new Random\Randomizer(new Random\Engine\Xoshiro256StarStar(42));
Cnpj::generate($random);                       // valid, and the same for the same seed
```

- Documents are always strings. An alphanumeric CNPJ does not fit in a number, and a numeric one loses its leading zeros.
- Normalization removes `.`, `/` and `-` and uppercases. Anything else, including spaces, makes the input invalid.
- Exception messages never contain the document, because they end up in logs.

```bash
composer install
composer check   # pint --test, phpstan (max), pest
```
