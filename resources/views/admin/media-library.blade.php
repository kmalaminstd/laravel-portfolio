@extends('layouts.admin-layout')

@section('content')

<div class="page-header mb-4">
    <div>
        <h1>Media Library</h1>
        <p>Manage all media files</p>
    </div>
    <div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">
            <i class="ph ph-upload-simple me-1"></i>
            Upload Files
        </button>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-12">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <div>
                    <h2 class="admin-card-title">All Media</h2>
                    <p class="admin-card-subtitle">{{ $media->total() }} files</p>
                </div>
                <div class="d-flex gap-2">
                    <input type="text" class="form-control form-control-sm" style="width: 250px;" placeholder="Search files..." id="mediaSearch">
                </div>
            </div>
            <div class="admin-card-body p-0">
                @if($media->isEmpty())
                    <x-admin.empty-state
                        icon="ph-images"
                        title="Media library is empty"
                        description="Upload images, videos, or documents to get started."
                    />
                @else
                    <div class="media-grid p-3" id="mediaGrid">
                        @foreach($media as $item)
                            <div class="media-item" data-id="{{ $item->id }}" data-name="{{ $item->src }}">
                                <div class="media-thumbnail">
                                    @if(str_starts_with($item->mime_type ?? '', 'image/'))
                                        <img src="{{ asset('storage/' . $item->src) }}" alt="{{ $item->src }}" loading="lazy">
                                    @elseif(str_starts_with($item->mime_type ?? '', 'video/'))
                                        <video src="{{ asset('storage/' . $item->src) }}" muted playsinline></video>
                                    @else
                                        <div class="file-icon">
                                            <i class="ph ph-file"></i>
                                        </div>
                                    @endif
                                    <div class="media-actions">
                                        <button class="btn btn-icon-sm btn-copy" data-url="{{ asset('storage/' . $item->src) }}" title="Copy URL">
                                            <i class="ph ph-link-simple"></i>
                                        </button>
                                        <form method="POST" action="{{ url('/admin/media-library/' . $item->id) }}" class="d-inline" onsubmit="return confirm('Delete this file?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-icon-sm btn-delete" title="Delete">
                                                <i class="ph ph-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                <div class="media-info">
                                    <span class="media-name" title="{{ basename($item->src) }}">{{ Str::limit(basename($item->src), 20) }}</span>
                                    <span class="media-size">{{ $item->size ? number_format($item->size / 1024, 1) . ' KB' : '' }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if($media->hasPages())
                        <div class="p-3 border-top">
                            {{ $media->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Upload Modal --}}
<div class="modal fade" id="uploadModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="uploadForm" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Upload Files</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="drop-zone" id="dropZone">
                        <i class="ph ph-upload-simple"></i>
                        <p>Drag & drop files here, or click to browse</p>
                        <p class="text-secondary small">Max 10MB per file. Supported: images, videos, documents.</p>
                        <input type="file" id="fileInput" name="files[]" multiple class="d-none" accept="image/*,video/*,.pdf,.doc,.docx,.txt">
                    </div>
                    <div id="filePreview" class="mt-3 d-none">
                        <h6>Selected files:</h6>
                        <ul class="list-group list-group-flush" id="fileList"></ul>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="uploadBtn" disabled>
                        <span class="spinner-border spinner-border-sm d-none me-1" role="status"></span>
                        Upload
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('fileInput');
    const filePreview = document.getElementById('filePreview');
    const fileList = document.getElementById('fileList');
    const uploadForm = document.getElementById('uploadForm');
    const uploadBtn = document.getElementById('uploadBtn');
    const uploadModal = document.getElementById('uploadModal');
    let selectedFiles = [];

    // Drop zone events
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
        dropZone.addEventListener(eventName, () => dropZone.classList.add('active'), false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, () => dropZone.classList.remove('active'), false);
    });

    dropZone.addEventListener('drop', handleDrop, false);
    dropZone.addEventListener('click', () => fileInput.click());
    fileInput.addEventListener('change', handleFiles);

    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        handleFiles({ target: { files } });
    }

    function handleFiles(e) {
        const files = [...e.target.files];
        selectedFiles = [...selectedFiles, ...files];
        updateFileList();
    }

    function updateFileList() {
        if (selectedFiles.length > 0) {
            filePreview.classList.remove('d-none');
            fileList.innerHTML = selectedFiles.map((file, index) => `
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <i class="ph ${getFileIcon(file)} me-2"></i>
                        ${file.name}
                        <span class="text-secondary small ms-2">(${formatSize(file.size)})</span>
                    </div>
                    <button type="button" class="btn btn-sm btn-icon danger" onclick="removeFile(${index})">
                        <i class="ph ph-x"></i>
                    </button>
                </li>
            `).join('');
            uploadBtn.disabled = false;
        } else {
            filePreview.classList.add('d-none');
            uploadBtn.disabled = true;
        }
    }

    window.removeFile = function(index) {
        selectedFiles.splice(index, 1);
        updateFileList();
    }

    function getFileIcon(file) {
        if (file.type.startsWith('image/')) return 'ph-image';
        if (file.type.startsWith('video/')) return 'ph-video';
        if (file.type === 'application/pdf') return 'ph-file-pdf';
        if (file.type.includes('word') || file.type.includes('document')) return 'ph-file-doc';
        return 'ph-file';
    }

    function formatSize(bytes) {
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
    }

    // Upload form submit
    uploadForm.addEventListener('submit', async function(e) {
        e.preventDefault();

        const formData = new FormData();
        selectedFiles.forEach(file => formData.append('files[]', file));

        const spinner = uploadBtn.querySelector('.spinner-border');
        uploadBtn.disabled = true;
        spinner.classList.remove('d-none');
        uploadBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status"></span> Uploading...';

        try {
            const response = await fetch('{{ url('/admin/media-library') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                bootstrap.Modal.getInstance(uploadModal).hide();
                selectedFiles = [];
                fileInput.value = '';
                updateFileList();
                location.reload();
            } else {
                alert(data.message || 'Upload failed');
            }
        } catch (error) {
            console.error(error);
            alert('Upload failed');
        } finally {
            uploadBtn.disabled = false;
            spinner.classList.add('d-none');
            uploadBtn.innerHTML = '<span class="spinner-border spinner-border-sm d-none me-1" role="status"></span> Upload';
        }
    });

    // Copy URL buttons
    document.querySelectorAll('.btn-copy').forEach(btn => {
        btn.addEventListener('click', function() {
            navigator.clipboard.writeText(this.dataset.url).then(() => {
                const original = this.innerHTML;
                this.innerHTML = '<i class="ph ph-check"></i>';
                setTimeout(() => this.innerHTML = original, 1500);
            });
        });
    });

    // Search
    const searchInput = document.getElementById('mediaSearch');
    let searchTimeout;
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            const url = new URL(window.location);
            url.searchParams.set('search', this.value);
            url.searchParams.delete('page');
            window.location.href = url.toString();
        }, 300);
    });
});
</script>
<style>
.drop-zone {
    border: 2px dashed #dee2e6;
    border-radius: 8px;
    padding: 3rem;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s;
}
.drop-zone.active, .drop-zone:hover {
    border-color: #0d6efd;
    background-color: #f0f7ff;
}
.drop-zone i {
    font-size: 3rem;
    color: #6c757d;
    margin-bottom: 1rem;
}
.media-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
    gap: 1rem;
}
.media-item {
    background: #fff;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    overflow: hidden;
    transition: all 0.2s;
    position: relative;
}
.media-item:hover {
    border-color: #0d6efd;
    box-shadow: 0 4px 12px rgba(13, 110, 253, 0.1);
}
.media-thumbnail {
    position: relative;
    aspect-ratio: 4/3;
    background: #f8f9fa;
    overflow: hidden;
}
.media-thumbnail img, .media-thumbnail video {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.file-icon {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    color: #6c757d;
}
.media-actions {
    position: absolute;
    top: 0.5rem;
    right: 0.5rem;
    display: flex;
    gap: 0.25rem;
    opacity: 0;
    transform: translateY(-10px);
    transition: all 0.2s;
}
.media-item:hover .media-actions {
    opacity: 1;
    transform: translateY(0);
}
.btn-icon-sm {
    width: 32px;
    height: 32px;
    border-radius: 6px;
    background: rgba(255,255,255,0.9);
    display: flex;
    align-items: center;
    justify-content: center;
}
.btn-icon-sm:hover {
    background: #fff;
}
.media-info {
    padding: 0.75rem;
}
.media-name {
    display: block;
    font-size: 0.8rem;
    font-weight: 500;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    color: #212529;
}
.media-size {
    display: block;
    font-size: 0.7rem;
    color: #6c757d;
}
</style>
@endpush