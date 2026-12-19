
@extends('main.layout.layout')

@section('content')

    @php
        $statuses = [
            'open' => 'باز',
            'answered' => 'پاسخ داده شده',
            'closed' => 'بسته شده',
            'waiting' => 'در انتظار',
            'cancelled' => 'لغو شده',
        ];

        $priorities = [
            'low' => 'کم',
            'medium' => 'متوسط',
            'high' => 'زیاد',
        ];
    @endphp

    <div style="max-width: 1050px; margin: 30px auto; padding: 0 15px; direction: rtl; color: #252b36;">

        <div style="background: #fff; border: 1px solid #e8ebf0; border-radius: 16px; padding: 25px; margin-bottom: 20px;">

            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">

                <div>
                    <h2 style="font-size: 19px; font-weight: 800; margin: 0;">
                        {{ $ticket->subject }}
                    </h2>

                    <div style="color: #8992a2; font-size: 13px; margin-top: 8px;">
                        شماره تیکت: #{{ $ticket->id }}
                    </div>
                </div>

                <span style="background: #e9f8ef; color: #159447; padding: 8px 15px; border-radius: 30px; font-size: 12px; font-weight: 700;">
                {{ $statuses[$ticket->status] ?? $ticket->status }}
            </span>

            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 20px; margin-top: 25px; padding-top: 20px; border-top: 1px solid #f0f1f4;">

                <div>
                    <div style="font-size: 12px; color: #9299a6; margin-bottom: 8px;">دپارتمان</div>
                    <strong style="font-size: 13px;">{{ $ticket->department?->name ?? '-' }}</strong>
                </div>

                <div>
                    <div style="font-size: 12px; color: #9299a6; margin-bottom: 8px;">اولویت</div>
                    <strong style="font-size: 13px;">{{ $priorities[$ticket->priority] ?? $ticket->priority }}</strong>
                </div>

                <div>
                    <div style="font-size: 12px; color: #9299a6; margin-bottom: 8px;">تاریخ ثبت</div>
                    <strong style="font-size: 13px;">{{ \Morilog\Jalali\Jalalian::fromDateTime($ticket->created_at)->format('Y-m-d H:i:s') }}</strong>
                </div>

            </div>
        </div>

        <div style="background: #fff; border: 1px solid #e8ebf0; border-radius: 16px; padding: 25px; margin-bottom: 20px;">

            <h3 style="font-size: 16px; font-weight: 800; margin: 0 0 25px;">
                <i class="fa-solid fa-comments" style="color: #3478db; margin-left: 7px;"></i>
                گفتگوهای تیکت
            </h3>

            @forelse($ticket->ticketMessages as $message)

                @php
                    $isCustomer = $message->user_id == auth()->id();
                @endphp

                <div style="display: flex; flex-direction: column; align-items: {{ $isCustomer ? 'flex-start' : 'flex-end' }}; margin-bottom: 25px;">

                    <div style="max-width: 85%; background: {{ $isCustomer ? '#f3f5f8' : '#eef5ff' }}; padding: 16px; border-radius: {{ $isCustomer ? '14px 14px 14px 3px' : '14px 14px 3px 14px' }};">

                        <div style="font-size: 13px; font-weight: 800; margin-bottom: 10px;">
                            {{ $isCustomer ? 'شما' : 'پشتیبانی سون‌شاپ' }}
                        </div>

                        <div style="font-size: 13px; line-height: 2; white-space: pre-line; overflow-wrap: anywhere;">
                            {{ $message->message }}
                        </div>

                        @if($message->ticketAttachments->isNotEmpty())
                            <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 15px;">

                                @foreach($message->ticketAttachments as $attachment)
                                    <a href="{{ asset('storage/'.$attachment->file_path) }}"
                                       target="_blank"
                                       style="display: inline-flex; align-items: center; gap: 8px; background: #fff; border: 1px solid #e5e9ef; border-radius: 9px; padding: 10px 12px; color: #52657e; font-size: 12px; text-decoration: none;">

                                        <i class="fa-solid fa-paperclip"></i>
                                        {{ $attachment->file_name }}
                                    </a>
                                @endforeach

                            </div>
                        @endif

                    </div>

                    <div style="font-size: 11px; color: #939baa; margin-top: 8px;">
                        {{ \Morilog\Jalali\Jalalian::fromDateTime($message->created_at)->format('Y-m-d H:i:s') }}
                    </div>

                </div>

            @empty
                <div style="text-align: center; color: #9aa1ad; padding: 25px; font-size: 13px;">
                    هنوز پیامی برای این تیکت ثبت نشده است.
                </div>
            @endforelse

        </div>

        <form style="background-color: rgba(187,179,186,0.7);border-radius: 10px" action="{{ route('ticket.reply',['lang' => app()->getLocale(),'ticket' => $ticket->id]) }}" method="POST" enctype="multipart/form-data">
            @csrf


            <div style="display:flex; justify-content:space-between; align-items:center; padding:20px; border-bottom:1px solid #eee;">

                <h3 style="font-size:18px; font-weight:700; margin:0; color:#222;">
                    <i class="bi bi-ticket-detailed" style="color:#2563eb;"></i>
                    ثبت پیام جدید
                </h3>

            </div>

            <div style="padding:22px;">
                <div>

                    <label style="display:block; font-size:14px; font-weight:600; margin-bottom:9px;">
                        متن پیام
                    </label>

                    <textarea name="message"
                              rows="5"
                              placeholder="توضیحات درخواست خود را بنویسید..."
                              required
                              style="width:100%; box-sizing:border-box; border:1px solid #ddd; border-radius:8px; padding:12px; font-size:13px; resize:vertical;">{{ old('message') }}</textarea>

                </div>

                <div>

                    <label style="display:block; font-size:14px; font-weight:600; margin-bottom:9px;">
                        انتخاب فایل<span style="color: red">(jpg,png)</span>
                    </label>

                    <input name="image"
                           type="file"
                           style="width:100%; cursor: pointer; box-sizing:border-box; border:1px solid #ddd; border-radius:8px; padding:12px; font-size:13px; resize:vertical;">{{ old('message') }}

                </div>

            </div>

            <div style="display:flex; justify-content:flex-start; flex-wrap:wrap; gap:10px; padding:18px 22px; border-top:1px solid #eee;">
                <button type="submit"
                        style="border:0; background:#2563eb; color:#fff; padding:11px 25px; border-radius:8px; cursor:pointer; font-size:13px;">
                    <i class="bi bi-send"></i>
                    ثبت پیام جدید
                </button>

            </div>

        </form>

        <br>
        <div style="background: #fff; border: 1px solid #e8ebf0; border-radius: 16px; padding: 25px; margin-bottom: 20px;">

            <h3 style="font-size: 16px; font-weight: 800; margin: 0 0 20px;">
                <i class="fa-solid fa-clock-rotate-left" style="color: #3478db; margin-left: 7px;"></i>
                تاریخچه تغییر وضعیت
            </h3>

            @forelse($ticket->ticketHistories as $history)

                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; padding: 14px 0; border-bottom: 1px solid #f0f1f4;">

                    <div style="font-size: 13px;">
                    <span style="color: #8992a2;">
                        {{ $statuses[$history->old_status] ?? $history->old_status ?? 'ایجاد تیکت' }}
                    </span>

                        <i class="fa-solid fa-arrow-left" style="font-size: 11px; color: #a0a7b3; margin: 0 10px;"></i>

                        <strong>
                            {{ $statuses[$history->new_status] ?? $history->new_status }}
                        </strong>
                    </div>

                    <span style="font-size: 11px; color: #9299a6;">
                    {{ \Morilog\Jalali\Jalalian::fromDateTime($history->created_at)->format('Y-m-d H:i:s') }}
                </span>

                </div>

            @empty
                <div style="text-align: center; color: #9aa1ad; padding: 20px; font-size: 13px;">
                    تاریخچه‌ای ثبت نشده است.
                </div>
            @endforelse

        </div>

        <a href="{{ route('ticket.show',['lang' => app()->getLocale()]) }}"
           style="display: inline-block; padding: 11px 20px; border-radius: 9px; background: #f0f3f7; color: #46546a; text-decoration: none; font-size: 13px; font-weight: 700;">

            <i class="fa-solid fa-arrow-right" style="margin-left: 6px;"></i>
            بازگشت
        </a>

    </div>

@endsection
