<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\JobPosting;
use App\Models\JobApplication;
use App\Models\User;
use Illuminate\Http\Request;

class CompanyDashboardController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user()->load('companyProfile');
        $jobPostings = JobPosting::where('user_id', auth()->id())
            ->withCount('applications')->latest()->take(5)->get();
        $totalApplicants = JobApplication::whereIn('job_posting_id',
            JobPosting::where('user_id', auth()->id())->pluck('id')
        )->count();
        return view('company.dashboard', compact('user', 'jobPostings', 'totalApplicants'));
    }

    public function editProfile()
    {
        $user = auth()->user()->load('companyProfile');
        return view('company.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'gst_number'   => 'nullable|string|max:20',
            'website'      => 'nullable|url|max:255',
            'about'        => 'nullable|string|max:2000',
            'city'         => 'nullable|string|max:100',
            'state'        => 'nullable|string|max:100',
        ]);

        auth()->user()->companyProfile->update($request->only(
            ['company_name','gst_number','website','about','city','state']
        ));

        return back()->with('success', 'Company profile updated!');
    }

    // Job Postings
    public function jobsIndex()
    {
        $jobs = JobPosting::where('user_id', auth()->id())
            ->withCount('applications')->latest()->paginate(10);
        return view('company.jobs.index', compact('jobs'));
    }

    public function jobsCreate()
    {
        return view('company.jobs.create');
    }

    public function jobsStore(Request $request)
    {
        $request->validate([
            'title'               => 'required|string|max:255',
            'city'                => 'nullable|string|max:100',
            'state'               => 'nullable|string|max:100',
            'job_type'            => 'required|in:Full-time,Part-time,Contract,Remote',
            'description'         => 'required|string',
            'requirements'        => 'nullable|string',
            'salary_range'        => 'nullable|string|max:100',
            'experience_required' => 'nullable|string|max:100',
        ]);

        JobPosting::create(array_merge(
            $request->only(['title','city','state','job_type','description','requirements','salary_range','experience_required']),
            ['user_id' => auth()->id()]
        ));

        return redirect()->route('company.jobs')->with('success', 'Job posted successfully!');
    }

    public function jobsEdit(JobPosting $jobPosting)
    {
        abort_if($jobPosting->user_id !== auth()->id(), 403);
        return view('company.jobs.edit', compact('jobPosting'));
    }

    public function jobsUpdate(Request $request, JobPosting $jobPosting)
    {
        abort_if($jobPosting->user_id !== auth()->id(), 403);
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'job_type'    => 'required|in:Full-time,Part-time,Contract,Remote',
        ]);
        $jobPosting->update($request->only(['title','city','state','job_type','description','requirements','salary_range','experience_required']));
        $jobPosting->update(['is_active' => $request->boolean('is_active')]);
        return redirect()->route('company.jobs')->with('success', 'Job updated!');
    }

    public function jobApplicants(JobPosting $jobPosting)
    {
        abort_if($jobPosting->user_id !== auth()->id(), 403);
        $applicants = JobApplication::where('job_posting_id', $jobPosting->id)
            ->with('user.agentProfile')->latest()->get();
        return view('company.jobs.applicants', compact('jobPosting', 'applicants'));
    }

    public function updateApplicantStatus(Request $request, JobApplication $jobApplication)
    {
        abort_if($jobApplication->jobPosting->user_id !== auth()->id(), 403);
        $request->validate(['status' => 'required|in:applied,shortlisted,hired,rejected']);
        $jobApplication->update(['status' => $request->status]);
        return back()->with('success', 'Applicant status updated!');
    }

    public function agentDirectory(Request $request)
    {
        $query = User::where('role', 'agent')->with('agentProfile');
        if ($request->city) {
            $query->whereHas('agentProfile', fn($q) => $q->where('city', 'like', '%'.$request->city.'%'));
        }
        $agents = $query->whereHas('agentProfile', fn($q) => $q->where('is_approved', true))->paginate(12);
        return view('company.agents', compact('agents'));
    }
}
