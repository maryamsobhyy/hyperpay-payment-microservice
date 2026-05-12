<?php

namespace App\Exceptions;

use Exception;

class PaymentServiceException extends Exception
{
    public function __construct(
        string $message = 'Payment service request failed.',
        protected int $statusCode = 500,
        protected array $context = []
    ) {
        parent::__construct($message);
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    public function getContext(): array
    {
        return $this->context;
    }
}

