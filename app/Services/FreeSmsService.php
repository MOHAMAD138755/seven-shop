<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class FreeSmsService
{
    public function sendSms(int $receptor,string $message)
    {
         return Http::timeout(20)->get(
            config('services.freesms.url'),
            [
                'method' => 'sendsms',
                'format' => 'json',
                'from' => config('services.freesms.sender'),
                'to' => $receptor,
                'text' => $message,
                'type' => 0,
                'username' => config('services.freesms.username'),
                'password' => config('services.freesms.password'),
            ]
        );
    }
}
