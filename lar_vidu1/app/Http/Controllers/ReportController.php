<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Báo cáo dạng bảng (thống kê cơ bản)
     */
    public function index()
    {
        $paidStatuses = ['paid', 'paid_momo'];

        // 1. Doanh thu theo danh mục
        $categoryRevenue = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereIn('orders.status', $paidStatuses)
            ->where('orders.shipping_status', 'completed')
            ->select(
                'categories.name as category_name',
                DB::raw('SUM(order_items.quantity) as total_qty'),
                DB::raw('SUM(order_items.price * order_items.quantity) as total_revenue')
            )
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total_revenue')
            ->get();

        // 2. Tổng số đơn hàng
        $totalOrders = Order::count();

        // 3. Tổng số khách hàng (role = customer)
        $totalCustomers = User::where('role', 'customer')->count();

        // 4. Doanh thu theo ngày
        $revenueByDate = Order::whereIn('status', $paidStatuses)
            ->where('shipping_status', 'completed')
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total_price) as total_revenue'),
                DB::raw('COUNT(*) as order_count')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // 5. Doanh thu theo tháng
        $revenueByMonth = Order::whereIn('status', $paidStatuses)
            ->where('shipping_status', 'completed')
            ->select(
                DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                DB::raw('SUM(total_price) as total_revenue'),
                DB::raw('COUNT(*) as order_count')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // 6. Doanh thu theo năm
        $revenueByYear = Order::whereIn('status', $paidStatuses)
            ->where('shipping_status', 'completed')
            ->select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('SUM(total_price) as total_revenue'),
                DB::raw('COUNT(*) as order_count')
            )
            ->groupBy('year')
            ->orderBy('year')
            ->get();

        return view('admin.reports.index', compact(
            'categoryRevenue',
            'totalOrders',
            'totalCustomers',
            'revenueByDate',
            'revenueByMonth',
            'revenueByYear'
        ));
    }

    /**
     * Báo cáo dạng biểu đồ (Chart.js)
     */
    public function charts()
    {
        $paid = ['paid', 'paid_momo'];

        /* 1. Doanh thu theo danh mục */
        $byCat = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->whereIn('orders.status', $paid)
            ->where('orders.shipping_status', 'completed')
            ->selectRaw('COALESCE(categories.name, CONCAT("Category #", products.category_id)) AS name')
            ->selectRaw('SUM(order_items.price * order_items.quantity) AS revenue')
            ->groupBy('name')
            ->orderByDesc('revenue')
            ->get();

        $catLabels  = $byCat->pluck('name')->toArray();
        $catRevenue = $byCat->pluck('revenue')->map(fn($v) => (float)$v)->toArray();

        /* 2. Doanh thu theo ngày (30 ngày gần nhất) */
        $startDay = now()->subDays(29)->startOfDay();
        $endDay   = now()->endOfDay();

        $byDate = Order::whereBetween('created_at', [$startDay, $endDay])
            ->whereIn('status', $paid)
            ->where('shipping_status', 'completed')
            ->selectRaw('DATE(created_at) d, SUM(total_price) revenue')
            ->groupBy('d')
            ->orderBy('d')
            ->get()
            ->keyBy('d');

        $revDateLabels = [];
        $revDateData   = [];
        for ($i=0; $i<30; $i++) {
            $d = $startDay->copy()->addDays($i)->toDateString();
            $revDateLabels[] = $d;
            $revDateData[]   = (float) ($byDate[$d]->revenue ?? 0);
        }

        /* 3. Doanh thu theo tháng (12 tháng gần nhất) */
        $startMonth = now()->subMonths(11)->startOfMonth();
        $byMonth = Order::whereBetween('created_at', [$startMonth, now()])
            ->whereIn('status', $paid)
            ->where('shipping_status', 'completed')
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") ym, SUM(total_price) revenue')
            ->groupBy('ym')
            ->orderBy('ym')
            ->get()
            ->keyBy('ym');

        $revMonthLabels = [];
        $revMonthData   = [];
        for ($i=0; $i<12; $i++) {
            $m = $startMonth->copy()->addMonths($i)->format('Y-m');
            $revMonthLabels[] = $m;
            $revMonthData[]   = (float) ($byMonth[$m]->revenue ?? 0);
        }

        /* 4. Doanh thu theo năm */
        $byYear = Order::whereIn('status', $paid)
            ->where('shipping_status', 'completed')
            ->selectRaw('YEAR(created_at) y, SUM(total_price) revenue')
            ->groupBy('y')
            ->orderBy('y')
            ->get();

        $revYearLabels = $byYear->pluck('y')->toArray();
        $revYearData   = $byYear->pluck('revenue')->map(fn($v) => (float)$v)->toArray();

        /* 5. Doanh thu theo phương thức thanh toán */
        $paymentMethodLabels  = ['MoMo', 'COD'];
        $paymentMethodRevenue = [
            (float) Order::where('status','paid_momo')->sum('total_price'),
            (float) Order::where('status','paid')->sum('total_price'),
        ];

        return view('admin.reports.charts', compact(
            'catLabels','catRevenue',
            'revDateLabels','revDateData',
            'revMonthLabels','revMonthData',
            'revYearLabels','revYearData',
            'paymentMethodLabels','paymentMethodRevenue'
        ));
    }
}
