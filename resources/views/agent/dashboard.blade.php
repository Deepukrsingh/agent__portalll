<x-app-layout>
    <x-slot name="title">Agent Dashboard</x-slot>
    <div class="dash-layout">
        {{-- Sidebar --}}
        <aside class="dash-sidebar">
            <div style="display:flex;align-items:center;gap:0.75rem;padding:0.5rem 0.75rem;margin-bottom:1rem;">
                <div style="width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,var(--blue),var(--blue-dark));display:flex;align-items:center;justify-content:center;font-weight:700;color:white;">{{ substr(auth()->user()->name,0,1) }}</div>
                <div>
                    <div style="font-weight:600;font-size:0.875rem;">{{ auth()->user()->name }}</div>
                    <div style="font-size:0.75rem;color:var(--green);">Agent</div>
                </div>
            </div>
            <div class="sidebar-label">Navigation</div>
            <a href="{{ route('agent.dashboard') }}" class="sidebar-link {{ request()->is('agent/dashboard') ? 'active' : '' }}"><i class="fas fa-gauge"></i> Dashboard</a>
            <a href="{{ route('agent.profile') }}" class="sidebar-link {{ request()->is('agent/profile') ? 'active' : '' }}"><i class="fas fa-user"></i> My Profile</a>
            <a href="{{ route('agent.license') }}" class="sidebar-link {{ request()->is('agent/license') ? 'active' : '' }}"><i class="fas fa-id-card"></i> License</a>
            <a href="{{ route('agent.applications') }}" class="sidebar-link {{ request()->is('agent/applications') ? 'active' : '' }}"><i class="fas fa-file-alt"></i> My Applications</a>
            <div class="sidebar-label">Explore</div>
            <a href="{{ route('jobs.index') }}" class="sidebar-link"><i class="fas fa-briefcase"></i> Browse Jobs</a>
            <a href="{{ route('agents.index') }}" class="sidebar-link"><i class="fas fa-users"></i> All Agents</a>
        </aside>

        {{-- Main --}}
        <main class="dash-content">
            <div class="page-header">
                <h1>Welcome back, {{ auth()->user()->name }}! 👋</h1>
                <p>Here's your agent overview</p>
            </div>

            {{-- Profile completeness --}}
            @php
                $profile = auth()->user()->agentProfile;
                $fields = ['phone','city','state','bio','specialization'];
                $filled = collect($fields)->filter(fn($f) => !empty($profile?->$f))->count();
                $percent = $profile ? round(($filled / count($fields)) * 100) : 0;
            @endphp
            @if($percent < 100)
            <div class="alert alert-info" style="margin-bottom:1.5rem;">
                <div style="flex:1;">
                    <div style="font-weight:600;margin-bottom:0.25rem;">Profile {{ $percent }}% complete</div>
                    <div style="background:rgba(255,255,255,0.1);border-radius:999px;height:6px;margin-top:0.5rem;">
                        <div style="background:var(--blue);height:6px;border-radius:999px;width:{{ $percent }}%;transition:width 0.5s;"></div>
                    </div>
                </div>
                <a href="{{ route('agent.profile') }}" class="btn btn-primary btn-sm" style="flex-shrink:0;">Complete Profile</a>
            </div>
            @endif

            {{-- Stats --}}
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(59,130,246,0.15);color:var(--blue);"><i class="fas fa-file-alt"></i></div>
                    <div class="stat-value">{{ $jobApps->count() }}</div>
                    <div class="stat-label">Job Applications</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(16,185,129,0.15);color:var(--green);"><i class="fas fa-check-circle"></i></div>
                    <div class="stat-value">{{ $jobApps->where('status','hired')->count() }}</div>
                    <div class="stat-label">Hired</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(245,158,11,0.15);color:var(--gold);"><i class="fas fa-id-card"></i></div>
                    <div class="stat-value">{{ $licenseApps->count() }}</div>
                    <div class="stat-label">License Applications</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background:{{ $profile?->license_status === 'approved' ? 'rgba(16,185,129,0.15)' : 'rgba(148,163,184,0.15)' }};color:{{ $profile?->license_status === 'approved' ? 'var(--green)' : 'var(--text-muted)' }};"><i class="fas fa-shield-check"></i></div>
                    <div class="stat-value" style="font-size:1.1rem;">{{ ucfirst($profile?->license_status ?? 'None') }}</div>
                    <div class="stat-label">License Status</div>
                </div>
            </div>

            {{-- Recent Applications --}}
            @if($jobApps->count())
            <div class="card mt-3">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
                    <h2 style="font-size:1.1rem;font-weight:700;">Recent Applications</h2>
                    <a href="{{ route('agent.applications') }}" class="btn btn-outline btn-sm">View All</a>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Job Title</th><th>Company</th><th>Status</th><th>Applied</th></tr></thead>
                        <tbody>
                        @foreach($jobApps->take(5) as $app)
                        <tr>
                            <td><a href="{{ route('jobs.show', $app->jobPosting) }}" style="color:var(--text);text-decoration:none;font-weight:500;">{{ $app->jobPosting->title }}</a></td>
                            <td style="color:var(--text-muted);">{{ $app->jobPosting->user->companyProfile->company_name ?? $app->jobPosting->user->name }}</td>
                            <td>
                                <span class="badge {{ match($app->status) { 'hired'=>'badge-green','shortlisted'=>'badge-blue','rejected'=>'badge-red',default=>'badge-gray' } }}">{{ ucfirst($app->status) }}</span>
                            </td>
                            <td style="color:var(--text-muted);">{{ $app->created_at->diffForHumans() }}</td>
                        </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            {{-- Quick Links --}}
            <div class="grid-2 mt-3">
                <a href="{{ route('agent.license') }}" style="text-decoration:none;">
                    <div class="card" style="display:flex;align-items:center;gap:1rem;transition:transform 0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''">
                        <div style="width:44px;height:44px;border-radius:12px;background:rgba(245,158,11,0.12);display:flex;align-items:center;justify-content:center;font-size:1.1rem;color:var(--gold);"><i class="fas fa-id-card"></i></div>
                        <div><div style="font-weight:700;">Apply for License</div><div style="font-size:0.8rem;color:var(--text-muted);">Submit IRDA license documents</div></div>
                    </div>
                </a>
                <a href="{{ route('jobs.index') }}" style="text-decoration:none;">
                    <div class="card" style="display:flex;align-items:center;gap:1rem;transition:transform 0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''">
                        <div style="width:44px;height:44px;border-radius:12px;background:rgba(59,130,246,0.12);display:flex;align-items:center;justify-content:center;font-size:1.1rem;color:var(--blue);"><i class="fas fa-briefcase"></i></div>
                        <div><div style="font-weight:700;">Browse Jobs</div><div style="font-size:0.8rem;color:var(--text-muted);">Find your next opportunity</div></div>
                    </div>
                </a>
            </div>
        </main>
    </div>
</x-app-layout>
