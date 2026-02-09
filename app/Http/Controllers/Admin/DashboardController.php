<?php

namespace App\Http\Controllers\Admin;

use App\Contract\Services\CustomerServiceContract;
use App\Contract\Services\TicketServiceContract;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function __construct(
        private readonly CustomerServiceContract $customerService,
        private readonly TicketServiceContract $ticketService
    ) {

    }

    public function index()
    {
        $customerCount = $this->customerService->count();
        $ticketCount = $this->ticketService->count();

        return view('pages.dashboard', compact('customerCount', 'ticketCount'));
    }
}
