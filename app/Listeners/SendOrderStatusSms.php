<?php

namespace App\Listeners;

use App\Events\OrderStatusChanged;
use App\Services\SmsService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendOrderStatusSms
{
    /**
     * Create the event listener.
     */
    public function __construct(protected SmsService $smsService)
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(OrderStatusChanged $event): void
    {
//        $message = 'وضعیت خرید شما به ' . $event->order->status
//            . 'تغییر کرد'
//            . 'با تشکر از شما فروشگاه اینترنتی سون شاپ';
//
//        $this->smsService->sendSms($event->order->phone_number,$message);
    }
}
