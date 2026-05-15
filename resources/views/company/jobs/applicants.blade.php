<x-app-layout>
    <x-slot name="title">Applicants – {{ $jobPosting->title }}</x-slot>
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
            <a href="{{ route('company.jobs') }}" style="color:var(--text-muted);text-decoration:none;font-size:0.875rem;display:inline-flex;align-items:center;gap:0.5rem;margin-bottom:1.5rem;"><i class="fas fa-arrow-left"></i> Back to Jobs</a>
            <div class="page-header">
                <h1>Applicants for "{{ $jobPosting->title }}"</h1>
                <p>{{ $applicants->count() }} application(s) received</p>
            </div>

            @if($applicants->count())
            <div style="display:flex;flex-direction:column;gap:1rem;">
                @foreach($applicants as $app)
                <div class="card" style="display:grid;grid-template-columns:auto 1fr auto;gap:1.5rem;align-items:start;">
                    <div style="width:52px;height:52px;border-radius:50%;background:linear-gradient(135deg,var(--blue),var(--blue-dark));display:flex;align-items:center;justify-content:center;font-size:1.2rem;font-weight:700;color:white;flex-shrink:0;">{{ substr($app->user->name,0,1) }}</div>
                    <div>
                        <div style="font-weight:700;font-size:0.95rem;">{{ $app->user->name }}</div>
                        <div style="color:var(--text-muted);font-size:0.85rem;margin-bottom:0.5rem;">{{ $app->user->agentProfile->specialization ?? 'Insurance Agent' }} @if($app->user->agentProfile?->city)· {{ $app->user->agentProfile->city }}@endif</div>
                        <div style="display:flex;gap:0.5rem;flex-wrap:wrap;margin-bottom:0.75rem;">
                            @if($app->user->agentProfile?->experience_years)<span class="badge badge-blue">{{ $app->user->agentProfile->experience_years }} yrs exp</span>@endif
                            @if($app->user->agentProfile?->license_status === 'approved')<span class="badge badge-green"><i class="fas fa-check"></i> Licensed</span>@endif
                        </div>
                        @if($app->cover_letter)
                        <div style="background:rgba(255,255,255,0.03);border:1px solid var(--border);border-radius:10px;padding:0.75rem;font-size:0.875rem;color:var(--text-muted);line-height:1.6;">{{ Str::limit($app->cover_letter, 200) }}</div>
                        @endif
                        <div style="font-size:0.8rem;color:var(--text-muted);margin-top:0.5rem;">Applied {{ $app->created_at->diffForHumans() }}</div>
                    </div>
                    <div style="display:flex;flex-direction:column;gap:0.5rem;align-items:flex-end;">
                        <span class="badge {{ match($app->status) { 'hired'=>'badge-green','shortlisted'=>'badge-blue','rejected'=>'badge-red',default=>'badge-gray' } }}">{{ ucfirst($app->status) }}</span>
                        <form method="POST" action="{{ route('company.applicant.status', $app) }}" style="display:flex;flex-direction:column;gap:0.35rem;min-width:140px;">
                            @csrf
                            <select name="status" class="form-control" style="font-size:0.8rem;padding:0.4rem 0.75rem;" onchange="this.form.submit()">
                                @foreach(['applied','shortlisted','hired','rejected'] as $s)
                                    <option value="{{ $s }}" {{ $app->status===$s?'selected':'' }}>{{ ucfirst($s) }}</option>
                                @endforeach
                            </select>
                        </form>
                        <a href="{{ route('agents.show', $app->user) }}" class="btn btn-outline btn-sm" style="width:100%;justify-content:center;"><i class="fas fa-eye"></i> View Profile</a>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="card" style="text-align:center;padding:3rem;color:var(--text-muted);">
                <i class="fas fa-users" style="font-size:3rem;margin-bottom:1rem;"></i>
                <p>No applications received yet. Share the job link to attract candidates.</p>
            </div>
            @endif
        </main>
    </div>
</x-app-layout>
