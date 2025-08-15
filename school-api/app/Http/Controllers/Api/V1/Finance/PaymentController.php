<?php

namespace App\Http\Controllers\Api\V1\Finance;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePaymentRequest;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

/**
 * Class PaymentController
 */
class PaymentController extends Controller
{
    public function store(StorePaymentRequest $request)
    {
        $data = $request->validated();

        $payment = DB::transaction(function () use ($data) {
            $payment = Payment::create($data);

            $invoice = Invoice::findOrFail($data['invoice_id']);
            $paid = (float) $invoice->payments()->where('status', 'confirmed')->sum('amount');
            $willBe = $paid + (float) $payment->amount;

            if ($willBe >= (float) $invoice->total_amount) {
                $invoice->update(['status' => 'paid']);
            }

            return $payment;
        });

        return response()->json($payment, 201);
    }

    public function confirm(Payment $payment)
    {
        $payment->update(['status' => 'confirmed', 'paid_at' => now()]);
        $invoice = $payment->invoice;
        $paid = (float) $invoice->payments()->where('status', 'confirmed')->sum('amount');
        if ($paid >= (float) $invoice->total_amount) {
            $invoice->update(['status' => 'paid']);
        }
        return response()->json($payment->fresh());
    }
}