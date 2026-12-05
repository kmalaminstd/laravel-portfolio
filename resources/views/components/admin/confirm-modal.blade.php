@props([
    'id' => 'confirmModal',
    'title' => 'Confirm action',
    'message' => 'Are you sure you want to proceed? This action cannot be undone.',
    'confirmText' => 'Confirm',
    'confirmClass' => 'btn-danger',
])

<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-labelledby="{{ $id }}Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: var(--radius-lg); border: 1px solid var(--card-border);">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title font-heading fw-bold" id="{{ $id }}Label">{{ $title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-secondary">
                {{ $message }}
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-outline-admin" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn {{ $confirmClass }}" form="{{ $id }}-form">{{ $confirmText }}</button>
            </div>
        </div>
    </div>
</div>
