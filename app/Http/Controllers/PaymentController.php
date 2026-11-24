<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $selectedMonth = $request->get('month', now()->format('Y-m'));
        $selectedMember = $request->get('member_id');
        $paymentType = $request->get('payment_type');

        $query = Payment::with('member')->latest('date');

        if ($selectedMonth && $selectedMonth !== 'all') {
            $query->whereYear('date', date('Y', strtotime($selectedMonth)))
                  ->whereMonth('date', date('m', strtotime($selectedMonth)));
        }

        if ($selectedMember) {
            $query->where('member_id', $selectedMember);
        }

        if ($paymentType) {
            $query->where('payment_type', $paymentType);
        }

        $payments = $query->paginate(25)->withQueryString();
        $members = Member::orderBy('name')->get();

        // Calculate summary for currently filtered period
        $summaryQuery = Payment::query();
        if ($selectedMonth && $selectedMonth !== 'all') {
            $summaryQuery->whereYear('date', date('Y', strtotime($selectedMonth)))
                         ->whereMonth('date', date('m', strtotime($selectedMonth)));
        }
        if ($selectedMember) {
            $summaryQuery->where('member_id', $selectedMember);
        }
        $totalAmount = (clone $summaryQuery)->sum('amount');
        $cashTotal = (clone $summaryQuery)->where('payment_type', 'cash')->sum('amount');
        $bkashTotal = (clone $summaryQuery)->where('payment_type', 'bkash')->sum('amount');
        $bankTotal = (clone $summaryQuery)->where('payment_type', 'bank')->sum('amount');
        $otherTotal = (clone $summaryQuery)->where('payment_type', 'other')->sum('amount');

        return view('payments.index', compact(
            'payments',
            'members',
            'selectedMonth',
            'selectedMember',
            'paymentType',
            'totalAmount',
            'cashTotal',
            'bkashTotal',
            'bankTotal',
            'otherTotal'
        ));
    }

    public function create()
    {
        $members = Member::where('status', 'active')->orderBy('name')->get();

        return view('payments.create', compact('members'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:0'],
            'payment_type' => ['required', 'in:cash,bkash,bank,other'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $payment = Payment::create($validated);

        return redirect()->route('payments.index', ['month' => date('Y-m', strtotime($validated['date']))])
            ->with('success', 'টাকা জমা সফলভাবে এন্ট্রি করা হয়েছে।')
            ->with('last_payment_id', $payment->id);
    }

    public function edit(Payment $payment)
    {
        $members = Member::orderBy('name')->get();

        return view('payments.edit', compact('payment', 'members'));
    }

    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:0'],
            'payment_type' => ['required', 'in:cash,bkash,bank,other'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $payment->update($validated);

        return redirect()->route('payments.index', ['month' => date('Y-m', strtotime($validated['date']))])
            ->with('success', 'জমা এন্ট্রি আপডেট করা হয়েছে।');
    }

    public function destroy(Payment $payment)
    {
        $month = date('Y-m', strtotime($payment->date));
        $payment->delete();

        return redirect()->route('payments.index', ['month' => $month])
            ->with('success', 'জমা এন্ট্রি মুছে ফেলা হয়েছে।');
    }

    public function receipt(Payment $payment)
    {
        $payment->load('member');
        $mess = auth()->user()->mess;

        return view('payments.receipt', compact('payment', 'mess'));
    }
}
