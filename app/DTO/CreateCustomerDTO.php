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

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
        ];
    }
}
