<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;


class DashboardController extends Controller
{
    public function index()
    {
        // 1. الإحصائيات العلوية الأساسية
        $totalCustomers = User::where('role', 'customer')->count();
        $totalProducts = Product::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $totalRevenue = Order::where('status', 'delivered')->sum('total_amount');
        $lowStockProducts = Product::where('stock', '<', 5)->get();
        $recentOrders = Order::with('user')->latest()->take(5)->get();

        // 🟢 2. تجهيز بيانات مبيان المبيعات (أرباح آخر 7 أيام)
        $salesData = Order::where('status', 'delivered')
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total_amount) as total'))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        // فصل التواريخ والمجاميع في مصفوفتين منفصلتين لتمريرها للرسم البياني
        $salesDates = $salesData->pluck('date')->toArray();
        $salesTotals = $salesData->pluck('total')->toArray();

        // 🟢 3. تجهيز بيانات مبيان حالات الطلبات
        $orderStatuses = Order::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // ترتيب البيانات لتتوافق مع (قيد الانتظار، تم التوصيل، ملغى)
        $statusData = [
            $orderStatuses['pending'] ?? 0,
            $orderStatuses['delivered'] ?? 0,
            $orderStatuses['cancelled'] ?? 0,
        ];

        return view('admin.dashboard', compact(
            'totalCustomers',
            'totalProducts',
            'pendingOrders',
            'totalRevenue',
            'lowStockProducts',
            'recentOrders',
            'salesDates', // تمرير تواريخ المبيعات
            'salesTotals', // تمرير قيم المبيعات
            'statusData'  // تمرير بيانات الحالات
        ));
    }
}
