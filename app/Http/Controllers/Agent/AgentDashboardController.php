<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\LicenseApplication;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AgentDashboardController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user()->load('agentProfile');
        $licenseApps = LicenseApplication::where('user_id', auth()->id())->latest()->get();
        $jobApps = JobApplication::where('user_id', auth()->id())
            ->with('jobPosting.user.companyProfile')->latest()->get();
        return view('agent.dashboard', compact('user', 'licenseApps', 'jobApps'));
    }

    public function editProfile()
    {
        $user = auth()->user()->load('agentProfile');
        return view('agent.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'phone'           => 'nullable|string|max:20',
            'city'            => 'nullable|string|max:100',
            'state'           => 'nullable|string|max:100',
            'experience_years'=> 'nullable|integer|min:0|max:50',
            'bio'             => 'nullable|string|max:1000',
            'specialization'  => 'nullable|string|max:100',
            'is_available'    => 'nullable|boolean',
            'resume'          => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $profile = auth()->user()->agentProfile;
        $data = $request->only(['phone','city','state','experience_years','bio','specialization']);
        $data['is_available'] = $request->boolean('is_available');

        if ($request->hasFile('resume')) {
            if ($profile->resume_path) Storage::delete($profile->resume_path);
            $data['resume_path'] = $request->file('resume')->store('resumes', 'public');
        }

        $profile->update($data);
        return back()->with('success', 'Profile updated successfully!');
    }

    // License Applications
    public function licenseIndex()
    {
        $applications = LicenseApplication::where('user_id', auth()->id())->latest()->get();
        return view('agent.license', compact('applications'));
    }

    public function licenseStore(Request $request)
    {
        $request->validate([
            'license_type' => 'required|string|max:100',
            'document'     => 'required|file|mimes:pdf,jpg,png|max:5120',
        ]);

        $path = $request->file('document')->store('licenses', 'public');

        LicenseApplication::create([
            'user_id'      => auth()->id(),
            'license_type' => $request->license_type,
            'document_path'=> $path,
        ]);

        // Update agent profile license_status
        auth()->user()->agentProfile->update(['license_status' => 'pending']);

        return back()->with('success', 'License application submitted!');
    }

    // Job Applications
    public function myApplications()
    {
        $jobApps = JobApplication::where('user_id', auth()->id())
            ->with('jobPosting.user.companyProfile')->latest()->paginate(10);
        return view('agent.applications', compact('jobApps'));
    }
}
