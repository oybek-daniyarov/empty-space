<?php

declare(strict_types=1);

namespace App\Data\Invite;

use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class CreateInviteData extends Data
{
    public function __construct(
        public string $email,
    ) {}
}
