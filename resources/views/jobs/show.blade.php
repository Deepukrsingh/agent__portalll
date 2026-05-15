<x-app-layout>
    <x-slot name="title">{{ $jobPosting->title }}</x-slot>
    <section class="section">
        <div class="container" style="max-width:800px;">
            <a href="{{ route('jobs.index') }}" style="color:var(--text-muted);text-decoration:none;font-size:0.875rem;display:inline-flex;align-items:center;gap:0.5rem;margin-bottom:1.5rem;"><i class="fas fa-arrow-left"></i> Back to Jobs</a>

            <div class="card" style="margin-bottom:1.5rem;">
                <div style="display:flex;align-items:flex-start;gap:1.5rem;margin-bottom:1.5rem;">
                    <div style="width:60px;height:60px;border-radius:16px;background:rgba(59,130,246,0.12);display:flex;align-items:center;justify-content:center;font-size:1.4rem;color:var(--blue-light);flex-shrink:0;">
                        <i class="fas fa-building"></i>
                    </div>
                    <div style="flex:1;">
                        <h1 style="font-size:1.75rem;font-weight:800;margin-bottom:0.25rem;">{{ $jobPosting->title }}</h1>
                        <p style="color:var(--blue-light);font-weight:600;font-size:1rem;margin-bottom:0.75rem;">{{ $jobPosting->user->companyProfile->company_name ?? $jobPosting->user->name }}</p>
                        <div style="display:flex;gap:0.75rem;flex-wrap:wrap;">
                            <span class="badge {{ $jobPosting->job_type === 'Remote' ? 'badge-green' : 'badge-blue' }}">{{ $jobPosting->job_type }}</span>
                            @if($jobPosting->city)<span class="badge badge-gray"><i class="fas fa-location-dot"></i> {{ $jobPosting->city }}, {{ $jobPosting->state }}</span>@endif
                            @if($jobPosting->salary_range)<span class="badge badge-gold"><i class="fas fa-indian-rupee-sign"></i> {{ $jobPosting->salary_range }}</span>@endif
                            @if($jobPosting->experience_required)<span class="badge badge-gray"><i class="fas fa-clock"></i> {{ $jobPosting->experience_required }}</span>@endif
                        </div>
                    </div>
                    <div style="font-size:0.8rem;color:var(--text-muted);white-space:nowrap;">{{ $jobPosting->created_at->diffForHumans() }}</div>
                </div>

                <h3 style="font-weight:700;margin-bottom:0.75rem;">Job Description</h3>
                <div style="color:var(--text-muted);line-height:1.8;white-space:pre-line;margin-bottom:1.5rem;">{{ $jobPosting->description }}</div>

                @if($jobPosting->requirements)
                <h3 style="font-weight:700;margin-bottom:0.75rem;">Requirements</h3>
                <ul style="list-style:none;display:flex;flex-direction:column;gap:0.5rem;margin-bottom:1.5rem;">
                    @foreach(explode("\n", $jobPosting->requirements) as $req)
                    @if(trim($req))
                    <li style="display:flex;align-items:flex-start;gap:0.5rem;color:var(--text-muted);font-size:0.9rem;">
                        <i class="fas fa-check" style="color:var(--green);margin-top:3px;flex-shrink:0;"></i> {{ trim($req) }}
                    </li>
                    @endif
                    @endforeach
                </ul>
                @endif
            </div>

            {{-- Apply Section --}}
            @auth
                @if(auth()->user()->isAgent())
                    @if($hasApplied)
                        <div class="alert alert-success"><i class="fas fa-check-circle"></i> You have already applied for this job.</div>
                    @else
                    <div class="card">
                        <h3 style="font-weight:700;margin-bottom:1rem;">Apply for this Job</h3>
                        <form method="POST" action="{{ route('jobs.apply', $jobPosting) }}">
                            @csrf
                            <div class="form-group">
                                <label class="form-label">Cover Letter (optional)</label>
                                <textarea name="cover_letter" class="form-control" rows="5" placeholder="Tell the company why you'd be a great fit...">{{ old('cover_letter') }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-primary" style="padding:0.75rem 2rem;"><i class="fas fa-paper-plane"></i> Submit Application</button>
                        </form>
                    </div>
                    @endif
                @endif
            @else
            <div class="card" style="text-align:center;padding:2rem;">
                <p style="color:var(--text-muted);margin-bottom:1rem;">You need to be logged in as an agent to apply.</p>
                <div style="display:flex;gap:1rem;justify-content:center;">
                    <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
                    <a href="{{ route('register') }}?type=agent" class="btn btn-primary"><i class="fas fa-user-plus"></i> Register as Agent</a>
                </div>
            </div>
            @endauth
        </div>
    </section>
</x-app-layout>
