<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\CouponUsage;
use Illuminate\View\View;

class CouponUsageController extends Controller
{
    public function show(): View
    {
        $couponUsages = CouponUsage::with('coupon','user','order.items.product')->paginate(10);
        return view('DashboardAdmin.coupon-usages.coupon-usages',compact('couponUsages'));
    }
}
