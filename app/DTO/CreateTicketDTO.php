<?php

namespace App\DTO;

class CreateTicketDTO
{
    public function __construct(
        private string $customer_id,
        private string $subject,
        private string $message,
        private int $status,
    ) {
    }
}
