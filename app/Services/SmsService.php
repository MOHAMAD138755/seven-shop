<?php

namespace App\Services;

use Kavenegar\Exceptions\ApiException;
use Kavenegar\Exceptions\HttpException;
use Kavenegar\KavenegarApi;

class SmsService
{
    public function sendSms(string $receptor, string $message): void
    {
        $sender = (string)config('services.kavenegar.sender');
        $smsApiKey = new KavenegarApi(config('services.kavenegar.api_key'));
        $smsApiKey->send($sender,$receptor, $message);
    }
}
