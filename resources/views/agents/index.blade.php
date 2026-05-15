<x-app-layout>
    <x-slot name="title">Browse Agents</x-slot>
    <section class="section">
        <div class="container">
            <div class="page-header">
                <h1>Browse Agents</h1>
                <p>Discover verified insurance agents across India</p>
            </div>

            {{-- Filters --}}
            <form method="GET" style="display:grid;grid-template-columns:1fr 1fr 1fr auto;gap:1rem;margin-bottom:2rem;align-items:end;">
                <div><input type="text" name="city" class="form-control" placeholder="Filter by city..." value="{{ request('city') }}"></div>
                <div><input type="text" name="state" class="form-control" placeholder="Filter by state..." value="{{ request('state') }}"></div>
                <div><input type="text" name="specialization" class="form-control" placeholder="Specialization..." value="{{ request('specialization') }}"></div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Search</button>
            </form>

            @if($agents->count())
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:1.5rem;">
                @foreach($agents as $agent)
                <a href="{{ route('agents.show', $agent) }}" style="text-decoration:none;">
                    <div class="card" style="height:100%;transition:transform 0.2s,box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 40px rgba(59,130,246,0.15)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
                        <div style="display:flex;align-items:center;gap:1rem;margin-bottom:1rem;">
                            <div style="width:52px;height:52px;border-radius:50%;background:linear-gradient(135deg,var(--blue),var(--blue-dark));display:flex;align-items:center;justify-content:center;font-size:1.2rem;font-weight:700;color:white;flex-shrink:0;">{{ substr($agent->name,0,1) }}</div>
                            <div>
                                <div style="font-weight:700;font-size:0.95rem;">{{ $agent->name }}</div>
                                <div style="font-size:0.8rem;color:var(--text-muted);">{{ $agent->agentProfile->specialization ?? 'Insurance Agent' }}</div>
                            </div>
                        </div>
                        @if($agent->agentProfile)
                        <div style="display:flex;flex-wrap:wrap;gap:0.5rem;margin-bottom:1rem;">
                            @if($agent->agentProfile->city)<span class="badge badge-gray"><i class="fas fa-location-dot"></i> {{ $agent->agentProfile->city }}, {{ $agent->agentProfile->state }}</span>@endif
                            @if($agent->agentProfile->experience_years)<span class="badge badge-blue">{{ $agent->agentProfile->experience_years }} yrs exp</span>@endif
                            @if($agent->agentProfile->license_status === 'approved')<span class="badge badge-green"><i class="fas fa-check"></i> Licensed</span>@endif
                        </div>
                        <p style="font-size:0.85rem;color:var(--text-muted);line-height:1.5;">{{ Str::limit($agent->agentProfile->bio, 100) }}</p>
                        @endif
                    </div>
                </a>
                @endforeach
            </div>
            <div class="pagination">{{ $agents->appends(request()->query())->links() }}</div>
            @else
            <div style="text-align:center;padding:4rem;color:var(--text-muted);">
                <i class="fas fa-user-slash" style="font-size:3rem;margin-bottom:1rem;"></i>
                <p>No agents found. Try different filters.</p>
            </div>
            @endif
        </div>
    </section>
</x-app-layout>
