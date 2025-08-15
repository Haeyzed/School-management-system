<?php

namespace App\Http\Controllers\Api\V1\Finance;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\UpdateInvoiceRequest;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\QueryBuilder\QueryBuilder;

/**
 * Class InvoiceController
 */
class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $invoices = QueryBuilder::for(Invoice::class)
            ->allowedIncludes(['student', 'items', 'payments'])
            ->paginate($request->integer('per_page', 15));

        return response()->json($invoices);
    }

    public function store(StoreInvoiceRequest $request)
    {
        $payload = $request->validated();

        $invoice = DB::transaction(function () use ($payload) {
            $invoice = Invoice::create([
                'student_id' => $payload['student_id'],
                'total_amount' => 0,
                'currency' => $payload['currency'] ?? 'USD',
                'status' => 'draft',
                'due_date' => $payload['due_date'] ?? null,
            ]);

            $total = 0;
            foreach ($payload['items'] as $item) {
                $created = $invoice->items()->create([
                    'description' => $item['description'],
                    'amount' => $item['amount'],
                ]);
                $total += (float) $created->amount;
            }

            $invoice->update(['total_amount' => $total]);
            return $invoice;
        });

        return response()->json($invoice->load(['items']), 201);
    }

    public function show(Invoice $invoice)
    {
        return response()->json($invoice->load(['student', 'items', 'payments']));
    }

    public function update(UpdateInvoiceRequest $request, Invoice $invoice)
    {
        $invoice->update($request->validated());
        return response()->json($invoice);
    }

    public function issue(Invoice $invoice)
    {
        if ($invoice->status === 'draft') {
            $invoice->update(['status' => 'issued']);
        }
        return response()->json($invoice);
    }
}