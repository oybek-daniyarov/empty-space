<?php

declare(strict_types=1);

namespace App\Data\Invite;

use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class AcceptInviteData extends Data
{
    public function __construct(
        public string $token,
        public string $name,
        public string $password,
    ) {}
}
