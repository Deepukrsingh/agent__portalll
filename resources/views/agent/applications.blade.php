<x-app-layout>
    <x-slot name="title">My Applications</x-slot>
    <div class="dash-layout">
        <aside class="dash-sidebar">
            <div style="display:flex;align-items:center;gap:0.75rem;padding:0.5rem 0.75rem;margin-bottom:1rem;">
                <div style="width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,var(--blue),var(--blue-dark));display:flex;align-items:center;justify-content:center;font-weight:700;color:white;">{{ substr(auth()->user()->name,0,1) }}</div>
                <div><div style="font-weight:600;font-size:0.875rem;">{{ auth()->user()->name }}</div><div style="font-size:0.75rem;color:var(--green);">Agent</div></div>
            </div>
            <div class="sidebar-label">Navigation</div>
            <a href="{{ route('agent.dashboard') }}" class="sidebar-link"><i class="fas fa-gauge"></i> Dashboard</a>
            <a href="{{ route('agent.profile') }}" class="sidebar-link"><i class="fas fa-user"></i> My Profile</a>
            <a href="{{ route('agent.license') }}" class="sidebar-link"><i class="fas fa-id-card"></i> License</a>
            <a href="{{ route('agent.applications') }}" class="sidebar-link active"><i class="fas fa-file-alt"></i> My Applications</a>
            <div class="sidebar-label">Explore</div>
            <a href="{{ route('jobs.index') }}" class="sidebar-link"><i class="fas fa-briefcase"></i> Browse Jobs</a>
        </aside>
        <main class="dash-content">
            <div class="page-header">
                <h1>My Job Applications</h1>
                <p>Track all your job application statuses</p>
            </div>
            @if($jobApps->count())
            <div style="display:flex;flex-direction:column;gap:1rem;">
                @foreach($jobApps as $app)
                <div class="card" style="display:grid;grid-template-columns:1fr auto;gap:1rem;align-items:center;">
                    <div>
                        <a href="{{ route('jobs.show', $app->jobPosting) }}" style="font-weight:700;font-size:0.95rem;color:var(--text);text-decoration:none;">{{ $app->jobPosting->title }}</a>
                        <div style="color:var(--blue-light);font-size:0.85rem;font-weight:500;margin-top:0.15rem;">{{ $app->jobPosting->user->companyProfile->company_name ?? $app->jobPosting->user->name }}</div>
                        <div style="display:flex;gap:0.75rem;margin-top:0.5rem;flex-wrap:wrap;">
                            @if($app->jobPosting->city)<span style="font-size:0.8rem;color:var(--text-muted);"><i class="fas fa-location-dot"></i> {{ $app->jobPosting->city }}</span>@endif
                            <span style="font-size:0.8rem;color:var(--text-muted);"><i class="fas fa-calendar"></i> Applied {{ $app->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                    <div style="text-align:right;">
                        <span class="badge {{ match($app->status) { 'hired'=>'badge-green','shortlisted'=>'badge-blue','rejected'=>'badge-red',default=>'badge-gray' } }}" style="font-size:0.85rem;padding:0.4rem 0.9rem;">
                            <i class="fas fa-{{ match($app->status) { 'hired'=>'check-circle','shortlisted'=>'star','rejected'=>'times-circle',default=>'hourglass-half' } }}"></i>
                            {{ ucfirst($app->status) }}
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="pagination">{{ $jobApps->links() }}</div>
            @else
            <div class="card" style="text-align:center;padding:3rem;color:var(--text-muted);">
                <i class="fas fa-file-alt" style="font-size:3rem;margin-bottom:1rem;"></i>
                <p style="margin-bottom:1rem;">You haven't applied to any jobs yet.</p>
                <a href="{{ route('jobs.index') }}" class="btn btn-primary"><i class="fas fa-briefcase"></i> Browse Jobs</a>
            </div>
            @endif
        </main>
    </div>
</x-app-layout>
