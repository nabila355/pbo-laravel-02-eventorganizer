<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Rundown;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RundownController extends Controller
{
    public function store(Request $request, Event $event): RedirectResponse
    {
        $event->rundowns()->create($this->validated($request));

        return redirect()->route('events.show', $event)
            ->with('success', 'Rundown berhasil ditambahkan.');
    }

    public function edit(Rundown $rundown): View
    {
        return view('rundowns.edit', compact('rundown'));
    }

    public function update(Request $request, Rundown $rundown): RedirectResponse
    {
        $rundown->update($this->validated($request));

        return redirect()->route('events.show', $rundown->event_id)
            ->with('success', 'Rundown berhasil diperbarui.');
    }

    public function destroy(Rundown $rundown): RedirectResponse
    {
        $eventId = $rundown->event_id;
        $rundown->delete();

        return redirect()->route('events.show', $eventId)
            ->with('success', 'Rundown berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'description' => ['nullable', 'string'],
        ]);
    }
}
