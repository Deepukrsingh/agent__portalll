<x-app-layout>
    <x-slot name="title">About</x-slot>
    <section class="section">
        <div class="container" style="max-width:900px;">
            <div style="text-align:center;margin-bottom:3rem;">
                <h1 style="font-size:2.75rem;font-weight:900;margin-bottom:1rem;">About AgentConnect</h1>
                <p style="color:var(--text-muted);font-size:1.1rem;line-height:1.7;max-width:650px;margin:0 auto;">A modern software platform built to transform how insurance agents connect with companies — simplifying licensing, hiring, and career growth.</p>
            </div>

            <div class="card" style="margin-bottom:2rem;display:grid;grid-template-columns:1fr 1fr;gap:2rem;align-items:center;">
                <div>
                    <h2 style="font-size:1.5rem;font-weight:800;margin-bottom:1rem;">The Problem</h2>
                    <p style="color:var(--text-muted);line-height:1.8;margin-bottom:1rem;">The insurance industry in India faces a critical challenge: the process of connecting qualified insurance agents with companies is fragmented, slow, and paper-heavy.</p>
                    <p style="color:var(--text-muted);line-height:1.8;">Licensing is complex, hiring is inefficient, and there is no centralized platform to bridge agents and companies.</p>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                    @foreach([['icon'=>'fas fa-clock','color'=>'var(--red)','label'=>'Slow Hiring'],['icon'=>'fas fa-file-circle-xmark','color'=>'var(--gold)','label'=>'Paper Licensing'],['icon'=>'fas fa-link-slash','color'=>'var(--blue)','label'=>'No Central Hub'],['icon'=>'fas fa-user-slash','color'=>'#A78BFA','label'=>'Agent Underemployed']] as $p)
                    <div style="background:rgba(255,255,255,0.03);border:1px solid var(--border);border-radius:12px;padding:1.25rem;text-align:center;">
                        <div style="font-size:1.5rem;color:{{ $p['color'] }};margin-bottom:0.5rem;"><i class="{{ $p['icon'] }}"></i></div>
                        <div style="font-size:0.8rem;font-weight:600;color:var(--text-muted);">{{ $p['label'] }}</div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="card" style="margin-bottom:2rem;">
                <h2 style="font-size:1.5rem;font-weight:800;margin-bottom:1rem;">Our Solution</h2>
                <div class="grid-3">
                    @foreach([['icon'=>'fas fa-user-check','color'=>'var(--blue)','title'=>'Agent Portal','desc'=>'Aspiring agents register, complete their profile, and apply for insurance licenses through a streamlined digital process.'],['icon'=>'fas fa-building-columns','color'=>'var(--gold)','title'=>'Company Portal','desc'=>'Insurance companies browse verified agent profiles, post jobs, and manage the entire hiring workflow from one dashboard.'],['icon'=>'fas fa-shield-halved','color'=>'var(--green)','title'=>'License Hub','desc'=>'End-to-end license application tracking from submission to approval, replacing slow paper-based processes.']] as $sol)
                    <div style="text-align:center;padding:1.5rem;">
                        <div style="width:56px;height:56px;border-radius:16px;background:{{ $sol['color'] }}20;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;font-size:1.3rem;color:{{ $sol['color'] }};"><i class="{{ $sol['icon'] }}"></i></div>
                        <h3 style="font-weight:700;margin-bottom:0.5rem;">{{ $sol['title'] }}</h3>
                        <p style="color:var(--text-muted);font-size:0.875rem;line-height:1.6;">{{ $sol['desc'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="card">
                <h2 style="font-size:1.5rem;font-weight:800;margin-bottom:1.5rem;">Platform Details</h2>
                <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:1rem;">
                    @foreach([['label'=>'Category','value'=>'Software Platform','icon'=>'fas fa-code','color'=>'var(--blue)'],['label'=>'Domain','value'=>'FinTech / InsurTech','icon'=>'fas fa-chart-line','color'=>'var(--gold)'],['label'=>'Target Users','value'=>'Agents & Companies','icon'=>'fas fa-users','color'=>'var(--green)'],['label'=>'Region','value'=>'India Nationwide','icon'=>'fas fa-map','color'=>'#A78BFA']] as $detail)
                    <div style="background:rgba(255,255,255,0.03);border:1px solid var(--border);border-radius:12px;padding:1.25rem;">
                        <div style="font-size:0.75rem;color:{{ $detail['color'] }};font-weight:600;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.5rem;"><i class="{{ $detail['icon'] }}"></i> {{ $detail['label'] }}</div>
                        <div style="font-weight:700;font-size:0.95rem;">{{ $detail['value'] }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
