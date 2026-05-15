<x-app-layout>
    <x-slot name="title">Company Profile</x-slot>
    <div class="dash-layout">
        <aside class="dash-sidebar">
            <div style="display:flex;align-items:center;gap:0.75rem;padding:0.5rem 0.75rem;margin-bottom:1rem;">
                <div style="width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,var(--gold),#D97706);display:flex;align-items:center;justify-content:center;font-weight:700;color:#111;">{{ substr(auth()->user()->name,0,1) }}</div>
                <div><div style="font-weight:600;font-size:0.875rem;">{{ $user->companyProfile->company_name ?? $user->name }}</div><div style="font-size:0.75rem;color:var(--gold);">Company</div></div>
            </div>
            <div class="sidebar-label">Navigation</div>
            <a href="{{ route('company.dashboard') }}" class="sidebar-link"><i class="fas fa-gauge"></i> Dashboard</a>
            <a href="{{ route('company.profile') }}" class="sidebar-link active"><i class="fas fa-building"></i> Company Profile</a>
            <a href="{{ route('company.jobs') }}" class="sidebar-link"><i class="fas fa-briefcase"></i> My Jobs</a>
            <a href="{{ route('company.jobs.create') }}" class="sidebar-link"><i class="fas fa-plus"></i> Post a Job</a>
            <a href="{{ route('company.agents') }}" class="sidebar-link"><i class="fas fa-users"></i> Browse Agents</a>
        </aside>
        <main class="dash-content">
            <div class="page-header">
                <h1>Company Profile</h1>
                <p>Update your company information</p>
            </div>
            <div class="card" style="max-width:700px;">
                <form method="POST" action="{{ route('company.profile.update') }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Company Name *</label>
                        <input type="text" name="company_name" class="form-control" value="{{ old('company_name', $user->companyProfile->company_name) }}" required>
                        @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">GST Number</label>
                            <input type="text" name="gst_number" class="form-control" value="{{ old('gst_number', $user->companyProfile->gst_number) }}" placeholder="22AAAAA0000A1Z5">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Website</label>
                            <input type="url" name="website" class="form-control" value="{{ old('website', $user->companyProfile->website) }}" placeholder="https://yourcompany.com">
                        </div>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">City</label>
                            <input type="text" name="city" class="form-control" value="{{ old('city', $user->companyProfile->city) }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">State</label>
                            <input type="text" name="state" class="form-control" value="{{ old('state', $user->companyProfile->state) }}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">About Company</label>
                        <textarea name="about" class="form-control" rows="5" placeholder="Tell agents about your company, culture, and what you're looking for...">{{ old('about', $user->companyProfile->about) }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-gold" style="padding:0.75rem 2rem;"><i class="fas fa-save"></i> Save Changes</button>
                </form>
            </div>
        </main>
    </div>
</x-app-layout>
