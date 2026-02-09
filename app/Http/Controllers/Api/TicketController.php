<?php

namespace App\Http\Controllers\Api;

use App\Contract\Services\TicketServiceContract;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\CreateTicketRequest;
use App\Services\TicketService;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function __construct(private TicketServiceContract $ticketService){

    }
    public function store(CreateTicketRequest $request)
    {
        $ticket = $this->ticketService->create($request->validated());

        return response()->json($ticket);

    }
}
