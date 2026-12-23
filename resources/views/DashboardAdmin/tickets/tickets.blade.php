@extends('DashboardAdmin.layout.layout')

<style>

    .select-style {
        width: 130px;
        height: 35px;
        text-align: center;
        font-weight: bolder;
        cursor: pointer;
        background-color: #b6b6b6;
        border-radius: 5px;
    }

    .inline-form form {
        margin-left: 10px;
    }

    .products-page {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }


    .stat-info span {
        display: block;
        color: #64748b;
        font-size: 13px;
        margin-bottom: 6px;
    }

    .stat-info strong {
        color: #0f172a;
        font-size: 26px;
        font-weight: 800;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        padding: 24px;
        background: #fff;
        border-radius: 22px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
    }

    .page-header h1 {
        margin: 0;
        font-size: 28px;
        font-weight: 800;
        color: #0f172a;
    }

    .page-header p {
        margin: 6px 0 0;
        color: #64748b;
        font-size: 14px;
    }

    .products-grid {
        display: grid;
        grid-template-columns: 1.6fr 1fr;
        gap: 24px;
    }

    .card {
        background: #fff;
        border-radius: 22px;
        padding: 22px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
        gap: 16px;
    }

    .card-header h2 {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
        color: #0f172a;
    }

    .search-box i {
        color: #94a3b8;
    }

    .search-box input {
        border: none;
        outline: none;
        background: transparent;
        width: 100%;
        font-size: 14px;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .products-table {
        width: 100%;
        border-collapse: collapse;
    }

    .products-table th,
    .products-table td {
        padding: 16px 12px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
        font-size: 14px;
        white-space: nowrap;
    }

    .products-table th {
        color: #64748b;
        font-weight: 600;
        background: #f8fafc;
    }

    .product-info img {
        width: 54px;
        height: 54px;
        border-radius: 16px;
        object-fit: cover;
        background: #f1f5f9;
    }

    .product-info strong {
        display: block;
        color: #0f172a;
        font-weight: 700;
    }

    .product-info span {
        color: #64748b;
        font-size: 12px;
    }

    .icon-btn {
        width: 36px;
        height: 36px;
        border: none;
        border-radius: 12px;
        cursor: pointer;
        transition: 0.3s ease;
    }

    .delete-btn {
        background: #fee2e2;
        color: #ef4444;
    }

    .icon-btn:hover {
        transform: translateY(-2px);
    }

    .form-group label {
        font-size: 13px;
        font-weight: 600;
        color: #334155;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 14px;
        outline: none;
        font-size: 14px;
        background: #fff;
        transition: 0.3s ease;
        resize: vertical;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
    }

    .btn {
        padding: 12px 18px;
        border: none;
        border-radius: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s ease;
    }

    .btn-primary {
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: #fff;
    }

    .btn:hover {
        transform: translateY(-2px);
    }

    @media (max-width: 1100px) {

        .products-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .page-header,
        .card-header,
        #order-details {

            width: 90%;
            max-width: 500px;
            padding: 0;
            border: none;
            border-radius: 16px;
            margin: auto;
            max-height: 85%;
            overflow-y: auto;
            background-color: #ffffff;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1),
            0 10px 10px -5px rgba(0, 0, 0, 0.04);


            transition: opacity 0.3s ease, transform 0.3s ease, display 0.3s;
            opacity: 0;
            transform: scale(0.95);
        }


        #order-details:popover-open {
            opacity: 1;
            transform: scale(1);
        }


        #order-details::backdrop {
            background-color: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(4px);
        }

        #order-details h2 {
            margin: 0;
            padding: 20px;
            font-size: 1.25rem;
            color: #1f2937;
            border-bottom: 1px solid #f3f4f6;
            text-align: right;
        }

        #order-details h4 {
            margin: 0;
            padding: 20px;
            color: #00ff15;
            border-bottom: 1px solid #f3f4f6;
            text-align: right;
        }


        .order-content {
            padding: 20px;
            direction: rtl;
            text-align: right;
            color: #4b5563;
        }
    }
</style>

@section('title', 'Tickets Management')

@section('content')
    <div class="products-page">

        <div class="page-header">
            <div>
                <h1>مدیریت تیکت ها</h1>
                <p>ادمین وبسایت میتواند تیکت ها را مدیریت کند</p>
            </div>
        </div>
        <div class="products-grid">
            <div class="card products-card">
                <div class="card-header">
                    <h2>همه تیکت ها</h2>
                </div>

                <div class="table-responsive">
                    <table class="products-table">
                        <thead>
                        <tr>
                            <th>نام کاربر</th>
                            <th>به پشتیبان</th>
                            <th>پاسخ</th>
                            <th>عنوان</th>
                            <th>وضعیت</th>
                            <th>اولویت</th>
                            <th>زمان گذاشته شدن</th>
                            <th>مشاهده گفت و گو</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($tickets as $ticket)

                            <tr style="overflow-x: auto">

                                <td>
                                    <span>{{ $ticket->user->name  }}</span>
                                </td>

                                <td>
                                    <span>{{ $ticket->department->name }}</span>
                                </td>

                                <td>
                                    @php
                                        $assignedTo = $ticket->assignedTo ? ['دیده شده توسط: ',$ticket->assignedTo->name,'green'] : ['دیده نشده','(خالی)','red']
                                    @endphp
                                    <span
                                        style="color: {{ $assignedTo[2] }}">{{ $assignedTo[0] . $assignedTo[1] }}</span>
                                </td>
                                <td>
                                    <span>{{ $ticket->subject }}
                                        @if($ticket->ticketMessages->contains(fn($message) => $message->ticketAttachments->isNotEmpty()))
                                            <span style="color: #0d6efd; margin-right: 5px;"
                                                  title="دارای فایل پیوست">
                                                    <i class="fa-solid fa-paperclip"></i>
                                            </span>
                                        @endif
                                    </span>
                                </td>
                                <td>

                                    @php
                                        $priorities = [
                                            'low' => ['کم', '#15803d', '#dcfce7'],
                                            'medium' => ['متوسط', '#b45309', '#fef3c7'],
                                            'high' => ['زیاد', '#dc2626', '#fee2e2']
                                        ];

                                       $priority = $priorities[$ticket->priority] ?? [$ticket->priority, '#555', '#eee'];

                                        $statuses = [
                                        'open' => ['باز', '#2563eb', '#dbeafe'],
                                        'answered' => ['پاسخ داده شده', '#15803d', '#dcfce7'],
                                        'closed' => ['بسته شده', '#666', '#eee'],
                                        'waiting' => ['لغو شده', '#dc2626', '#fee2e2']
                                    ];

                                    $status = $statuses[$ticket->status] ?? [$ticket->status, '#555', '#eee'];
                                    @endphp
                                    <form
                                        action="{{ route('Dashboard.UpdateTicketStatus',['lang' => app()->getLocale(),'ticket' => $ticket->id]) }}"
                                        method="post">
                                        @csrf @method('PUT')
                                        <select name="status" class="select-style">
                                            <option value="open" {{ $ticket->status == 'open' ? 'selected' : ''}}>
                                                باز
                                            </option>
                                            <option value="closed" {{ $ticket->status == 'closed' ? 'selected' : ''}}>
                                                بسته شده
                                            </option>
                                            <option
                                                value="answered" {{ $ticket->status == 'answered' ? 'selected' : ''}}>
                                                پاسخ داده شده
                                            </option>
                                            <option
                                                value="waiting" {{ $ticket->status == 'waiting' ? 'selected' : ''}}>
                                                لغو شده
                                        </select>
                                        <br>
                                        <button type="submit" class="btn btn-primary" style="margin-top: 10px">تغییر
                                            وضعیت
                                        </button>
                                    </form>
                                    <br>
                                </td>
                                <td><span
                                        style="color: {{ $priority[1] }};background-color: {{ $priority[2] }}">{{ $priority[0] }}</span>
                                </td>
                                <td>
                                    <p>{{ \Morilog\Jalali\Jalalian::fromDateTime($ticket->created_at)->format('Y-m-d H:i:s') }}</p>
                                </td>

                                <td style="text-align: center;">
                                    <button popovertarget="order-details-{{ $ticket->id }}" type="button"
                                            class="icon-btn delete-btn"
                                            style="cursor: pointer;">
                                        <i class="fas fa-eye"></i>
                                    </button>

                                    <div id="order-details-{{ $ticket->id }}" class="modal" popover
                                         ontoggle="if (event.newState === 'open') markTicketRead({{ $ticket->id }})"
                                         style="
                                        width: min(600px, 90vw);
                                        max-height: 80vh;
                                        overflow-y: auto;
                                        box-sizing: border-box;
                                        border: none;
                                        border-radius: 16px;
                                        padding: 25px;
                                        margin: auto;
                                        background: #fff;
                                        color: #334155;
                                        box-shadow: 0 20px 60px rgba(0,0,0,0.2);
                                     ">

                                        <h2 style="
                                        text-align: center;
                                        font-size: 22px;
                                        color: #1e293b;
                                        margin: 0 0 25px;
                                        padding-bottom: 15px;
                                        border-bottom: 1px solid #e2e8f0;
                                    ">جزئیات تیکت</h2>

                                        <h2 style="
                                        text-align: center;
                                        font-size: 16px;
                                        color: #334155;
                                        margin: 15px 0;
                                    ">
                                            {{ $ticket->user->name }}
                                            <strong style="color: #64748b; font-size: 14px;">:کاربر</strong>
                                        </h2>

                                        <h4 style="
                                        text-align: center;
                                        font-size: 14px;
                                        color: #64748b;
                                        margin: 15px 0 25px;
                                    ">
                                            <strong> وضعیت: {{ $status[0] }} </strong>
                                        </h4>

                                        @foreach($ticket->ticketMessages as $message)

                                            <div class="order-content"
                                                 style="
                                                background: #f8fafc;
                                                border: 1px solid #e2e8f0;
                                                border-radius: 12px;
                                                padding: 15px;
                                                margin: 12px 0;
                                                text-align: right;
                                             ">

                                                @php
                                                    $admin = $message->user_id == auth()->id();
                                                @endphp
                                                <strong style="color: #2563eb; margin-left: 6px;">
                                                    {{ $admin ? $message->user->name.':نام پشتیبان' :  'کاربر' }}
                                                </strong>
                                                <p style="
                                                margin: 0 0 10px;
                                                line-height: 2;
                                                font-size: 14px;
                                                color: #334155;
                                            ">
                                                    {{ $message->message }}
                                                </p>

                                                @if($message->ticketAttachments->isNotEmpty())
                                                    <div
                                                        style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 15px;">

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

                                                <p style="
                                                    font-size: 12px;
                                                    color: #94a3b8;
                                                    margin: 10px 0 0;
                                                    text-align: left;
                                                ">
                                                    {{ \Morilog\Jalali\Jalalian::fromDateTime($message->created_at) }}
                                                </p>
                                            </div>

                                        @endforeach
                                        @if(in_array($ticket->status, ['open', 'answered']))

                                            <form action="{{ route('Dashboard.ReplyTicket',['lang' => app()->getLocale(),'ticket' => $ticket->id]) }}" method="POST" enctype="multipart/form-data">
                                                @csrf


                                                <div style="display:flex; justify-content:center; align-items:center; padding:20px; border-bottom:1px solid #eee;">

                                                    <h3 style="font-size:18px; font-weight:700; margin:0; color:#222;">
                                                        <i class="bi bi-ticket-detailed" style="color:#2563eb;"></i>
                                                        فرم پاسخ دادن
                                                    </h3>

                                                </div>

                                                <div style="padding:22px;">

                                                    <div>

                                                        <label style="display:block; font-size:14px; font-weight:600; margin-bottom:9px;">
                                                            متن پیام
                                                        </label>

                                                        <textarea name="message"
                                                                  rows="5"
                                                                  placeholder="پیام خود را بنویسید..."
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

                                                <div style="display:flex; justify-content:flex-start; flex-wrap:wrap; gap:10px; padding:18px 22px;">

                                                    <button type="submit"
                                                            style="width:100%;border:0;margin: 0 auto; background:#2563eb; color:#fff; padding:11px 25px; border-radius:8px; cursor:pointer; font-size:13px;">
                                                        <i class="bi bi-send"></i>
                                                        ثبت تیکت
                                                    </button>

                                                </div>

                                            </form>

                                        @else
                                            <p style="font-size: 18px;color: red">امکان ارسال پیام برای تیکت های بسته شده و لغو شده وجود ندارد</p>
                                        @endif

                                        @forelse($ticket->ticketHistories as $history)

                                            <div
                                                style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; padding: 14px 0; border-bottom: 1px solid #f0f1f4;">

                                                <div style="font-size: 13px;">
                                                <span style="color: #8992a2;">
                                                    {{ $statuses[$history->old_status][0] ?? $history->old_status ?? 'ایجاد تیکت' }}
                                                </span>

                                                    <i class="fa-solid fa-arrow-left"
                                                       style="font-size: 11px; color: #a0a7b3; margin: 0 10px;"></i>

                                                    <strong>
                                                        {{ $statuses[$history->new_status][0] ?? $history->new_status ?? '' }}
                                                    </strong>
                                                </div>

                                                <span style="font-size: 11px; color: #9299a6;">
                                                    {{ \Morilog\Jalali\Jalalian::fromDateTime($history->created_at)->format('Y-m-d H:i:s') }}
                                                </span>

                                            </div>

                                        @empty
                                            <div
                                                style="text-align: center; color: #9aa1ad; padding: 20px; font-size: 13px;">
                                                تاریخچه‌ای ثبت نشده است.
                                            </div>
                                        @endforelse

                                        <div style="
                                        padding: 15px 0 0;
                                        margin-top: 20px;
                                        text-align: center;
                                    ">
                                            <button
                                                onclick="document.getElementById('order-details-{{ $ticket->id }}').hidePopover()"
                                                style="
                                                    padding: 9px 28px;
                                                    border-radius: 8px;
                                                    border: none;
                                                    background: #f1f5f9;
                                                    color: #334155;
                                                    cursor: pointer;
                                                    font-size: 14px;
                                                    transition: 0.2s;
                                                ">
                                                بستن
                                            </button>
                                        </div>
                                    </div>
                                </td>

                                @empty
                                    <p style="text-align: center;color: red"> تیکتی یافت نشد</p>
                        @endforelse
                        {{ $tickets->links() }}
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
        <script type="text/javascript">
            const markTicketRead = (ticketId) => {
                fetch(`/{{ app()->getLocale() }}/Dashboard/tickets/read/${ticketId}`, {
                    method: 'PUT',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    }
                })
            }
        </script>
@endsection
