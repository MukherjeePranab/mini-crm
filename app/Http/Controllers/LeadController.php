<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LeadController extends Controller
{
    /** Admin: all leads. Sales: only assigned leads. */
    public function index(Request $request)
    {
        $leads = Lead::visibleTo($request->user())
            ->with('user')
            ->filter($request->only(['search', 'status', 'user_id', 'source', 'from', 'to']))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $salesUsers = User::where('role', 'sales')->orderBy('name')->get();

        return view('leads.index', compact('leads', 'salesUsers'));
    }

    public function create()
    {
        $salesUsers = User::where('role', 'sales')->orderBy('name')->get();

        return view('leads.create', compact('salesUsers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $data['expected_value'] = $data['expected_value'] ?? 0;
        $data['status'] = 'new';

        Lead::create($data);

        return redirect()->route('leads.index')->with('success', 'Lead added successfully.');
    }

    public function show(Request $request, Lead $lead)
    {
        $this->authorizeLead($request, $lead);

        $lead->load('user');
        $followUps = $lead->followUps()->orderByDesc('follow_up_date')->get();

        return view('leads.show', compact('lead', 'followUps'));
    }

    public function edit(Lead $lead)
    {
        $salesUsers = User::where('role', 'sales')->orderBy('name')->get();

        return view('leads.edit', compact('lead', 'salesUsers'));
    }

    public function update(Request $request, Lead $lead)
    {
        $data = $request->validate($this->rules());
        $data['expected_value'] = $data['expected_value'] ?? 0;

        $lead->update($data);

        return redirect()->route('leads.show', $lead)->with('success', 'Lead updated successfully.');
    }

    public function destroy(Lead $lead)
    {
        $lead->delete();

        return redirect()->route('leads.index')->with('success', 'Lead deleted.');
    }

    /** Move a lead along: new → contacted → qualified → converted / lost */
    public function updateStatus(Request $request, Lead $lead)
    {
        $this->authorizeLead($request, $lead);

        $data = $request->validate([
            'status' => ['required', Rule::in($lead->allowedNextStatuses())],
        ]);

        $lead->update(['status' => $data['status']]);

        return back()->with('success', 'Lead status changed to ' . ucfirst($data['status']) . '.');
    }

    private function rules(): array
    {
        return [
            'name'           => ['required', 'string', 'max:255'],
            'email'          => ['required', 'email', 'max:255'],
            'phone'          => ['required', 'string', 'max:30'],
            'company'        => ['nullable', 'string', 'max:255'],
            'source'         => ['required', Rule::in(Lead::SOURCES)],
            'expected_value' => ['nullable', 'numeric', 'min:0'],
            'user_id'        => ['nullable', Rule::exists('users', 'id')->where('role', 'sales')],
        ];
    }

    private function authorizeLead(Request $request, Lead $lead): void
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $lead->user_id === $user->id, 403);
    }
}
