<header class="topbar">
    <div class="topbar-left">
        <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
            <i class="ph ph-list"></i>
        </button>

        <div class="page-title-wrap">
            <h1 class="page-title">{{ $pageTitle ?? 'Dashboard' }}</h1>
            @if(!empty($breadcrumbs) && is_array($breadcrumbs))
                <nav class="breadcrumb-nav" aria-label="Breadcrumb">
                    <a href="{{ url('/admin') }}">Admin</a>
                    @foreach($breadcrumbs as $crumb)
                        <span class="sep">/</span>
                        @if(!empty($crumb['url']))
                            <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a>
                        @else
                            <span>{{ $crumb['label'] }}</span>
                        @endif
                    @endforeach
                </nav>
            @endif
        </div>
    </div>

    <div class="topbar-right">
        <div class="topbar-search">
            <i class="ph ph-magnifying-glass"></i>
            <input type="search" placeholder="Search..." aria-label="Search admin">
        </div>

        <a href="{{ url('/') }}" target="_blank" class="btn-visit-site" title="Open public site">
            <i class="ph ph-arrow-square-out"></i>
            <span>Visit Website</span>
        </a>

        <div class="dropdown">
            <button type="button" class="topbar-icon-btn" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">
                <i class="ph ph-bell"></i>
                <span class="notif-dot"></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end" style="min-width: 280px;">
                <li class="px-3 py-2 border-bottom">
                    <span class="fw-semibold small">Notifications</span>
                </li>
                <li>
                    <span class="dropdown-item text-muted small py-3 text-center">No new notifications</span>
                </li>
            </ul>
        </div>

        <div class="dropdown">
            <a href="#" class="admin-profile" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="{{ asset('/assets/images/AL-AMIN.png') }}" alt="Admin avatar">
                <div class="profile-info">
                    <span class="profile-name">{{ auth()->user()->name ?? 'K.M. AL-AMIN' }}</span>
                    <span class="profile-role">Administrator</span>
                </div>
                <i class="ph ph-caret-down" style="font-size: 0.85rem; color: var(--text-muted);"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <a class="dropdown-item" href="{{ url('/admin/general') }}">
                        <i class="ph ph-user me-2"></i> Profile & Settings
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="{{ url('/') }}" target="_blank">
                        <i class="ph ph-arrow-square-out me-2"></i> View Website
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ url('/logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="ph ph-sign-out me-2"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>