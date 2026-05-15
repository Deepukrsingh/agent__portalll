<x-app-layout>
    <x-slot name="title">Home</x-slot>

    {{-- ══════════ HERO ══════════ --}}
    <section class="hero-section">
        <div class="hero-glow"></div>

        {{-- floating particles --}}
        <div class="hero-particles">
            @foreach([['8%','15%','14px','rgba(59,130,246,0.6)','8s','0.6','-25px'],['80%','20%','8px','rgba(245,158,11,0.5)','11s','0.4','-20px'],['15%','70%','6px','rgba(16,185,129,0.5)','7s','0.5','-18px'],['70%','75%','12px','rgba(59,130,246,0.4)','13s','0.35','-30px'],['45%','10%','5px','rgba(245,158,11,0.6)','9s','0.7','-15px'],['90%','50%','9px','rgba(167,139,250,0.4)','10s','0.4','-22px']] as $p)
            <div class="particle" style="left:{{$p[0]}};top:{{$p[1]}};width:{{$p[2]}};height:{{$p[2]}};background:{{$p[3]}};--dur:{{$p[4]}};--op:{{$p[5]}};--travel:{{$p[6]}};border-radius:50%;"></div>
            @endforeach
        </div>

        <div class="container" style="position:relative;z-index:2;display:grid;grid-template-columns:1fr 1fr;gap:4rem;align-items:center;padding-top:4rem;padding-bottom:4rem;">
            {{-- Left --}}
            <div class="reveal-left">

                <h1 style="font-size:3.5rem;font-weight:900;line-height:1.1;margin-bottom:1.25rem;">
                    <span class="gradient-text">Connect. License.</span><br>
                    <span style="color:white;">Hire Insurance</span><br>
                    <span style="color:var(--gold);">Agents.</span>
                </h1>
                <p style="color:var(--text-muted);font-size:1.1rem;line-height:1.7;margin-bottom:2rem;max-width:480px;">
                    The modern platform that bridges aspiring insurance agents with top companies. Simplify licensing, streamline hiring, and grow your career — all in one place.
                </p>
                <div style="display:flex;gap:1rem;flex-wrap:wrap;">
                    <a href="{{ route('register') }}?type=agent" class="btn btn-primary" style="padding:0.85rem 1.75rem;font-size:1rem;">
                        <i class="fas fa-user-plus"></i> Join as Agent
                    </a>
                    <a href="{{ route('register') }}?type=company" class="btn btn-gold" style="padding:0.85rem 1.75rem;font-size:1rem;">
                        <i class="fas fa-building"></i> I'm Hiring
                    </a>
                    <a href="{{ route('jobs.index') }}" class="btn btn-outline" style="padding:0.85rem 1.75rem;font-size:1rem;">
                        <i class="fas fa-briefcase"></i> Browse Jobs
                    </a>
                </div>

                {{-- Live stats --}}
                <div style="display:flex;gap:2rem;margin-top:2.5rem;padding-top:2rem;border-top:1px solid var(--border);">
                    @php $stats=[\App\Models\User::where('role','agent')->count(),\App\Models\User::where('role','company')->count(),\App\Models\JobPosting::where('is_active',true)->count(),\App\Models\LicenseApplication::where('status','approved')->count()]; @endphp
                    @foreach([[$stats[0],'Agents','fas fa-user-tie','var(--blue-light)'],[$stats[1],'Companies','fas fa-building','var(--gold)'],[$stats[2],'Live Jobs','fas fa-briefcase','var(--green)'],[$stats[3],'Licensed','fas fa-id-card','#A78BFA']] as $s)
                    <div style="text-align:center;">
                        <div style="font-size:1.8rem;font-weight:900;color:{{$s[3]}};"><span class="counter" data-target="{{$s[0]}}" data-suffix="+">{{$s[0]}}+</span></div>
                        <div style="font-size:0.78rem;color:var(--text-muted);margin-top:2px;"><i class="{{$s[2]}}" style="margin-right:4px;"></i>{{$s[1]}}</div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Right: Agent photo + floating badges --}}
            <div class="reveal-right" style="position:relative;display:flex;justify-content:center;align-items:center;">
                {{-- Glow ring --}}
                <div style="position:absolute;width:400px;height:400px;border-radius:50%;background:radial-gradient(circle,rgba(59,130,246,0.15),transparent 70%);animation:breathe 6s ease-in-out infinite;"></div>

                <div class="img-tilt" style="position:relative;z-index:2;">
                    <img src="/img/agent_hero.png" alt="Insurance Agent" class="img-float img-glow"
                         style="width:340px;height:420px;object-fit:cover;border-radius:24px;border:1px solid rgba(59,130,246,0.3);">

                    {{-- Float badge: Licensed --}}
                    <div class="float-badge" style="top:-20px;right:-30px;background:linear-gradient(135deg,var(--green),#059669);">
                        <i class="fas fa-check-circle"></i> IRDA Licensed
                    </div>

                    {{-- Float badge: Hired --}}
                    <div class="float-badge" style="bottom:40px;left:-40px;background:linear-gradient(135deg,var(--blue),var(--blue-dark));animation-delay:1.5s;">
                        <i class="fas fa-handshake"></i> Just Hired!
                    </div>

                    {{-- Float badge: New Job --}}
                    <div style="position:absolute;bottom:-20px;right:-10px;background:linear-gradient(135deg,var(--gold),#D97706);color:#111;font-size:0.72rem;font-weight:700;padding:0.35rem 0.75rem;border-radius:999px;box-shadow:0 4px 15px rgba(245,158,11,0.4);animation:badgeFloat 5s 0.8s ease-in-out infinite;">
                        <i class="fas fa-star"></i> 4.9★ Rating
                    </div>
                </div>
            </div>
        </div>

        {{-- Scroll indicator --}}
        <div style="position:absolute;bottom:2rem;left:50%;transform:translateX(-50%);display:flex;flex-direction:column;align-items:center;gap:8px;opacity:0.4;animation:blobB 2s ease-in-out infinite;">
            <span style="font-size:0.75rem;letter-spacing:0.1em;text-transform:uppercase;">Scroll</span>
            <i class="fas fa-chevron-down"></i>
        </div>
    </section>

    {{-- ══════════ HOW IT WORKS ══════════ --}}
    <section style="padding:6rem 0;background:linear-gradient(180deg,var(--navy) 0%,#0d1a35 100%);">
        <div class="container text-center reveal">
            <div class="section-label"><i class="fas fa-route"></i> HOW IT WORKS</div>
            <h2 style="font-size:2.5rem;font-weight:800;margin-bottom:1rem;">Three simple steps</h2>
            <p style="color:var(--text-muted);max-width:550px;margin:0 auto 4rem;font-size:1rem;line-height:1.6;">Whether you're an agent looking for a job or a company seeking talent, AgentConnect makes it seamless.</p>

            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:2rem;position:relative;">
                @foreach([['01','Register','Create your profile in under 2 minutes. No paperwork, no hassle.','fas fa-user-plus','rgba(59,130,246,0.15)','var(--blue)'],['02','Get Licensed','Upload your documents and apply for IRDA license approval directly through the platform.','fas fa-id-card','rgba(245,158,11,0.15)','var(--gold)'],['03','Connect & Hire','Companies browse verified agents. Agents apply to jobs. Get hired faster than ever before.','fas fa-handshake','rgba(16,185,129,0.15)','var(--green)']] as $i => $step)
                <div class="step-card card reveal" style="text-align:center;position:relative;animation-delay:{{$i*0.15}}s;">
                    <div class="step-num" style="background:linear-gradient(135deg,{{$step[4]}},transparent);border-color:{{$step[5]}};color:{{$step[5]}};">{{$step[0]}}</div>
                    <div style="width:56px;height:56px;border-radius:16px;background:{{$step[4]}};display:flex;align-items:center;justify-content:center;font-size:1.3rem;color:{{$step[5]}};margin:0 auto 1rem;transition:transform 0.3s;" class="feature-icon">
                        <i class="{{$step[3]}}"></i>
                    </div>
                    <h3 style="font-size:1.2rem;font-weight:700;margin-bottom:0.75rem;">{{$step[1]}}</h3>
                    <p style="color:var(--text-muted);font-size:0.9rem;line-height:1.6;">{{$step[2]}}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ══════════ DASHBOARD IMAGE SECTION ══════════ --}}
    <section style="padding:6rem 0;overflow:hidden;">
        <div class="container" style="display:grid;grid-template-columns:1fr 1fr;gap:5rem;align-items:center;">
            <div class="reveal-left">
                <div class="section-label"><i class="fas fa-chart-line"></i> PLATFORM OVERVIEW</div>
                <h2 style="font-size:2.2rem;font-weight:800;line-height:1.2;margin-bottom:1.25rem;">Everything you need, in one powerful dashboard</h2>
                <p style="color:var(--text-muted);line-height:1.8;margin-bottom:2rem;">Track license applications, manage job postings, review applicants, and grow your insurance network — all from a single, beautifully designed interface.</p>
                <div style="display:flex;flex-direction:column;gap:0.75rem;">
                    @foreach(['Real-time license application tracking','Smart agent discovery with filters','Company hiring workflow management','Admin approval and oversight controls'] as $f)
                    <div style="display:flex;align-items:center;gap:0.75rem;font-size:0.9rem;">
                        <div style="width:22px;height:22px;border-radius:50%;background:rgba(16,185,129,0.15);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="fas fa-check" style="font-size:0.65rem;color:var(--green);"></i></div>
                        <span style="color:var(--text-muted);">{{$f}}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="reveal-right" style="position:relative;">
                <div style="position:absolute;inset:-30px;background:radial-gradient(circle at 50% 50%,rgba(59,130,246,0.1),transparent 70%);border-radius:50%;"></div>
                <img src="/img/dashboard.png" alt="Platform Dashboard" class="img-tilt"
                     style="width:100%;border-radius:20px;border:1px solid rgba(59,130,246,0.2);box-shadow:0 20px 60px rgba(0,0,0,0.5),0 0 40px rgba(59,130,246,0.15);position:relative;z-index:1;">
            </div>
        </div>
    </section>

    {{-- ══════════ FEATURES GRID ══════════ --}}
    <section style="padding:6rem 0;background:linear-gradient(180deg,#0a1628 0%,var(--navy) 100%);">
        <div class="container text-center reveal">
            <div class="section-label"><i class="fas fa-star"></i> FEATURES</div>
            <h2 style="font-size:2.3rem;font-weight:800;margin-bottom:4rem;">Everything you need</h2>
            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1.5rem;text-align:left;">
                @foreach([['fas fa-id-card','License Management','rgba(59,130,246,0.15)','var(--blue)','Submit, track, and manage IRDA license applications with real-time status updates.'],['fas fa-search','Smart Agent Discovery','rgba(245,158,11,0.15)','var(--gold)','Companies can filter agents by city, state, specialization, and experience with ease.'],['fas fa-briefcase','Job Board','rgba(16,185,129,0.15)','var(--green)','Browse and apply to curated insurance job openings from verified companies across India.'],['fas fa-gauge','Role Dashboards','rgba(167,139,250,0.15)','#A78BFA','Dedicated, feature-rich dashboards for agents, companies, and platform administrators.'],['fas fa-file-alt','Application Tracking','rgba(59,130,246,0.15)','var(--blue)','Track every job application status — applied, shortlisted, hired — from one place.'],['fas fa-crown','Admin Control Panel','rgba(245,158,11,0.15)','var(--gold)','Full platform visibility with approval workflows, analytics, and user management.']] as $i => $f)
                <div class="feature-card reveal" style="animation-delay:{{$i*0.1}}s;">
                    <div class="feature-icon" style="background:{{$f[2]}};color:{{$f[3]}};">
                        <i class="{{$f[0]}}"></i>
                    </div>
                    <h3 style="font-weight:700;margin-bottom:0.5rem;">{{$f[1]}}</h3>
                    <p style="color:var(--text-muted);font-size:0.875rem;line-height:1.6;">{{$f[4]}}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ══════════ INDIA MAP + NETWORK ══════════ --}}
    <section style="padding:6rem 0;overflow:hidden;">
        <div class="container" style="display:grid;grid-template-columns:1fr 1fr;gap:5rem;align-items:center;">
            <div class="reveal-left" style="position:relative;">
                <div class="map-container">
                    <img src="/img/india_map.png" alt="Agents across India" class="img-float">
                    {{-- Map city pings --}}
                    <div class="map-ping" style="top:28%;left:32%;--delay:0s;"></div>
                    <div class="map-ping" style="top:42%;left:48%;animation-delay:0.5s;"></div>
                    <div class="map-ping" style="top:65%;left:38%;animation-delay:1s;background:var(--blue);box-shadow:0 0 10px rgba(59,130,246,0.6);"></div>
                    <div class="map-ping" style="top:55%;left:60%;animation-delay:1.5s;background:var(--blue-light);"></div>
                    <div class="map-ping" style="top:35%;left:55%;animation-delay:0.3s;background:#A78BFA;box-shadow:0 0 10px rgba(167,139,250,0.6);"></div>
                </div>
            </div>
            <div class="reveal-right">
                <div class="section-label"><i class="fas fa-map-location-dot"></i> NATIONWIDE NETWORK</div>
                <h2 style="font-size:2.2rem;font-weight:800;margin-bottom:1.25rem;">Agents across every corner of India</h2>
                <p style="color:var(--text-muted);line-height:1.8;margin-bottom:2rem;">From Mumbai to Chennai, Delhi to Hyderabad — our growing network of verified insurance agents covers every major city and state in India.</p>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">
                    @foreach([['500+','Registered Agents','var(--blue-light)','fas fa-users'],['50+','Partner Cities','var(--gold)','fas fa-city'],['28','States Covered','var(--green)','fas fa-map'],['95%','Satisfaction Rate','#A78BFA','fas fa-star']] as $s)
                    <div style="background:var(--navy-card);border:1px solid var(--border);border-radius:14px;padding:1.25rem;transition:transform 0.2s,box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 30px rgba(59,130,246,0.12)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
                        <div style="font-size:1.75rem;font-weight:900;color:{{$s[2]}};margin-bottom:4px;">{{$s[0]}}</div>
                        <div style="font-size:0.8rem;color:var(--text-muted);"><i class="{{$s[3]}}" style="margin-right:4px;"></i>{{$s[1]}}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ══════════ LATEST JOBS ══════════ --}}
    @php $latestJobs = \App\Models\JobPosting::where('is_active',true)->with('user.companyProfile')->latest()->take(4)->get(); @endphp
    @if($latestJobs->count())
    <section style="padding:6rem 0;background:linear-gradient(180deg,var(--navy),#0d1a35);">
        <div class="container">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:3rem;" class="reveal">
                <div>
                    <div class="section-label"><i class="fas fa-fire"></i> LATEST OPENINGS</div>
                    <h2 style="font-size:2rem;font-weight:800;">Hot Jobs This Week</h2>
                </div>
                <a href="{{ route('jobs.index') }}" class="btn btn-outline">View All Jobs <i class="fas fa-arrow-right"></i></a>
            </div>
            <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:1.25rem;">
                @foreach($latestJobs as $i => $job)
                <a href="{{ route('jobs.show', $job) }}" style="text-decoration:none;" class="reveal" style="animation-delay:{{$i*0.1}}s;">
                    <div class="card job-card" style="display:flex;gap:1rem;align-items:flex-start;cursor:pointer;">
                        <div style="width:48px;height:48px;border-radius:14px;background:rgba(59,130,246,0.12);display:flex;align-items:center;justify-content:center;font-size:1.1rem;color:var(--blue-light);flex-shrink:0;">
                            <i class="fas fa-building"></i>
                        </div>
                        <div style="flex:1;min-width:0;">
                            <div style="font-weight:700;color:var(--text);margin-bottom:3px;">{{ $job->title }}</div>
                            <div style="color:var(--blue-light);font-size:0.82rem;font-weight:500;margin-bottom:0.5rem;">{{ $job->user->companyProfile->company_name ?? $job->user->name }}</div>
                            <div style="display:flex;gap:0.6rem;flex-wrap:wrap;">
                                <span class="badge {{ $job->job_type==='Remote'?'badge-green':'badge-blue' }}">{{ $job->job_type }}</span>
                                @if($job->city)<span style="font-size:0.75rem;color:var(--text-muted);"><i class="fas fa-location-dot"></i> {{ $job->city }}, {{ $job->state }}</span>@endif
                                @if($job->salary_range)<span style="font-size:0.75rem;color:var(--gold);"><i class="fas fa-indian-rupee-sign"></i> {{ $job->salary_range }}</span>@endif
                            </div>
                        </div>
                        <div style="font-size:0.72rem;color:var(--text-muted);white-space:nowrap;flex-shrink:0;">{{ $job->created_at->diffForHumans() }}</div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ══════════ NETWORK HERO IMAGE ══════════ --}}
    <section style="padding:0;overflow:hidden;position:relative;">
        <div style="position:relative;">
            <img src="/img/hero_network.png" alt="Insurance Agent Network" style="width:100%;height:420px;object-fit:cover;display:block;opacity:0.7;">
            <div style="position:absolute;inset:0;background:linear-gradient(90deg,var(--navy) 0%,rgba(11,17,32,0.6) 40%,rgba(11,17,32,0.4) 60%,var(--navy) 100%);"></div>
            <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;flex-direction:column;text-align:center;padding:2rem;" class="reveal">
                <h2 style="font-size:2.5rem;font-weight:900;margin-bottom:1rem;" class="gradient-text">Ready to get started?</h2>
                <p style="color:var(--text-muted);font-size:1rem;max-width:500px;margin-bottom:2rem;line-height:1.7;">Join thousands of insurance professionals on AgentConnect. Whether you're building a career or building a team, we've got you covered.</p>
                <div style="display:flex;gap:1rem;justify-content:center;">
                    <a href="{{ route('register') }}?type=agent" class="btn btn-primary" style="padding:0.9rem 2rem;font-size:1rem;"><i class="fas fa-user-plus"></i> Start as Agent</a>
                    <a href="{{ route('register') }}?type=company" class="btn btn-gold" style="padding:0.9rem 2rem;font-size:1rem;"><i class="fas fa-building"></i> Start Hiring</a>
                </div>
            </div>
        </div>
    </section>

    <style>
        @media(max-width:900px){
            .hero-section > .container{grid-template-columns:1fr!important;gap:2rem!important;text-align:center;}
            .hero-section h1{font-size:2.5rem!important;}
            section > .container[style*="grid-template-columns:1fr 1fr"]{grid-template-columns:1fr!important;gap:2rem!important;}
            section > .container > div[style*="grid-template-columns:repeat(3"]{grid-template-columns:1fr!important;}
            section > .container > div[style*="grid-template-columns:repeat(2"]{grid-template-columns:1fr!important;}
        }
    </style>
</x-app-layout>
