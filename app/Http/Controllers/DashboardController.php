<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;

/** Dashboards, ledger and sales analytics: the figures are computed by DashboardService. */
class DashboardController extends Controller
{
    public function __construct(
        protected DashboardService $dashboardService
    ) {}

    public function coop(Request $r)
    {
        return view('coop.dashboard', $this->dashboardService->coopDashboard($r->user()));
    }

    public function buyer(Request $r)
    {
        return view('buyer.dashboard', $this->dashboardService->buyerDashboard($r->user()));
    }

    public function ledger(Request $r)
    {
        return view('buyer.ledger', $this->dashboardService->buyerLedger($r->user()));
    }

    public function sales(Request $r)
    {
        return view('coop.sales', $this->dashboardService->coopSales($r->user()));
    }
}
