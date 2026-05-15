<x-app-layout>
    <x-slot name="title">Company Dashboard</x-slot>
    <div class="dash-layout">
        <aside class="dash-sidebar">
            <div style="display:flex;align-items:center;gap:0.75rem;padding:0.5rem 0.75rem;margin-bottom:1rem;">
                <div style="width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,var(--gold),#D97706);display:flex;align-items:center;justify-content:center;font-weight:700;color:#111;">{{ substr(auth()->user()->name,0,1) }}</div>
                <div><div style="font-weight:600;font-size:0.875rem;">{{ $user->companyProfile->company_name ?? $user->name }}</div><div style="font-size:0.75rem;color:var(--gold);">Company</div></div>
            </div>
            <div class="sidebar-label">Navigation</div>
            <a href="{{ route('company.dashboard') }}" class="sidebar-link active"><i class="fas fa-gauge"></i> Dashboard</a>
            <a href="{{ route('company.profile') }}" class="sidebar-link"><i class="fas fa-building"></i> Company Profile</a>
            <a href="{{ route('company.jobs') }}" class="sidebar-link"><i class="fas fa-briefcase"></i> My Jobs</a>
            <a href="{{ route('company.jobs.create') }}" class="sidebar-link"><i class="fas fa-plus"></i> Post a Job</a>
            <a href="{{ route('company.agents') }}" class="sidebar-link"><i class="fas fa-users"></i> Browse Agents</a>
        </aside>
        <main class="dash-content">
            <div class="page-header" style="display:flex;justify-content:space-between;align-items:flex-start;">
                <div>
                    <h1>Company Dashboard</h1>
                    <p>Welcome, {{ $user->companyProfile->company_name ?? $user->name }}</p>
                </div>
                <a href="{{ route('company.jobs.create') }}" class="btn btn-gold"><i class="fas fa-plus"></i> Post a Job</a>
            </div>

            @if(!($user->companyProfile?->is_approved))
            <div class="alert alert-info mb-3"><i class="fas fa-clock"></i> Your company account is pending admin approval. Some features may be limited.</div>
            @endif

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(245,158,11,0.15);color:var(--gold);"><i class="fas fa-briefcase"></i></div>
                    <div class="stat-value">{{ $jobPostings->count() }}</div>
                    <div class="stat-label">Active Jobs</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(59,130,246,0.15);color:var(--blue);"><i class="fas fa-file-alt"></i></div>
                    <div class="stat-value">{{ $totalApplicants }}</div>
                    <div class="stat-label">Total Applicants</div>
                </div>
            </div>

            @if($jobPostings->count())
            <div class="card">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
                    <h2 style="font-size:1.1rem;font-weight:700;">Recent Job Posts</h2>
                    <a href="{{ route('company.jobs') }}" class="btn btn-outline btn-sm">View All</a>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Title</th><th>Location</th><th>Applicants</th><th>Status</th><th>Actions</th></tr></thead>
                        <tbody>
                        @foreach($jobPostings as $job)
                        <tr>
                            <td style="font-weight:500;">{{ $job->title }}</td>
                            <td style="color:var(--text-muted);">{{ $job->city ? $job->city.', '.$job->state : '—' }}</td>
                            <td><span class="badge badge-blue">{{ $job->applications_count }} applied</span></td>
                            <td><span class="badge {{ $job->is_active ? 'badge-green' : 'badge-gray' }}">{{ $job->is_active ? 'Active' : 'Inactive' }}</span></td>
                            <td style="display:flex;gap:0.5rem;">
                                <a href="{{ route('company.jobs.applicants', $job) }}" class="btn btn-primary btn-sm"><i class="fas fa-users"></i></a>
                                <a href="{{ route('company.jobs.edit', $job) }}" class="btn btn-outline btn-sm"><i class="fas fa-edit"></i></a>
                            </td>
                        </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @else
            <div class="card" style="text-align:center;padding:3rem;">
                <i class="fas fa-briefcase" style="font-size:3rem;color:var(--text-muted);margin-bottom:1rem;"></i>
                <p style="color:var(--text-muted);margin-bottom:1rem;">You haven't posted any jobs yet.</p>
                <a href="{{ route('company.jobs.create') }}" class="btn btn-gold"><i class="fas fa-plus"></i> Post Your First Job</a>
            </div>
            @endif
        </main>
    </div>
</x-app-layout>
