<x-app-layout>
    <x-slot name="title">License Applications</x-slot>
    <div class="dash-layout">
        <aside class="dash-sidebar">
            <div style="display:flex;align-items:center;gap:0.75rem;padding:0.5rem 0.75rem;margin-bottom:1rem;">
                <div style="width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,var(--blue),var(--blue-dark));display:flex;align-items:center;justify-content:center;font-weight:700;color:white;">{{ substr(auth()->user()->name,0,1) }}</div>
                <div><div style="font-weight:600;font-size:0.875rem;">{{ auth()->user()->name }}</div><div style="font-size:0.75rem;color:var(--green);">Agent</div></div>
            </div>
            <div class="sidebar-label">Navigation</div>
            <a href="{{ route('agent.dashboard') }}" class="sidebar-link"><i class="fas fa-gauge"></i> Dashboard</a>
            <a href="{{ route('agent.profile') }}" class="sidebar-link"><i class="fas fa-user"></i> My Profile</a>
            <a href="{{ route('agent.license') }}" class="sidebar-link active"><i class="fas fa-id-card"></i> License</a>
            <a href="{{ route('agent.applications') }}" class="sidebar-link"><i class="fas fa-file-alt"></i> My Applications</a>
            <div class="sidebar-label">Explore</div>
            <a href="{{ route('jobs.index') }}" class="sidebar-link"><i class="fas fa-briefcase"></i> Browse Jobs</a>
        </aside>
        <main class="dash-content">
            <div class="page-header">
                <h1>License Applications</h1>
                <p>Manage your IRDA insurance license applications</p>
            </div>

            {{-- Submit New --}}
            <div class="card mb-3">
                <h2 style="font-size:1.1rem;font-weight:700;margin-bottom:1.25rem;">Apply for New License</h2>
                <form method="POST" action="{{ route('agent.license.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label">License Type *</label>
                            <select name="license_type" class="form-control" required>
                                <option value="">Select license type...</option>
                                @foreach(['Life Insurance Agent','General Insurance Agent','Health Insurance Agent','Composite Insurance Agent','Motor Insurance Agent'] as $type)
                                    <option value="{{ $type }}">{{ $type }}</option>
                                @endforeach
                            </select>
                            @error('license_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Document (PDF/JPG/PNG, max 5MB) *</label>
                            <input type="file" name="document" class="form-control" accept=".pdf,.jpg,.png" required>
                            @error('document')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Submit Application</button>
                </form>
            </div>

            {{-- Existing Applications --}}
            @if($applications->count())
            <div class="card">
                <h2 style="font-size:1.1rem;font-weight:700;margin-bottom:1rem;">My Applications</h2>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>License Type</th><th>Status</th><th>Admin Notes</th><th>Submitted</th></tr></thead>
                        <tbody>
                        @foreach($applications as $app)
                        <tr>
                            <td style="font-weight:500;">{{ $app->license_type }}</td>
                            <td>
                                <span class="badge {{ match($app->status) { 'approved'=>'badge-green','rejected'=>'badge-red',default=>'badge-gold' } }}">
                                    <i class="fas fa-{{ match($app->status) { 'approved'=>'check','rejected'=>'xmark',default=>'clock' } }}"></i>
                                    {{ ucfirst($app->status) }}
                                </span>
                            </td>
                            <td style="color:var(--text-muted);font-size:0.875rem;">{{ $app->admin_notes ?? '—' }}</td>
                            <td style="color:var(--text-muted);">{{ $app->created_at->format('d M Y') }}</td>
                        </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @else
            <div class="card" style="text-align:center;padding:2rem;color:var(--text-muted);">
                <i class="fas fa-id-card" style="font-size:2.5rem;margin-bottom:0.75rem;"></i>
                <p>No license applications yet. Submit your first application above.</p>
            </div>
            @endif
        </main>
    </div>
</x-app-layout>
