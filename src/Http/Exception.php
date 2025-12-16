<?php

namespace Synod\Plonker\Http;

use RuntimeException;

class Exception extends RuntimeException
{
    public function __construct($code, $message, Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
