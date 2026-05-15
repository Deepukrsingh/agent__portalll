<x-app-layout>
    <x-slot name="title">Post a Job</x-slot>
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
            <a href="{{ route('company.jobs.create') }}" class="sidebar-link active"><i class="fas fa-plus"></i> Post a Job</a>
            <a href="{{ route('company.agents') }}" class="sidebar-link"><i class="fas fa-users"></i> Browse Agents</a>
        </aside>
        <main class="dash-content">
            <div class="page-header">
                <h1>Post a New Job</h1>
                <p>Create a job listing to find the right insurance agent</p>
            </div>
            <div class="card" style="max-width:760px;">
                @if($errors->any())
                <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> Please fix the errors below.</div>
                @endif
                <form method="POST" action="{{ route('company.jobs.store') }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Job Title *</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title') }}" placeholder="e.g. Life Insurance Agent" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Job Type *</label>
                            <select name="job_type" class="form-control" required>
                                @foreach(['Full-time','Part-time','Contract','Remote'] as $t)
                                    <option value="{{ $t }}" {{ old('job_type')===$t?'selected':'' }}>{{ $t }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Salary Range</label>
                            <input type="text" name="salary_range" class="form-control" value="{{ old('salary_range') }}" placeholder="e.g. ₹3L–₹6L/year">
                        </div>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">City</label>
                            <input type="text" name="city" class="form-control" value="{{ old('city') }}" placeholder="Mumbai">
                        </div>
                        <div class="form-group">
                            <label class="form-label">State</label>
                            <input type="text" name="state" class="form-control" value="{{ old('state') }}" placeholder="Maharashtra">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Experience Required</label>
                        <input type="text" name="experience_required" class="form-control" value="{{ old('experience_required') }}" placeholder="e.g. 1-3 years or Freshers welcome">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Job Description *</label>
                        <textarea name="description" class="form-control" rows="6" placeholder="Describe the role, responsibilities, and what you're looking for..." required>{{ old('description') }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Requirements (one per line)</label>
                        <textarea name="requirements" class="form-control" rows="4" placeholder="IRDA license required&#10;Strong communication skills&#10;Local network preferred">{{ old('requirements') }}</textarea>
                    </div>
                    <div style="display:flex;gap:1rem;">
                        <button type="submit" class="btn btn-gold" style="padding:0.75rem 2rem;"><i class="fas fa-paper-plane"></i> Post Job</button>
                        <a href="{{ route('company.jobs') }}" class="btn btn-outline" style="padding:0.75rem 1.5rem;">Cancel</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</x-app-layout>
