<?php

namespace App\Services;

use App\Http\Requests\SignupRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

final class RequestLog
{
    public function email(SignupRequest $request): void { Log::info('Signup', ['email' => $request->email()]); }
    public function visitorIp(SignupRequest $request): void { Log::info('Signup', ['ip' => $request->visitorIp()]); }
    public function unmarkedRead(SignupRequest $request): void { Log::info('Signup', ['email' => $request->validated('email')]); }
    public function plainRequest(Request $request): void { Log::info('Signup', ['ip' => $request->ip()]); }
}
