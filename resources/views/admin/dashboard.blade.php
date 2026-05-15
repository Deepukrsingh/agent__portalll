<x-app-layout>
    <x-slot name="title">Admin Dashboard</x-slot>
    <div class="dash-layout">
        <aside class="dash-sidebar">
            <div style="display:flex;align-items:center;gap:0.75rem;padding:0.5rem 0.75rem;margin-bottom:1rem;">
                <div style="width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,#A78BFA,#7C3AED);display:flex;align-items:center;justify-content:center;font-weight:700;color:white;">A</div>
                <div><div style="font-weight:600;font-size:0.875rem;">Admin</div><div style="font-size:0.75rem;color:#A78BFA;">Super Admin</div></div>
            </div>
            <div class="sidebar-label">Management</div>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link active"><i class="fas fa-gauge"></i> Dashboard</a>
            <a href="{{ route('admin.agents') }}" class="sidebar-link"><i class="fas fa-user-tie"></i> Agents</a>
            <a href="{{ route('admin.companies') }}" class="sidebar-link"><i class="fas fa-building"></i> Companies</a>
            <a href="{{ route('admin.licenses') }}" class="sidebar-link"><i class="fas fa-id-card"></i> Licenses</a>
            <div class="sidebar-label">Public</div>
            <a href="{{ route('home') }}" class="sidebar-link"><i class="fas fa-home"></i> View Site</a>
        </aside>
        <main class="dash-content">
            <div class="page-header">
                <h1>Admin Dashboard</h1>
                <p>Platform overview and management controls</p>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(59,130,246,0.15);color:var(--blue);"><i class="fas fa-users"></i></div>
                    <div class="stat-value">{{ $stats['total_users'] }}</div>
                    <div class="stat-label">Total Users</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(16,185,129,0.15);color:var(--green);"><i class="fas fa-user-tie"></i></div>
                    <div class="stat-value">{{ $stats['agents'] }}</div>
                    <div class="stat-label">Agents</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(245,158,11,0.15);color:var(--gold);"><i class="fas fa-building"></i></div>
                    <div class="stat-value">{{ $stats['companies'] }}</div>
                    <div class="stat-label">Companies</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(239,68,68,0.15);color:var(--red);"><i class="fas fa-clock"></i></div>
                    <div class="stat-value">{{ $stats['pending_agents'] }}</div>
                    <div class="stat-label">Pending Agents</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(167,139,250,0.15);color:#A78BFA;"><i class="fas fa-id-card"></i></div>
                    <div class="stat-value">{{ $stats['pending_licenses'] }}</div>
                    <div class="stat-label">Pending Licenses</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(59,130,246,0.15);color:var(--blue);"><i class="fas fa-briefcase"></i></div>
                    <div class="stat-value">{{ $stats['active_jobs'] }}</div>
                    <div class="stat-label">Active Jobs</div>
                </div>
            </div>

            <div class="grid-2 mt-3">
                {{-- Recent Users --}}
                <div class="card">
                    <h2 style="font-size:1rem;font-weight:700;margin-bottom:1rem;">Recent Users</h2>
                    <div style="display:flex;flex-direction:column;gap:0.5rem;">
                        @foreach($recentUsers as $u)
                        <div style="display:flex;align-items:center;justify-content:space-between;padding:0.5rem 0;border-bottom:1px solid rgba(255,255,255,0.04);">
                            <div style="display:flex;align-items:center;gap:0.75rem;">
                                <div style="width:32px;height:32px;border-radius:50%;background:{{ $u->role==='agent'?'rgba(59,130,246,0.2)':($u->role==='company'?'rgba(245,158,11,0.2)':'rgba(167,139,250,0.2)') }};display:flex;align-items:center;justify-content:center;font-size:0.8rem;font-weight:700;color:{{ $u->role==='agent'?'var(--blue-light)':($u->role==='company'?'var(--gold)':'#A78BFA') }};">{{ substr($u->name,0,1) }}</div>
                                <div>
                                    <div style="font-size:0.875rem;font-weight:500;">{{ $u->name }}</div>
                                    <div style="font-size:0.75rem;color:var(--text-muted);">{{ $u->email }}</div>
                                </div>
                            </div>
                            <span class="badge {{ $u->role==='agent'?'badge-blue':($u->role==='company'?'badge-gold':'badge-gray') }}">{{ $u->role }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Pending Licenses --}}
                <div class="card">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;">
                        <h2 style="font-size:1rem;font-weight:700;">Pending Licenses</h2>
                        <a href="{{ route('admin.licenses') }}" class="btn btn-outline btn-sm">View All</a>
                    </div>
                    @if($pendingLicenses->count())
                    <div style="display:flex;flex-direction:column;gap:0.75rem;">
                        @foreach($pendingLicenses as $lic)
                        <div style="display:flex;align-items:center;justify-content:space-between;padding:0.75rem;background:rgba(255,255,255,0.03);border:1px solid var(--border);border-radius:10px;">
                            <div>
                                <div style="font-size:0.875rem;font-weight:600;">{{ $lic->user->name }}</div>
                                <div style="font-size:0.78rem;color:var(--text-muted);">{{ $lic->license_type }}</div>
                            </div>
                            <span class="badge badge-gold">Pending</span>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div style="text-align:center;color:var(--text-muted);padding:1.5rem;font-size:0.875rem;"><i class="fas fa-check-circle" style="font-size:1.5rem;margin-bottom:0.5rem;display:block;"></i>All caught up!</div>
                    @endif
                </div>
            </div>
        </main>
    </div>
</x-app-layout>
