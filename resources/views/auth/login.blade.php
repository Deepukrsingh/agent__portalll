<x-app-layout>
    <x-slot name="title">Login</x-slot>
    <section style="min-height:calc(100vh - 68px);display:flex;align-items:center;padding:3rem 1rem;">
        <div style="width:100%;max-width:440px;margin:0 auto;">
            <div class="card">
                <div style="text-align:center;margin-bottom:2rem;">
                    <div style="width:56px;height:56px;border-radius:16px;background:rgba(59,130,246,0.15);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;font-size:1.3rem;color:var(--blue);">
                        <i class="fas fa-shield-halved"></i>
                    </div>
                    <h1 style="font-size:1.6rem;font-weight:800;">Welcome back</h1>
                    <p style="color:var(--text-muted);font-size:0.875rem;margin-top:0.25rem;">Sign in to your AgentConnect account</p>
                </div>

                @if(session('status'))
                    <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="you@example.com" required autofocus>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Your password" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.25rem;">
                        <label style="display:flex;align-items:center;gap:0.5rem;font-size:0.875rem;color:var(--text-muted);cursor:pointer;">
                            <input type="checkbox" name="remember"> Remember me
                        </label>
                        @if(Route::has('password.request'))
                            <a href="{{ route('password.request') }}" style="font-size:0.875rem;color:var(--blue-light);">Forgot password?</a>
                        @endif
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:0.75rem;font-size:1rem;">
                        <i class="fas fa-sign-in-alt"></i> Sign In
                    </button>
                </form>

                <div style="border-top:1px solid var(--border);margin-top:1.5rem;padding-top:1.5rem;text-align:center;">
                    <p style="color:var(--text-muted);font-size:0.875rem;margin-bottom:0.75rem;">Don't have an account?</p>
                    <div style="display:flex;gap:0.75rem;justify-content:center;">
                        <a href="{{ route('register') }}?type=agent" class="btn btn-outline btn-sm"><i class="fas fa-user-tie"></i> Join as Agent</a>
                        <a href="{{ route('register') }}?type=company" class="btn btn-gold btn-sm"><i class="fas fa-building"></i> Register Company</a>
                    </div>
                </div>

                <div style="border-top:1px solid var(--border);margin-top:1.5rem;padding-top:1.25rem;">
                    <p style="font-size:0.78rem;color:var(--text-muted);text-align:center;margin-bottom:0.5rem;font-weight:600;">DEMO CREDENTIALS</p>
                    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:0.5rem;font-size:0.78rem;">
                        <div style="background:rgba(255,255,255,0.03);border:1px solid var(--border);border-radius:8px;padding:0.5rem;text-align:center;">
                            <div style="color:var(--blue-light);font-weight:600;">Agent</div>
                            <div style="color:var(--text-muted);">rahul@demo.com</div>
                            <div style="color:var(--text-muted);">password</div>
                        </div>
                        <div style="background:rgba(255,255,255,0.03);border:1px solid var(--border);border-radius:8px;padding:0.5rem;text-align:center;">
                            <div style="color:var(--gold);font-weight:600;">Company</div>
                            <div style="color:var(--text-muted);">hr@futuregenerali.com</div>
                            <div style="color:var(--text-muted);">password</div>
                        </div>
                        <div style="background:rgba(255,255,255,0.03);border:1px solid var(--border);border-radius:8px;padding:0.5rem;text-align:center;">
                            <div style="color:var(--green);font-weight:600;">Admin</div>
                            <div style="color:var(--text-muted);">admin@agentconnect.com</div>
                            <div style="color:var(--text-muted);">password</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
