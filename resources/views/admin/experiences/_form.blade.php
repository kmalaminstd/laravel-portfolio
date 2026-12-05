@php $e = $experience ?? null; @endphp
<div class="mb-3">
    <label class="form-label-admin">Company name</label>
    <input type="text" name="company_name" class="form-control form-control-admin" value="{{ old('company_name', $e->company_name ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label-admin">Position</label>
    <input type="text" name="position" class="form-control form-control-admin" value="{{ old('position', $e->position ?? '') }}" required>
</div>
<div class="mb-3">
    <label class="form-label-admin">Employment type</label>
    <select name="employment_type" class="form-select form-select-admin">
        @foreach(['full-time'=>'Full-time','part-time'=>'Part-time','contract'=>'Contract','internship'=>'Internship','freelance'=>'Freelance'] as $val=>$label)
            <option value="{{ $val }}" @selected(old('employment_type', $e->employment_type ?? '') === $val)>{{ $label }}</option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label class="form-label-admin">Location</label>
    <input type="text" name="location" class="form-control form-control-admin" value="{{ old('location', $e->location ?? '') }}">
</div>
<div class="row g-2 mb-3">
    <div class="col-6">
        <label class="form-label-admin">Start date</label>
        <input type="date" name="start_date" class="form-control form-control-admin" value="{{ old('start_date', isset($e) && $e->start_date ? $e->start_date->format('Y-m-d') : '') }}" required>
    </div>
    <div class="col-6">
        <label class="form-label-admin">End date</label>
        <input type="date" name="end_date" class="form-control form-control-admin" value="{{ old('end_date', isset($e) && $e->end_date ? $e->end_date->format('Y-m-d') : '') }}">
    </div>
</div>
<div class="mb-3 form-check">
    <input type="checkbox" name="is_current" value="1" class="form-check-input" id="is_current" @checked(old('is_current', $e->is_current ?? false))>
    <label class="form-check-label" for="is_current">Currently working here</label>
</div>
<div class="mb-3">
    <label class="form-label-admin">Company logo</label>
    @if(!empty($e?->company_logo))
        <div class="mb-2"><img src="{{ asset('storage/'.$e->company_logo) }}" alt="" height="40" class="rounded border"></div>
    @endif
    <input type="file" name="company_logo" class="form-control form-control-admin" accept="image/*">
</div>
<div class="mb-3">
    <label class="form-label-admin">Responsibilities (one per line)</label>
    <textarea name="responsibilities" rows="4" class="form-control form-control-admin" placeholder="Built APIs...">{{ old('responsibilities', isset($e) ? implode("\n", $e->responsibilitiesList()) : '') }}</textarea>
</div>
<div class="mb-3">
    <label class="form-label-admin">Technologies (comma-separated)</label>
    <input type="text" name="technologies" class="form-control form-control-admin" value="{{ old('technologies', isset($e) ? implode(', ', $e->technologiesList()) : '') }}" placeholder="Laravel, MySQL, Vue">
</div>
<div class="mb-3">
    <label class="form-label-admin">Company website</label>
    <input type="url" name="company_website" class="form-control form-control-admin" value="{{ old('company_website', $e->company_website ?? '') }}">
</div>
<div class="mb-3">
    <label class="form-label-admin">Display order</label>
    <input type="number" name="display_order" min="0" class="form-control form-control-admin" value="{{ old('display_order', $e->display_order ?? 0) }}">
</div>
<div class="mb-0 form-check">
    <input type="checkbox" name="is_published" value="1" class="form-check-input" id="is_published_exp" @checked(old('is_published', $e->is_published ?? true))>
    <label class="form-check-label" for="is_published_exp">Published</label>
</div>
