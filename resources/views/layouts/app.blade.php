<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'AgentConnect' }} – Insurance Agent Platform</title>
    <meta name="description" content="AgentConnect connects insurance agents with top companies. Fast licensing, easy hiring, and career growth – all in one platform.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="/css/premium.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --navy: #0B1120;
            --navy-light: #111827;
            --navy-card: #1a2236;
            --blue: #3B82F6;
            --blue-light: #60A5FA;
            --blue-dark: #1D4ED8;
            --gold: #F59E0B;
            --gold-light: #FCD34D;
            --green: #10B981;
            --red: #EF4444;
            --text: #E2E8F0;
            --text-muted: #94A3B8;
            --border: rgba(59,130,246,0.15);
            --glass: rgba(26,34,54,0.7);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: var(--navy); color: var(--text); min-height: 100vh; }
        .navbar {
            position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
            background: rgba(11,17,32,0.92); backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            padding: 0 2rem; height: 68px;
            display: flex; align-items: center; justify-content: space-between;
        }
        .navbar-brand {
            display: flex; align-items: center; gap: 10px;
            text-decoration: none; font-size: 1.35rem; font-weight: 800;
            background: linear-gradient(135deg, var(--blue-light), var(--gold));
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .logo-icon {
            width: 36px; height: 36px; border-radius: 10px;
            background: linear-gradient(135deg, var(--blue), var(--gold));
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem; color: white; flex-shrink: 0;
            -webkit-text-fill-color: white;
        }
        .nav-links { display: flex; align-items: center; gap: 0.25rem; }
        .nav-link { color: var(--text-muted); text-decoration: none; padding: 0.5rem 0.9rem; border-radius: 8px; font-size: 0.9rem; font-weight: 500; transition: all 0.2s; }
        .nav-link:hover, .nav-link.active { color: var(--text); background: rgba(59,130,246,0.12); }
        .nav-actions { display: flex; align-items: center; gap: 0.5rem; }
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 0.55rem 1.2rem; border-radius: 10px; font-size: 0.9rem; font-weight: 600; text-decoration: none; border: none; cursor: pointer; transition: all 0.2s; }
        .btn-primary { background: linear-gradient(135deg, var(--blue), var(--blue-dark)); color: white; }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 4px 20px rgba(59,130,246,0.4); }
        .btn-outline { background: transparent; color: var(--text); border: 1px solid var(--border); }
        .btn-outline:hover { border-color: var(--blue); color: var(--blue); }
        .btn-gold { background: linear-gradient(135deg, var(--gold), #D97706); color: #111; }
        .btn-gold:hover { transform: translateY(-1px); box-shadow: 0 4px 20px rgba(245,158,11,0.4); }
        .btn-sm { padding: 0.4rem 0.9rem; font-size: 0.82rem; }
        .btn-danger { background: var(--red); color: white; }
        .btn-success { background: var(--green); color: white; }
        .btn-danger:hover { opacity: 0.85; } .btn-success:hover { opacity: 0.85; }
        .main-content { padding-top: 68px; }
        .card { background: var(--navy-card); border: 1px solid var(--border); border-radius: 16px; padding: 1.5rem; }
        .badge { display: inline-flex; align-items: center; gap: 4px; padding: 0.25rem 0.7rem; border-radius: 999px; font-size: 0.75rem; font-weight: 600; }
        .badge-blue { background: rgba(59,130,246,0.15); color: var(--blue-light); }
        .badge-gold { background: rgba(245,158,11,0.15); color: var(--gold); }
        .badge-green { background: rgba(16,185,129,0.15); color: var(--green); }
        .badge-red { background: rgba(239,68,68,0.15); color: var(--red); }
        .badge-gray { background: rgba(148,163,184,0.15); color: var(--text-muted); }
        .alert { padding: 1rem 1.25rem; border-radius: 12px; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.75rem; font-size: 0.9rem; }
        .alert-success { background: rgba(16,185,129,0.12); border: 1px solid rgba(16,185,129,0.3); color: var(--green); }
        .alert-error { background: rgba(239,68,68,0.12); border: 1px solid rgba(239,68,68,0.3); color: var(--red); }
        .alert-info { background: rgba(59,130,246,0.12); border: 1px solid rgba(59,130,246,0.3); color: var(--blue-light); }
        .form-group { margin-bottom: 1.25rem; }
        .form-label { display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.4rem; }
        .form-control { width: 100%; padding: 0.65rem 1rem; border-radius: 10px; background: rgba(255,255,255,0.05); border: 1px solid var(--border); color: var(--text); font-family: inherit; font-size: 0.9rem; transition: all 0.2s; }
        .form-control:focus { outline: none; border-color: var(--blue); box-shadow: 0 0 0 3px rgba(59,130,246,0.15); }
        .form-control::placeholder { color: var(--text-muted); }
        textarea.form-control { resize: vertical; min-height: 100px; }
        select.form-control option { background: var(--navy-card); color: var(--text); }
        .invalid-feedback { color: var(--red); font-size: 0.8rem; margin-top: 0.25rem; }
        .dash-layout { display: flex; min-height: calc(100vh - 68px); }
        .dash-sidebar { width: 240px; flex-shrink: 0; background: var(--navy-card); border-right: 1px solid var(--border); padding: 1.5rem 1rem; position: sticky; top: 68px; height: calc(100vh - 68px); overflow-y: auto; }
        .dash-content { flex: 1; padding: 2rem; max-width: 100%; overflow-x: hidden; }
        .sidebar-label { font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: var(--text-muted); padding: 0.5rem 0.75rem; margin-top: 1rem; }
        .sidebar-link { display: flex; align-items: center; gap: 10px; padding: 0.65rem 0.75rem; border-radius: 10px; color: var(--text-muted); text-decoration: none; font-size: 0.875rem; font-weight: 500; transition: all 0.2s; margin-bottom: 2px; }
        .sidebar-link:hover, .sidebar-link.active { background: rgba(59,130,246,0.12); color: var(--text); }
        .sidebar-link.active { color: var(--blue-light); }
        .sidebar-link i { width: 18px; text-align: center; }
        .page-header { margin-bottom: 2rem; }
        .page-header h1 { font-size: 1.75rem; font-weight: 800; margin-bottom: 0.25rem; }
        .page-header p { color: var(--text-muted); font-size: 0.95rem; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 1rem; margin-bottom: 2rem; }
        .stat-card { background: var(--navy-card); border: 1px solid var(--border); border-radius: 14px; padding: 1.25rem; }
        .stat-icon { width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-bottom: 0.75rem; font-size: 1rem; }
        .stat-value { font-size: 1.75rem; font-weight: 800; }
        .stat-label { font-size: 0.8rem; color: var(--text-muted); margin-top: 2px; }
        .table-wrap { overflow-x: auto; border-radius: 12px; border: 1px solid var(--border); }
        table { width: 100%; border-collapse: collapse; }
        th { padding: 0.85rem 1rem; font-size: 0.78rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-muted); background: rgba(255,255,255,0.03); border-bottom: 1px solid var(--border); text-align: left; }
        td { padding: 0.9rem 1rem; font-size: 0.875rem; border-bottom: 1px solid rgba(255,255,255,0.04); vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: rgba(255,255,255,0.02); }
        .pagination { display: flex; gap: 0.5rem; justify-content: center; margin-top: 1.5rem; flex-wrap: wrap; }
        .pagination a, .pagination span { padding: 0.45rem 0.85rem; border-radius: 8px; font-size: 0.85rem; background: var(--navy-card); border: 1px solid var(--border); color: var(--text-muted); text-decoration: none; transition: all 0.2s; }
        .pagination a:hover { border-color: var(--blue); color: var(--blue-light); }
        .pagination .active span { background: var(--blue); border-color: var(--blue); color: white; }
        .footer { background: var(--navy-card); border-top: 1px solid var(--border); padding: 3rem 2rem 1.5rem; margin-top: 5rem; }
        .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 2rem; max-width: 1200px; margin: 0 auto; }
        .footer-bottom { text-align: center; margin-top: 3rem; padding-top: 1.5rem; border-top: 1px solid var(--border); color: var(--text-muted); font-size: 0.82rem; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 1.5rem; }
        .section { padding: 5rem 0; }
        .text-center { text-align: center; }
        .text-muted { color: var(--text-muted); }
        .text-blue { color: var(--blue-light); }
        .text-gold { color: var(--gold); }
        .text-green { color: var(--green); }
        .text-red { color: var(--red); }
        .flex { display: flex; }
        .items-center { align-items: center; }
        .justify-between { justify-content: space-between; }
        .gap-1 { gap: 0.5rem; } .gap-2 { gap: 1rem; } .gap-3 { gap: 1.5rem; }
        .mt-1{margin-top:.5rem}.mt-2{margin-top:1rem}.mt-3{margin-top:1.5rem}.mt-4{margin-top:2rem}
        .mb-1{margin-bottom:.5rem}.mb-2{margin-bottom:1rem}.mb-3{margin-bottom:1.5rem}.mb-4{margin-bottom:2rem}
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
        .grid-3 { display: grid; grid-template-columns: repeat(3,1fr); gap: 1.5rem; }
        .w-full { width: 100%; }
        @media(max-width:900px){.grid-2,.grid-3{grid-template-columns:1fr}.footer-grid{grid-template-columns:1fr 1fr}.dash-sidebar{display:none}.navbar{padding:0 1rem}}
        @media(max-width:600px){.footer-grid{grid-template-columns:1fr}.nav-links{display:none}}
    </style>
</head>
<body>
<nav class="navbar">
    <a href="{{ route('home') }}" class="navbar-brand">
        <div class="logo-icon"><i class="fas fa-shield-halved"></i></div>
        AgentConnect
    </a>
    <div class="nav-links">
        <a href="{{ route('home') }}" class="nav-link {{ request()->is('/') ? 'active' : '' }}">Home</a>
        <a href="{{ route('agents.index') }}" class="nav-link {{ request()->is('agents*') ? 'active' : '' }}">Agents</a>
        <a href="{{ route('jobs.index') }}" class="nav-link {{ request()->is('jobs*') ? 'active' : '' }}">Jobs</a>
        <a href="{{ route('about') }}" class="nav-link {{ request()->is('about') ? 'active' : '' }}">About</a>
    </div>
    <div class="nav-actions">
        @auth
            @if(auth()->user()->isAgent())
                <a href="{{ route('agent.dashboard') }}" class="btn btn-primary btn-sm"><i class="fas fa-gauge"></i> Dashboard</a>
            @elseif(auth()->user()->isCompany())
                <a href="{{ route('company.dashboard') }}" class="btn btn-primary btn-sm"><i class="fas fa-gauge"></i> Dashboard</a>
            @elseif(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="btn btn-primary btn-sm"><i class="fas fa-gauge"></i> Admin</a>
            @endif
            <form method="POST" action="{{ route('logout') }}" style="display:inline">
                @csrf
                <button type="submit" class="btn btn-outline btn-sm"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="btn btn-outline btn-sm">Login</a>
            <a href="{{ route('register') }}?type=agent" class="btn btn-primary btn-sm"><i class="fas fa-user-plus"></i> Join as Agent</a>
            <a href="{{ route('register') }}?type=company" class="btn btn-gold btn-sm"><i class="fas fa-building"></i> Hire Agents</a>
        @endauth
    </div>
</nav>

<div class="main-content">
    @if(session('success'))
        <div style="position:fixed;bottom:1.5rem;right:1.5rem;z-index:9999;max-width:400px;">
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        </div>
    @endif
    @if(session('error'))
        <div style="position:fixed;bottom:1.5rem;right:1.5rem;z-index:9999;max-width:400px;">
            <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
        </div>
    @endif
    @if(session('info'))
        <div style="position:fixed;bottom:1.5rem;right:1.5rem;z-index:9999;max-width:400px;">
            <div class="alert alert-info"><i class="fas fa-info-circle"></i> {{ session('info') }}</div>
        </div>
    @endif
    {{ $slot }}
</div>

<footer class="footer">
    <div class="footer-grid">
        <div>
            <div class="navbar-brand" style="font-size:1.2rem;margin-bottom:0.75rem;">
                <div class="logo-icon" style="width:30px;height:30px;font-size:0.85rem;"><i class="fas fa-shield-halved"></i></div>
                AgentConnect
            </div>
            <p style="color:var(--text-muted);font-size:0.85rem;margin-top:0.75rem;line-height:1.6;">Connecting insurance agents with top companies. Simplifying licensing, hiring, and career growth.</p>

        </div>
        <div>
            <p style="font-weight:700;margin-bottom:1rem;">Platform</p>
            <div style="display:flex;flex-direction:column;gap:0.5rem;">
                <a href="{{ route('agents.index') }}" style="color:var(--text-muted);text-decoration:none;font-size:0.875rem;">Browse Agents</a>
                <a href="{{ route('jobs.index') }}" style="color:var(--text-muted);text-decoration:none;font-size:0.875rem;">Job Board</a>
                <a href="{{ route('about') }}" style="color:var(--text-muted);text-decoration:none;font-size:0.875rem;">About Us</a>
            </div>
        </div>
        <div>
            <p style="font-weight:700;margin-bottom:1rem;">For Agents</p>
            <div style="display:flex;flex-direction:column;gap:0.5rem;">
                <a href="{{ route('register') }}?type=agent" style="color:var(--text-muted);text-decoration:none;font-size:0.875rem;">Register as Agent</a>
                <a href="{{ route('jobs.index') }}" style="color:var(--text-muted);text-decoration:none;font-size:0.875rem;">Find Jobs</a>
                <a href="{{ route('login') }}" style="color:var(--text-muted);text-decoration:none;font-size:0.875rem;">License Portal</a>
            </div>
        </div>
        <div>
            <p style="font-weight:700;margin-bottom:1rem;">For Companies</p>
            <div style="display:flex;flex-direction:column;gap:0.5rem;">
                <a href="{{ route('register') }}?type=company" style="color:var(--text-muted);text-decoration:none;font-size:0.875rem;">Register Company</a>
                <a href="{{ route('agents.index') }}" style="color:var(--text-muted);text-decoration:none;font-size:0.875rem;">Browse Agents</a>
                <a href="{{ route('login') }}" style="color:var(--text-muted);text-decoration:none;font-size:0.875rem;">Post Jobs</a>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <p>© {{ date('Y') }} AgentConnect · Insurance Agent Platform</p>
    </div>
</footer>
<script>
// Auto-dismiss toasts
setTimeout(()=>{document.querySelectorAll('[style*="position:fixed"]').forEach(el=>{el.style.transition='opacity 0.5s';el.style.opacity='0';setTimeout(()=>el.remove(),500)})},4000);

// Navbar scroll effect
const navbar=document.querySelector('.navbar');
window.addEventListener('scroll',()=>{
  navbar.classList.toggle('scrolled',window.scrollY>20);
},{ passive:true });

// Scroll reveal
const revealEls=document.querySelectorAll('.reveal,.reveal-left,.reveal-right');
const revealObs=new IntersectionObserver((entries)=>{
  entries.forEach(e=>{ if(e.isIntersecting){ e.target.classList.add('visible'); revealObs.unobserve(e.target); } });
},{threshold:0.12});
revealEls.forEach(el=>revealObs.observe(el));

// Animated counter
function animateCounter(el){
  const target=+el.dataset.target;
  const dur=1800;
  const step=target/(dur/16);
  let cur=0;
  const t=setInterval(()=>{
    cur=Math.min(cur+step,target);
    el.textContent=Math.round(cur)+(el.dataset.suffix||'');
    if(cur>=target) clearInterval(t);
  },16);
}
const counterObs=new IntersectionObserver((entries)=>{
  entries.forEach(e=>{ if(e.isIntersecting){ animateCounter(e.target); counterObs.unobserve(e.target); } });
},{threshold:0.5});
document.querySelectorAll('.counter').forEach(el=>counterObs.observe(el));

// 3-D card tilt
document.querySelectorAll('.img-tilt').forEach(card=>{
  card.addEventListener('mousemove',e=>{
    const r=card.getBoundingClientRect();
    const x=((e.clientX-r.left)/r.width-0.5)*14;
    const y=((e.clientY-r.top)/r.height-0.5)*-14;
    card.style.transform=`perspective(800px) rotateY(${x}deg) rotateX(${y}deg) scale(1.02)`;
  });
  card.addEventListener('mouseleave',()=>card.style.transform='');
});
</script>
</body>
</html>
