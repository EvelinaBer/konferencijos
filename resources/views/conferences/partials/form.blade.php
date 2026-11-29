<div class="mb-3">
    <label for="title" class="form-label">{{ __('messages.conferences.fields.title') }}</label>
    <input type="text" id="title" name="title"
           value="{{ old('title', optional($conference ?? null)->title) }}"
           class="form-control @error('title') is-invalid @enderror">
    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">{{ __('messages.conferences.fields.description') }}</label>
    <textarea id="description" name="description" rows="4"
              class="form-control @error('description') is-invalid @enderror">{{ old('description', optional($conference ?? null)->description) }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="date" class="form-label">{{ __('messages.conferences.fields.date') }}</label>
    <input type="date" id="date" name="date"
           value="{{ old('date', isset($conference) ? $conference->date->format('Y-m-d') : '') }}"
           class="form-control @error('date') is-invalid @enderror">
    @error('date')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-4">
    <label for="address" class="form-label">{{ __('messages.conferences.fields.address') }}</label>
    <input type="text" id="address" name="address"
           value="{{ old('address', optional($conference ?? null)->address) }}"
           class="form-control @error('address') is-invalid @enderror">
    @error('address')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>