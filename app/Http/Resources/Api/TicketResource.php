<?php

namespace App\Http\Resources\Api;

use App\Enums\TicketStatus;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'TicketResource',
    title: 'Ticket Resource',
    description: 'Ticket response',
    properties: [
        new OA\Property(property: 'id', type: 'string', format: 'uuid'),
        new OA\Property(property: 'subject', type: 'string'),
        new OA\Property(property: 'message', type: 'string'),
        new OA\Property(property: 'status', description: 'Ticket status enum', type: 'string'),
        new OA\Property(property: 'answered_at', type: 'string', format: 'date-time', nullable: true),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'name', description: 'Customer name', type: 'string', nullable: true),
        new OA\Property(property: 'email', description: 'Customer email', type: 'string', format: 'email',
            nullable: true),
        new OA\Property(property: 'phone', description: 'Customer phone', type: 'string', nullable: true),
    ]
)]
class TicketResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'subject'     => $this->subject,
            'message'     => $this->message,
            'status'      => TicketStatus::from($this->status),
            'answered_at' => $this->answered_at?->toDateTimeString(),
            'created_at'  => $this->created_at->toDateTimeString(),
            'name'        => $this->customer?->name,
            'email'       => $this->customer?->email,
            'phone'       => $this->customer?->phone,
        ];
    }
}
