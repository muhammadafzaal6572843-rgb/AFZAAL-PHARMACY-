<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Sale;
use App\Models\Purchase;
use App\Models\Expense;
use App\Models\Customer;
use App\Models\Supplier;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        if (!auth()->user()->can('view dashboard')) {
            if (auth()->user()->can('access pos')) {
                return redirect()->route('pos.index');
            }
            abort(403, 'Unauthorized access.');
        }

        $today      = Carbon::today();
        $monthStart = Carbon::now()->startOfMonth();
        $yearStart  = Carbon::now()->startOfYear();

        // 1. TODAY (Daily)
        $grossSalesToday    = Sale::whereDate('created_at', $today)->sum('grand_total');
        $returnsToday       = \App\Models\SaleReturn::whereDate('created_at', $today)->sum('total_refund_amount');
        $totalSalesToday    = max(0, $grossSalesToday - $returnsToday);
        $cogsToday          = \App\Models\SaleItem::whereHas('sale', fn($q) => $q->whereDate('created_at', $today))
            ->join('medicines', 'sale_items.medicine_id', '=', 'medicines.id')
            ->sum(\DB::raw('sale_items.quantity * medicines.purchase_price'));
        $expensesToday      = Expense::whereDate('expense_date', $today->toDateString())->sum('amount');
        $grossProfitToday   = max(0, $totalSalesToday - $cogsToday);
        $netProfitToday     = $grossProfitToday - $expensesToday;

        // 2. MONTHLY
        $grossSalesMonth    = Sale::where('created_at', '>=', $monthStart)->sum('grand_total');
        $returnsMonth       = \App\Models\SaleReturn::where('created_at', '>=', $monthStart)->sum('total_refund_amount');
        $totalSalesMonth    = max(0, $grossSalesMonth - $returnsMonth);
        $cogsMonth          = \App\Models\SaleItem::whereHas('sale', fn($q) => $q->where('created_at', '>=', $monthStart))
            ->join('medicines', 'sale_items.medicine_id', '=', 'medicines.id')
            ->sum(\DB::raw('sale_items.quantity * medicines.purchase_price'));
        $expensesMonth      = Expense::where('expense_date', '>=', $monthStart->toDateString())->sum('amount');
        $grossProfitMonth   = max(0, $totalSalesMonth - $cogsMonth);
        $netProfitMonth     = $grossProfitMonth - $expensesMonth;

        // 3. YEARLY
        $grossSalesYear     = Sale::where('created_at', '>=', $yearStart)->sum('grand_total');
        $returnsYear        = \App\Models\SaleReturn::where('created_at', '>=', $yearStart)->sum('total_refund_amount');
        $totalSalesYear     = max(0, $grossSalesYear - $returnsYear);
        $cogsYear           = \App\Models\SaleItem::whereHas('sale', fn($q) => $q->where('created_at', '>=', $yearStart))
            ->join('medicines', 'sale_items.medicine_id', '=', 'medicines.id')
            ->sum(\DB::raw('sale_items.quantity * medicines.purchase_price'));
        $expensesYear       = Expense::where('expense_date', '>=', $yearStart->toDateString())->sum('amount');
        $grossProfitYear    = max(0, $totalSalesYear - $cogsYear);
        $netProfitYear      = $grossProfitYear - $expensesYear;

        // KPI metrics
        $totalMedicines      = Medicine::active()->count();
        $totalPurchasesMonth = Purchase::where('created_at', '>=', $monthStart)->sum('grand_total');
        $totalExpensesMonth  = $expensesMonth;

        $lowStockCount    = Medicine::active()->lowStock()->count();
        $outOfStockCount  = Medicine::active()->outOfStock()->count();
        $expiredCount     = Medicine::active()->expired()->count();
        $expiringSoon     = Medicine::active()->expiringSoon(30)->count();
        $totalSuppliers   = Supplier::where('status', 'active')->count();
        $totalCustomers   = Customer::count();
        $todaySalesCount  = Sale::whereDate('created_at', $today)->count();

        // Recent sales (exactly 11 sales to fill dashboard card height)
        $recentSales = Sale::with(['customer', 'user'])
            ->latest()
            ->take(11)
            ->get();

        // Low stock alerts (expanded to 15 items)
        $lowStockAlerts = Medicine::active()
            ->with('category')
            ->where('quantity', '<=', \DB::raw('reorder_level'))
            ->orderBy('quantity')
            ->take(15)
            ->get();

        // Expired medicines
        $expiredMedicines = Medicine::active()->expired()->with('category')->take(5)->get();

        // Expiring soon (within 60 days)
        $expiringSoonMedicines = Medicine::active()->expiringSoon(60)->with('category')->take(8)->get();

        // Customer Outstanding Credit Balances (Udhaar)
        $totalCustomerDue   = Customer::sum('credit_balance');
        $topCreditCustomers = Customer::where('credit_balance', '>', 0)->orderByDesc('credit_balance')->take(5)->get();

        // Recent Sale Returns & Refunds
        $recentReturns = \App\Models\SaleReturn::with(['sale', 'customer', 'user'])->latest()->take(6)->get();

        // Monthly sales chart data (last 7 days)
        $salesChart = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $daySales = Sale::whereDate('created_at', $date)->sum('grand_total');
            $dayCogs  = \App\Models\SaleItem::whereHas('sale', fn($q) => $q->whereDate('created_at', $date))
                ->join('medicines', 'sale_items.medicine_id', '=', 'medicines.id')
                ->sum(\DB::raw('sale_items.quantity * medicines.purchase_price'));
            $dayExp   = Expense::whereDate('expense_date', $date->toDateString())->sum('amount');
            $dayProfit= max(0, $daySales - $dayCogs) - $dayExp;

            $salesChart->push([
                'date'   => $date->format('M d'),
                'sales'  => $daySales,
                'profit' => $dayProfit,
                'count'  => Sale::whereDate('created_at', $date)->count(),
            ]);
        }

        $currencySymbol = \App\Models\Setting::get()->currency_symbol ?? '₨';

        // 1. Sales & Profit Trend (Daily: 31 days, Weekly: 12 weeks, Monthly: 12 months)
        $salesTrendDaily = [];
        for ($i = 30; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $daySales   = Sale::whereDate('created_at', $date)->sum('grand_total');
            $dayReturns = \App\Models\SaleReturn::whereDate('created_at', $date)->sum('total_refund_amount');
            $dayNetSales= max(0, $daySales - $dayReturns);
            $dayCogs    = \App\Models\SaleItem::whereHas('sale', fn($q) => $q->whereDate('created_at', $date))
                ->join('medicines', 'sale_items.medicine_id', '=', 'medicines.id')
                ->sum(\DB::raw('sale_items.quantity * medicines.purchase_price'));
            $dayExp     = Expense::whereDate('expense_date', $date->toDateString())->sum('amount');
            $dayProfit  = max(0, $dayNetSales - $dayCogs) - $dayExp;

            $salesTrendDaily[] = [
                'date'      => $date->format('d M'),
                'full_date' => $date->format('d M Y'),
                'sales'     => (float) $daySales,
                'profit'    => (float) $dayProfit,
            ];
        }

        $salesTrendWeekly = [];
        for ($i = 11; $i >= 0; $i--) {
            $start = Carbon::now()->subWeeks($i)->startOfWeek();
            $end   = Carbon::now()->subWeeks($i)->endOfWeek();
            $wSales   = Sale::whereBetween('created_at', [$start, $end])->sum('grand_total');
            $wReturns = \App\Models\SaleReturn::whereBetween('created_at', [$start, $end])->sum('total_refund_amount');
            $wNetSales= max(0, $wSales - $wReturns);
            $wCogs    = \App\Models\SaleItem::whereHas('sale', fn($q) => $q->whereBetween('created_at', [$start, $end]))
                ->join('medicines', 'sale_items.medicine_id', '=', 'medicines.id')
                ->sum(\DB::raw('sale_items.quantity * medicines.purchase_price'));
            $wExp     = Expense::whereBetween('expense_date', [$start->toDateString(), $end->toDateString()])->sum('amount');
            $wProfit  = max(0, $wNetSales - $wCogs) - $wExp;

            $salesTrendWeekly[] = [
                'date'      => $start->format('d M') . ' - ' . $end->format('d M'),
                'full_date' => 'Week of ' . $start->format('d M Y'),
                'sales'     => (float) $wSales,
                'profit'    => (float) $wProfit,
            ];
        }

        $salesTrendMonthly = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $mSales   = Sale::whereYear('created_at', $month->year)->whereMonth('created_at', $month->month)->sum('grand_total');
            $mReturns = \App\Models\SaleReturn::whereYear('created_at', $month->year)->whereMonth('created_at', $month->month)->sum('total_refund_amount');
            $mNetSales= max(0, $mSales - $mReturns);
            $mCogs    = \App\Models\SaleItem::whereHas('sale', fn($q) => $q->whereYear('created_at', $month->year)->whereMonth('created_at', $month->month))
                ->join('medicines', 'sale_items.medicine_id', '=', 'medicines.id')
                ->sum(\DB::raw('sale_items.quantity * medicines.purchase_price'));
            $mExp     = Expense::whereYear('expense_date', $month->year)->whereMonth('expense_date', $month->month)->sum('amount');
            $mProfit  = max(0, $mNetSales - $mCogs) - $mExp;

            $salesTrendMonthly[] = [
                'date'      => $month->format('M Y'),
                'full_date' => $month->format('F Y'),
                'sales'     => (float) $mSales,
                'profit'    => (float) $mProfit,
            ];
        }

        // 2. Top Selling (By Sales Value & By Quantity)
        $topSellingByValueItems = \App\Models\SaleItem::select(
                'medicine_id',
                \DB::raw('SUM(subtotal) as total_value'),
                \DB::raw('SUM(quantity) as total_qty')
            )
            ->with('medicine:id,name')
            ->groupBy('medicine_id')
            ->orderByDesc('total_value')
            ->take(5)
            ->get();

        $topSellingByValue = $topSellingByValueItems->map(fn($item) => [
            'name' => $item->medicine?->name ?? 'Medicine #'.$item->medicine_id,
            'value' => (float) $item->total_value,
            'qty' => (int) $item->total_qty,
        ])->values()->toArray();

        $topSellingByQtyItems = \App\Models\SaleItem::select(
                'medicine_id',
                \DB::raw('SUM(subtotal) as total_value'),
                \DB::raw('SUM(quantity) as total_qty')
            )
            ->with('medicine:id,name')
            ->groupBy('medicine_id')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        $topSellingByQty = $topSellingByQtyItems->map(fn($item) => [
            'name' => $item->medicine?->name ?? 'Medicine #'.$item->medicine_id,
            'value' => (float) $item->total_value,
            'qty' => (int) $item->total_qty,
        ])->values()->toArray();

        // 3. Stock Value (Total & breakdown by category)
        $totalStockValue = (float) Medicine::active()->sum(\DB::raw('quantity * purchase_price'));

        $categoryStockRaw = Medicine::active()
            ->leftJoin('medicine_categories', 'medicines.category_id', '=', 'medicine_categories.id')
            ->select(
                \DB::raw("COALESCE(medicine_categories.name, 'Uncategorized') as cat_name"),
                \DB::raw('SUM(medicines.quantity * medicines.purchase_price) as stock_val')
            )
            ->groupBy('cat_name')
            ->orderByDesc('stock_val')
            ->get();

        $stockValueCategories = [];
        $othersStockVal = 0;
        foreach ($categoryStockRaw as $index => $cat) {
            $val = (float) $cat->stock_val;
            if ($val <= 0) continue;
            if (count($stockValueCategories) < 4) {
                $pct = $totalStockValue > 0 ? round(($val / $totalStockValue) * 100, 1) : 0;
                $stockValueCategories[] = [
                    'name' => $cat->cat_name,
                    'value' => $val,
                    'percentage' => $pct,
                ];
            } else {
                $othersStockVal += $val;
            }
        }
        if ($othersStockVal > 0) {
            $pct = $totalStockValue > 0 ? round(($othersStockVal / $totalStockValue) * 100, 1) : 0;
            $stockValueCategories[] = [
                'name' => 'Others',
                'value' => $othersStockVal,
                'percentage' => $pct,
            ];
        }

        // 4. Revenue by Category (By Revenue & By Quantity)
        $categoryRevenueRaw = \App\Models\SaleItem::join('medicines', 'sale_items.medicine_id', '=', 'medicines.id')
            ->leftJoin('medicine_categories', 'medicines.category_id', '=', 'medicine_categories.id')
            ->select(
                \DB::raw("COALESCE(medicine_categories.name, 'Uncategorized') as cat_name"),
                \DB::raw('SUM(sale_items.subtotal) as total_revenue'),
                \DB::raw('SUM(sale_items.quantity) as total_qty')
            )
            ->groupBy('cat_name')
            ->orderByDesc('total_revenue')
            ->take(6)
            ->get();

        $revenueByCategory = $categoryRevenueRaw->map(fn($item) => [
            'name' => $item->cat_name,
            'revenue' => (float) $item->total_revenue,
            'qty' => (int) $item->total_qty,
        ])->values()->toArray();

        return view('dashboard', compact(
            'totalMedicines', 'totalSalesToday', 'netProfitToday',
            'totalSalesMonth', 'netProfitMonth', 'totalSalesYear', 'netProfitYear',
            'totalPurchasesMonth', 'totalExpensesMonth',
            'lowStockCount', 'outOfStockCount', 'expiredCount', 'expiringSoon',
            'totalSuppliers', 'totalCustomers', 'todaySalesCount',
            'recentSales', 'lowStockAlerts', 'expiredMedicines',
            'expiringSoonMedicines', 'salesChart', 'currencySymbol',
            'salesTrendDaily', 'salesTrendWeekly', 'salesTrendMonthly',
            'topSellingByValue', 'topSellingByQty',
            'totalStockValue', 'stockValueCategories',
            'revenueByCategory', 'totalCustomerDue', 'topCreditCustomers',
            'recentReturns'
        ));
    }
}
