<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $payments = Payment::with('user')->get();
        return view('payment.index', compact('payments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::select('id', 'name')->get();
        return view('payment.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
        $payment = Payment::create([
            'payment_type' => $request->payment_type,
            'user_id' => $request->user_id,
            'amount' => $request->amount,
            'payment_date' => $request->payment_date,
            'next_renew_date' => Carbon::parse($request->payment_date)->addDays(30),
        ]);
        return response()->json(['success' => 'Payment created successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Payment creation failed'], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $payment = Payment::find($id);
        if($payment){
            $payment = Payment::where('id', $id)->select('id', 'payment_type', 'user_id', 'amount', 'payment_date', 'next_renew_date')->first();
            $users = User::select('id', 'name')->get();
            return view('payment.edit', compact('payment', 'users'));
        }else{
            return response()->json(['error' => 'Payment not found'], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated_data=$request->validate([
            'payment_type' => 'required|in:khalti,esewa,bank',
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'required',
        ]);
        $payment = Payment::find($id);
        if($payment){
            $payment->update([
                'payment_type' => $validated_data['payment_type'],
                'user_id' => $validated_data['user_id'],
                'amount' => $validated_data['amount'],
                'payment_date' => $validated_data['payment_date'],
                'next_renew_date' => Carbon::parse($validated_data['payment_date'])->addDays(30),
            ]);
            return response()->json(['success' => 'Payment updated successfully']);
        }else{
            return response()->json(['error' => 'Payment not found'], 404);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
        $payment = Payment::find($id);
        if($payment){
            $payment->delete();
            return response()->json(['success' => 'Payment deleted successfully']);
        }else{
            return response()->json(['error' => 'Payment not found'], 404);
        }
        } catch (\Exception $e) {
            return response()->json(['error' => 'Payment deletion failed'], 500);
        }
    }
}
