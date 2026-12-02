<?php

namespace App\Http\Controllers;

use App\Models\FollowUp;
use App\Models\Lead;
use Illuminate\Http\Request;

class FollowUpController extends Controller
{
    /** Today's and overdue pending follow-ups */
    public function upcoming(Request $request)
    {
        $followUps = FollowUp::visibleTo($request->user())
            ->pending()
            ->whereDate('follow_up_date', '<=', today())
            ->with('lead')
            ->orderBy('follow_up_date')
            ->paginate(10);

        return view('followups.upcoming', compact('followUps'));
    }

    public function store(Request $request, Lead $lead)
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $lead->user_id === $user->id, 403);

        $data = $request->validate([
            'follow_up_date' => ['required', 'date'],
            'notes'          => ['nullable', 'string', 'max:2000'],
        ]);

        $lead->followUps()->create($data + ['status' => 'pending']);

        return back()->with('success', 'Follow-up added.');
    }

    public function complete(Request $request, FollowUp $followUp)
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $followUp->lead->user_id === $user->id, 403);

        $followUp->update(['status' => 'completed']);

        return back()->with('success', 'Follow-up marked as completed.');
    }
}
