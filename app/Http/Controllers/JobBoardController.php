<?php

namespace App\Http\Controllers;

use App\Models\JobPosting;
use App\Models\JobApplication;
use Illuminate\Http\Request;

class JobBoardController extends Controller
{
    public function index(Request $request)
    {
        $query = JobPosting::with('user.companyProfile')->where('is_active', true);

        if ($request->city) {
            $query->where('city', 'like', '%'.$request->city.'%');
        }
        if ($request->state) {
            $query->where('state', 'like', '%'.$request->state.'%');
        }
        if ($request->job_type) {
            $query->where('job_type', $request->job_type);
        }

        $jobs = $query->latest()->paginate(10);
        return view('jobs.index', compact('jobs'));
    }

    public function show(JobPosting $jobPosting)
    {
        $jobPosting->load('user.companyProfile');
        $hasApplied = false;
        if (auth()->check() && auth()->user()->isAgent()) {
            $hasApplied = JobApplication::where('job_posting_id', $jobPosting->id)
                ->where('user_id', auth()->id())->exists();
        }
        return view('jobs.show', compact('jobPosting', 'hasApplied'));
    }

    public function apply(Request $request, JobPosting $jobPosting)
    {
        abort_if(!auth()->user()->isAgent(), 403);

        $already = JobApplication::where('job_posting_id', $jobPosting->id)
            ->where('user_id', auth()->id())->exists();

        if ($already) {
            return back()->with('info', 'You have already applied for this job.');
        }

        $request->validate(['cover_letter' => 'nullable|string|max:2000']);

        JobApplication::create([
            'job_posting_id' => $jobPosting->id,
            'user_id'        => auth()->id(),
            'cover_letter'   => $request->cover_letter,
        ]);

        return back()->with('success', 'Application submitted successfully!');
    }
}
