<?php

namespace App\Http\Controllers;

use App\Services\DashboardStatsService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(DashboardStatsService $statsService): View
    {
        return view('dashboard', ['stats' => $statsService->stats()]);
    }
}
