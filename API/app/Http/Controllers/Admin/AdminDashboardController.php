<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Station;
use App\Models\Receipt;
use App\Models\StationRequest;
use App\Models\User;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalStations   = Station::count();
        $totalFranchisees = User::where('role', 1)->count();
        $totalFranchisors = User::where('role', 2)->count();
        $totalEmployees   = User::where('role', 0)->count();

        // dzisiejsze paragony
        $today = Carbon::today();
        $todayReceiptsCount = Receipt::whereDate('sale_date', $today)->count();
        $todayReceiptsSum   = Receipt::whereDate('sale_date', $today)->sum('amount');

        // zapotrzebowania
        $pendingRequests   = StationRequest::where('status', 0)->count();
        $processedRequests = StationRequest::where('status', 1)->count();

        return view('admin.dashboard', [
            'totalStations'       => $totalStations,
            'totalFranchisees'    => $totalFranchisees,
            'totalFranchisors'    => $totalFranchisors,
            'totalEmployees'      => $totalEmployees,
            'todayReceiptsCount'  => $todayReceiptsCount,
            'todayReceiptsSum'    => $todayReceiptsSum,
            'pendingRequests'     => $pendingRequests,
            'processedRequests'   => $processedRequests,
        ]);
    }
}
