@props(['name', 'value' => null])

<div class="input-group has-validation">
    <input type="password"
           id="{{ $name }}"
           name="{{ $name }}"
           value="{{ old($name, $value) }}"
           {{ $attributes->merge(['class' => 'form-control'.($errors->has($name) ? ' is-invalid' : '')]) }}>
    <button class="btn btn-outline-secondary" type="button" data-toggle-password="{{ $name }}" tabindex="-1" aria-label="Tampilkan/sembunyikan kata sandi">
        <i class="bi bi-eye"></i>
    </button>
    @error($name)
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>
