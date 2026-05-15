<x-app-layout>
    <x-slot name="title">{{ $user->name }}</x-slot>
    <section class="section">
        <div class="container" style="max-width:800px;">
            <a href="{{ route('agents.index') }}" style="color:var(--text-muted);text-decoration:none;font-size:0.875rem;display:inline-flex;align-items:center;gap:0.5rem;margin-bottom:1.5rem;"><i class="fas fa-arrow-left"></i> Back to Agents</a>
            <div class="card" style="margin-bottom:1.5rem;">
                <div style="display:flex;align-items:center;gap:1.5rem;margin-bottom:1.5rem;">
                    <div style="width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,var(--blue),var(--blue-dark));display:flex;align-items:center;justify-content:center;font-size:2rem;font-weight:700;color:white;flex-shrink:0;">{{ substr($user->name,0,1) }}</div>
                    <div>
                        <h1 style="font-size:1.75rem;font-weight:800;margin-bottom:0.25rem;">{{ $user->name }}</h1>
                        <p style="color:var(--blue-light);font-weight:500;">{{ $user->agentProfile->specialization ?? 'Insurance Agent' }}</p>
                        <div style="display:flex;gap:0.5rem;flex-wrap:wrap;margin-top:0.5rem;">
                            @if($user->agentProfile?->city)<span class="badge badge-gray"><i class="fas fa-location-dot"></i> {{ $user->agentProfile->city }}, {{ $user->agentProfile->state }}</span>@endif
                            @if($user->agentProfile?->experience_years)<span class="badge badge-blue">{{ $user->agentProfile->experience_years }} years experience</span>@endif
                            @if($user->agentProfile?->license_status === 'approved')<span class="badge badge-green"><i class="fas fa-check-circle"></i> Licensed</span>@endif
                            @if($user->agentProfile?->is_available)<span class="badge badge-gold">Available for hire</span>@endif
                        </div>
                    </div>
                </div>
                @if($user->agentProfile?->bio)
                <div>
                    <h3 style="font-weight:700;margin-bottom:0.5rem;">About</h3>
                    <p style="color:var(--text-muted);line-height:1.7;">{{ $user->agentProfile->bio }}</p>
                </div>
                @endif
            </div>
            @auth
                @if(auth()->user()->isCompany())
                <div class="card" style="text-align:center;padding:2rem;">
                    <h3 style="margin-bottom:0.5rem;">Interested in this agent?</h3>
                    <p style="color:var(--text-muted);margin-bottom:1rem;font-size:0.875rem;">Post a job and agents like {{ $user->name }} can apply directly.</p>
                    <a href="{{ route('company.jobs.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Post a Job</a>
                </div>
                @endif
            @else
            <div class="card" style="text-align:center;padding:2rem;">
                <p style="color:var(--text-muted);margin-bottom:1rem;font-size:0.875rem;">Register as a company to contact agents and post jobs.</p>
                <a href="{{ route('register') }}?type=company" class="btn btn-gold"><i class="fas fa-building"></i> Register as Company</a>
            </div>
            @endauth
        </div>
    </section>
</x-app-layout>
