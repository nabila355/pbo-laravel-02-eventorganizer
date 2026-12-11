<?php

namespace App\Http\Controllers;

use App\Exceptions\BudgetExceededException;
use App\Models\Budget;
use App\Models\Event;
use App\Models\Vendor;
use App\Services\EventBudgetService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BudgetController extends Controller
{
    public function store(Request $request, Event $event, EventBudgetService $service): RedirectResponse
    {
        $data = $request->validate([
            'vendor_id' => ['required', 'exists:vendors,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'item_name' => ['nullable', 'string', 'max:255'],
        ]);

        $vendor = Vendor::findOrFail($data['vendor_id']);

        try {
            $service->addVendor(
                $event,
                $vendor,
                (int) $data['quantity'],
                $data['item_name'] ?: $vendor->name
            );
        } catch (BudgetExceededException $e) {
            return back()->withInput()->withErrors(['budget' => $e->getMessage()]);
        }

        return redirect()->route('events.show', $event)
            ->with('success', 'Vendor berhasil ditambahkan ke anggaran.');
    }

    public function destroy(Budget $budget): RedirectResponse
    {
        $eventId = $budget->event_id;
        $budget->delete();

        return redirect()->route('events.show', $eventId)
            ->with('success', 'Item anggaran berhasil dihapus.');
    }
}
