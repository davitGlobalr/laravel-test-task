<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class TicketFilter extends AbstractFilter
{
    private const string START_DATE = 'start_date';
    private const string END_DATE = 'end_date';
    private const string STATUS = 'status';
    private const string SEARCH = 'search';

    /**
     * @return array[]
     */
    protected function getCallbacks(): array
    {
        return [
            self::START_DATE => [$this, 'start_date'],
            self::END_DATE => [$this, 'end_date'],
            self::SEARCH => [$this, 'search'],
            self::STATUS => [$this, 'status'],
        ];
    }

    public function search(Builder $builder, string $search): void
    {
        $builder->whereHas('customer', function (Builder $builder) use ($search) {
            $builder->where('name', 'like', '%' . $search . '%')
                ->orWhere('email', 'LIKE', '%' . $search . '%');
        })
            ->orWhere('subject', 'LIKE', '%' . $search . '%')
            ->orWhere('message', 'LIKE', '%' . $search . '%');
    }

    public function status(Builder $builder, int $status): void
    {
        $builder->where('status', $status);
    }


    public function start_date(Builder $builder, string $start_date): void
    {
        $builder->whereDate('created_at', '>=', Carbon::parse($start_date)->format('Y-m-d'));
    }

    public function end_date(Builder $builder, string $end_date): void
    {
        $builder->whereDate('created_at', '<=', Carbon::parse($end_date)->format('Y-m-d'));
    }
}
