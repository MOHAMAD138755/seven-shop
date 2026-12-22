@extends('DashboardAdmin.layout.layout')

<style>
    .users-page {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        padding: 24px;
        background: #fff;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
    }

    .page-header h1 {
        margin: 0;
        font-size: 28px;
        font-weight: 700;
        color: #0f172a;
    }

    .page-header p {
        margin: 6px 0 0;
        color: #64748b;
        font-size: 14px;
    }

    .users-grid {
        display: grid;
        grid-template-columns: 1.6fr 1fr;
        gap: 24px;
    }

    .card {
        background: #fff;
        border-radius: 20px;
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

    .users-table {
        width: 100%;
        border-collapse: collapse;
    }

    .users-table th,
    .users-table td {
        padding: 16px 12px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
        font-size: 14px;
    }

    .users-table th {
        color: #64748b;
        font-weight: 600;
        background: #f8fafc;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .user-info img {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        object-fit: cover;
    }

    .user-info strong {
        display: block;
        color: #0f172a;
        font-weight: 600;
    }

    .user-info span {
        color: #64748b;
        font-size: 12px;
    }

    .form-group label {
        font-size: 13px;
        font-weight: 600;
        color: #334155;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 14px;
        outline: none;
        font-size: 14px;
        background: #fff;
        transition: 0.3s ease;
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
    }

    @media (max-width: 1024px) {
        .users-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .page-header,
        .card-header,
    }
</style>


@section('title', 'Coupon Management')

@section('content')
    <div class="users-page">

        <div class="page-header">
            <div>
                <h1>کوپن های استفاده شده</h1>
                <p>ادمین وبسایت میتواند کوپن های استفاده شده رو مدیریت کند.</p>
            </div>
        </div>

        <div class="users-grid">
            <!-- Users List -->
            <div class="card users-card">
                <div class="card-header">
                    <h2>همه کوپن های استفاده شده توسط مشتریان</h2>
                </div>

                <div class="table-responsive">
                    <table class="users-table">
                        <thead>
                        <tr>
                            <th>کد کوپن</th>
                            <th>نام کاربر</th>
                            <th>ایمیل کاربر</th>
                            <th>نام محصولات خریداری شده</th>
                            <th> قیمت کل خرید کاربر بعد از تخفیف</th>
                            <th>مقدار تخفیف خورده</th>
                            <th>تاریخ ثبت سفارش</th>
                            <th>تاریخ ویرایش سفارش</th>
                        </tr>
                        </thead>
                        <tbody>

                        @forelse($couponUsages as $couponUsage)

                            <tr>
                                <td>
                                    <div class="user-info">
                                        <div>
                                            <strong>{{ $couponUsage->coupon->code }}</strong>
                                        </div>
                                    </div>
                                </td>
                                <td><span>{{ $couponUsage->user->name }}</span></td>
                                <td><span>{{ $couponUsage->user->email }}</span></td>
                                <td><span>@foreach($couponUsage->order->items as $item)
                                             نام:    {{ $item->product?->name ?? 'محصول حذف شده' }} - تعداد:  {{ $item?->quantity ?? '' }}
                                        @endforeach</span></td>
                                <td>{{ $settings['currency'] == 'toman' ? 'تومان' : 'ریال' }}{{ $settings['currency'] == 'toman' ? number_format($couponUsage->order->total_price / 10) : number_format($couponUsage->order->total_price)}}</td>
                                <td>{{ $settings['currency'] == 'toman' ? 'تومان' : 'ریال' }}{{ $settings['currency'] == 'toman' ? number_format($couponUsage->discount_amount / 10) : number_format($couponUsage->discount_amount)}}</td>
                                <td>
                                    <span>{{ $couponUsage->order->created_at ? \Morilog\Jalali\Jalalian::fromDateTime($couponUsage->order->created_at)->format('Y-m-d') : 'وجود ندارد' }}</span>
                                </td>
                                <td>
                                    <span>{{  $couponUsage->order->updated_at ? \Morilog\Jalali\Jalalian::fromDateTime($couponUsage->order->updated_at)->format('Y-m-d') : 'وجود ندارد' }}</span>
                                </td>

                            </tr>
                            {{ $couponUsages->links() }}
                        @empty
                            <td><p style="text-align: center;color: red">کوپن یافت نشد</p></td>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
        <script type="text/javascript">
            let type = document.getElementById('coupon_types')
            let value = document.getElementById('coupon_value')

            function ChangeStatus() {
                if (type.value == 'percent') {
                    value.innerHTML = '(مقدار بر اساس درصد)'
                } else if (type.value == 'fixed') {
                    value.innerHTML = '(مقدار بر اساس ریال)'
                }
            }

            type.addEventListener('change', ChangeStatus)

            ChangeStatus()

        </script>
    @include('Errors.error')
@endsection
