<?php

namespace App\Models;

use App\Enums\PaymentStatusEnum;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasUuids;

    protected $keyType = 'string';

    protected $fillable = [
        'amount',
        'currency',
        'status',
        'provider',
        'provider_payment_id',
        'redirect_url',
        'payload'
    ];

    protected $casts = [
        'status' => PaymentStatusEnum::class,
        'payload' => 'array',
    ];

    #[Scope]
    protected function byProvider(Builder $query, string $provider): Builder
    {
        return $query->where('provider', $provider);
    }
}
