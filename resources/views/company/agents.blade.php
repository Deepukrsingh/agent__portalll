<x-app-layout>
    <x-slot name="title">Browse Agents</x-slot>
    <div class="dash-layout">
        <aside class="dash-sidebar">
            <div style="display:flex;align-items:center;gap:0.75rem;padding:0.5rem 0.75rem;margin-bottom:1rem;">
                <div style="width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,var(--gold),#D97706);display:flex;align-items:center;justify-content:center;font-weight:700;color:#111;">{{ substr(auth()->user()->name,0,1) }}</div>
                <div><div style="font-weight:600;font-size:0.875rem;">{{ auth()->user()->companyProfile->company_name ?? auth()->user()->name }}</div><div style="font-size:0.75rem;color:var(--gold);">Company</div></div>
            </div>
            <div class="sidebar-label">Navigation</div>
            <a href="{{ route('company.dashboard') }}" class="sidebar-link"><i class="fas fa-gauge"></i> Dashboard</a>
            <a href="{{ route('company.profile') }}" class="sidebar-link"><i class="fas fa-building"></i> Company Profile</a>
            <a href="{{ route('company.jobs') }}" class="sidebar-link"><i class="fas fa-briefcase"></i> My Jobs</a>
            <a href="{{ route('company.jobs.create') }}" class="sidebar-link"><i class="fas fa-plus"></i> Post a Job</a>
            <a href="{{ route('company.agents') }}" class="sidebar-link active"><i class="fas fa-users"></i> Browse Agents</a>
        </aside>
        <main class="dash-content">
            <div class="page-header">
                <h1>Browse Agents</h1>
                <p>Find the perfect insurance agent for your team</p>
            </div>
            <form method="GET" style="display:grid;grid-template-columns:1fr 1fr auto;gap:1rem;margin-bottom:2rem;align-items:end;">
                <div><input type="text" name="city" class="form-control" placeholder="Filter by city..." value="{{ request('city') }}"></div>
                <div><input type="text" name="state" class="form-control" placeholder="Filter by state..." value="{{ request('state') }}"></div>
                <button type="submit" class="btn btn-gold"><i class="fas fa-search"></i> Search</button>
            </form>
            @if($agents->count())
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:1.5rem;">
                @foreach($agents as $agent)
                <div class="card" style="transition:transform 0.2s,box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 40px rgba(245,158,11,0.1)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
                    <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1rem;">
                        <div style="width:52px;height:52px;border-radius:50%;background:linear-gradient(135deg,var(--blue),var(--blue-dark));display:flex;align-items:center;justify-content:center;font-size:1.2rem;font-weight:700;color:white;flex-shrink:0;">{{ substr($agent->name,0,1) }}</div>
                        <div>
                            <div style="font-weight:700;font-size:0.95rem;">{{ $agent->name }}</div>
                            <div style="font-size:0.8rem;color:var(--text-muted);">{{ $agent->agentProfile->specialization ?? 'Insurance Agent' }}</div>
                        </div>
                    </div>
                    @if($agent->agentProfile)
                    <div style="display:flex;flex-wrap:wrap;gap:0.5rem;margin-bottom:0.75rem;">
                        @if($agent->agentProfile->city)<span class="badge badge-gray"><i class="fas fa-location-dot"></i> {{ $agent->agentProfile->city }}</span>@endif
                        @if($agent->agentProfile->experience_years)<span class="badge badge-blue">{{ $agent->agentProfile->experience_years }} yrs</span>@endif
                        @if($agent->agentProfile->license_status === 'approved')<span class="badge badge-green"><i class="fas fa-check"></i> Licensed</span>@endif
                        @if($agent->agentProfile->is_available)<span class="badge badge-gold">Available</span>@endif
                    </div>
                    <p style="font-size:0.8rem;color:var(--text-muted);line-height:1.5;margin-bottom:1rem;">{{ Str::limit($agent->agentProfile->bio, 80) }}</p>
                    @endif
                    <a href="{{ route('agents.show', $agent) }}" class="btn btn-outline btn-sm" style="width:100%;justify-content:center;"><i class="fas fa-eye"></i> View Full Profile</a>
                </div>
                @endforeach
            </div>
            <div class="pagination">{{ $agents->appends(request()->query())->links() }}</div>
            @else
            <div class="card" style="text-align:center;padding:3rem;color:var(--text-muted);"><i class="fas fa-user-slash" style="font-size:3rem;margin-bottom:1rem;"></i><p>No agents found. Try different filters.</p></div>
            @endif
        </main>
    </div>
</x-app-layout>
