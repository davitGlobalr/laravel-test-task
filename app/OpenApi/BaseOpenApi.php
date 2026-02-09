<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\OpenApi(
    info: new OA\Info(
        title: 'Laravel Test Task API',
        version: '1.0',
        description: 'API for tickets and statistics'
    ),
    servers: [
        new OA\Server(url: '/', description: 'Current host'),
    ],
    tags: [
        new OA\Tag(name: 'Ticket', description: 'Ticket and statistics endpoints'),
    ]
)]
class BaseOpenApi
{
}
