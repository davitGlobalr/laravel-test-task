<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'TicketStatisticsResource',
    title: 'Ticket Statistics Resource',
    description: 'Ticket statistics for day, week and month',
    properties: [
        new OA\Property(property: 'day', description: 'Tickets for day', type: 'integer'),
        new OA\Property(property: 'week', description: 'Tickets for week', type: 'integer'),
        new OA\Property(property: 'month', description: 'Tickets for month', type: 'integer'),
    ]
)]
class TicketStatisticsResource extends JsonResource
{
    public static $wrap = null;

    /**
     * @return array<string, int>
     */
    public function toArray(Request $request): array
    {
        return [
            'day'   => $this->resource['day'],
            'week'  => $this->resource['week'],
            'month' => $this->resource['month'],
        ];
    }
}
