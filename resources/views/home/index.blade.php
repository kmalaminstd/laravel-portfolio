@extends('layouts/home-layout')

@section('meta-title', 'K.M. AL-AMIN | PHP & Laravel Developer')
@section('meta-description', 'Portfolio of K.M. AL-AMIN, a professional Web Developer focused on PHP and Laravel development.')
@section('meta-keywords', 'php developer, laravel developer, web developer, backend developer, full stack developer, k.m. al-amin')

@section('content')

{{-- ============ HERO ============ --}}
<section class="hero" id="home">
    <div class="container-site">
        @if($myinfo?->media?->src)
        <div class="hero-visual">
            <div class="hero-visual-frame"></div>
            <img src="{{ asset('/storage/' . $myinfo->media->src) }}" alt="K.M. AL-AMIN">
        </div>
        @endif

        <div class="hero-meta">
            <span><strong>Based in</strong> {{ $myinfo?->location ?? 'Dhaka, Bangladesh' }}</span>
            <span class="avail-pill"><span class="dot"></span> Available for work</span>
            <span><strong>Role</strong> PHP & Laravel Developer</span>
        </div>

        <h1 class="hero-title">
            K.M. <em class="text-gradient">AL-AMIN</em>
        </h1>

        <p class="hero-lead">
            I build scalable, secure web applications — transforming complex backend logic into seamless digital experiences.
        </p>

        <div class="hero-actions">
            <a href="#projects" class="btn btn-primary">View selected work <i class="ph ph-arrow-down"></i></a>
            <a href="/contact" class="btn btn-outline">Start a conversation</a>
        </div>
    </div>
</section>

{{-- ============ ABOUT ============ --}}
<section class="section" id="about">
    <div class="container-site">
        <div class="section-head">
            <div>
                <p class="eyebrow gs_reveal">About</p>
                <h2 class="section-title gs_reveal">How I <em>think</em> & build</h2>
            </div>
            <p class="section-desc gs_reveal_up">Practical systems. Clean architecture. Long-term maintainability.</p>
        </div>

        <div class="about-grid">
            <div class="about-statement gs_reveal_left">
                I approach every project as a systems problem first — then as a product people will actually use.
            </div>
            <div class="about-body gs_reveal_right">
                <p>
                    Hello — I'm K.M. AL-AMIN, a PHP and Laravel developer focused on custom web applications, APIs, and scalable backends. I care about writing code that is clear, efficient, and maintainable.
                </p>
                <p>
                    My work sits at the intersection of solid engineering and thoughtful product decisions: modeling data correctly, designing APIs that other developers enjoy using, and shipping features that hold up under real traffic.
                </p>
                <div class="about-meta">
                    <div class="about-meta-item">
                        <div class="label">Primary stack</div>
                        <div class="value">PHP · Laravel · MySQL</div>
                    </div>
                    <div class="about-meta-item">
                        <div class="label">Supporting</div>
                        <div class="value">JavaScript · Blade · APIs</div>
                    </div>
                    <div class="about-meta-item">
                        <div class="label">Secondary</div>
                        <div class="value">React · Node · Express</div>
                    </div>
                    <div class="about-meta-item">
                        <div class="label">Focus</div>
                        <div class="value">Backend systems & web apps</div>
                    </div>
                </div>
                @if($myinfo?->resume)
                <div style="margin-top: 2rem;">
                    <a href="{{ asset('/storage/' . $myinfo->resume) }}" download class="btn btn-primary">Download CV <i class="ph ph-download-simple"></i></a>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- ============ JOURNEY ============ --}}
@if(isset($experiences) && $experiences->count())
<section class="section section-tint-violet" id="experience">
    <div class="container-site">
        <div class="section-head">
            <div>
                <p class="eyebrow gs_reveal">Experience</p>
                <h2 class="section-title gs_reveal">Professional <em>journey</em></h2>
            </div>
            <p class="section-desc gs_reveal_up">Roles, impact, and the systems I've shipped along the way.</p>
        </div>

        <div class="timeline">
            @foreach($experiences as $experience)
            <article class="timeline-item gs_reveal_up" data-index="{{ $loop->iteration }}">
                <div class="timeline-marker">
                    <span class="timeline-dot"></span>
                    <span class="timeline-year">
                        {{ $experience->start_date?->format('Y') ?? '' }}
                    </span>
                </div>
                <div class="timeline-card">
                    <div class="timeline-card-top">
                        <div>
                            <h3 class="timeline-role">{{ $experience->position }}</h3>
                            <div class="timeline-company">
                                @if($experience->company_website)
                                    <a href="{{ $experience->company_website }}" target="_blank" rel="noopener">{{ $experience->company_name }} <i class="ph ph-arrow-up-right"></i></a>
                                @else
                                    {{ $experience->company_name }}
                                @endif
                            </div>
                        </div>
                        <div class="timeline-meta">
                            <span class="timeline-badge">
                                <i class="ph ph-calendar-blank"></i>
                                {{ $experience->start_date?->format('M Y') }}
                                —
                                {{ $experience->is_current ? 'Present' : $experience->end_date?->format('M Y') }}
                            </span>
                            @if($experience->employment_type)
                                <span class="timeline-badge timeline-badge-soft">
                                    {{ ucfirst(str_replace('-', ' ', $experience->employment_type)) }}
                                </span>
                            @endif
                            @if($experience->location)
                                <span class="timeline-badge timeline-badge-soft">
                                    <i class="ph ph-map-pin"></i> {{ $experience->location }}
                                </span>
                            @endif
                        </div>
                    </div>

                    @if(count($experience->responsibilitiesList()))
                    <ul class="timeline-list">
                        @foreach($experience->responsibilitiesList() as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                    @endif

                    @if(count($experience->technologiesList()))
                    <div class="timeline-tech">
                        @foreach($experience->technologiesList() as $tech)
                            <span class="tech-chip">{{ $tech }}</span>
                        @endforeach
                    </div>
                    @endif
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif

@if(isset($educations) && $educations->count())
<section class="section" id="education">
    <div class="container-site">
        <div class="section-head">
            <div>
                <p class="eyebrow gs_reveal">Education</p>
                <h2 class="section-title gs_reveal">Academic <em>background</em></h2>
            </div>
            <p class="section-desc gs_reveal_up">Foundations that shape how I approach problems and systems.</p>
        </div>

        <div class="edu-rail">
            @foreach($educations as $education)
            <article class="edu-panel gs_reveal_up" data-index="{{ $loop->iteration }}">
                <div class="edu-panel-year">
                    <span class="edu-year-start">{{ $education->start_date?->format('Y') ?? '—' }}</span>
                    <span class="edu-year-line"></span>
                    <span class="edu-year-end">{{ $education->is_current ? 'Now' : ($education->end_date?->format('Y') ?? '') }}</span>
                </div>
                <div class="edu-panel-body">
                    <div class="edu-panel-index">0{{ $loop->iteration }}</div>
                    <h3 class="edu-degree">{{ $education->degree }}</h3>
                    <div class="edu-institution">{{ $education->institution }}</div>
                    @if($education->department)
                        <div class="edu-dept">{{ $education->department }}</div>
                    @endif
                    @if($education->description)
                        <p class="edu-desc">{{ $education->description }}</p>
                    @endif
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif

@if(isset($certifications) && $certifications->count())
<section class="section section-tint-mint">
    <div class="container-site">
        <div class="section-head">
            <div>
                <p class="eyebrow gs_reveal">Credentials</p>
                <h2 class="section-title gs_reveal">Certifications</h2>
            </div>
        </div>
        <div class="cert-grid">
            @foreach($certifications as $cert)
            <div class="cert-card gs_reveal_up">
                <div class="role">{{ $cert->name }}</div>
                <div class="company">{{ $cert->issuing_organization }}</div>
                @if($cert->issue_date)
                    <div class="period"><i class="ph ph-calendar-blank"></i> {{ $cert->issue_date->format('M Y') }}</div>
                @endif
                @if($cert->credential_url)
                    <div style="margin-top: 0.75rem;">
                        <a href="{{ $cert->credential_url }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm">Verify <i class="ph ph-arrow-up-right"></i></a>
                    </div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============ SKILLS ============ --}}
<section class="section" id="tech-stack">
    <div class="container-site">
        <div class="skills-layout">
            <div class="skills-intro">
                <p class="eyebrow gs_reveal">Capabilities</p>
                <h2 class="section-title gs_reveal">Tools I <em>reach for</em></h2>
                <p class="gs_reveal_up">Primary focus on PHP and Laravel. JavaScript supports the frontend layer. React, Node, and Express when the problem calls for them.</p>
            </div>
            <div class="skill-groups">
                <div class="gs_reveal_up">
                    <div class="skill-group-label">Core — PHP & Backend</div>
                    <div class="skill-tags">
                        <span class="skill-tag primary">PHP</span>
                        <span class="skill-tag primary">Laravel</span>
                        <span class="skill-tag primary">MySQL</span>
                        <span class="skill-tag">Blade</span>
                        <span class="skill-tag">REST APIs</span>
                        <span class="skill-tag">Eloquent</span>
                    </div>
                </div>
                <div class="gs_reveal_up">
                    <div class="skill-group-label">Supporting — JavaScript & Frontend</div>
                    <div class="skill-tags">
                        <span class="skill-tag">JavaScript</span>
                        <span class="skill-tag">HTML / CSS</span>
                        <span class="skill-tag">Bootstrap</span>
                        <span class="skill-tag">Tailwind</span>
                    </div>
                </div>
                <div class="gs_reveal_up">
                    <div class="skill-group-label">Secondary</div>
                    <div class="skill-tags">
                        <span class="skill-tag">React.js</span>
                        <span class="skill-tag">Node.js</span>
                        <span class="skill-tag">Express.js</span>
                    </div>
                </div>
                @if(isset($techs) && $techs->count())
                <div class="gs_reveal_up">
                    <div class="skill-group-label">From the stack</div>
                    <div class="skill-tags">
                        @foreach($techs as $tech)
                            <span class="skill-tag">{{ $tech->name }}</span>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- ============ FEATURED PROJECTS ============ --}}
<section class="section section-tint-coral" id="projects">
    <div class="container-site">
        <div class="section-head">
            <div>
                <p class="eyebrow gs_reveal">Selected work</p>
                <h2 class="section-title gs_reveal">Featured <em>projects</em></h2>
            </div>
            <a href="/projects" class="btn btn-outline btn-sm gs_reveal">All projects <i class="ph ph-arrow-right"></i></a>
        </div>

        <div class="project-showcase">
            @foreach ($projects as $index => $project)
            <article class="project-row {{ $index % 2 === 1 ? 'reverse' : '' }}">
                <div class="project-media">
                    <a href="/project/{{ $project->id }}" class="project-media-link" aria-label="View {{ $project->title }}"></a>
                    @foreach ($project->projectMedia as $pm)
                        @if ($pm->media->featured)
                            <img src="{{ asset('/storage/' . $pm->media->src) }}" alt="{{ $project->title }}" loading="lazy">
                        @endif
                    @endforeach
                </div>
                <div class="project-info">
                    <div class="project-index">0{{ $index + 1 }}</div>
                    <h3 class="project-title">
                        <a href="/project/{{ $project->id }}">{{ $project->title }}</a>
                    </h3>
                    <p class="project-summary">{{ $project->short_summary }}</p>
                    <div class="project-techs">
                        @foreach ($project->techStacks as $stack)
                            <span class="tech-chip">{{ $stack->name }}</span>
                        @endforeach
                    </div>
                    <div class="project-links">
                        <a href="/project/{{ $project->id }}" class="btn btn-primary btn-sm">Case study</a>
                        @if ($project->live_link)
                            <a href="{{ $project->live_link }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm">Live site <i class="ph ph-arrow-up-right"></i></a>
                        @endif
                    </div>
                </div>
            </article>
            @endforeach
        </div>

        <div style="margin-top: 3.5rem; text-align: center;" class="gs_reveal">
            <a href="/projects" class="btn btn-outline">Browse full archive <i class="ph ph-arrow-right"></i></a>
        </div>
    </div>
</section>

{{-- ============ SERVICES / WHAT I DO ============ --}}
@if(isset($services) && $services->count())
<section class="section" id="services">
    <div class="container-site">
        <div class="section-head">
            <div>
                <p class="eyebrow gs_reveal">Services</p>
                <h2 class="section-title gs_reveal">What I can <em>build</em> for you</h2>
            </div>
            <a href="/services" class="btn btn-outline btn-sm gs_reveal">All services <i class="ph ph-arrow-right"></i></a>
        </div>

        <div class="services-list">
            @foreach($services as $index => $service)
            <div class="service-item gs_reveal_up">
                <div class="service-num">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</div>
                <h3>{{ $service->title }}</h3>
                <p>{{ $service->short_description }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if(isset($testimonials) && $testimonials->count())
<section class="section section-tint-violet">
    <div class="container-site">
        <div class="section-head">
            <div>
                <p class="eyebrow gs_reveal">Testimonials</p>
                <h2 class="section-title gs_reveal">What clients <em>say</em></h2>
            </div>
        </div>
        <div class="edu-grid">
            @foreach($testimonials as $testimonial)
            <div class="testimonial-card gs_reveal_up">
                <div class="stars">
                    @for($i = 0; $i < (int)$testimonial->rating; $i++)
                        <i class="ph-fill ph-star"></i>
                    @endfor
                </div>
                <p class="quote">“{{ $testimonial->content }}”</p>
                <div class="client-name">{{ $testimonial->client_name }}</div>
                <div class="client-meta">
                    {{ $testimonial->client_designation }}
                    @if($testimonial->company) · {{ $testimonial->company }}@endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif


{{-- ============ CTA / CONTACT TEASER ============ --}}
<section class="section cta-band" style="color: #fff;">
    <div class="container-site" style="text-align: center; max-width: 720px;">
        <p class="eyebrow gs_reveal" style="color: rgba(255,255,255,0.45);">Next step</p>
        <h2 class="section-title gs_reveal" style="color: #fff; margin-bottom: 1.25rem;">
            Have a project in <em style="color: var(--accent);">mind</em>?
        </h2>
        <p class="gs_reveal_up" style="color: rgba(255,255,255,0.6); margin-bottom: 2rem; font-size: 1.05rem;">
            Tell me what you're building. I'll respond within a day with thoughts on approach and timeline.
        </p>
        <a href="/contact" class="btn btn-accent gs_reveal_up">Get in touch <i class="ph ph-arrow-right"></i></a>
    </div>
</section>

@endsection
