<?php

namespace App\Listeners;

use App\Events\OrderStatusChanged;
use App\Services\FreeSmsService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendOrderStatusFreeSms implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    public $smsService;

    public function __construct(FreeSmsService $smsService)
    {
        $this->smsService = $smsService;
    }

    /**
     * Handle the event.
     */
    public function handle(OrderStatusChanged $event): void
    {
        $statuses = [
            'pending' => 'در انتظار پرداخت',
            'processing' => 'در حال پردازش',
            'delivered' => 'تکمیل شده',
            'shipped' => 'ارسال شده',
            'cancelled' => 'لغو شده',
            'paid' => 'پرداخت شده',
        ];

        $statusFa = $statuses[$event->order->status] ?? $event->order->status;

        $message = "🌟 سون‌شاپ | اطلاع‌رسانی سفارش 🌟

سلام مشتری عزیز 💚

        📦 سفارش شما به‌روزرسانی شد.

        🔔 وضعیت جدید سفارش:
        ✨ {$statusFa} ✨

        از اینکه سون‌شاپ رو برای خرید انتخاب کردید،
از شما سپاسگزاریم. 💚

🛍️ فروشگاه اینترنتی سون‌شاپ
همیشه همراه شما ❤️        ";

        $this->smsService->sendSms($event->order->phone_number, $message);
    }
}
