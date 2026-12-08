<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        @yield('meta-title')
        K.M. AL-AMIN | PHP & Laravel Developer
    </title>
    <link rel="icon" type="image/x-icon" href="{{ asset('/assets/images/AL-AMIN.png') }}">
    @php
        $seoSettings = \App\Models\SeoSettings::with('media')->first();
    @endphp
    <meta name="description" content="@yield('meta-description', $seoSettings?->meta_description ?? 'Portfolio of K.M. AL-AMIN, a professional Web Developer focused on PHP and Laravel development.')">
    <meta name="keywords" content="@yield('meta-keywords', $seoSettings?->meta_keyword ?? '')">
    @if($seoSettings?->media?->src)
        <meta property="og:image" content="{{ asset('/storage/' . $seoSettings->media->src) }}">
    @endif
    <meta property="og:title" content="@yield('meta-title', 'K.M. AL-AMIN | PHP & Laravel Developer')">
    <meta property="og:description" content="@yield('meta-description', $seoSettings?->meta_description ?? 'Portfolio of K.M. AL-AMIN, a professional Web Developer focused on PHP and Laravel development.')">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('meta-title', 'K.M. AL-AMIN | PHP & Laravel Developer')">
    <meta name="twitter:description" content="@yield('meta-description', $seoSettings?->meta_description ?? 'Portfolio of K.M. AL-AMIN, a professional Web Developer focused on PHP and Laravel development.')">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css" integrity="sha512-x9WwyMYBnlXMNQ6kQ/Lyzu1NqIhLQKL5Oq6xByfXuRj7s9CskyCbLv/1IjqzJmXwFXWr0ov6jBV7Qbc0hh9nHg==" crossorigin="anonymous" referrerpolicy="no-referrer">

    <!-- CSRF Token for AJAX requests -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('assets/home/css/style.css') }}?v={{ filemtime(public_path('assets/home/css/style.css')) }}">

    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-KHM234XW');</script>
    <!-- End Google Tag Manager -->

    {{-- cloudflare turnstile --}}
    <link rel="preconnect" href="https://challenges.cloudflare.com" />
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>

</head>
<body>

    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KHM234XW"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->

    <x-home.loader />

    <!-- Custom Cursor -->
    <x-home.custom-cursor />

    <!-- Navbar -->
    <x-home.nav />

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <x-home.footer />

    <!-- GSAP -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/js/all.js" integrity="sha512-YbiNgTNv2GVfwJwqGr9Xv9xWzPIEwaDOv3f2S6HFbRVeo/xuM87nKqkmBPctPP3sbvxv3EpNIRss+3gjEJbVrA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- Custom JS -->
    <script src="{{ asset('assets/home/js/main.js') }}?v={{ filemtime(public_path('assets/home/js/main.js')) }}"></script>
    <script src="{{ asset('assets/home/js/animation.js') }}"></script>

    @stack('js')

</body>
</html>
