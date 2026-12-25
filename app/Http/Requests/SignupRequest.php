<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class SignupRequest extends FormRequest
{
    /** @return array<string, list<string>> */
    public function rules(): array
    {
        return ['email' => ['required', 'email']];
    }

    /** @psalm-taint-source pii */
    public function email(): string
    {
        return $this->validated('email');
    }

    /** @psalm-taint-source pii */
    public function visitorIp(): ?string
    {
        return $this->ip();
    }
}
