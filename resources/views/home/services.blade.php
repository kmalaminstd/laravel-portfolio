@extends('layouts.home-layout')

@section('meta-title', 'Services')
@section('meta-description', 'Practical web solutions focused on Laravel backends, custom applications, and maintainable systems.')
@section('meta-keywords', 'services, laravel development, php development, web applications, backend development, api development')

@section('content')

<section class="page-header">
    <div class="container-site">
        <p class="eyebrow gs_reveal">Services</p>
        <h1 class="gs_reveal">What I can <em>build</em></h1>
        <p class="gs_reveal_up">Practical web solutions focused on Laravel backends, custom applications, and maintainable systems.</p>
    </div>
</section>

<section class="section-tight" style="padding-top:0;">
    <div class="container-site">
        @if(isset($services) && $services->count())
            <div class="services-list">
                @foreach($services as $index => $service)
                    <div class="service-item gs_reveal_up">
                        <div class="service-num">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</div>
                        <h3>
                            @if($service->icon){!! $service->icon !!}@endif
                            {{ $service->title }}
                        </h3>
                        <p>{{ $service->short_description ?: $service->full_description }}</p>
                    </div>
                @endforeach
            </div>
        @else
            <p class="gs_reveal">Services will appear here once published from the admin panel.</p>
        @endif

        <div style="margin-top: 4rem; text-align: center;" class="gs_reveal">
            <p class="eyebrow" style="margin-bottom: 1rem;">Ready when you are</p>
            <h2 class="section-title" style="margin-bottom: 1.5rem;">Let's talk about your next project</h2>
            <a href="/contact" class="btn btn-primary">Get in touch</a>
        </div>
    </div>
</section>

@endsection
