<?php

namespace App\Http\Controllers\Admin;

use App\Contract\Services\TicketServiceContract;
use App\DTO\UpdateTicketDTO;
use App\Filters\TicketFilter;
use App\Http\Controllers\Controller;
use App\Http\Requests\DeleteTicketRequest;
use App\Http\Requests\GetTicketListRequest;
use App\Http\Requests\GetTicketRequest;
use App\Http\Requests\UpdateTicketRequest;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class TicketController extends Controller
{
    public function __construct(private readonly TicketServiceContract $ticketService)
    {
    }

    /**
     * @param  GetTicketListRequest  $request
     * @return Factory|View|\Illuminate\View\View
     */
    public function index(GetTicketListRequest $request)
    {
        $filter = new TicketFilter($request->validated('filters', []));
        $data = $this->ticketService->list($filter, $request->validated('page', 1),
            $request->validated('per_page', 10));

        return view('pages.tickets',
            ['title' => 'Tickets', 'tickets' => $data, 'filters' => $filter->getQueryParams(),]);
    }

    /**
     * @param  GetTicketRequest  $request
     * @return Factory|View|\Illuminate\View\View
     */
    public function show(GetTicketRequest $request)
    {
        $ticket = $this->ticketService->find($request->id);
        return view('pages.ticket-details', compact('ticket'));
    }

    /**
     * @param  UpdateTicketRequest  $request
     * @return RedirectResponse
     */
    public function update(UpdateTicketRequest $request)
    {
        $dto = new UpdateTicketDTO(status: $request->get('status'));
        $this->ticketService->update($request->get('id'), $dto);
        return redirect()->back()->with('success', 'Update ticket');
    }

    /**
     * @param  DeleteTicketRequest  $request
     * @return RedirectResponse
     */
    public function destroy(DeleteTicketRequest $request)
    {
        $this->ticketService->delete($request->get('id'));
        return redirect()->back()->with('success', 'Deleted ticket');
    }

    /**
     * @param  GetTicketRequest  $request
     * @return StreamedResponse
     */
    public function download(GetTicketRequest $request)
    {
        $ticket = $this->ticketService->find($request->get('id'));
        $file = $ticket->getFirstMedia('attachments');

        if (!$file) {
            throw new NotFoundHttpException();
        }

        return $file->toResponse($request);
    }
}
