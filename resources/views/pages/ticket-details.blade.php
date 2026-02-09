@php use App\Enums\TicketStatus; @endphp
@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Ticket Details"/>
    <div class="space-y-6">
        <div class="xl:col-span-4 2xl:col-span-3">
            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="border-b border-gray-200 px-6 py-5 dark:border-gray-800">
                    <h3 class="text-lg font-medium text-gray-800 dark:text-white/90">
                        Ticket Details
                    </h3>
                </div>
                <ul class="divide-y divide-gray-100 px-6 py-3 dark:divide-gray-800">
                    <li class="grid grid-cols-2 gap-5 py-2.5">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Customer</span>
                        <span class="text-sm text-gray-700 dark:text-gray-400">
                            {{ $ticket->customer?->name ?? 'N/A' }}
                        </span>
                    </li>
                    <li class="grid grid-cols-2 gap-5 py-2.5">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Email</span>
                        <span class="text-sm break-words text-gray-700 dark:text-gray-400">
                            {{ $ticket->customer?->email ?? 'N/A' }}
                        </span>
                    </li>
                    <li class="grid grid-cols-2 gap-5 py-2.5">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Ticket ID</span>
                        <span class="text-sm text-gray-700 dark:text-gray-400">
                            #{{ $ticket->id }}
                        </span>
                    </li>
                    <li class="grid grid-cols-2 gap-5 py-2.5">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Subject</span>
                        <span class="text-sm text-gray-700 dark:text-gray-400">
                            {{ $ticket->subject }}
                        </span>
                    </li>
                    <li class="grid grid-cols-2 gap-5 py-2.5">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Message</span>
                        <span class="text-sm text-gray-700 dark:text-gray-400">
                            {{ $ticket->message }}
                        </span>
                    </li>
                    <li class="grid grid-cols-2 gap-5 py-2.5">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Created</span>
                        <span class="text-sm text-gray-700 dark:text-gray-400">
                            {{ $ticket->created_at->format('M j, Y') }}
                        </span>
                    </li>
                    <li class="grid grid-cols-2 gap-5 py-2.5">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Answer at</span>
                        <span class="text-sm text-gray-700 dark:text-gray-400">
                            {{ $ticket->answered_at?->format('M j, Y  H:i') }}
                        </span>
                    </li>
                    <li class="grid grid-cols-2 gap-5 py-2.5">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Status</span>
                        <div>
                            @php
                                $statusEnum = TicketStatus::from($ticket->status);
                                $statusClasses = match($statusEnum) {
                                    TicketStatus::NEW => 'bg-blue-light-50 dark:bg-blue-light-500/15 text-blue-light-500 dark:text-blue-light-500',
                                    TicketStatus::IN_PROGRESS => 'bg-yellow-50 dark:bg-yellow-500/15 text-yellow-600 dark:text-yellow-500',
                                    TicketStatus::PROCESSED => 'bg-green-50 dark:bg-green-500/15 text-green-600 dark:text-green-500',
                                };
                            @endphp
                            <span
                                class="text-theme-xs inline-block rounded-full px-2 py-0.5 font-medium {{ $statusClasses }}">
                                {{ $statusEnum->label() }}
                            </span>
                        </div>
                    </li>
                    <li class="grid grid-cols-2 gap-5 py-2.5">
                        <span class="text-sm text-gray-500 dark:text-gray-400">Attachment</span>
                        @if($ticket->getFirstMedia('attachments'))
                            <span class="text-sm text-gray-700 dark:text-gray-400">
                            <a href="{{ route('admin.tickets.download', ['id' => $ticket->id]) }}" download>{{ $ticket->getFirstMedia('attachments')->file_name }}</a>
                        </span>
                        @endif

                    </li>
                </ul>
            </div>
        </div>

        {{-- Status Update Form --}}
        <div class="xl:col-span-4 2xl:col-span-3">
            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="border-b border-gray-200 px-6 py-5 dark:border-gray-800">
                    <h3 class="text-lg font-medium text-gray-800 dark:text-white/90">
                        Update Status
                    </h3>
                </div>
                <form method="POST" action="{{ route('admin.tickets.update', $ticket->id) }}" class="px-6 py-5">
                    @csrf
                    @method('PATCH')

                    <div class="flex flex-col gap-4 sm:flex-row sm:items-end">
                        <div class="flex-1">
                            <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Status
                            </label>
                            <select
                                name="status"
                                id="status"
                                class="h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 pr-11 text-sm text-gray-800 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 focus:border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-500/10"
                                required
                            >
                                @foreach(TicketStatus::cases() as $status)
                                    <option value="{{ $status->value }}" @selected($ticket->status == $status->value)>
                                        {{ $status->label() }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <button
                                type="submit"
                                class="h-11 rounded-lg bg-blue-500 px-6 py-2.5 text-sm font-medium text-white hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors"
                            >
                                Change
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
