@php($recaptcha = app(\App\Services\RecaptchaService::class))

@if ($recaptcha->aktif($saklar))
    <div class="mb-3">
        <div class="g-recaptcha" data-sitekey="{{ $recaptcha->siteKey() }}"></div>
        @error(\App\Services\RecaptchaService::FIELD)
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>
    @once
        <script src="https://www.google.com/recaptcha/api.js" async defer nonce="{{ csp_nonce() }}"></script>
    @endonce
@endif
