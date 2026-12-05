@extends('layouts.admin-layout')

@section('content')

<div class="page-header mb-4">
    <div>
        <h1>Articles</h1>
        <p>Blog posts for the public site</p>
    </div>
    <div class="page-header-actions">
        <a href="{{ url('/admin/article/create') }}" class="btn btn-primary-admin">
            <i class="ph ph-plus"></i> Add Article
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-12">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <div>
                    <h2 class="admin-card-title">All Articles</h2>
                    <p class="admin-card-subtitle">{{ $articles->count() }} total</p>
                </div>
            </div>
            <div class="admin-card-body p-0">
                @if($articles->isEmpty())
                    <x-admin.empty-state
                        icon="ph-article"
                        title="No articles yet"
                        description="Write your first blog post to share your thoughts."
                    />
                @else
                    <div class="table-responsive">
                        <table class="table table-admin align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Article</th>
                                    <th>Category</th>
                                    <th>Status</th>
                                    <th>Published</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($articles as $article)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                @if($article->thumbnail)
                                                    <img
                                                        src="{{ asset('storage/' . $article->thumbnail) }}"
                                                        alt=""
                                                        width="40"
                                                        height="40"
                                                        class="rounded"
                                                        style="object-fit: cover;">
                                                @else
                                                    <div class="rounded d-flex align-items-center justify-content-center"
                                                         style="width:40px;height:40px;background:var(--primary-soft);color:var(--primary);">
                                                        <i class="ph ph-article"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <div class="fw-semibold">{{ $article->title }}</div>
                                                    @if($article->excerpt)
                                                        <div class="small text-secondary text-truncate" style="max-width: 200px;">{{ $article->excerpt }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="text-secondary">{{ $article->category->name ?? '—' }}</span>
                                        </td>
                                        <td>
                                            @if($article->is_published)
                                                <span class="badge-status published">Published</span>
                                            @else
                                                <span class="badge-status draft">Draft</span>
                                            @endif
                                        </td>
                                        <td class="text-secondary small">
                                            @if($article->published_at)
                                                {{ $article->published_at->format('M j, Y') }}
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ url('/admin/article/' . $article->id . '/edit') }}" class="btn btn-icon" title="Edit">
                                                <i class="ph ph-pencil-simple"></i>
                                            </a>
                                            <form method="POST" action="{{ url('/admin/article/' . $article->id) }}" class="d-inline" onsubmit="return confirm('Delete this article?');">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-icon danger" title="Delete">
                                                    <i class="ph ph-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($articles->hasPages())
                        <div class="p-3 border-top">
                            {{ $articles->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>

@endsection