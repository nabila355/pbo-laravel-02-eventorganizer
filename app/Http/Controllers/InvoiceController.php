<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Invoice;
use App\Services\EventBudgetService;
use App\Services\InvoiceGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function store(
        Request $request,
        Event $event,
        EventBudgetService $budgetService,
        InvoiceGenerator $generator
    ): RedirectResponse {
        $data = $request->validate([
            'margin_percent' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        $subtotal = $budgetService->summary($event)['total'];

        if ($subtotal <= 0) {
            return back()->withErrors([
                'invoice' => 'Tambahkan minimal satu vendor ke anggaran sebelum membuat invoice.',
            ]);
        }

        $invoice = $generator->generate($event, $subtotal, (int) $data['margin_percent']);

        return redirect()->route('invoices.show', $invoice)
            ->with('success', 'Invoice ' . $invoice->invoice_number . ' berhasil dibuat.');
    }

    public function show(Invoice $invoice): View
    {
        $invoice->load('event.client', 'event.budgets.vendor');

        return view('invoices.show', compact('invoice'));
    }

    public function update(Request $request, Invoice $invoice): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:unpaid,paid'],
        ]);

        $invoice->update($data);

        return back()->with('success', 'Status invoice diperbarui.');
    }
}
