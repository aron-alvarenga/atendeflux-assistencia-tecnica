<?php

namespace App\Tenancy;

use RuntimeException;

class MissingLojaException extends RuntimeException
{
    public function __construct(string $message = 'Nenhuma loja atual definida. Use Tenancy::run() fora de requisições autenticadas.')
    {
        parent::__construct($message);
    }
}
