<div>
    <label class="form-label fw-semibold" for="current_password">Your current password</label>
    <input class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password" type="password" autocomplete="current-password" required aria-describedby="current-password-help">
    @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    <div class="form-text" id="current-password-help">Required to confirm this change.</div>
</div>
