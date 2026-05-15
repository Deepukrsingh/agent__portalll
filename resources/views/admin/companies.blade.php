<x-app-layout>
    <x-slot name="title">Admin – Companies</x-slot>
    <div class="dash-layout">
        <aside class="dash-sidebar">
            <div style="display:flex;align-items:center;gap:0.75rem;padding:0.5rem 0.75rem;margin-bottom:1rem;">
                <div style="width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,#A78BFA,#7C3AED);display:flex;align-items:center;justify-content:center;font-weight:700;color:white;">A</div>
                <div><div style="font-weight:600;font-size:0.875rem;">Admin</div><div style="font-size:0.75rem;color:#A78BFA;">Super Admin</div></div>
            </div>
            <div class="sidebar-label">Management</div>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link"><i class="fas fa-gauge"></i> Dashboard</a>
            <a href="{{ route('admin.agents') }}" class="sidebar-link"><i class="fas fa-user-tie"></i> Agents</a>
            <a href="{{ route('admin.companies') }}" class="sidebar-link active"><i class="fas fa-building"></i> Companies</a>
            <a href="{{ route('admin.licenses') }}" class="sidebar-link"><i class="fas fa-id-card"></i> Licenses</a>
            <div class="sidebar-label">Public</div>
            <a href="{{ route('home') }}" class="sidebar-link"><i class="fas fa-home"></i> View Site</a>
        </aside>
        <main class="dash-content">
            <div class="page-header">
                <h1>Manage Companies</h1>
                <p>Review and approve company accounts</p>
            </div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Company</th><th>Contact</th><th>Location</th><th>Status</th><th>Actions</th></tr></thead>
                    <tbody>
                    @forelse($companies as $company)
                    <tr>
                        <td>
                            <div style="font-weight:600;">{{ $company->companyProfile?->company_name ?? $company->name }}</div>
                            <div style="font-size:0.78rem;color:var(--text-muted);">{{ $company->companyProfile?->industry ?? 'Insurance' }}</div>
                        </td>
                        <td style="color:var(--text-muted);">{{ $company->email }}</td>
                        <td style="color:var(--text-muted);">{{ $company->companyProfile?->city ? $company->companyProfile->city.', '.$company->companyProfile->state : '—' }}</td>
                        <td><span class="badge {{ $company->companyProfile?->is_approved ? 'badge-green' : 'badge-gold' }}">{{ $company->companyProfile?->is_approved ? 'Approved' : 'Pending' }}</span></td>
                        <td>
                            @if(!$company->companyProfile?->is_approved)
                            <form method="POST" action="{{ route('admin.companies.approve', $company) }}" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm"><i class="fas fa-check"></i> Approve</button>
                            </form>
                            @else
                            <span style="color:var(--green);font-size:0.85rem;"><i class="fas fa-check-circle"></i> Approved</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" style="text-align:center;color:var(--text-muted);padding:2rem;">No companies found.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="pagination">{{ $companies->appends(request()->query())->links() }}</div>
        </main>
    </div>
</x-app-layout>
