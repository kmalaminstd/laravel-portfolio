<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle ?? 'Dashboard' }} | Admin — K.M. AL-AMIN</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Jodit editor -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jodit/4.6.13/es2015/jodit.fat.min.css" integrity="sha512-2cfnJ8ZMBqkaNXsi/6ucIcFRvKVFKW69HEP5S7L2fQtAaPrVg5XLkkUgl46kkaN5PPArXwLPCOqhbsAAiHQiXA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Font Awesome (kept for existing icon usage in forms) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Admin CSS -->
    <link rel="stylesheet" href="{{ asset('/assets/admin/style.css') }}">

    @stack('css')
</head>
<body>
    <x-admin.sidebar />

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div id="main-content">
        <x-admin.topbar :pageTitle="$pageTitle ?? 'Dashboard'" :breadcrumbs="$breadcrumbs ?? []" />

        <div class="page-content">
            {{-- Flash messages --}}
            @if(session('success'))
                <div class="alert-admin success mb-3" role="alert">
                    <i class="ph ph-check-circle fs-5"></i>
                    <div>{{ session('success') }}</div>
                </div>
            @endif
            @if(session('error'))
                <div class="alert-admin danger mb-3" role="alert">
                    <i class="ph ph-warning-circle fs-5"></i>
                    <div>{{ session('error') }}</div>
                </div>
            @endif
            @if($errors->any())
                <div class="alert-admin danger mb-3" role="alert">
                    <i class="ph ph-warning-circle fs-5"></i>
                    <div>
                        <strong>Please fix the following:</strong>
                        <ul class="mb-0 mt-1 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <!-- Jodit -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jodit/4.6.13/es2018/jodit.fat.min.js" integrity="sha512-WTmACaoglEK1EwdapDvHL91mK2yPjFEY1kSDZl/IjSiCIYKr5LKxhAiLmgpjlWwMjQRd7rutoPpuDS1y5Z83Nw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- Font Awesome -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/js/all.min.js" integrity="sha512-6BTOlkauINO65nLhXhthZMtepgJSghyimIalb+crKRPhvhmsCdnIuGcVbR5/aQY2A+260iC1OPy1oCdB6pSSwQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- Bootstrap 5 -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('/assets/admin/main.js') }}"></script>

    @stack('js')
</body>
</html>
