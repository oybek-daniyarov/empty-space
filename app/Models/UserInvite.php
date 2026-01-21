<?php

declare(strict_types=1);

namespace App\Models;

use App\Builders\UserInviteBuilder;
use App\Enums\InviteStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Notifications\Notifiable;

class UserInvite extends Model
{
    /** @use HasFactory<\Database\Factories\UserInviteFactory> */
    use HasFactory;

    use Notifiable;

    protected $fillable = [
        'email',
        'token',
        'invited_by',
        'status',
        'expires_at',
        'accepted_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => InviteStatus::class,
            'expires_at' => 'datetime',
            'accepted_at' => 'datetime',
        ];
    }

    /**
     * @param  \Illuminate\Database\Query\Builder  $query
     * @return UserInviteBuilder<self>
     */
    public function newEloquentBuilder($query): UserInviteBuilder
    {
        return new UserInviteBuilder($query);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function inviter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'invited_by');
    }

    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    public function isPending(): bool
    {
        return $this->status === InviteStatus::Pending;
    }

    public function isAccepted(): bool
    {
        return $this->status === InviteStatus::Accepted;
    }

    public function isValid(): bool
    {
        return $this->isPending() && ! $this->isExpired();
    }

    public function markAsAccepted(): void
    {
        $this->update([
            'status' => InviteStatus::Accepted,
            'accepted_at' => now(),
        ]);
    }

    public function markAsExpired(): void
    {
        $this->update([
            'status' => InviteStatus::Expired,
        ]);
    }

    public function routeNotificationForMail(): string
    {
        return $this->email;
    }
}
