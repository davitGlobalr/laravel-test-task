<?php

namespace App\DTO;

readonly class UpdateTicketDTO
{

    public function __construct(
        private int $status,
    ) {
    }

    public function getStatus(): int
    {
        return $this->status;
    }

}
