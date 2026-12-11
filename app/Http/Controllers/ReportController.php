<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request, ReportService $reportService): View
    {
        $filters = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'status' => ['nullable', Rule::in(array_keys(Event::STATUSES))],
        ]);

        $report = $reportService->generate(
            $filters['from'] ?? null,
            $filters['to'] ?? null,
            $filters['status'] ?? null
        );

        return view('reports.index', $report);
    }
}
