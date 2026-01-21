<?php

declare(strict_types=1);

namespace App\Data\Invite;

use App\Data\UserData;
use App\Models\UserInvite;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class InviteData extends Data
{
    public function __construct(
        public int $id,
        public string $email,
        public string $status,
        public string $expires_at,
        public ?string $accepted_at,
        public ?UserData $inviter,
        public string $created_at,
    ) {}

    public static function fromModel(UserInvite $invite): self
    {
        return new self(
            id: $invite->id,
            email: $invite->email,
            status: $invite->status->value,
            expires_at: $invite->expires_at->toISOString(),
            accepted_at: $invite->accepted_at?->toISOString(),
            inviter: $invite->relationLoaded('inviter') && $invite->inviter
                ? UserData::fromModel($invite->inviter)
                : null,
            created_at: $invite->created_at->toISOString(),
        );
    }
}
