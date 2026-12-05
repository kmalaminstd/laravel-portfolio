@php $t = $testimonial ?? null; @endphp
<div class="mb-3"><label class="form-label-admin">Client name</label>
<input type="text" name="client_name" class="form-control form-control-admin" value="{{ old('client_name', $t->client_name ?? '') }}" required></div>
<div class="mb-3"><label class="form-label-admin">Designation</label>
<input type="text" name="client_designation" class="form-control form-control-admin" value="{{ old('client_designation', $t->client_designation ?? '') }}"></div>
<div class="mb-3"><label class="form-label-admin">Company</label>
<input type="text" name="company" class="form-control form-control-admin" value="{{ old('company', $t->company ?? '') }}"></div>
<div class="mb-3"><label class="form-label-admin">Client image</label>
@if(!empty($t?->client_image))
<div class="mb-2"><img src="{{ asset('storage/'.$t->client_image) }}" height="48" class="rounded-circle border" alt=""></div>
@endif
<input type="file" name="client_image" class="form-control form-control-admin" accept="image/*"></div>
<div class="mb-3"><label class="form-label-admin">Testimonial</label>
<textarea name="content" rows="4" class="form-control form-control-admin" required>{{ old('content', $t->content ?? '') }}</textarea></div>
<div class="mb-3"><label class="form-label-admin">Rating (1–5)</label>
<select name="rating" class="form-select form-select-admin">
@for($i=5;$i>=1;$i--)
<option value="{{ $i }}" @selected(old('rating', $t->rating ?? 5)==$i)>{{ $i }}</option>
@endfor
</select></div>
<div class="mb-3"><label class="form-label-admin">Display order</label>
<input type="number" name="display_order" min="0" class="form-control form-control-admin" value="{{ old('display_order', $t->display_order ?? 0) }}"></div>
<div class="mb-2 form-check">
<input type="checkbox" name="is_featured" value="1" class="form-check-input" id="t_feat" @checked(old('is_featured', $t->is_featured ?? false))>
<label class="form-check-label" for="t_feat">Featured</label>
</div>
<div class="form-check mb-0">
<input type="checkbox" name="is_published" value="1" class="form-check-input" id="t_pub" @checked(old('is_published', $t->is_published ?? true))>
<label class="form-check-label" for="t_pub">Published</label>
</div>
