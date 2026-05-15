<x-app-layout>
    <x-slot name="title">Admin – License Applications</x-slot>
    <div class="dash-layout">
        <aside class="dash-sidebar">
            <div style="display:flex;align-items:center;gap:0.75rem;padding:0.5rem 0.75rem;margin-bottom:1rem;">
                <div style="width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,#A78BFA,#7C3AED);display:flex;align-items:center;justify-content:center;font-weight:700;color:white;">A</div>
                <div><div style="font-weight:600;font-size:0.875rem;">Admin</div><div style="font-size:0.75rem;color:#A78BFA;">Super Admin</div></div>
            </div>
            <div class="sidebar-label">Management</div>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link"><i class="fas fa-gauge"></i> Dashboard</a>
            <a href="{{ route('admin.agents') }}" class="sidebar-link"><i class="fas fa-user-tie"></i> Agents</a>
            <a href="{{ route('admin.companies') }}" class="sidebar-link"><i class="fas fa-building"></i> Companies</a>
            <a href="{{ route('admin.licenses') }}" class="sidebar-link active"><i class="fas fa-id-card"></i> Licenses</a>
            <div class="sidebar-label">Public</div>
            <a href="{{ route('home') }}" class="sidebar-link"><i class="fas fa-home"></i> View Site</a>
        </aside>
        <main class="dash-content">
            <div class="page-header">
                <h1>License Applications</h1>
                <p>Review and approve IRDA license applications</p>
            </div>
            <div style="display:flex;gap:0.5rem;margin-bottom:1.5rem;">
                @foreach(['','pending','approved','rejected'] as $s)
                <a href="{{ route('admin.licenses') }}{{ $s ? '?status='.$s : '' }}" class="btn {{ request('status')===$s && $s!=='' ? 'btn-primary' : 'btn-outline' }} btn-sm">{{ $s ? ucfirst($s) : 'All' }}</a>
                @endforeach
            </div>
            <div style="display:flex;flex-direction:column;gap:1rem;">
                @forelse($applications as $app)
                <div class="card">
                    <div style="display:grid;grid-template-columns:1fr auto;gap:1rem;align-items:start;">
                        <div>
                            <div style="display:flex;align-items:center;gap:0.75rem;margin-bottom:0.5rem;">
                                <div style="width:40px;height:40px;border-radius:50%;background:rgba(59,130,246,0.15);display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--blue-light);font-size:0.9rem;">{{ substr($app->user->name,0,1) }}</div>
                                <div>
                                    <div style="font-weight:700;">{{ $app->user->name }}</div>
                                    <div style="font-size:0.78rem;color:var(--text-muted);">{{ $app->user->email }}</div>
                                </div>
                            </div>
                            <div style="display:flex;gap:0.75rem;flex-wrap:wrap;margin-bottom:0.5rem;">
                                <span class="badge badge-blue">{{ $app->license_type }}</span>
                                <span class="badge {{ match($app->status) { 'approved'=>'badge-green','rejected'=>'badge-red',default=>'badge-gold' } }}">{{ ucfirst($app->status) }}</span>
                                <span style="font-size:0.78rem;color:var(--text-muted);">{{ $app->created_at->format('d M Y') }}</span>
                            </div>
                            @if($app->document_path)
                            <a href="{{ Storage::url($app->document_path) }}" target="_blank" class="btn btn-outline btn-sm"><i class="fas fa-file-pdf"></i> View Document</a>
                            @endif
                            @if($app->admin_notes)
                            <div style="margin-top:0.5rem;font-size:0.85rem;color:var(--text-muted);">Notes: {{ $app->admin_notes }}</div>
                            @endif
                        </div>
                        @if($app->status === 'pending')
                        <form method="POST" action="{{ route('admin.licenses.update', $app) }}" style="display:flex;flex-direction:column;gap:0.5rem;min-width:200px;">
                            @csrf
                            <textarea name="admin_notes" class="form-control" rows="2" placeholder="Optional notes..." style="font-size:0.8rem;"></textarea>
                            <div style="display:flex;gap:0.5rem;">
                                <button type="submit" name="status" value="approved" class="btn btn-success btn-sm" style="flex:1;justify-content:center;"><i class="fas fa-check"></i> Approve</button>
                                <button type="submit" name="status" value="rejected" class="btn btn-danger btn-sm" style="flex:1;justify-content:center;"><i class="fas fa-times"></i> Reject</button>
                            </div>
                        </form>
                        @endif
                    </div>
                </div>
                @empty
                <div class="card" style="text-align:center;padding:3rem;color:var(--text-muted);">
                    <i class="fas fa-id-card" style="font-size:3rem;margin-bottom:1rem;"></i>
                    <p>No license applications{{ request('status') ? ' with status '.request('status') : '' }}.</p>
                </div>
                @endforelse
            </div>
            <div class="pagination">{{ $applications->appends(request()->query())->links() }}</div>
        </main>
    </div>
</x-app-layout>
