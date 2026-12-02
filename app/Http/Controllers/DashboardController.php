<?php

namespace App\Http\Controllers;

use App\Models\FollowUp;
use App\Models\Lead;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $leads = Lead::visibleTo($user);

        $stats = [
            'total'        => (clone $leads)->count(),
            'new'          => (clone $leads)->where('status', 'new')->count(),
            'converted'    => (clone $leads)->where('status', 'converted')->count(),
            'followToday'  => FollowUp::visibleTo($user)->pending()
                                ->whereDate('follow_up_date', today())->count(),
        ];

        $recentLeads = (clone $leads)->with('user')->latest()->take(5)->get();

        return view('crm.dashboard', compact('stats', 'recentLeads'));
    }
}
