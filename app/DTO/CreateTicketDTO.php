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

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'customer_id' => $this->customer_id,
            'subject' => $this->subject,
            'message' => $this->message,
            'status' => $this->status,
        ];
    }
}
