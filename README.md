# Currency

[![License](https://img.shields.io/badge/license-MIT-green)](https://github.com/tiny-blocks/currency/blob/main/LICENSE)

* [Overview](#overview)
* [Installation](#installation)
* [How to use](#how-to-use)
    + [Currency](#currency-1)
* [License](#license)
* [Contributing](#contributing)

## Overview

[Currency](https://tiny-blocks.github.io/currency/) is an enum with the
[ISO 4217](https://www.iso.org/iso-4217-currency-codes.html) currency codes and the number of fraction digits of each
one, so an amount is never rounded to two digits when the currency has zero, three, or four.

Codes for which ISO 4217 defines no number of fraction digits, such as precious metals and testing codes, are not
included. The library does not hold amounts, exchange rates, or symbols.

## Installation

```bash
composer require tiny-blocks/currency
```

## How to use

Get the currency from its code, and read everything else from it.

```php
<?php

declare(strict_types=1);

use TinyBlocks\Currency\Currency;

$currency = Currency::from('JPY');

$currency->value;            # JPY
$currency->isWithdrawn();    # false
$currency->fractionDigits(); # 0

$currency === Currency::JPY; # true
```

The short examples below use the same import.

The exceptions are in `TinyBlocks\Currency\Exceptions`.

### Currency

A native backed enum with one case per alphabetic code. Two currencies are compared with `===`.

The properties `name` and `value` both hold the alphabetic code. Store `value`, and read it back with
[Currency::from](#currencyfrom).

```php
Currency::USD->value; # USD
```

#### Currency::from

Returns the currency of an alphabetic code. Codes are accepted in upper case only.

```php
Currency::from('BRL')->name; # BRL
```

Raises `ValueError`, a native exception of PHP, when the code is unknown.

#### Currency::tryFrom

Does the same as [Currency::from](#currencyfrom), and returns `null` when the code is unknown. Use it to validate input.

```php
Currency::tryFrom('brl'); # null
```

#### Currency::fromNumericCode

Returns the currency of a three-digit code, which is a string because of its leading zeros. A number shared by a
withdrawn and a current currency gives the current one.

```php
Currency::fromNumericCode(code: '036')->value; # AUD
Currency::fromNumericCode(code: '532')->value; # XCG
```

Raises `UnknownNumericCode`, which is a `ValueError`, when the code is unknown.

#### Currency::tryFromNumericCode

Does the same as [Currency::fromNumericCode](#currencyfromnumericcode), and returns `null` when the code is unknown.

```php
Currency::tryFromNumericCode(code: '999'); # null
```

#### Currency::cases

Lists every currency of the enum, the withdrawn ones and the funds included.

```php
$isPayable = static fn(Currency $currency): bool => !$currency->isFund() && !$currency->isWithdrawn();
in_array(Currency::HRK, array_filter(Currency::cases(), $isPayable), strict: true); # false
```

#### Currency::numericCode

Returns the three-digit code that payment and bank formats ask for, with its leading zeros.

```php
Currency::BRL->numericCode(); # 986
```

#### Currency::fractionDigits

Returns how many digits an amount in the currency has after the decimal separator.

```php
number_format(num: 1050, decimals: Currency::USD->fractionDigits()); # 1,050.00
number_format(num: 1050, decimals: Currency::KWD->fractionDigits()); # 1,050.000
```

| Digits | Currencies                                                                          |
|--------|-------------------------------------------------------------------------------------|
| 0      | BIF, CLP, DJF, GNF, ISK, JPY, KMF, KRW, PYG, RWF, UGX, UYI, VND, VUV, XAF, XOF, XPF |
| 2      | Every other one.                                                                    |
| 3      | BHD, IQD, JOD, KWD, LYD, OMR, TND                                                   |
| 4      | CLF, UYW                                                                            |

#### Currency::isFund

Tells whether ISO 4217 marks the code as a fund, such as a unit of account, which is not money that a person pays with.

```php
Currency::CLF->isFund(); # true
Currency::CLP->isFund(); # false
```

#### Currency::isWithdrawn

Tells whether the currency left the standard. The codes below left it and keep their case, so stored amounts can still
be read. Refuse them where a new amount is issued.

```php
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

**Currency** is licensed under [MIT](LICENSE).

## Contributing

Please follow the [contributing guidelines](https://github.com/tiny-blocks/.github/blob/main/CONTRIBUTING.md) to
contribute to the project.
