
@extends('main.layout.layout')

@section('content')

    <div dir="rtl" style="width:100%; max-width:1200px; margin:0 auto; padding:30px 15px; box-sizing:border-box; font-family:inherit;">

        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px; margin-bottom:25px;">

            <div style="text-align:right;">
                <h2 style="font-size:23px; font-weight:700; margin:0 0 8px; color:#222;">
                    تیکت‌های من
                </h2>

                <p style="font-size:14px; color:#777; margin:0;">
                    مدیریت درخواست‌های پشتیبانی
                </p>
            </div>

            <button type="button"
                    onclick="openTicketModal()"
                    style="background:#2563eb; color:#fff; border:0; border-radius:9px; padding:12px 22px; font-size:14px; font-weight:600; cursor:pointer; display:inline-flex; align-items:center; justify-content:center; gap:8px;">
                <span style="font-size:19px;">+</span>
                ثبت تیکت جدید
            </button>

        </div>

        <div style="width:100%; background:#fff; border-radius:14px; box-shadow:0 3px 18px rgba(0,0,0,0.06); padding:20px; box-sizing:border-box;">

            <div style="width:100%; overflow-x:auto;">

                <table style="width:100%; min-width:750px; border-collapse:collapse; text-align:center; font-size:13px;">

                    <thead>
                    <tr style="background:#f5f7fb; color:#555;">
                        <th style="padding:16px 10px; font-weight:600;">شناسه</th>
                        <th style="padding:16px 10px; font-weight:600;">موضوع</th>
                        <th style="padding:16px 10px; font-weight:600;">دپارتمان</th>
                        <th style="padding:16px 10px; font-weight:600;">اولویت</th>
                        <th style="padding:16px 10px; font-weight:600;">وضعیت</th>
                        <th style="padding:16px 10px; font-weight:600;">بازدید</th>
                        <th style="padding:16px 10px; font-weight:600;">تاریخ ثبت</th>
                        <th style="padding:16px 10px; font-weight:600;">عملیات</th>
                    </tr>
                    </thead>

                    <tbody>

                    @forelse($tickets as $ticket)

                        <tr style="border-bottom:1px solid #eee; color:#444;">

                            <td style="padding:16px 10px; color:#888;">
                                #{{ $ticket->id }}
                            </td>

                            <td style="padding:16px 10px; font-weight:600;">
                                {{ $ticket->subject }}

                                @if($ticket->ticketMessages->contains(fn($message) => $message->ticketAttachments->isNotEmpty()))
                                    <span style="color: #0d6efd; margin-right: 5px;" title="دارای فایل پیوست">
                                    <i class="fa-solid fa-paperclip"></i>
                                    </span>
                                @endif

                            </td>

                            <td style="padding:16px 10px;">
                                {{ $ticket->department?->name ?? '---' }}
                            </td>

                            <td style="padding:16px 10px;">

                                @php
                                    $priorities = [
                                        'low' => ['کم', '#15803d', '#dcfce7'],
                                        'medium' => ['متوسط', '#b45309', '#fef3c7'],
                                        'high' => ['زیاد', '#dc2626', '#fee2e2']
                                    ];

                                    $priority = $priorities[$ticket->priority] ?? [$ticket->priority, '#555', '#eee'];
                                @endphp

                                <span style="display:inline-block; padding:6px 13px; border-radius:20px; color:{{ $priority[1] }}; background:{{ $priority[2] }}; font-size:12px;">
                                    {{ $priority[0] }}
                                </span>

                            </td>

                            <td style="padding:16px 10px;">

                                @php
                                    $statuses = [
                                        'open' => ['باز', '#2563eb', '#dbeafe'],
                                        'answered' => ['پاسخ داده شده', '#15803d', '#dcfce7'],
                                        'closed' => ['بسته شده', '#666', '#eee'],
                                        'waiting' => ['لغو شده', '#dc2626', '#fee2e2']
                                    ];

                                    $status = $statuses[$ticket->status] ?? [$ticket->status, '#555', '#eee'];
                                @endphp

                                <span style="display:inline-block; padding:6px 13px; border-radius:20px; color:{{ $status[1] }}; background:{{ $status[2] }}; font-size:12px;">
                                    {{ $status[0] }}
                                </span>

                            </td>


                            <td style="padding:16px 10px;">

                                @php
                                    $assigned_to = $ticket->assigned_to ? [' دیده شده','green','white'] : [' دیده نشده','red','white'];
                                @endphp

                                <span style="display:inline-block; padding:6px 13px; border-radius:20px; color:{{ $assigned_to[1] }}; background:{{ $assigned_to[2] }}; font-size:12px;">
                                    {{ $assigned_to[0] }}
                                </span>

                            </td>

                            <td style="padding:16px 10px; color:#777;">
                                {{ \Morilog\Jalali\Jalalian::fromDateTime($ticket->created_at)->format('Y-m-d H:i:s') }}
                            </td>

                            <td style="padding:16px 10px;">

                                <div style="display:flex; align-items:center; justify-content:center; gap:7px;">

                                    <a href="{{ route('ticket.details',['lang' => app()->getLocale(),'ticket' => $ticket->id]) }}"
                                       title="مشاهده جزئیات"
                                       style="width:34px; height:34px; display:flex; align-items:center; justify-content:center; border:1px solid #2563eb; color:#2563eb; border-radius:7px; text-decoration:none;">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>

                                    @if(in_array($ticket->status, ['open', 'waiting']))

                                        <form action="{{ route('ticket.cancel',['lang' => app()->getLocale(),'ticket' => $ticket->id]) }}" method="post"
                                              onsubmit="return confirm('آیا از لغو این تیکت مطمئن هستید؟')">
                                            @csrf
                                            @method('PUT')

                                            <button type="submit"
                                                    title="لغو تیکت"
                                                    style="width:34px; height:34px; border:1px solid #dc2626; color:#dc2626; background:#fff; border-radius:7px; cursor:pointer;">
                                                <i class="fa-solid fa-circle-xmark"></i>
                                            </button>
                                        </form>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" style="padding:50px 15px; text-align:center; color:#888;">

                                <div style="font-size:45px; margin-bottom:12px;">
                                    <i class="bi bi-ticket-perforated"></i>
                                </div>

                                <p style="font-weight:600; margin:0 0 8px;">
                                    هنوز هیچ تیکتی ثبت نکرده‌اید.
                                </p>

                                <span style="font-size:12px;">
                                    برای ارسال درخواست پشتیبانی، روی دکمه ثبت تیکت جدید کلیک کنید.
                                </span>

                            </td>
                        </tr>

                    @endforelse

                    </tbody>
                </table>

            </div>
                <div style="display:flex; justify-content:center; margin-top:25px;">
                    {{ $tickets->links() }}
                </div>
        </div>
    </div>

    <div id="addTicketModal"
         onclick="if(event.target === this) closeTicketModal()"
         style="display:none; position:fixed; inset:0; width:100%; height:100%; background:rgba(0,0,0,0.55); z-index:99999; align-items:center; justify-content:center; padding:15px; box-sizing:border-box;">

        <div style="background:#fff; width:100%; max-width:650px; max-height:90vh; overflow-y:auto; border-radius:15px; box-shadow:0 10px 40px rgba(0,0,0,0.2);">

            <form action="{{ route('ticket.create',['lang' => app()->getLocale()]) }}" method="POST" enctype="multipart/form-data">
                @csrf


                <div style="display:flex; justify-content:space-between; align-items:center; padding:20px; border-bottom:1px solid #eee;">

                    <h3 style="font-size:18px; font-weight:700; margin:0; color:#222;">
                        <i class="bi bi-ticket-detailed" style="color:#2563eb;"></i>
                        ثبت تیکت جدید
                    </h3>

                    <button type="button"
                            onclick="closeTicketModal()"
                            style="border:0; background:#f3f4f6; color:#555; width:32px; height:32px; border-radius:7px; cursor:pointer; font-size:20px;">
                        ×
                    </button>

                </div>

                <div style="padding:22px;">

                    <div style="margin-bottom:18px;">

                        <label style="display:block; font-size:14px; font-weight:600; margin-bottom:9px;">
                            موضوع تیکت
                        </label>

                        <input type="text"
                               name="subject"
                               value="{{ old('subject') }}"
                               placeholder="موضوع درخواست خود را وارد کنید"
                               required
                               style="width:100%; box-sizing:border-box; border:1px solid #ddd; border-radius:8px; padding:12px; font-size:13px; outline:none;">

                    </div>

                    <div style="display:flex; flex-wrap:wrap; gap:15px; margin-bottom:18px;">

                        <div style="flex:1 1 220px;">

                            <label style="display:block; font-size:14px; font-weight:600; margin-bottom:9px;">
                                دپارتمان
                            </label>

                            <select name="department_id"
                                    required
                                    style="width:100%; box-sizing:border-box; border:1px solid #ddd; border-radius:8px; padding:12px; font-size:13px; background:#fff;">

                                <option value="">انتخاب دپارتمان</option>

                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}"
                                        @selected(old('department_id') == $department->id)>
                                        {{ $department->name }}
                                    </option>
                                @endforeach

                            </select>

                        </div>

                        <div style="flex:1 1 220px;">

                            <label style="display:block; font-size:14px; font-weight:600; margin-bottom:9px;">
                                اولویت
                            </label>

                            <select name="priority"
                                    required
                                    style="width:100%; box-sizing:border-box; border:1px solid #ddd; border-radius:8px; padding:12px; font-size:13px; background:#fff;">

                                <option value="low" @selected(old('priority') == 'low')>کم</option>
                                <option value="medium" @selected(old('priority', 'medium') == 'medium')>متوسط</option>
                                <option value="high" @selected(old('priority') == 'high')>زیاد</option>

                            </select>

                        </div>

                    </div>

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

                    <button type="button"
                            onclick="closeTicketModal()"
                            style="border:0; background:#f1f1f1; color:#555; padding:11px 22px; border-radius:8px; cursor:pointer; font-size:13px;">
                        انصراف
                    </button>

                    <button type="submit"
                            style="border:0; background:#2563eb; color:#fff; padding:11px 25px; border-radius:8px; cursor:pointer; font-size:13px;">
                        <i class="bi bi-send"></i>
                        ثبت تیکت
                    </button>

                </div>

            </form>

        </div>
    </div>

    <script>
        function openTicketModal() {
            const modal = document.getElementById('addTicketModal');
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closeTicketModal() {
            const modal = document.getElementById('addTicketModal');
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeTicketModal();
            }
        });
    </script>

@endsection
