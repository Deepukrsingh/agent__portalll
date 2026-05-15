<x-app-layout>
    <x-slot name="title">Job Board</x-slot>
    <section class="section">
        <div class="container">
            <div class="page-header">
                <h1>Job Board</h1>
                <p>Discover insurance job opportunities from leading companies</p>
            </div>
            <form method="GET" style="display:grid;grid-template-columns:1fr 1fr 1fr auto;gap:1rem;margin-bottom:2rem;align-items:end;">
                <div><input type="text" name="city" class="form-control" placeholder="City..." value="{{ request('city') }}"></div>
                <div><input type="text" name="state" class="form-control" placeholder="State..." value="{{ request('state') }}"></div>
                <div>
                    <select name="job_type" class="form-control">
                        <option value="">All Types</option>
                        @foreach(['Full-time','Part-time','Contract','Remote'] as $t)
                            <option value="{{ $t }}" {{ request('job_type')===$t?'selected':'' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Search</button>
            </form>

            @if($jobs->count())
            <div style="display:flex;flex-direction:column;gap:1rem;">
                @foreach($jobs as $job)
                <a href="{{ route('jobs.show', $job) }}" style="text-decoration:none;">
                    <div class="card" style="display:grid;grid-template-columns:auto 1fr auto;gap:1.5rem;align-items:center;transition:transform 0.2s,box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 8px 30px rgba(59,130,246,0.15)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
                        <div style="width:52px;height:52px;border-radius:14px;background:rgba(59,130,246,0.12);display:flex;align-items:center;justify-content:center;font-size:1.2rem;color:var(--blue-light);">
                            <i class="fas fa-building"></i>
                        </div>
                        <div>
                            <div style="display:flex;align-items:center;gap:0.75rem;margin-bottom:0.25rem;flex-wrap:wrap;">
                                <span style="font-weight:700;font-size:1rem;color:var(--text);">{{ $job->title }}</span>
                                <span class="badge {{ $job->job_type === 'Remote' ? 'badge-green' : 'badge-blue' }}">{{ $job->job_type }}</span>
                            </div>
                            <div style="color:var(--blue-light);font-size:0.875rem;font-weight:500;margin-bottom:0.5rem;">{{ $job->user->companyProfile->company_name ?? $job->user->name }}</div>
                            <div style="display:flex;gap:1rem;flex-wrap:wrap;">
                                @if($job->city)<span style="font-size:0.8rem;color:var(--text-muted);"><i class="fas fa-location-dot"></i> {{ $job->city }}, {{ $job->state }}</span>@endif
                                @if($job->salary_range)<span style="font-size:0.8rem;color:var(--gold);"><i class="fas fa-indian-rupee-sign"></i> {{ $job->salary_range }}</span>@endif
                                @if($job->experience_required)<span style="font-size:0.8rem;color:var(--text-muted);"><i class="fas fa-clock"></i> {{ $job->experience_required }}</span>@endif
                            </div>
                        </div>
                        <div style="text-align:right;flex-shrink:0;">
                            <div style="font-size:0.75rem;color:var(--text-muted);">{{ $job->created_at->diffForHumans() }}</div>
                            <div class="btn btn-primary btn-sm" style="margin-top:0.5rem;">View Job <i class="fas fa-arrow-right"></i></div>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
            <div class="pagination">{{ $jobs->appends(request()->query())->links() }}</div>
            @else
            <div style="text-align:center;padding:4rem;color:var(--text-muted);">
                <i class="fas fa-briefcase" style="font-size:3rem;margin-bottom:1rem;"></i>
                <p>No jobs found. Try different filters.</p>
            </div>
            @endif
        </div>
    </section>
</x-app-layout>
