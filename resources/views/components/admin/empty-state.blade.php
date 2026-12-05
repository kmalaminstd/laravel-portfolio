@props([
    'icon' => 'ph-folder-open',
    'title' => 'Nothing here yet',
    'description' => 'When you add content, it will appear in this list.',
])

<div class="empty-state">
    <div class="empty-icon">
        <i class="ph {{ $icon }}"></i>
    </div>
    <h3>{{ $title }}</h3>
    <p>{{ $description }}</p>
    @if(isset($action))
        {{ $action }}
    @endif
</div>
