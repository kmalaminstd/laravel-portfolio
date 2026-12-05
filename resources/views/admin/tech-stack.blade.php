@extends('layouts.admin-layout')

@section('content')

<div class="page-header mb-4">
    <div>
        <h1>Tech Stack</h1>
        <p>Skills and tools shown on your portfolio</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="admin-card">
            <div class="admin-card-header">
                <h2 class="admin-card-title">Add Tech Stack</h2>
            </div>
            <div class="admin-card-body">
                <form method="POST" action="{{ url('/admin/tech-stack') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label-admin">Name</label>
                        <input name="name" type="text" class="form-control form-control-admin" placeholder="e.g. Laravel" value="{{ old('name') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-admin">Icon (HTML or class)</label>
                        <input name="icon" type="text" class="form-control form-control-admin"
                               placeholder='e.g. &lt;i class="ph-fill ph-code"&gt;&lt;/i&gt;'
                               value="{{ old('icon') }}" required>
                        <small class="text-secondary">Phosphor or Font Awesome HTML snippet works.</small>
                    </div>
                    <button type="submit" class="btn btn-primary-admin w-100">
                        <i class="ph ph-plus"></i> Save
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <div>
                    <h2 class="admin-card-title">All Tech Stacks</h2>
                    <p class="admin-card-subtitle">{{ $techStacks->count() }} total</p>
                </div>
            </div>
            <div class="admin-card-body">
                @if($techStacks->isEmpty())
                    <x-admin.empty-state
                        icon="ph-code"
                        title="No tech stacks yet"
                        description="Add the tools and languages you use."
                    />
                @else
                    <div class="row g-3">
                        @foreach($techStacks as $tech)
                            <div class="col-6 col-md-4 col-xl-3">
                                <div class="admin-card h-100 position-relative" style="box-shadow:none;">
                                    <div class="admin-card-body text-center py-4">
                                        <div class="d-flex justify-content-end gap-1 position-absolute top-0 end-0 p-2">
                                            <a href="{{ url('/admin/tech-stack/' . $tech->id . '/edit') }}" class="btn btn-icon" title="Edit">
                                                <i class="ph ph-pencil-simple"></i>
                                            </a>
                                            <form method="POST" action="{{ url('/admin/tech-stack/' . $tech->id . '/delete') }}" class="d-inline"
                                                  onsubmit="return confirm('Delete this tech stack?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-icon danger" title="Delete">
                                                    <i class="ph ph-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                        <div class="mb-2 fs-2 text-primary">
                                            {!! $tech->icon !!}
                                        </div>
                                        <div class="fw-semibold">{{ $tech->name }}</div>
                                        <div class="small text-secondary">{{ $tech->slug }}</div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection