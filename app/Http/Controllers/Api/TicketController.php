<?php

namespace App\Http\Controllers\Api;

use App\Contract\Services\TicketServiceContract;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\CreateTicketRequest;
use App\Http\Resources\Api\TicketResource;
use App\Http\Resources\Api\TicketStatisticsResource;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

class TicketController extends Controller
{
    public function __construct(private readonly TicketServiceContract $ticketService)
    {
    }

    #[OA\Post(
        path: '/api/tickets/store',
        operationId: 'ticketsStore',
        description: 'Create ticket',
        summary: 'Create ticket',
        requestBody: new OA\RequestBody(
            description: 'multipart/form-data: name, email, phone, subject, message, attachment',
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'email', 'phone', 'subject', 'message'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', maxLength: 25, example: 'John Doe'),
                    new OA\Property(property: 'email', type: 'string', format: 'email', maxLength: 50),
                    new OA\Property(property: 'phone', description: 'E.164 format', type: 'string',
                        example: '+11234657889'),
                    new OA\Property(property: 'subject', type: 'string', maxLength: 50),
                    new OA\Property(property: 'message', type: 'string', maxLength: 255),
                    new OA\Property(property: 'attachment',
                        description: 'File: pdf, png, jpg, jpeg, webp, max 5MB', type: 'string',
                        format: 'binary', nullable: true),
                ]
            )
        ),
        tags: ['Ticket'],
        responses: [
            new OA\Response(response: 201, description: 'Successful operation', content: new OA\JsonContent(ref: '#/components/schemas/TicketResource')),
            new OA\Response(response: 422, description: 'Validation Error', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'message', type: 'string'),
                new OA\Property(property: 'errors', description: 'Error messages',
                    type: 'object'),
            ])),
            new OA\Response(response: 400, description: 'Bad Request'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 500, description: 'Internal Server Error'),
        ]
    )]
    public function store(CreateTicketRequest $request): JsonResponse
    {
        $ticket = $this->ticketService->create($request->validated());

        if ($ticket === null) {
            return response()->json([
                'message' => 'Fail to create ticket. Please, try later.',
            ], 500);
        }

        return new TicketResource($ticket)->response()->setStatusCode(201);
    }

    #[OA\Get(
        path: '/api/tickets/statistics',
        operationId: 'ticketsStatistics',
        description: 'Ticket statistics for day, week and month',
        summary: 'Get ticket statistics',
        tags: ['Ticket'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Successful operation',
                content: new OA\JsonContent(ref: '#/components/schemas/TicketStatisticsResource')
            ),
            new OA\Response(response: 400, description: 'Bad Request'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 500, description: 'Internal Server Error'),
        ]
    )]
    public function statistics()
    {
        $statistics = $this->ticketService->statistics();
        return new TicketStatisticsResource($statistics)->response();

    }
}
