<?php

namespace App\Contract\Services;

use App\DTO\UpdateTicketDTO;
use App\Filters\AbstractFilter;
use App\Models\Ticket;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface CustomerServiceContract
{
    public function count(): int;
}
