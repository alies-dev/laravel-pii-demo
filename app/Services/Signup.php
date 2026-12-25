<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Log;

final class Signup
{
    public function complete(User $user): void
    {
        $this->audit('signup', ['contact' => $this->contact($user)]);
    }

    private function contact(User $user): string
    {
        return $user->email . ' / ' . $user->phone;
    }

    /** @param array<string, string> $context */
    private function audit(string $event, #[\SensitiveParameter] array $context): void
    {
        Log::info($event, $context);
    }
}
