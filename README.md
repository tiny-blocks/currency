# Currency

[![License](https://img.shields.io/badge/license-MIT-green)](https://github.com/tiny-blocks/currency/blob/main/LICENSE)

* [Overview](#overview)
* [Installation](#installation)
* [How to use](#how-to-use)
    + [Reading a currency](#reading-a-currency)
    + [Creating from a code](#creating-from-a-code)
    + [Withdrawn currencies](#withdrawn-currencies)
* [License](#license)
* [Contributing](#contributing)

## Overview

An enum with the [ISO 4217](https://www.iso.org/iso-4217-currency-codes.html) currency codes and the number of fraction
digits of each one, so an amount is never rounded to two digits when the currency has zero, three, or four.

Codes without fraction digits, such as precious metals and testing codes, are not included. The library does not hold
amounts, exchange rates, or symbols.

## Installation

```bash
composer require tiny-blocks/currency
```

## How to use

### Reading a currency

Each case is named after its alphabetic code. `getFractionDigits()` returns how many digits an amount in that currency
has after the decimal separator.

```php
<?php

declare(strict_types=1);

use TinyBlocks\Currency\Currency;

Currency::USD->value;               # USD
Currency::USD->getFractionDigits(); # 2
Currency::JPY->getFractionDigits(); # 0
Currency::KWD->getFractionDigits(); # 3
Currency::CLF->getFractionDigits(); # 4
```

### Creating from a code

`Currency` is a native backed enum. `from()` raises `ValueError` for an unknown code, and `tryFrom()` returns `null`.
Codes are accepted in upper case only.

```php
<?php

declare(strict_types=1);

use TinyBlocks\Currency\Currency;

Currency::from('BRL')->name; # BRL
Currency::tryFrom('brl');    # null
```

### Withdrawn currencies

A currency that left the standard keeps its case, so stored amounts can still be read. Use `isWithdrawn()` to refuse it
where a new amount is issued.

```php
<?php

declare(strict_types=1);

use TinyBlocks\Currency\Currency;

Currency::EUR->isWithdrawn(); # false
Currency::HRK->isWithdrawn(); # true
```

| Code  | Currency                      | Withdrawn in   | Replaced by |
|-------|-------------------------------|----------------|-------------|
| `ANG` | Netherlands Antillean Guilder | March 2025     | `XCG`       |
| `BGN` | Bulgarian Lev                 | January 2026   | `EUR`       |
| `CUC` | Peso Convertible              | June 2021      | `CUP`       |
| `HRK` | Croatian Kuna                 | January 2023   | `EUR`       |
| `SLL` | Leone                         | December 2023  | `SLE`       |
| `ZWL` | Zimbabwe Dollar               | September 2024 | `ZWG`       |

## License

**Currency** is licensed under [MIT](LICENSE).

## Contributing

Please follow the [contributing guidelines](https://github.com/tiny-blocks/.github/blob/main/CONTRIBUTING.md) to
contribute to the project.
