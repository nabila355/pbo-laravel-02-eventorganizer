<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use App\Services\EventBudgetService;
use App\Models\Client;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $events = Event::query()
            ->with('client')
            ->when($request->search, fn($query, $search) =>
            $query->where('name', 'like', "%{$search}%"))
            ->when($request->status, fn($query, $status) =>
            $query->where('status', $status))
            ->orderByDesc('event_date')
            ->paginate(10)
            ->withQueryString();

        return view('events.index', compact('events'));
    }

    public function create(): View
    {
        $clients = Client::orderBy('name')->get();

        return view('events.create', compact('clients'));
    }

    public function store(Request $request): RedirectResponse
    {
        $event = Event::create($this->validated($request));

        return redirect()->route('events.show', $event)
            ->with('success', 'Event berhasil dibuat.');
    }

    public function show(Event $event, EventBudgetService $budgetService): View
    {
        $event->load([
            'client',
            'rundowns' => fn($query) => $query->orderBy('start_time'),
            'budgets.vendor',
            'invoices' => fn($query) => $query->latest(),
        ]);

        $summary = $budgetService->summary($event);
        $vendors = Vendor::orderBy('name')->get();

        return view('events.show', compact('event', 'summary', 'vendors'));
    }

    public function edit(Event $event): View
    {
        $clients = Client::orderBy('name')->get();

        return view('events.edit', compact('event', 'clients'));
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $event->update($this->validated($request));

        return redirect()->route('events.show', $event)
            ->with('success', 'Data event berhasil diperbarui.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $event->delete();

        return redirect()->route('events.index')
            ->with('success', 'Event berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'name' => ['required', 'string', 'max:255'],
            'concept' => ['nullable', 'string'],
            'event_date' => ['required', 'date'],
            'location' => ['required', 'string', 'max:255'],
            'budget_limit' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(array_keys(Event::STATUSES))],
        ]);
    }
}
