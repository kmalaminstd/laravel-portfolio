@php $e = $education ?? null; @endphp
<div class="mb-3"><label class="form-label-admin">Institution</label>
<input type="text" name="institution" class="form-control form-control-admin" value="{{ old('institution', $e->institution ?? '') }}" required></div>
<div class="mb-3"><label class="form-label-admin">Degree</label>
<input type="text" name="degree" class="form-control form-control-admin" value="{{ old('degree', $e->degree ?? '') }}" required></div>
<div class="mb-3"><label class="form-label-admin">Department</label>
<input type="text" name="department" class="form-control form-control-admin" value="{{ old('department', $e->department ?? '') }}"></div>
<div class="mb-3"><label class="form-label-admin">Location</label>
<input type="text" name="location" class="form-control form-control-admin" value="{{ old('location', $e->location ?? '') }}"></div>
<div class="row g-2 mb-3">
    <div class="col-6"><label class="form-label-admin">Start date</label>
    <input type="date" name="start_date" class="form-control form-control-admin" value="{{ old('start_date', isset($e) && $e->start_date ? $e->start_date->format('Y-m-d') : '') }}"></div>
    <div class="col-6"><label class="form-label-admin">End date</label>
    <input type="date" name="end_date" class="form-control form-control-admin" value="{{ old('end_date', isset($e) && $e->end_date ? $e->end_date->format('Y-m-d') : '') }}"></div>
</div>
<div class="mb-3 form-check">
    <input type="checkbox" name="is_current" value="1" class="form-check-input" id="is_current_edu" @checked(old('is_current', $e->is_current ?? false))>
    <label class="form-check-label" for="is_current_edu">Currently studying</label>
</div>
<div class="mb-3"><label class="form-label-admin">Description</label>
<textarea name="description" rows="3" class="form-control form-control-admin">{{ old('description', $e->description ?? '') }}</textarea></div>
<div class="mb-3"><label class="form-label-admin">Institution logo</label>
@if(!empty($e?->institution_logo))
<div class="mb-2"><img src="{{ asset('storage/'.$e->institution_logo) }}" height="40" class="rounded border" alt=""></div>
@endif
<input type="file" name="institution_logo" class="form-control form-control-admin" accept="image/*"></div>
<div class="mb-3"><label class="form-label-admin">Display order</label>
<input type="number" name="display_order" min="0" class="form-control form-control-admin" value="{{ old('display_order', $e->display_order ?? 0) }}"></div>
<div class="form-check mb-0">
    <input type="checkbox" name="is_published" value="1" class="form-check-input" id="is_published_edu" @checked(old('is_published', $e->is_published ?? true))>
    <label class="form-check-label" for="is_published_edu">Published</label>
</div>
