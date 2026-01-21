<?php

declare(strict_types=1);

namespace App\Builders;

use App\Enums\InviteStatus;
use Illuminate\Database\Eloquent\Builder;

/**
 * @template TModel of \App\Models\UserInvite
 *
 * @extends Builder<TModel>
 */
class UserInviteBuilder extends Builder
{
    public function pending(): self
    {
        return $this->where('status', InviteStatus::Pending);
    }

    public function accepted(): self
    {
        return $this->where('status', InviteStatus::Accepted);
    }

    public function expired(): self
    {
        return $this->where('status', InviteStatus::Expired);
    }

    public function notExpired(): self
    {
        return $this->where('expires_at', '>', now());
    }

    public function valid(): self
    {
        return $this->pending()->notExpired();
    }

    public function forEmail(string $email): self
    {
        return $this->where('email', $email);
    }
}
