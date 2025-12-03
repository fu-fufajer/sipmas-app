<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Report;
use App\Models\User;
use App\Models\Complaint;
use App\Models\Response;

class DashboardController extends Controller
{
    public function indexAdmin()
    {
        $user = User::count();
        $totalReports = Report::count();
        $latestReport = Report::latest()->first();
        $category = Category::count();
        $complaint = Complaint::count();

        return view('admin.dashboard', compact(
            'user',
            'totalReports', 
            'latestReport',
            'category',
            'complaint'
        ));
    }

    public function indexOfficer()
    {
        $complaint = Complaint::count();
        $response = Response::count();

        return view('officer.dashboard', compact(
            'complaint',
            'response'
        ));
    }

    public function chartPie()
    {
        $statusPending = Complaint::where('status', 'pending')->count();
        $statusInProcess = Complaint::where('status', 'in_process')->count();
        $statusResolved = Complaint::where('status', 'resolved')->count();
        $data = [$statusPending, $statusInProcess, $statusResolved];
        return response()->json([
            'data' => $data
        ]);
    }

    public function chartLine()
{
    $start = now()->subMonths(5)->startOfMonth();

    $complaints = Complaint::selectRaw('MONTH(created_at) as month, COUNT(*) as total')->where('created_at', '>=', $start)->groupBy('month')->orderBy('month')->get();
    $labels = [];
    $data = [];

    for ($i = 5; $i >= 0; $i--) {
        $month = now()->subMonths($i);
        $monthNumber = $month->month;

        $labels[] = $month->translatedFormat('F'); 

        $found = $complaints->firstWhere('month', $monthNumber);
        $data[] = $found ? $found->total : 0; 
    }

    return response()->json([
        'labels' => $labels,
        'data' => $data
    ]);
}
}
