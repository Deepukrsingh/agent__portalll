<x-app-layout>
    <x-slot name="title">Manage Jobs</x-slot>
    <div class="dash-layout">
        <aside class="dash-sidebar">
            <div style="display:flex;align-items:center;gap:0.75rem;padding:0.5rem 0.75rem;margin-bottom:1rem;">
                <div style="width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,var(--gold),#D97706);display:flex;align-items:center;justify-content:center;font-weight:700;color:#111;">{{ substr(auth()->user()->name,0,1) }}</div>
                <div><div style="font-weight:600;font-size:0.875rem;">{{ auth()->user()->companyProfile->company_name ?? auth()->user()->name }}</div><div style="font-size:0.75rem;color:var(--gold);">Company</div></div>
            </div>
            <div class="sidebar-label">Navigation</div>
            <a href="{{ route('company.dashboard') }}" class="sidebar-link"><i class="fas fa-gauge"></i> Dashboard</a>
            <a href="{{ route('company.profile') }}" class="sidebar-link"><i class="fas fa-building"></i> Company Profile</a>
            <a href="{{ route('company.jobs') }}" class="sidebar-link active"><i class="fas fa-briefcase"></i> My Jobs</a>
            <a href="{{ route('company.jobs.create') }}" class="sidebar-link"><i class="fas fa-plus"></i> Post a Job</a>
            <a href="{{ route('company.agents') }}" class="sidebar-link"><i class="fas fa-users"></i> Browse Agents</a>
        </aside>
        <main class="dash-content">
            <div class="page-header" style="display:flex;justify-content:space-between;align-items:flex-start;">
                <div><h1>My Job Postings</h1><p>Manage all your open positions</p></div>
                <a href="{{ route('company.jobs.create') }}" class="btn btn-gold"><i class="fas fa-plus"></i> Post New Job</a>
            </div>
            @if($jobs->count())
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Title</th><th>Type</th><th>Location</th><th>Applicants</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody>
                    @foreach($jobs as $job)
                    <tr>
                        <td>
                            <a href="{{ route('jobs.show', $job) }}" style="font-weight:600;color:var(--text);text-decoration:none;">{{ $job->title }}</a>
                            <div style="font-size:0.78rem;color:var(--text-muted);margin-top:2px;">{{ $job->created_at->format('d M Y') }}</div>
                        </td>
                        <td><span class="badge badge-blue">{{ $job->job_type }}</span></td>
                        <td style="color:var(--text-muted);">{{ $job->city ? $job->city.', '.$job->state : '—' }}</td>
                        <td><span class="badge badge-gold">{{ $job->applications_count }}</span></td>
                        <td><span class="badge {{ $job->is_active ? 'badge-green' : 'badge-gray' }}">{{ $job->is_active ? 'Active' : 'Inactive' }}</span></td>
                        <td style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                            <a href="{{ route('company.jobs.applicants', $job) }}" class="btn btn-primary btn-sm"><i class="fas fa-users"></i> Applicants</a>
                            <a href="{{ route('company.jobs.edit', $job) }}" class="btn btn-outline btn-sm"><i class="fas fa-edit"></i></a>
                        </td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="pagination">{{ $jobs->links() }}</div>
            @else
            <div class="card" style="text-align:center;padding:3rem;"><i class="fas fa-briefcase" style="font-size:3rem;color:var(--text-muted);margin-bottom:1rem;"></i><p style="color:var(--text-muted);margin-bottom:1rem;">No jobs posted yet.</p><a href="{{ route('company.jobs.create') }}" class="btn btn-gold"><i class="fas fa-plus"></i> Post Your First Job</a></div>
            @endif
        </main>
    </div>
</x-app-layout>
