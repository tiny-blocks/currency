<?php

declare(strict_types=1);

namespace TinyBlocks\Currency\Exceptions;

use ValueError;

/**
 * Raised when no currency has the numeric code.
 */
final class UnknownNumericCode extends ValueError
{
    public function __construct(string $code)
    {
        $template = 'Numeric code <%s> belongs to no currency.';

        parent::__construct(message: sprintf($template, addcslashes($code, "\0..\37\177..\377")));
    }
}
