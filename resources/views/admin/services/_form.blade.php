@php $s = $service ?? null; @endphp
<div class="mb-3"><label class="form-label-admin">Title</label>
<input type="text" name="title" class="form-control form-control-admin" value="{{ old('title', $s->title ?? '') }}" required></div>
<div class="mb-3"><label class="form-label-admin">Icon (HTML or class)</label>
<input type="text" name="icon" class="form-control form-control-admin" value="{{ old('icon', $s->icon ?? '') }}" placeholder='&lt;i class="ph ph-code"&gt;&lt;/i&gt;'></div>
<div class="mb-3"><label class="form-label-admin">Short description</label>
<input type="text" name="short_description" class="form-control form-control-admin" value="{{ old('short_description', $s->short_description ?? '') }}" maxlength="500"></div>
<div class="mb-3"><label class="form-label-admin">Full description</label>
<textarea name="full_description" rows="4" class="form-control form-control-admin">{{ old('full_description', $s->full_description ?? '') }}</textarea></div>
<div class="mb-3"><label class="form-label-admin">Image</label>
@if(!empty($s?->image))
<div class="mb-2"><img src="{{ asset('storage/'.$s->image) }}" height="48" class="rounded border" alt=""></div>
@endif
<input type="file" name="image" class="form-control form-control-admin" accept="image/*"></div>
<div class="mb-3"><label class="form-label-admin">Display order</label>
<input type="number" name="display_order" min="0" class="form-control form-control-admin" value="{{ old('display_order', $s->display_order ?? 0) }}"></div>
<div class="form-check mb-0">
<input type="checkbox" name="is_published" value="1" class="form-check-input" id="svc_pub" @checked(old('is_published', $s->is_published ?? true))>
<label class="form-check-label" for="svc_pub">Published</label>
</div>
