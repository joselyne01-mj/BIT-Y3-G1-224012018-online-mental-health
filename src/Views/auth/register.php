<?php
use App\Support\View;
use App\Support\Csrf;
?>

<div class="auth-wrapper">
  <div class="auth-card">
    <div class="auth-header">
      <div class="auth-icon-wrap">
        <svg width="32" height="32" viewBox="0 0 34 34" fill="none">
          <circle cx="17" cy="17" r="17" fill="#E6FFFA"/>
          <path d="M17 26s-7-4.5-9.5-8.8C5.2 13.2 7.4 9 11.8 9c2.4 0 4.1 1.3 5.2 2.8 1.1-1.5 2.8-2.8 5.2-2.8 4.4 0 6.6 4.2 4.3 8.2C24 21.5 17 26 17 26z" fill="#0F766E"/>
        </svg>
      </div>
      <h2 class="auth-title">Create Your MindCare Account</h2>
      <p class="auth-subtitle">Join thousands taking compassionate steps towards mental wellness.</p>
    </div>

    <?php if (!empty($flash)): ?>
      <div class="flash flash--<?= View::e($flash['type']) ?>">
        <span class="flash-icon"><?= $flash['type'] === 'success' ? '✓' : ($flash['type'] === 'error' ? '✕' : 'ℹ') ?></span>
        <span class="flash-text"><?= View::e($flash['message']) ?></span>
      </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
      <div class="alert-box alert-box--danger">
        <ul class="error-list">
          <?php foreach ($errors as $e): ?>
            <li><?= View::e($e) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post" action="<?= View::e($baseUrl) ?>/register" class="auth-form" id="register-form">
      <?= Csrf::field() ?>

      <div class="form-group form-group--full">
        <label for="username">Choose Username <em>*</em></label>
        <input type="text" name="username" id="username" required minlength="3" maxlength="50" class="form-control"
               placeholder="e.g. joselyne_m"
               value="<?= View::e($old['username'] ?? '') ?>">
      </div>

      <div class="form-group form-group--full">
        <label for="email">Email Address <em>*</em></label>
        <input type="email" name="email" id="email" required class="form-control"
               placeholder="e.g. joselyne@gmail.com"
               value="<?= View::e($old['email'] ?? '') ?>">
      </div>

      <div class="form-group form-group--full">
        <label for="role">Account Type <em>*</em></label>
        <select name="role" id="role" class="form-control">
          <option value="client" selected>Client (Seeking Therapy / Counseling)</option>
          <option value="counsellor">Counsellor (Mental Health Practitioner)</option>
        </select>
      </div>

      <div class="form-group form-group--full">
        <label for="password">Password <em>*</em> <small class="muted">(Min. 6 characters)</small></label>
        <input type="password" name="password" id="password" required minlength="6" class="form-control"
               placeholder="••••••••">
      </div>

      <div class="form-group form-group--full">
        <label for="password_confirmation">Confirm Password <em>*</em></label>
        <input type="password" name="password_confirmation" id="password_confirmation" required minlength="6" class="form-control"
               placeholder="••••••••">
      </div>

      <div class="auth-actions">
        <button type="submit" class="btn btn--primary btn--full">Register Account &rarr;</button>
      </div>
    </form>

    <div class="auth-footer">
      <p>Already have an account? <a href="<?= View::e($baseUrl) ?>/login">Sign in here</a></p>
      <p><a href="<?= View::e($baseUrl) ?>/">&larr; Return to Homepage</a></p>
    </div>
  </div>
</div>
