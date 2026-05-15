<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\LicenseApplication;
use App\Models\JobPosting;
use App\Models\AgentProfile;
use App\Models\CompanyProfile;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_users'    => User::count(),
            'agents'         => User::where('role','agent')->count(),
            'companies'      => User::where('role','company')->count(),
            'pending_agents' => AgentProfile::where('is_approved', false)->count(),
            'pending_companies'=> CompanyProfile::where('is_approved', false)->count(),
            'pending_licenses' => LicenseApplication::where('status','pending')->count(),
            'active_jobs'    => JobPosting::where('is_active',true)->count(),
        ];
        $recentUsers = User::latest()->take(8)->get();
        $pendingLicenses = LicenseApplication::where('status','pending')
            ->with('user.agentProfile')->latest()->take(5)->get();
        return view('admin.dashboard', compact('stats','recentUsers','pendingLicenses'));
    }

    public function agents(Request $request)
    {
        $agents = User::where('role','agent')->with('agentProfile')
            ->when($request->search, fn($q) => $q->where('name','like','%'.$request->search.'%')
                ->orWhere('email','like','%'.$request->search.'%'))
            ->latest()->paginate(15);
        return view('admin.agents', compact('agents'));
    }

    public function approveAgent(User $user)
    {
        abort_if($user->role !== 'agent', 404);
        $user->agentProfile->update(['is_approved' => true]);
        return back()->with('success', 'Agent approved!');
    }

    public function companies(Request $request)
    {
        $companies = User::where('role','company')->with('companyProfile')
            ->when($request->search, fn($q) => $q->where('name','like','%'.$request->search.'%'))
            ->latest()->paginate(15);
        return view('admin.companies', compact('companies'));
    }

    public function approveCompany(User $user)
    {
        abort_if($user->role !== 'company', 404);
        $user->companyProfile->update(['is_approved' => true]);
        return back()->with('success', 'Company approved!');
    }

    public function licenses(Request $request)
    {
        $applications = LicenseApplication::with('user.agentProfile')
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()->paginate(15);
        return view('admin.licenses', compact('applications'));
    }

    public function updateLicense(Request $request, LicenseApplication $licenseApplication)
    {
        $request->validate([
            'status'      => 'required|in:approved,rejected',
            'admin_notes' => 'nullable|string|max:500',
        ]);

        $licenseApplication->update([
            'status'      => $request->status,
            'admin_notes' => $request->admin_notes,
        ]);

        // Update agent profile license_status
        $licenseApplication->user->agentProfile->update([
            'license_status' => $request->status,
        ]);

        return back()->with('success', 'License application '.$request->status.'!');
    }

    public function deleteUser(User $user)
    {
        abort_if($user->role === 'admin', 403);
        $user->delete();
        return back()->with('success', 'User deleted.');
    }
}
