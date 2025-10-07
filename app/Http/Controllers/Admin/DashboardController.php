<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard with key business metrics and analytics.
     *
     * This method aggregates various performance indicators for the dashboard view,
     * including order statistics, payments, customer registrations, and year-over-year
     * and month-over-month comparisons.
     *
     * Metrics included:
     * - Total Orders
     * - Total Payments
     * - Today's Payments
     * - Total Customers
     * - Latest Orders (last 5)
     * - Monthly Sales (for current year)
     * - Sales Growth Percentage (YoY)
     * - Conversion Rate (paid orders / total orders)
     * - Monthly Sales Growth (MoM)
     * - Customer Registration Growth (MoM)
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index()
    {
        $data['title'] = 'Dashboard';

        $total_payments = Order::where('is_paid', true);

        $data['total_orders'] = Order::count();

        $data['total_payments'] = $total_payments->sum('total');

        $data['today_payments'] = $total_payments->whereDate('paid_at', Carbon::today())->sum('total');

        $data['total_customers'] = User::getClient()->count();

        $data['latest_orders'] = Order::orderBy('id', 'DESC')->limit(5)->get();

        $salesData = [];

        for ($i = 1; $i <= 12; $i++) {
            $total = Order::whereMonth('created_at', $i)
                        ->whereYear('created_at', date('Y'))
                        ->sum('total');
            $salesData[] = $total;
        }

        $data['salesData'] = $salesData;

        $currentYearSales = Order::whereYear('created_at', date('Y'))->sum('total');
        $lastYearSales = Order::whereYear('created_at', date('Y', strtotime('-1 year')))->sum('total');

        $data['changePercent'] = $lastYearSales > 0
            ? (($currentYearSales - $lastYearSales) / $lastYearSales) * 100
            : 0;

        $totalOrders = Order::count();
        $paidOrders = Order::where('is_paid', true)->count();
        $data['conversionRate'] = $totalOrders > 0 ? ($paidOrders/$totalOrders)*100 : 0;

        $currentMonthSales = Order::whereMonth('created_at', date('m'))
                                ->whereYear('created_at', date('Y'))
                                ->sum('total');
        $lastMonthSales = Order::whereMonth('created_at', date('m', strtotime('-1 month')))
                            ->whereYear('created_at', date('Y', strtotime('-1 month')))
                            ->sum('total');
        $data['salesRate'] = $lastMonthSales > 0 ? (($currentMonthSales - $lastMonthSales)/$lastMonthSales)*100 : 0;


        $currentMonthUsers = User::where('is_admin', false)->whereMonth('created_at', date('m'))->count();
        $lastMonthUsers = User::where('is_admin', false)->whereMonth('created_at', date('m', strtotime('-1 month')))->count();
        $data['registrationRate'] = $lastMonthUsers > 0 ? (($currentMonthUsers - $lastMonthUsers)/$lastMonthUsers)*100 : 0;

        return view('admin.dashboard.index',$data);
    }
}
