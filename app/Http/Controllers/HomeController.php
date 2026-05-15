<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\JobPosting;

class HomeController extends Controller
{
    public function index()
    {
        $stats = [
            'agents'   => User::where('role', 'agent')->count(),
            'companies'=> User::where('role', 'company')->count(),
            'jobs'     => JobPosting::where('is_active', true)->count(),
            'licenses' => \App\Models\LicenseApplication::where('status', 'approved')->count(),
        ];
        $latestJobs = JobPosting::with('user.companyProfile')
            ->where('is_active', true)
            ->latest()->take(4)->get();
        return view('home', compact('stats', 'latestJobs'));
    }

    public function about()
    {
        return view('about');
    }
}
