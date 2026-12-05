@props([
    'label' => '',
    'value' => '0',
    'icon' => 'ph-folder',
    'tone' => 'primary', // primary|success|warning|danger|info
    'meta' => null,
])

<div class="stat-card">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <div class="stat-label">{{ $label }}</div>
            <p class="stat-value">{{ $value }}</p>
            @if($meta)
                <div class="stat-meta">{{ $meta }}</div>
            @endif
        </div>
        <div class="stat-icon {{ $tone }}">
            <i class="ph {{ $icon }}"></i>
        </div>
    </div>
</div>
