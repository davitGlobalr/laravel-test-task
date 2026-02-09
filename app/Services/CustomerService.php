<?php

namespace App\Services;

use App\Contract\Repositories\CustomerRepositoryContract;
use App\Contract\Repositories\TicketRepositoryContract;
use App\Contract\Services\CustomerServiceContract;
use App\Contract\Services\TicketServiceContract;
use App\DTO\CreateCustomerDTO;
use App\DTO\CreateTicketDTO;
use App\DTO\UpdateTicketDTO;
use App\Enums\TicketStatus;
use App\Models\Customer;
use App\Models\Ticket;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

readonly class CustomerService implements CustomerServiceContract
{

    public function __construct(private CustomerRepositoryContract $customerRepository)
    {
    }

    public function count(): int
    {
        return $this->customerRepository->count();
    }

    public function create(array $data): ?Customer
    {
        return $this->customerRepository->create($data);
    }
}
