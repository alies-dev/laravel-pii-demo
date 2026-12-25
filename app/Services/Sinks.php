<?php

namespace App\Services;

use App\Models\User;
use App\Support\Pii;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

final class Sinks
{
    public function logFacade(User $user): void { Log::info('Login', ['email' => $user->email]); }
    public function logChannel(User $user): void { Log::channel('slack')->info('Login ' . $user->email); }
    public function loggerHelper(User $user): void { logger('Login ' . $user->email); }
    public function loggerChained(User $user): void { logger()->info('Login ' . $user->email); }
    public function infoHelper(User $user): void { info('Login ' . $user->email); }
    public function errorLog(User $user): void { error_log($user->email); }
    public function varDump(User $user): void { var_dump($user->email); }
    public function dumpHelper(User $user): void { dump($user->email); }
    public function reportException(User $user): void { report(new \RuntimeException('Failed for ' . $user->email)); }
    public function throwException(User $user): void { throw new \RuntimeException('Failed for ' . $user->email); }
    public function httpPost(User $user): void { Http::post('https://crm.example.com', ['email' => $user->email]); }
    public function logContext(User $user): void { Log::withContext(['email' => $user->email]); }
    public function contextFacade(User $user): void { \Illuminate\Support\Facades\Context::add('email', $user->email); }
    public function wholeModel(User $user): void { Log::info('Login', $user->toArray()); }
    public function getAttr(User $user): void { Log::info('Login ' . (string) $user->getAttribute('email')); }
    public function traceArg(User $user): void { $this->send($user->email); }
    private function send(string $to): void { strlen($to); }
    public function okId(User $user): void { Log::info('Login', ['id' => $user->id]); }
    public function okHmac(User $user): void { Log::info('Login', ['h' => hash_hmac('sha256', $user->email, (string) config('app.key'))]); }
    public function okMask(User $user): void { Log::info('Login', ['e' => Pii::mask($user->email)]); }
    public function okEcho(User $user): void { echo e($user->email); }
    public function ddHelper(User $user): never { dd($user->email); }
}
