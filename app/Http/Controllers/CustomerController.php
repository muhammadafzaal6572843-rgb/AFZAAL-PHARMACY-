<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::withCount('sales');
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }
        $customers = $query->latest()->paginate(15)->withQueryString();
        return view('customers.index', compact('customers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'         => 'required|string|max:255',
            'phone'        => 'nullable|string|max:20',
            'email'        => 'nullable|email|max:255',
            'address'      => 'nullable|string|max:500',
            'credit_limit' => 'required|numeric|min:0',
        ]);

        Customer::create($data);
        return back()->with('success', 'Customer added successfully.');
    }

    public function update(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'name'         => 'required|string|max:255',
            'phone'        => 'nullable|string|max:20',
            'email'        => 'nullable|email|max:255',
            'address'      => 'nullable|string|max:500',
            'credit_limit' => 'required|numeric|min:0',
        ]);

        $customer->update($data);
        return back()->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer)
    {
        if ($customer->credit_balance > 0) {
            return back()->with('error', 'Cannot delete customer with outstanding credit balance.');
        }
        $customer->delete();
        return back()->with('success', 'Customer deleted.');
    }

    public function sales(Customer $customer)
    {
        $sales = $customer->sales()->with('user')->latest()->paginate(15);
        return view('customers.sales', compact('customer', 'sales'));
    }

    public function receivePayment(Request $request, Customer $customer)
    {
        if ($customer->credit_balance <= 0) {
            return back()->with('error', 'This customer has no outstanding credit balance.');
        }

        $request->validate([
            'amount'         => 'required|numeric|min:0.01|max:' . max(0.01, $customer->credit_balance),
            'payment_method' => 'required|in:cash,card,bank_transfer',
            'notes'          => 'nullable|string|max:500',
        ]);

        $amount = (float)$request->amount;
        $customer->decrement('credit_balance', $amount);

        // Record credit payment in active shift if payment is cash
        $activeShift = \App\Models\Shift::where('user_id', auth()->id())->where('status', 'active')->first();
        if ($activeShift && $request->payment_method === 'cash') {
            $activeShift->increment('total_sales', $amount);
        }

        return back()->with('success', "Payment of ₨ " . number_format($amount, 2) . " received successfully from {$customer->name}. Remaining balance: ₨ " . number_format($customer->fresh()->credit_balance, 2));
    }
}
