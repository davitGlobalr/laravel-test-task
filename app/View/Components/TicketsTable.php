<?php

namespace App\View\Components;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\View\Component;
use Illuminate\View\View;

class TicketsTable extends Component
{
    public function __construct(
        public LengthAwarePaginator $tickets,
        public array $filters = [],
    ) {}

    public function render(): View
    {
        return view('components.tables.tickets-table');
    }
}
