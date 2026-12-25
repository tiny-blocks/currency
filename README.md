# Currency

[![License](https://img.shields.io/badge/license-MIT-green)](https://github.com/tiny-blocks/currency/blob/main/LICENSE)

* [Overview](#overview)
* [Installation](#installation)
* [How to use](#how-to-use)
    + [Reading a currency](#reading-a-currency)
    + [Withdrawn currencies](#withdrawn-currencies)
* [License](#license)
* [Contributing](#contributing)

## Overview

Models [ISO-4217](https://www.iso.org/iso-4217-currency-codes.html) currencies as a PHP enum, covering every current
code that defines a number of fraction digits, plus codes withdrawn from the standard that stored amounts may still
carry. Codes without fraction digits, such as precious metals, testing codes, and units of account, are left out.
Resolves edge cases such as zero-decimal currencies (JPY, KRW), three-decimal currencies (BHD, KWD), and four-decimal
currencies (CLF, UYW). Backed by a native PHP enum for zero-overhead comparison and type safety.

## Installation

```bash
composer require tiny-blocks/currency
```

## How to use

### Reading a currency

The library exposes the `Currency` enum. In addition to the alphabetic code, the matching number of fraction digits is
available for the respective currency.

```php
<?php

declare(strict_types=1);

use TinyBlocks\Currency\Currency;

$currency = Currency::USD;

$currency->name;                # USD
$currency->value;               # USD
$currency->getFractionDigits(); # 2
```

### Withdrawn currencies

A currency that leaves the standard keeps its case, so stored amounts can still be read. `isWithdrawn` tells it apart
from a current one, which allows refusing it where a new amount is issued.

```php
<?php

declare(strict_types=1);

use TinyBlocks\Currency\Currency;

Currency::ZWG->isWithdrawn(); # false
Currency::ZWL->isWithdrawn(); # true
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

Currency is licensed under [MIT](LICENSE).

## Contributing

Please follow the [contributing guidelines](https://github.com/tiny-blocks/.github/blob/main/CONTRIBUTING.md) to
contribute to the project.
