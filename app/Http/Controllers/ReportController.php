<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $base = Lead::visibleTo($user);

        $summary = [
            'total'             => (clone $base)->count(),
            'converted'         => (clone $base)->where('status', 'converted')->count(),
            'lost'              => (clone $base)->where('status', 'lost')->count(),
            'expected_revenue'  => (clone $base)->sum('expected_value'),
            'converted_revenue' => (clone $base)->where('status', 'converted')->sum('expected_value'),
        ];

        // Sales user wise report (Eloquent groupBy / count / sum)
        $byUser = (clone $base)
            ->selectRaw("user_id, COUNT(*) as total_leads,
                         SUM(CASE WHEN status = 'converted' THEN 1 ELSE 0 END) as converted_leads,
                         SUM(CASE WHEN status = 'converted' THEN expected_value ELSE 0 END) as revenue")
            ->groupBy('user_id')
            ->with('user')
            ->get();

        return view('reports.index', compact('summary', 'byUser'));
    }
}
