<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use App\Models\User;
use App\Models\Sale;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ShiftController extends Controller
{
    public function index(Request $request)
    {
        $query = Shift::with('user');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('start_time', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('start_time', '<=', $request->date_to);
        }

        $shifts = $query->latest('start_time')->paginate(15)->withQueryString();
        $users = User::orderBy('name')->get();

        $activeShiftsCount = Shift::where('status', 'active')->count();
        $todayShiftsCount  = Shift::whereDate('start_time', Carbon::today())->count();
        $todayShiftSales   = Shift::whereDate('start_time', Carbon::today())->sum('total_sales');

        return view('shifts.index', compact(
            'shifts', 'users', 'activeShiftsCount', 'todayShiftsCount', 'todayShiftSales'
        ));
    }

    public function start(Request $request)
    {
        $user = auth()->user();

        $existingShift = Shift::where('user_id', $user->id)
            ->where('status', 'active')
            ->first();

        if ($existingShift) {
            return back()->with('error', 'You already have an active shift started at ' . $existingShift->start_time->format('h:i A') . '.');
        }

        $request->validate([
            'starting_cash' => 'nullable|numeric|min:0',
            'notes'         => 'nullable|string|max:500',
        ]);

        Shift::create([
            'user_id'            => $user->id,
            'start_time'         => now(),
            'starting_cash'      => $request->input('starting_cash', 0),
            'status'             => 'active',
            'notes'              => $request->notes,
            'total_sales'        => 0,
            'total_transactions' => 0,
        ]);

        return back()->with('success', 'Shift started successfully at ' . now()->format('h:i A') . '!');
    }

    public function end(Request $request)
    {
        $user = auth()->user();

        $shift = Shift::where('user_id', $user->id)
            ->where('status', 'active')
            ->first();

        if (!$shift && $request->filled('shift_id') && $user->hasRole('Super Admin')) {
            $shift = Shift::find($request->shift_id);
        }

        if (!$shift) {
            return back()->with('error', 'No active shift found to close.');
        }

        $request->validate([
            'closing_cash' => 'nullable|numeric|min:0',
            'notes'        => 'nullable|string|max:500',
        ]);

        // Calculate total sales & count during shift duration
        $salesQuery = Sale::where('user_id', $shift->user_id)
            ->whereBetween('created_at', [$shift->start_time, now()]);

        $totalSales = $salesQuery->sum('grand_total');
        $totalTransactions = $salesQuery->count();

        $shift->update([
            'end_time'           => now(),
            'closing_cash'       => $request->input('closing_cash', 0),
            'total_sales'        => $totalSales,
            'total_transactions' => $totalTransactions,
            'status'             => 'closed',
            'notes'              => $request->filled('notes') ? $shift->notes . "\nClosing note: " . $request->notes : $shift->notes,
        ]);

        return back()->with('success', 'Shift ended successfully. Total sales during shift: ₨ ' . number_format($totalSales, 2));
    }
}
