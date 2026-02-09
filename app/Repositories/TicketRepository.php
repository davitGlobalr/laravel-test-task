<?php

namespace App\Repositories;

use App\Contract\Repositories\TicketRepositoryContract;
use App\DTO\UpdateTicketDTO;
use App\Enums\TicketStatus;
use App\Filters\AbstractFilter;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

readonly class TicketRepository implements TicketRepositoryContract
{
    public function __construct(private Ticket $model)
    {
    }


    public function list(AbstractFilter $filter, int $page = 1, int $perPage = 10): LengthAwarePaginator
    {
        return $this->model::with('customer')->filter($filter)->orderBy('created_at', 'desc')->paginate($perPage, ['*'], 'page', $page);
    }

    public function find(string $id): ?Ticket
    {
        return $this->model::with('customer')->find($id);
    }

    public function update(string $id, UpdateTicketDTO $updateTicketDTO): ?Ticket
    {
        $ticket = $this->model::find($id);

        if (!$ticket) {
            return null;
        }

        $oldStatus = $ticket->status;
        $newStatus = $updateTicketDTO->getStatus();

        if ($newStatus === TicketStatus::PROCESSED->value) {
            $ticket->answered_at = Carbon::now();
        }

        $ticket->status = $newStatus;
        $ticket->save();

        if ($oldStatus !== $newStatus) {
            activity('ticket')
                ->performedOn($ticket)
                ->causedBy(Auth::user())
                ->withProperties([
                    'old_status' => $oldStatus,
                    'new_status' => $newStatus,
                ])
                ->event('status_changed')
                ->log('Status changed');
        }

        return $ticket;
    }

    public function delete(string $id): ?bool
    {
        return (bool)$this->model::query()->where('id', $id)->delete();
    }

    public function create(array $data): ?Ticket
    {
        return $this->model::create($data);
    }

    public function count(): int
    {
        return $this->model::query()->count();
    }
}
