<?php

namespace App\Exceptions;

use Exception;

class RegleMetierException extends Exception
{
    public function __construct(string $message, public string $codeMetier)
    {
        parent::__construct($message);
    }
}