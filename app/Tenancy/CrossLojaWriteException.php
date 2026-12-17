<?php

namespace App\Tenancy;

use RuntimeException;

class CrossLojaWriteException extends RuntimeException
{
    public function __construct(string $message = 'Não é permitido gravar dados em outra loja.')
    {
        parent::__construct($message);
    }
}
