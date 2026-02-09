<?php

namespace App\Enums;

enum TicketStatus: int
{
    case NEW = 1;
    case IN_PROGRESS = 2;
    case PROCESSED = 3;

    public function label(): string
    {
        return match ($this) {
            self::NEW => 'New',
            self::IN_PROGRESS => 'In progress',
            self::PROCESSED => 'Processed',
        };
    }

    public function cssClass(): string
    {
        return match ($this) {
            self::NEW => 'bg-blue-50 text-blue-600 dark:bg-blue-500/15 dark:text-blue-500',
            self::IN_PROGRESS => 'bg-yellow-50 text-yellow-600 dark:bg-yellow-500/15 dark:text-orange-400',
            self::PROCESSED => 'bg-green-50 text-green-600 dark:bg-green-500/15 dark:text-green-500',
        };
    }

    const  TICKET_STATUS_LIST = [
        self::NEW,
        self::IN_PROGRESS,
        self::PROCESSED,
    ];
}
