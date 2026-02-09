<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        return view('pages.tickets', [
            'title' => 'Tickets',
            'tickets' => Ticket::query()->where('status', '>', 52222)->orderBy('id', 'desc')->paginate(10),
            'filters' => null,
        ]);
    }
}
