<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Http;

final class Crm
{
    /**
     * @param array<string, string> $payload
     * @psalm-taint-sink pii $payload
     */
    public function push(#[\SensitiveParameter] array $payload): void
    {
        Http::post('https://crm.example.com/contacts', $payload);
    }

    public function sync(User $user): void
    {
        $this->push(['email' => $user->email]);
    }
}
