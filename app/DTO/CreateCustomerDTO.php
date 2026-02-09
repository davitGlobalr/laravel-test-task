<?php

namespace App\DTO;

class CreateCustomerDTO
{
    public function __construct(
        private string $name,
        private string $email,
        private string $phone,
    ) {
    }
}
