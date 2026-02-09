<?php

namespace App\Models;

use App\Contract\Filters\FilterContract;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Ticket extends Model implements HasMedia
{
    use HasUuids, InteractsWithMedia, HasFactory;

    protected $fillable = [
        'customer_id',
        'subject',
        'message',
        'status',
        'answered_at',
    ];

    protected $casts = [
        'answered_at' => 'datetime',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('attachments');
    }

    public function scopeFilter(Builder $builder, FilterContract $filter)
    {
        $filter->apply($builder);

        return $builder;
    }

    /**
     * @param  Builder  $builder
     * @return Builder
     */
    public function scopeLastDay(Builder $builder): Builder
    {
        return $builder->whereBetween('created_at', [Carbon::now()->subDay(), Carbon::now()]);
    }


    /**
     * @param  Builder  $builder
     * @return Builder
     */
    public function scopeLastWeek(Builder $builder): Builder
    {
        return $builder->whereBetween('created_at', [Carbon::now()->subWeek(), Carbon::now()]);
    }

    /**
     * @param  Builder  $builder
     * @return Builder
     */
    public function scopeLastMonth(Builder $builder): Builder
    {
        return $builder->whereBetween('created_at', [Carbon::now()->subDays(30), Carbon::now()]);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
