<?php

namespace App\Services;

use App\Contract\Repositories\CustomerRepositoryContract;
use App\Contract\Repositories\TicketRepositoryContract;
use App\Contract\Services\TicketServiceContract;
use App\DTO\CreateCustomerDTO;
use App\DTO\CreateTicketDTO;
use App\DTO\UpdateTicketDTO;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Notifications\TicketCreated;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

readonly class TicketService implements TicketServiceContract
{

    public function __construct(
        private TicketRepositoryContract $ticketRepository,
        private CustomerRepositoryContract $customerRepository
    ) {
    }

    public function list($filter, int $page = 1, int $perPage = 10): LengthAwarePaginator
    {
        return $this->ticketRepository->list($filter, $page, $perPage);
    }

    public function find(string $id): ?Ticket
    {
        return $this->ticketRepository->find($id);
    }

    public function update(string $id, UpdateTicketDTO $updateTicketDTO): ?Ticket
    {
        return $this->ticketRepository->update($id, $updateTicketDTO);
    }

    public function delete(string $id): ?bool
    {
        return $this->ticketRepository->delete($id);
    }

    public function create(array $data): ?Ticket
    {
        try {
            return DB::transaction(function () use ($data) {

                $customerDto = new CreateCustomerDTO(
                    name: $data['name'],
                    email: $data['email'],
                    phone: $data['phone']
                )->toArray();

                $customer = $this->customerRepository->create($customerDto);

                $ticketDto = new CreateTicketDTO(
                    customer_id: $customer->id,
                    subject: $data['subject'],
                    message: $data['message'],
                    status: TicketStatus::NEW->value
                )->toArray();

                $ticket = $this->ticketRepository->create($ticketDto);

                if (!empty($data['attachment'])) {
                    $ticket->addMedia($data['attachment'])->toMediaCollection('attachments');
                }

                $customer->notify(new TicketCreated($ticket));

                return $ticket;
            });
        } catch (Throwable $e) {
            Log::error('Ticket create failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return null;
        }
    }

    public function count(): int
    {
        return $this->ticketRepository->count();
    }

    /**
     * @return array
     */
    public function statistics(): array
    {
        return [
            'day' => Ticket::lastDay()->count(),
            'week' => Ticket::lastWeek()->count(),
            'month' => Ticket::lastMonth()->count(),
        ];
    }

}
