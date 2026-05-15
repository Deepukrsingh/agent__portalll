<x-app-layout>
    <x-slot name="title">Edit Job</x-slot>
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
            <div class="page-header">
                <h1>Edit Job Posting</h1>
                <p>Update the details for this position</p>
            </div>
            <div class="card" style="max-width:760px;">
                <form method="POST" action="{{ route('company.jobs.update', $jobPosting) }}">
                    @csrf @method('PUT')
                    <div class="form-group">
                        <label class="form-label">Job Title *</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $jobPosting->title) }}" required>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Job Type *</label>
                            <select name="job_type" class="form-control" required>
                                @foreach(['Full-time','Part-time','Contract','Remote'] as $t)
                                    <option value="{{ $t }}" {{ old('job_type',$jobPosting->job_type)===$t?'selected':'' }}>{{ $t }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Salary Range</label>
                            <input type="text" name="salary_range" class="form-control" value="{{ old('salary_range', $jobPosting->salary_range) }}">
                        </div>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">City</label>
                            <input type="text" name="city" class="form-control" value="{{ old('city', $jobPosting->city) }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">State</label>
                            <input type="text" name="state" class="form-control" value="{{ old('state', $jobPosting->state) }}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Experience Required</label>
                        <input type="text" name="experience_required" class="form-control" value="{{ old('experience_required', $jobPosting->experience_required) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Job Description *</label>
                        <textarea name="description" class="form-control" rows="6" required>{{ old('description', $jobPosting->description) }}</textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Requirements</label>
                        <textarea name="requirements" class="form-control" rows="4">{{ old('requirements', $jobPosting->requirements) }}</textarea>
                    </div>
                    <div class="form-group">
                        <label style="display:flex;align-items:center;gap:0.75rem;cursor:pointer;font-size:0.9rem;">
                            <input type="checkbox" name="is_active" value="1" {{ $jobPosting->is_active ? 'checked' : '' }}>
                            <span>Job is Active (visible to applicants)</span>
                        </label>
                    </div>
                    <div style="display:flex;gap:1rem;">
                        <button type="submit" class="btn btn-gold" style="padding:0.75rem 2rem;"><i class="fas fa-save"></i> Update Job</button>
                        <a href="{{ route('company.jobs') }}" class="btn btn-outline" style="padding:0.75rem 1.5rem;">Cancel</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</x-app-layout>
