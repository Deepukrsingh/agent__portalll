<x-app-layout>
    <x-slot name="title">My Profile</x-slot>
    <div class="dash-layout">
        <aside class="dash-sidebar">
            <div style="display:flex;align-items:center;gap:0.75rem;padding:0.5rem 0.75rem;margin-bottom:1rem;">
                <div style="width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,var(--blue),var(--blue-dark));display:flex;align-items:center;justify-content:center;font-weight:700;color:white;">{{ substr(auth()->user()->name,0,1) }}</div>
                <div><div style="font-weight:600;font-size:0.875rem;">{{ auth()->user()->name }}</div><div style="font-size:0.75rem;color:var(--green);">Agent</div></div>
            </div>
            <div class="sidebar-label">Navigation</div>
            <a href="{{ route('agent.dashboard') }}" class="sidebar-link"><i class="fas fa-gauge"></i> Dashboard</a>
            <a href="{{ route('agent.profile') }}" class="sidebar-link active"><i class="fas fa-user"></i> My Profile</a>
            <a href="{{ route('agent.license') }}" class="sidebar-link"><i class="fas fa-id-card"></i> License</a>
            <a href="{{ route('agent.applications') }}" class="sidebar-link"><i class="fas fa-file-alt"></i> My Applications</a>
            <div class="sidebar-label">Explore</div>
            <a href="{{ route('jobs.index') }}" class="sidebar-link"><i class="fas fa-briefcase"></i> Browse Jobs</a>
        </aside>
        <main class="dash-content">
            <div class="page-header">
                <h1>My Profile</h1>
                <p>Update your agent profile information</p>
            </div>
            <div class="card" style="max-width:700px;">
                @if($errors->any())
                <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> Please fix the errors below.</div>
                @endif
                <form method="POST" action="{{ route('agent.profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" value="{{ $user->name }}" disabled style="opacity:0.6;">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="text" class="form-control" value="{{ $user->email }}" disabled style="opacity:0.6;">
                        </div>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->agentProfile->phone) }}" placeholder="+91 98765 00000">
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Specialization</label>
                            <select name="specialization" class="form-control">
                                <option value="">Select...</option>
                                @foreach(['Life Insurance','Health Insurance','Motor Insurance','Travel Insurance','Home Insurance','Term Insurance','General Insurance'] as $s)
                                    <option value="{{ $s }}" {{ old('specialization',$user->agentProfile->specialization)===$s?'selected':'' }}>{{ $s }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">City</label>
                            <input type="text" name="city" class="form-control" value="{{ old('city', $user->agentProfile->city) }}" placeholder="Mumbai">
                        </div>
                        <div class="form-group">
                            <label class="form-label">State</label>
                            <input type="text" name="state" class="form-control" value="{{ old('state', $user->agentProfile->state) }}" placeholder="Maharashtra">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Years of Experience</label>
                        <input type="number" name="experience_years" class="form-control" value="{{ old('experience_years', $user->agentProfile->experience_years) }}" min="0" max="50">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Bio / About Me</label>
                        <textarea name="bio" class="form-control" rows="5" placeholder="Tell companies about yourself, your experience, and expertise...">{{ old('bio', $user->agentProfile->bio) }}</textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Upload Resume (PDF/DOC, max 5MB)</label>
                        <input type="file" name="resume" class="form-control" accept=".pdf,.doc,.docx">
                        @if($user->agentProfile->resume_path)
                        <div style="font-size:0.8rem;color:var(--green);margin-top:0.4rem;"><i class="fas fa-check"></i> Resume uploaded</div>
                        @endif
                    </div>
                    <div class="form-group">
                        <label style="display:flex;align-items:center;gap:0.75rem;cursor:pointer;font-size:0.9rem;">
                            <input type="checkbox" name="is_available" value="1" {{ $user->agentProfile->is_available ? 'checked' : '' }}>
                            <span>I am available for hire</span>
                        </label>
                    </div>
                    <button type="submit" class="btn btn-primary" style="padding:0.75rem 2rem;"><i class="fas fa-save"></i> Save Changes</button>
                </form>
            </div>
        </main>
    </div>
</x-app-layout>
