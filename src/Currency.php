<?php

declare(strict_types=1);

namespace TinyBlocks\Currency;

use TinyBlocks\Currency\Exceptions\UnknownNumericCode;

/**
 * ISO-4217 currency code with its numeric code and its standard number of fraction digits.
 *
 * <p>Each case is the three-letter alphabetic code defined in ISO-4217. The matching three-digit code is
 * exposed via {@see Currency::numericCode()}, and the number of fraction digits used in monetary amounts
 * via {@see Currency::getFractionDigits()}.</p>
 *
 * @see https://www.iso.org/iso-4217-currency-codes.html
 */
enum Currency: string
{
    /**
     * Numeric codes by alphabetic code.
     *
     * <p>The withdrawn codes come last, so a number shared with a current code leads to the current one.</p>
     */
    private const array NUMERIC_CODES = [
        'AED' => '784',
        'AFN' => '971',
        'ALL' => '008',
        'AMD' => '051',
        'AOA' => '973',
        'ARS' => '032',
        'AUD' => '036',
        'AWG' => '533',
        'AZN' => '944',
        'BAM' => '977',
        'BBD' => '052',
        'BDT' => '050',
        'BHD' => '048',
        'BIF' => '108',
        'BMD' => '060',
        'BND' => '096',
        'BOB' => '068',
        'BOV' => '984',
        'BRL' => '986',
        'BSD' => '044',
        'BTN' => '064',
        'BWP' => '072',
        'BYN' => '933',
        'BZD' => '084',
        'CAD' => '124',
        'CDF' => '976',
        'CHE' => '947',
        'CHF' => '756',
        'CHW' => '948',
        'CLF' => '990',
        'CLP' => '152',
        'CNY' => '156',
        'COP' => '170',
        'COU' => '970',
        'CRC' => '188',
        'CUP' => '192',
        'CVE' => '132',
        'CZK' => '203',
        'DJF' => '262',
        'DKK' => '208',
        'DOP' => '214',
        'DZD' => '012',
        'EGP' => '818',
        'ERN' => '232',
        'ETB' => '230',
        'EUR' => '978',
        'FJD' => '242',
        'FKP' => '238',
        'GBP' => '826',
        'GEL' => '981',
        'GHS' => '936',
        'GIP' => '292',
        'GMD' => '270',
        'GNF' => '324',
        'GTQ' => '320',
        'GYD' => '328',
        'HKD' => '344',
        'HNL' => '340',
        'HTG' => '332',
        'HUF' => '348',
        'IDR' => '360',
        'ILS' => '376',
        'INR' => '356',
        'IQD' => '368',
        'IRR' => '364',
        'ISK' => '352',
        'JMD' => '388',
        'JOD' => '400',
        'JPY' => '392',
        'KES' => '404',
        'KGS' => '417',
        'KHR' => '116',
        'KMF' => '174',
        'KPW' => '408',
        'KRW' => '410',
        'KWD' => '414',
        'KYD' => '136',
        'KZT' => '398',
        'LAK' => '418',
        'LBP' => '422',
        'LKR' => '144',
        'LRD' => '430',
        'LSL' => '426',
        'LYD' => '434',
        'MAD' => '504',
        'MDL' => '498',
        'MGA' => '969',
        'MKD' => '807',
        'MMK' => '104',
        'MNT' => '496',
        'MOP' => '446',
        'MRU' => '929',
        'MUR' => '480',
        'MVR' => '462',
        'MWK' => '454',
        'MXN' => '484',
        'MXV' => '979',
        'MYR' => '458',
        'MZN' => '943',
        'NAD' => '516',
        'NGN' => '566',
        'NIO' => '558',
        'NOK' => '578',
        'NPR' => '524',
        'NZD' => '554',
        'OMR' => '512',
        'PAB' => '590',
        'PEN' => '604',
        'PGK' => '598',
        'PHP' => '608',
        'PKR' => '586',
        'PLN' => '985',
        'PYG' => '600',
        'QAR' => '634',
        'RON' => '946',
        'RSD' => '941',
        'RUB' => '643',
        'RWF' => '646',
        'SAR' => '682',
        'SBD' => '090',
        'SCR' => '690',
        'SDG' => '938',
        'SEK' => '752',
        'SGD' => '702',
        'SHP' => '654',
        'SLE' => '925',
        'SOS' => '706',
        'SRD' => '968',
        'SSP' => '728',
        'STN' => '930',
        'SVC' => '222',
        'SYP' => '760',
        'SZL' => '748',
        'THB' => '764',
        'TJS' => '972',
        'TMT' => '934',
        'TND' => '788',
        'TOP' => '776',
        'TRY' => '949',
        'TTD' => '780',
        'TWD' => '901',
        'TZS' => '834',
        'UAH' => '980',
        'UGX' => '800',
        'USD' => '840',
        'USN' => '997',
        'UYI' => '940',
        'UYU' => '858',
        'UYW' => '927',
        'UZS' => '860',
        'VED' => '926',
        'VES' => '928',
        'VND' => '704',
        'VUV' => '548',
        'WST' => '882',
        'XAD' => '396',
        'XAF' => '950',
        'XCD' => '951',
        'XCG' => '532',
        'XOF' => '952',
        'XPF' => '953',
        'YER' => '886',
        'ZAR' => '710',
        'ZMW' => '967',
        'ZWG' => '924',

        'ANG' => '532',
        'BGN' => '975',
        'CUC' => '931',
        'HRK' => '191',
        'SLL' => '694',
        'ZWL' => '932'
    ];
    private const int FRACTION_DIGITS_TWO = 2;
    private const int FRACTION_DIGITS_FOUR = 4;
    private const int FRACTION_DIGITS_ZERO = 0;
    private const int FRACTION_DIGITS_THREE = 3;

    case AED = 'AED';
    case AFN = 'AFN';
    case ALL = 'ALL';
    case AMD = 'AMD';
    case ANG = 'ANG';
    case AOA = 'AOA';
    case ARS = 'ARS';
    case AUD = 'AUD';
    case AWG = 'AWG';
    case AZN = 'AZN';
    case BAM = 'BAM';
    case BBD = 'BBD';
    case BDT = 'BDT';
    case BGN = 'BGN';
    case BHD = 'BHD';
    case BIF = 'BIF';
    case BMD = 'BMD';
    case BND = 'BND';
    case BOB = 'BOB';
    case BOV = 'BOV';
    case BRL = 'BRL';
    case BSD = 'BSD';
    case BTN = 'BTN';
    case BWP = 'BWP';
    case BYN = 'BYN';
    case BZD = 'BZD';
    case CAD = 'CAD';
    case CDF = 'CDF';
    case CHE = 'CHE';
    case CHF = 'CHF';
    case CHW = 'CHW';
    case CLF = 'CLF';
    case CLP = 'CLP';
    case CNY = 'CNY';
    case COP = 'COP';
    case COU = 'COU';
    case CRC = 'CRC';
    case CUC = 'CUC';
    case CUP = 'CUP';
    case CVE = 'CVE';
    case CZK = 'CZK';
    case DJF = 'DJF';
    case DKK = 'DKK';
    case DOP = 'DOP';
    case DZD = 'DZD';
    case EGP = 'EGP';
    case ERN = 'ERN';
    case ETB = 'ETB';
    case EUR = 'EUR';
    case FJD = 'FJD';
    case FKP = 'FKP';
    case GBP = 'GBP';
    case GEL = 'GEL';
    case GHS = 'GHS';
    case GIP = 'GIP';
    case GMD = 'GMD';
    case GNF = 'GNF';
    case GTQ = 'GTQ';
    case GYD = 'GYD';
    case HKD = 'HKD';
    case HNL = 'HNL';
    case HRK = 'HRK';
    case HTG = 'HTG';
    case HUF = 'HUF';
    case IDR = 'IDR';
    case ILS = 'ILS';
    case INR = 'INR';
    case IQD = 'IQD';
    case IRR = 'IRR';
    case ISK = 'ISK';
    case JMD = 'JMD';
    case JOD = 'JOD';
    case JPY = 'JPY';
    case KES = 'KES';
    case KGS = 'KGS';
    case KHR = 'KHR';
    case KMF = 'KMF';
    case KPW = 'KPW';
    case KRW = 'KRW';
    case KWD = 'KWD';
    case KYD = 'KYD';
    case KZT = 'KZT';
    case LAK = 'LAK';
    case LBP = 'LBP';
    case LKR = 'LKR';
    case LRD = 'LRD';
    case LSL = 'LSL';
    case LYD = 'LYD';
    case MAD = 'MAD';
    case MDL = 'MDL';
    case MGA = 'MGA';
    case MKD = 'MKD';
    case MMK = 'MMK';
    case MNT = 'MNT';
    case MOP = 'MOP';
    case MRU = 'MRU';
    case MUR = 'MUR';
    case MVR = 'MVR';
    case MWK = 'MWK';
    case MXN = 'MXN';
    case MXV = 'MXV';
    case MYR = 'MYR';
    case MZN = 'MZN';
    case NAD = 'NAD';
    case NGN = 'NGN';
    case NIO = 'NIO';
    case NOK = 'NOK';
    case NPR = 'NPR';
    case NZD = 'NZD';
    case OMR = 'OMR';
    case PAB = 'PAB';
    case PEN = 'PEN';
    case PGK = 'PGK';
    case PHP = 'PHP';
    case PKR = 'PKR';
    case PLN = 'PLN';
    case PYG = 'PYG';
    case QAR = 'QAR';
    case RON = 'RON';
    case RSD = 'RSD';
    case RUB = 'RUB';
    case RWF = 'RWF';
    case SAR = 'SAR';
    case SBD = 'SBD';
    case SCR = 'SCR';
    case SDG = 'SDG';
    case SEK = 'SEK';
    case SGD = 'SGD';
    case SHP = 'SHP';
    case SLE = 'SLE';
    case SLL = 'SLL';
    case SOS = 'SOS';
    case SRD = 'SRD';
    case SSP = 'SSP';
    case STN = 'STN';
    case SVC = 'SVC';
    case SYP = 'SYP';
    case SZL = 'SZL';
    case THB = 'THB';
    case TJS = 'TJS';
    case TMT = 'TMT';
    case TND = 'TND';
    case TOP = 'TOP';
    case TRY = 'TRY';
    case TTD = 'TTD';
    case TWD = 'TWD';
    case TZS = 'TZS';
    case UAH = 'UAH';
    case UGX = 'UGX';
    case USD = 'USD';
    case USN = 'USN';
    case UYI = 'UYI';
    case UYU = 'UYU';
    case UYW = 'UYW';
    case UZS = 'UZS';
    case VED = 'VED';
    case VES = 'VES';
    case VND = 'VND';
    case VUV = 'VUV';
    case WST = 'WST';
    case XAD = 'XAD';
    case XAF = 'XAF';
    case XCD = 'XCD';
    case XCG = 'XCG';
    case XOF = 'XOF';
    case XPF = 'XPF';
    case YER = 'YER';
    case ZAR = 'ZAR';
    case ZMW = 'ZMW';
    case ZWG = 'ZWG';
    case ZWL = 'ZWL';

    /**
     * Creates a Currency from its numeric code.
     *
     * <p>A number shared by a withdrawn and a current currency leads to the current one.</p>
     *
     * @param string $code The three-digit code, with its leading zeros (e.g. '036').
     * @return Currency The currency of the numeric code.
     * @throws UnknownNumericCode If no currency has the numeric code.
     */
    public static function fromNumericCode(string $code): Currency
    {
        return (Currency::tryFromNumericCode(code: $code) ?? throw new UnknownNumericCode(code: $code));
    }

    /**
     * Creates a Currency from its numeric code, or null when the code is unknown.
     *
     * <p>A number shared by a withdrawn and a current currency leads to the current one.</p>
     *
     * @param string $code The three-digit code, with its leading zeros (e.g. '036').
     * @return Currency|null The currency of the numeric code, or null when no currency has it.
     */
    public static function tryFromNumericCode(string $code): ?Currency
    {
        return Currency::tryFrom((string)array_search($code, self::NUMERIC_CODES, true));
    }

    /**
     * Tells whether ISO-4217 marks the currency as a fund code.
     *
     * <p>A fund code, such as a unit of account, is not money that a person pays with.</p>
     *
     * @return bool True if the code is a fund code, false otherwise.
     */
    public function isFund(): bool
    {
        return match ($this->value) {
            'BOV', 'CHE', 'CHW', 'CLF', 'COU', 'MXV', 'USN', 'UYI', 'UYW', 'XAD' => true,
            default                                                              => false
        };
    }

    /**
     * Tells whether the currency was withdrawn from the ISO-4217 list of current codes.
     *
     * <p>A withdrawn currency keeps its case, so stored amounts can still be read. Refuse it where a new
     * amount is issued.</p>
     *
     * @return bool True if the code was withdrawn, false if it is current.
     */
    public function isWithdrawn(): bool
    {
        return match ($this->value) {
            'ANG', 'BGN', 'CUC', 'HRK', 'SLL', 'ZWL' => true,
            default                                  => false
        };
    }

    /**
     * Returns the numeric code.
     *
     * @return string The three-digit code, with its leading zeros (e.g. '036').
     */
    public function numericCode(): string
    {
        return self::NUMERIC_CODES[$this->value];
    }

    /**
     * Returns the number of fraction digits for the currency.
     *
     * @return int The number of fraction digits.
     */
    public function getFractionDigits(): int
    {
        return match ($this->value) {
            'BIF', 'CLP', 'DJF', 'GNF', 'ISK', 'JPY', 'KMF', 'KRW', 'PYG', 'RWF',
            'UGX', 'UYI', 'VND', 'VUV', 'XAF', 'XOF', 'XPF' => self::FRACTION_DIGITS_ZERO,
            'BHD', 'IQD', 'JOD', 'KWD', 'LYD', 'OMR', 'TND' => self::FRACTION_DIGITS_THREE,
            'CLF', 'UYW'                                    => self::FRACTION_DIGITS_FOUR,
            default                                         => self::FRACTION_DIGITS_TWO
        };
    }
}
