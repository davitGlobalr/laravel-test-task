<?php

namespace App\Contract\Services;

use App\DTO\UpdateTicketDTO;
use App\Filters\AbstractFilter;
use App\Models\Ticket;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface TicketServiceContract
{
    public function list(AbstractFilter $filter, int $page = 1, int $perPage = 10): LengthAwarePaginator;
    public function find(string $id): ?Ticket;
    public function update(string $id, UpdateTicketDTO $updateTicketDTO): ?Ticket;
    public function delete(string $id): ?bool;
    public function create(array $data): ?Ticket;
    public function count(): int;
    public function statistics(): array;
}
