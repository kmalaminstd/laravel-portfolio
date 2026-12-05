@php $c = $certification ?? null; @endphp
<div class="mb-3"><label class="form-label-admin">Certificate name</label>
<input type="text" name="name" class="form-control form-control-admin" value="{{ old('name', $c->name ?? '') }}" required></div>
<div class="mb-3"><label class="form-label-admin">Issuing organization</label>
<input type="text" name="issuing_organization" class="form-control form-control-admin" value="{{ old('issuing_organization', $c->issuing_organization ?? '') }}" required></div>
<div class="row g-2 mb-3">
    <div class="col-6"><label class="form-label-admin">Issue date</label>
    <input type="date" name="issue_date" class="form-control form-control-admin" value="{{ old('issue_date', isset($c) && $c->issue_date ? $c->issue_date->format('Y-m-d') : '') }}"></div>
    <div class="col-6"><label class="form-label-admin">Expiration date</label>
    <input type="date" name="expiration_date" class="form-control form-control-admin" value="{{ old('expiration_date', isset($c) && $c->expiration_date ? $c->expiration_date->format('Y-m-d') : '') }}"></div>
</div>
<div class="mb-3"><label class="form-label-admin">Credential ID</label>
<input type="text" name="credential_id" class="form-control form-control-admin" value="{{ old('credential_id', $c->credential_id ?? '') }}"></div>
<div class="mb-3"><label class="form-label-admin">Credential URL</label>
<input type="url" name="credential_url" class="form-control form-control-admin" value="{{ old('credential_url', $c->credential_url ?? '') }}"></div>
<div class="mb-3"><label class="form-label-admin">Certificate file (image or PDF)</label>
@if(!empty($c?->certificate_file))
<div class="mb-2 small"><a href="{{ asset('storage/'.$c->certificate_file) }}" target="_blank">Current file</a></div>
@endif
<input type="file" name="certificate_file" class="form-control form-control-admin" accept="image/*,.pdf"></div>
<div class="mb-3"><label class="form-label-admin">Description</label>
<textarea name="description" rows="3" class="form-control form-control-admin">{{ old('description', $c->description ?? '') }}</textarea></div>
<div class="mb-3"><label class="form-label-admin">Display order</label>
<input type="number" name="display_order" min="0" class="form-control form-control-admin" value="{{ old('display_order', $c->display_order ?? 0) }}"></div>
<div class="form-check mb-0">
    <input type="checkbox" name="is_published" value="1" class="form-check-input" id="is_published_cert" @checked(old('is_published', $c->is_published ?? true))>
    <label class="form-check-label" for="is_published_cert">Published</label>
</div>
