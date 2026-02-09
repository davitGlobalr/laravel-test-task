<?php

namespace App\Repositories;

use App\Contract\Repositories\CustomerRepositoryContract;
use App\Contract\Repositories\TicketRepositoryContract;
use App\DTO\CreateCustomerDTO;
use App\DTO\UpdateTicketDTO;
use App\Enums\TicketStatus;
use App\Filters\AbstractFilter;
use App\Filters\TicketFilter;
use App\Models\Customer;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

readonly class CustomerRepository implements CustomerRepositoryContract
{
    public function __construct(private Customer $model)
    {
    }

    public function count(): int
    {
        return $this->model::query()->count();
    }

    public function create(array $data): ?Customer
    {
        return $this->model::create($data);
    }

}
