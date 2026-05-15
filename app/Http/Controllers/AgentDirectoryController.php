<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AgentProfile;

class AgentDirectoryController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $query = User::where('role', 'agent')->with('agentProfile');

        if ($request->city) {
            $query->whereHas('agentProfile', fn($q) => $q->where('city', 'like', '%'.$request->city.'%'));
        }
        if ($request->state) {
            $query->whereHas('agentProfile', fn($q) => $q->where('state', 'like', '%'.$request->state.'%'));
        }
        if ($request->specialization) {
            $query->whereHas('agentProfile', fn($q) => $q->where('specialization', 'like', '%'.$request->specialization.'%'));
        }

        $agents = $query->whereHas('agentProfile', fn($q) => $q->where('is_approved', true))->paginate(12);
        return view('agents.index', compact('agents'));
    }

    public function show(User $user)
    {
        abort_if($user->role !== 'agent', 404);
        $user->load('agentProfile');
        return view('agents.show', compact('user'));
    }
}
