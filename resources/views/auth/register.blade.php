<x-app-layout>
    <x-slot name="title">{{ $type === 'company' ? 'Company' : 'Agent' }} Registration</x-slot>
    <section style="min-height:calc(100vh - 68px);display:flex;align-items:center;padding:3rem 1rem;">
        <div style="width:100%;max-width:540px;margin:0 auto;">
            {{-- Type Toggle --}}
            <div style="display:flex;gap:0;background:var(--navy-card);border:1px solid var(--border);border-radius:12px;padding:4px;margin-bottom:2rem;">
                <a href="{{ route('register') }}?type=agent" style="flex:1;text-align:center;padding:0.65rem;border-radius:8px;font-weight:600;font-size:0.9rem;text-decoration:none;transition:all 0.2s;{{ $type !== 'company' ? 'background:var(--blue);color:white;' : 'color:var(--text-muted);' }}"><i class="fas fa-user-tie"></i> Register as Agent</a>
                <a href="{{ route('register') }}?type=company" style="flex:1;text-align:center;padding:0.65rem;border-radius:8px;font-weight:600;font-size:0.9rem;text-decoration:none;transition:all 0.2s;{{ $type === 'company' ? 'background:var(--gold);color:#111;' : 'color:var(--text-muted);' }}"><i class="fas fa-building"></i> Register as Company</a>
            </div>

            <div class="card">
                <div style="text-align:center;margin-bottom:2rem;">
                    <div style="width:56px;height:56px;border-radius:16px;background:{{ $type === 'company' ? 'rgba(245,158,11,0.15)' : 'rgba(59,130,246,0.15)' }};display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;font-size:1.3rem;color:{{ $type === 'company' ? 'var(--gold)' : 'var(--blue)' }};">
                        <i class="fas fa-{{ $type === 'company' ? 'building' : 'user-tie' }}"></i>
                    </div>
                    <h1 style="font-size:1.5rem;font-weight:800;">{{ $type === 'company' ? 'Company' : 'Agent' }} Registration</h1>
                    <p style="color:var(--text-muted);font-size:0.875rem;margin-top:0.25rem;">Create your {{ $type === 'company' ? 'company' : 'agent' }} account</p>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <input type="hidden" name="role" value="{{ $type === 'company' ? 'company' : 'agent' }}">

                    <div class="form-group">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Your full name" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="you@example.com" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Min. 8 characters" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Repeat password" required>
                    </div>

                    <button type="submit" class="btn {{ $type === 'company' ? 'btn-gold' : 'btn-primary' }} w-full" style="width:100%;justify-content:center;padding:0.75rem;font-size:1rem;">
                        <i class="fas fa-user-plus"></i> Create Account
                    </button>
                </form>
                <p style="text-align:center;margin-top:1.25rem;color:var(--text-muted);font-size:0.875rem;">
                    Already have an account? <a href="{{ route('login') }}" style="color:var(--blue-light);font-weight:600;">Sign in</a>
                </p>
            </div>
        </div>
    </section>
</x-app-layout>
