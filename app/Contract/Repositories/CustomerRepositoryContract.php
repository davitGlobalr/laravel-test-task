<?php

namespace App\Contract\Repositories;

use App\DTO\CreateCustomerDTO;
use App\DTO\UpdateTicketDTO;
use App\Filters\AbstractFilter;
use App\Models\Customer;
use App\Models\Ticket;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface CustomerRepositoryContract
{
    public function count(): int;
    public function create(array $data): ?Customer;
}
