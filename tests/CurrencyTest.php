<?php

declare(strict_types=1);

namespace Test\TinyBlocks\Currency;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use TinyBlocks\Currency\Currency;
use TinyBlocks\Currency\Exceptions\UnknownNumericCode;
use ValueError;

final class CurrencyTest extends TestCase
{
    #[DataProvider('numericCodesDataProvider')]
    public function testNumericCodeWhenAskedThenReturnsThreeDigits(string $code, Currency $currency): void
    {
        /** @Given a currency with a known numeric code */

        /** @When asking for its numeric code */
        $actual = $currency->numericCode();

        /** @Then the code is returned with its leading zeros */
        self::assertSame($code, $actual);
    }

    #[DataProvider('currentCurrenciesDataProvider')]
    public function testIsWithdrawnWhenCodeIsCurrentThenReturnsFalse(Currency $currency): void
    {
        /** @Given a currency present in the ISO-4217 list of current codes */

        /** @When asking whether it was withdrawn */
        $actual = $currency->isWithdrawn();

        /** @Then the currency is reported as current */
        self::assertFalse($actual);
    }

    #[DataProvider('unknownNumericCodesDataProvider')]
    public function testTryFromNumericCodeWhenCodeIsUnknownThenReturnsNull(string $code): void
    {
        /** @Given a text that is the numeric code of no currency */

        /** @When asking for the currency of the code, or null */
        $actual = Currency::tryFromNumericCode(code: $code);

        /** @Then no currency is returned */
        self::assertNull($actual);
    }

    #[DataProvider('numericCodesDataProvider')]
    public function testFromNumericCodeWhenCodeIsKnownThenReturnsTheCurrency(string $code, Currency $currency): void
    {
        /** @Given the numeric code of a currency */

        /** @When asking for the currency of the code */
        $actual = Currency::fromNumericCode(code: $code);

        /** @Then the currency is returned */
        self::assertSame($currency, $actual);
    }

    public function testCurrenciesWhenDigestedThenFactsMatchThePublishedLists(): void
    {
        /** @Given a template with every fact of a currency */
        $template = '%s %s %s %d %d %d';

        /** @And the facts of every currency of the enum */
        $facts = array_map(static fn(Currency $currency): string => sprintf(
            $template,
            $currency->name,
            $currency->value,
            $currency->numericCode(),
            $currency->getFractionDigits(),
            $currency->isFund(),
            $currency->isWithdrawn()
        ), Currency::cases());

        /** @When digesting them */
        $digest = hash('sha256', implode("\n", $facts));

        /** @Then the digest is the one of the lists published by ISO-4217 on 2026-09-17 and 2026-01-01 */
        self::assertSame(
            '05a28ee851e1bfb8ae136707b3b404e4291d75b41f1550421c3e17b850a9a21c',
            $digest,
            'A fact of a currency changed. Run make compare-with-iso-4217 before you change the digest.'
        );
    }

    #[DataProvider('numericCodesDataProvider')]
    public function testTryFromNumericCodeWhenCodeIsKnownThenReturnsTheCurrency(string $code, Currency $currency): void
    {
        /** @Given the numeric code of a currency */

        /** @When asking for the currency of the code, or null */
        $actual = Currency::tryFromNumericCode(code: $code);

        /** @Then the currency is returned */
        self::assertSame($currency, $actual);
    }

    public function testFromNumericCodeWhenCodeIsUnprintableThenMessageEscapesIt(): void
    {
        /** @Given a text that would start a second line in a log */
        $code = "036\n\x00";

        /** @Then an exception that names the text on one line is raised */
        $this->expectException(UnknownNumericCode::class);
        $this->expectExceptionMessage('Numeric code <036\n\000> belongs to no currency.');

        /** @When asking for the currency of the text */
        Currency::fromNumericCode(code: $code);
    }

    public function testIsFundWhenEveryCurrencyIsAskedThenOnlyTheFundsAreReported(): void
    {
        /** @Given every currency of the enum */
        $currencies = Currency::cases();

        /** @When keeping only the fund codes */
        $funds = array_filter($currencies, static fn(Currency $currency): bool => $currency->isFund());

        /** @Then exactly the codes that ISO-4217 marks as funds are kept */
        self::assertSame(
            ['BOV', 'CHE', 'CHW', 'CLF', 'COU', 'MXV', 'USN', 'UYI', 'UYW', 'XAD'],
            array_column($funds, 'value')
        );
    }

    public function testFromNumericCodeWhenCodeIsUnknownThenRaisesTheSameErrorAsFrom(): void
    {
        /** @Given a numeric code that no currency has */
        $code = '999';

        /** @Then the native error that an unknown alphabetic code raises is caught */
        $this->expectException(ValueError::class);

        /** @When asking for the currency of the code */
        Currency::fromNumericCode(code: $code);
    }

    public function testFromNumericCodeWhenCodeIsUnknownThenRaisesUnknownNumericCode(): void
    {
        /** @Given a numeric code that no currency has */
        $code = '999';

        /** @Then an exception that names the code is raised */
        $this->expectException(UnknownNumericCode::class);
        $this->expectExceptionMessage('Numeric code <999> belongs to no currency.');

        /** @When asking for the currency of the code */
        Currency::fromNumericCode(code: $code);
    }

    #[DataProvider('fractionDigitsDataProvider')]
    public function testFractionDigitsWhenCurrencyIsAccessedThenReturnsExpectedNumber(
        int $expected,
        Currency $currency
    ): void {
        /** @Given a currency with a known number of fraction digits */

        /** @When asking for the number of fraction digits */
        $actual = $currency->getFractionDigits();

        /** @Then the returned number matches the expected one */
        self::assertSame($expected, $actual);
    }

    public function testIsWithdrawnWhenEveryCurrencyIsAskedThenOnlyTheWithdrawnOnesAreReported(): void
    {
        /** @Given every currency of the enum */
        $currencies = Currency::cases();

        /** @When keeping only the withdrawn ones */
        $withdrawn = array_filter($currencies, static fn(Currency $currency): bool => $currency->isWithdrawn());

        /** @Then exactly the codes that left the ISO-4217 list are kept */
        self::assertSame(['ANG', 'BGN', 'CUC', 'HRK', 'SLL', 'ZWL'], array_column($withdrawn, 'value'));
    }

    public function testFromNumericCodeWhenEveryCurrencyIsReadBackThenOnlyTheReplacedGuilderIsMissing(): void
    {
        /** @Given every currency of the enum */
        $currencies = Currency::cases();

        /** @When reading each one back from its own numeric code */
        $replaced = array_filter(
            $currencies,
            static fn(Currency $currency): bool => Currency::fromNumericCode(
                code: $currency->numericCode()
            ) !== $currency
        );

        /** @Then only the withdrawn guilder is not returned, because the Caribbean guilder has its number */
        self::assertSame(['ANG'], array_column($replaced, 'value'));
    }

    public static function numericCodesDataProvider(): array
    {
        return [
            'Lek, with two leading zeros'            => ['code' => '008', 'currency' => Currency::ALL],
            'Argentine Peso, with a leading zero'    => ['code' => '032', 'currency' => Currency::ARS],
            'Australian Dollar, with a leading zero' => ['code' => '036', 'currency' => Currency::AUD],
            'Bulgarian Lev, withdrawn'               => ['code' => '975', 'currency' => Currency::BGN],
            'Brazilian Real'                         => ['code' => '986', 'currency' => Currency::BRL],
            'Caribbean Guilder, with a shared code'  => ['code' => '532', 'currency' => Currency::XCG]
        ];
    }

    public static function fractionDigitsDataProvider(): array
    {
        return [
            'Currency BIF with digits 0' => ['currency' => Currency::BIF, 'expected' => 0],
            'Currency CLP with digits 0' => ['currency' => Currency::CLP, 'expected' => 0],
            'Currency DJF with digits 0' => ['currency' => Currency::DJF, 'expected' => 0],
            'Currency GNF with digits 0' => ['currency' => Currency::GNF, 'expected' => 0],
            'Currency ISK with digits 0' => ['currency' => Currency::ISK, 'expected' => 0],
            'Currency JPY with digits 0' => ['currency' => Currency::JPY, 'expected' => 0],
            'Currency KMF with digits 0' => ['currency' => Currency::KMF, 'expected' => 0],
            'Currency KRW with digits 0' => ['currency' => Currency::KRW, 'expected' => 0],
            'Currency PYG with digits 0' => ['currency' => Currency::PYG, 'expected' => 0],
            'Currency RWF with digits 0' => ['currency' => Currency::RWF, 'expected' => 0],
            'Currency UGX with digits 0' => ['currency' => Currency::UGX, 'expected' => 0],
            'Currency UYI with digits 0' => ['currency' => Currency::UYI, 'expected' => 0],
            'Currency VND with digits 0' => ['currency' => Currency::VND, 'expected' => 0],
            'Currency VUV with digits 0' => ['currency' => Currency::VUV, 'expected' => 0],
            'Currency XAF with digits 0' => ['currency' => Currency::XAF, 'expected' => 0],
            'Currency XOF with digits 0' => ['currency' => Currency::XOF, 'expected' => 0],
            'Currency XPF with digits 0' => ['currency' => Currency::XPF, 'expected' => 0],
            'Currency USD with digits 2' => ['currency' => Currency::USD, 'expected' => 2],
            'Currency EUR with digits 2' => ['currency' => Currency::EUR, 'expected' => 2],
            'Currency XAD with digits 2' => ['currency' => Currency::from('XAD'), 'expected' => 2],
            'Currency XCG with digits 2' => ['currency' => Currency::from('XCG'), 'expected' => 2],
            'Currency ZWG with digits 2' => ['currency' => Currency::from('ZWG'), 'expected' => 2],
            'Currency BHD with digits 3' => ['currency' => Currency::BHD, 'expected' => 3],
            'Currency IQD with digits 3' => ['currency' => Currency::IQD, 'expected' => 3],
            'Currency JOD with digits 3' => ['currency' => Currency::JOD, 'expected' => 3],
            'Currency KWD with digits 3' => ['currency' => Currency::KWD, 'expected' => 3],
            'Currency LYD with digits 3' => ['currency' => Currency::LYD, 'expected' => 3],
            'Currency OMR with digits 3' => ['currency' => Currency::OMR, 'expected' => 3],
            'Currency TND with digits 3' => ['currency' => Currency::TND, 'expected' => 3],
            'Currency CLF with digits 4' => ['currency' => Currency::CLF, 'expected' => 4],
            'Currency UYW with digits 4' => ['currency' => Currency::UYW, 'expected' => 4]
        ];
    }

    public static function currentCurrenciesDataProvider(): array
    {
        return [
            'Euro, the successor of BGN and HRK'      => ['currency' => Currency::EUR],
            'Leone, the successor of SLL'             => ['currency' => Currency::SLE],
            'Zimbabwe Gold, the successor of ZWL'     => ['currency' => Currency::ZWG],
            'Caribbean Guilder, the successor of ANG' => ['currency' => Currency::XCG],
            'Cuban Peso, the successor of CUC'        => ['currency' => Currency::CUP]
        ];
    }

    public static function unknownNumericCodesDataProvider(): array
    {
        return [
            'Empty text'                  => ['code' => ''],
            'Alphabetic code'             => ['code' => 'AUD'],
            'Number of no currency'       => ['code' => '999'],
            'Code with an extra zero'     => ['code' => '0036'],
            'Code without leading zero'   => ['code' => '36'],
            'Code with a decimal part'    => ['code' => '986.0'],
            'Code with surrounding space' => ['code' => ' 036']
        ];
    }
}
