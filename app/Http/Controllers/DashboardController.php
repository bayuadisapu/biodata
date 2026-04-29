<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Biodata;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Gather some simple stats for the dashboard
        $totalBiodata = Biodata::count();
        $totalAdmin = User::where('role', 'admin')->count();
        $totalUser = User::where('role', 'user')->count();

        $recentActivities = \App\Models\LoginActivity::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Chart Data: Gender
        $genderData = \App\Models\Biodata::selectRaw('jenis_kelamin, count(*) as total')
            ->groupBy('jenis_kelamin')
            ->get();

        // Chart Data: Religion
        $religionData = \App\Models\Biodata::selectRaw('agama, count(*) as total')
            ->groupBy('agama')
            ->get();

        // Chart Data: Monthly Trend (Last 6 months)
        $monthlyTrend = \App\Models\Biodata::selectRaw("TO_CHAR(created_at, 'Month') as month, count(*) as total")
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderByRaw("MIN(created_at)")
            ->get();

        return view('dashboard', compact(
            'totalBiodata', 'totalAdmin', 'totalUser', 'recentActivities', 
            'genderData', 'religionData', 'monthlyTrend'
        ));
    }
}
