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

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'status' => $this->status,
        ];
    }

}
