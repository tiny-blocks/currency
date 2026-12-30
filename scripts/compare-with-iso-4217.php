<?php

declare(strict_types=1);

/*
 * Compares the enum with the lists that ISO 4217 publishes, prints every difference, and ends with code 1 when there is
 * one. List one has the current codes and list three the withdrawn ones. A code in both is current.
 *
 * After a change of the enum, put the new digest in tests/Unit/CurrencyTest.php.
 */

use TinyBlocks\Currency\Currency;

$template = '%s/vendor/autoload.php';

require sprintf($template, dirname(__DIR__));

$address = 'https://www.six-group.com/dam/download/financial-information/data-center/iso-currrency/lists/%s';
$current = new SimpleXMLElement(sprintf($address, 'list-one.xml'), dataIsURL: true);
$historic = new SimpleXMLElement(sprintf($address, 'list-three.xml'), dataIsURL: true);

$withdrawnTemplate = '%s %s, withdrawn';
$currentTemplate = '%s %s, %s digits, %s';

$declared = [];
$published = [];

foreach ($historic->HstrcCcyTbl->HstrcCcyNtry as $entry) {
    $code = (string)$entry->Ccy;

    if (Currency::tryFrom($code) instanceof Currency) {
        $published[$code] = sprintf($withdrawnTemplate, $code, $entry->CcyNbr);
    }
}

foreach ($current->CcyTbl->CcyNtry as $entry) {
    $code = (string)$entry->Ccy;
    $kind = isset($entry->CcyNm['IsFund']) ? 'fund' : 'money';
    $digits = (string)$entry->CcyMnrUnts;

    if (is_numeric($digits)) {
        $published[$code] = sprintf($currentTemplate, $code, $entry->CcyNbr, $digits, $kind);
    }
}

foreach (Currency::cases() as $currency) {
    $code = $currency->value;
    $kind = $currency->isFund() ? 'fund' : 'money';
    $number = $currency->numericCode();

    $declared[$code] = $currency->isWithdrawn()
        ? sprintf($withdrawnTemplate, $code, $number)
        : sprintf($currentTemplate, $code, $number, $currency->fractionDigits(), $kind);
}

$differences = [...array_diff_assoc($published, $declared), ...array_diff_assoc($declared, $published)];
ksort($differences);

$template = "List one of %s and list three of %s against the %d cases of the enum. Differences: %d.\n";
printf($template, $current['Pblshd'], $historic['Pblshd'], count($declared), count($differences));

$template = "ISO 4217: %-26s Enum: %s\n";

foreach (array_keys($differences) as $code) {
    printf($template, ($published[$code] ?? 'absent'), ($declared[$code] ?? 'absent'));
}

exit($differences === [] ? 0 : 1);
