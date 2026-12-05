@php
    $is = fn(string $pattern) => request()->is($pattern);
@endphp

<nav id="sidebar" aria-label="Admin navigation">
    <a href="{{ url('/admin') }}" class="sidebar-brand">
        <div class="brand-mark">KM</div>
        <div class="brand-text">
            Admin Panel
            <span>K.M. AL-AMIN</span>
        </div>
    </a>

    <div class="sidebar-nav">
        {{-- Dashboard --}}
        <div class="nav-section-label">Overview</div>
        <a href="{{ url('/admin') }}" class="nav-link-custom {{ $is('admin') && !$is('admin/*') ? 'active' : '' }}">
            <i class="ph ph-squares-four"></i>
            Dashboard
        </a>

        {{-- Portfolio --}}
        <div class="nav-section-label">Portfolio</div>
        <a href="{{ url('/admin/project') }}" class="nav-link-custom {{ $is('admin/project*') ? 'active' : '' }}">
            <i class="ph ph-folder-notch"></i>
            Projects
        </a>
        <a href="{{ url('/admin/category') }}" class="nav-link-custom {{ $is('admin/category*') ? 'active' : '' }}">
            <i class="ph ph-tag"></i>
            Categories
        </a>
        <a href="{{ url('/admin/tech-stack') }}" class="nav-link-custom {{ $is('admin/tech-stack*') ? 'active' : '' }}">
            <i class="ph ph-code"></i>
            Tech Stack
        </a>
        <a href="{{ url('/admin/experience') }}" class="nav-link-custom {{ $is('admin/experience*') ? 'active' : '' }}">
            <i class="ph ph-briefcase"></i>
            Experience
        </a>
        <a href="{{ url('/admin/education') }}" class="nav-link-custom {{ $is('admin/education*') ? 'active' : '' }}">
            <i class="ph ph-graduation-cap"></i>
            Education
        </a>
        <a href="{{ url('/admin/certification') }}" class="nav-link-custom {{ $is('admin/certification*') ? 'active' : '' }}">
            <i class="ph ph-certificate"></i>
            Certifications
        </a>

        {{-- Content --}}
        <div class="nav-section-label">Content</div>
        <a href="{{ url('/admin/service') }}" class="nav-link-custom {{ $is('admin/service*') ? 'active' : '' }}">
            <i class="ph ph-puzzle-piece"></i>
            Services
        </a>
        <a href="{{ url('/admin/testimonial') }}" class="nav-link-custom {{ $is('admin/testimonial*') ? 'active' : '' }}">
            <i class="ph ph-chat-circle-text"></i>
            Testimonials
        </a>
        <a href="{{ url('/admin/article') }}" class="nav-link-custom {{ $is('admin/article*') ? 'active' : '' }}">
            <i class="ph ph-article"></i>
            Blog / Articles
        </a>

        {{-- Communication --}}
        <div class="nav-section-label">Communication</div>
        @php
            $sidebarUnread = \App\Models\Contact::where('is_read', false)->count();
        @endphp
        <a href="{{ url('/admin/messages') }}" class="nav-link-custom {{ $is('admin/messages*') ? 'active' : '' }}">
            <i class="ph ph-envelope-simple"></i>
            Messages
            @if($sidebarUnread > 0)
                <span class="badge-count">{{ $sidebarUnread }}</span>
            @endif
        </a>
        <a href="{{ url('/admin/subscriber') }}" class="nav-link-custom {{ $is('admin/subscriber*') ? 'active' : '' }}">
            <i class="ph ph-users"></i>
            Subscribers
        </a>

        {{-- Media & Analytics --}}
        <div class="nav-section-label">Resources</div>
        <a href="{{ url('/admin/media-library') }}" class="nav-link-custom {{ $is('admin/media-library*') ? 'active' : '' }}">
            <i class="ph ph-images"></i>
            Media Library
        </a>
        <a href="{{ url('/admin/analytics') }}" class="nav-link-custom {{ $is('admin/analytics*') ? 'active' : '' }}">
            <i class="ph ph-chart-line"></i>
            Analytics
        </a>

        {{-- Settings --}}
        <div class="nav-section-label">Settings</div>
        <a href="{{ url('/admin/general') }}" class="nav-link-custom {{ $is('admin/general*') ? 'active' : '' }}">
            <i class="ph ph-gear"></i>
            General Settings
        </a>
        <a href="{{ url('/admin/seo') }}" class="nav-link-custom {{ $is('admin/seo*') ? 'active' : '' }}">
            <i class="ph ph-globe"></i>
            SEO Settings
        </a>
        <a href="{{ url('/admin/social-links') }}" class="nav-link-custom {{ $is('admin/social-links*') ? 'active' : '' }}">
            <i class="ph ph-share-network"></i>
            Social Links
        </a>
        <a href="{{ url('/admin/security') }}" class="nav-link-custom {{ $is('admin/security*') ? 'active' : '' }}">
            <i class="ph ph-shield-check"></i>
            Security
        </a>
    </div>

    <div class="sidebar-footer">
        <form method="POST" action="{{ url('/logout') }}">
            @csrf
            <button type="submit" class="nav-link-custom w-100 border-0 bg-transparent text-start" style="color: #fca5a5;">
                <i class="ph ph-sign-out"></i>
                Logout
            </button>
        </form>
    </div>
</nav>