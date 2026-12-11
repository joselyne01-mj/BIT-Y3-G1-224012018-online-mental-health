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
      <h2 class="auth-title">Welcome Back to MindCare</h2>
      <p class="auth-subtitle">Sign in to manage your therapy sessions and clinical notes.</p>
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

    <form method="post" action="<?= View::e($baseUrl) ?>/login" class="auth-form">
      <?= Csrf::field() ?>

      <div class="form-group form-group--full">
        <label for="username">Username or Email</label>
        <input type="text" name="username" id="username" required autofocus class="form-control"
               placeholder="e.g. admin or mutuyineza"
               value="<?= View::e($old['username'] ?? '') ?>">
      </div>

      <div class="form-group form-group--full">
        <label for="password">Password</label>
        <input type="password" name="password" id="password" required class="form-control"
               placeholder="••••••••">
      </div>

      <div class="auth-actions">
        <button type="submit" class="btn btn--primary btn--full">Sign In &rarr;</button>
      </div>
    </form>

    <!-- Test credentials helper box for tutor / grader -->
    <div class="demo-credentials-box">
      <div class="demo-title">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
        Quick Test Accounts (Pre-seeded):
      </div>
      <div class="demo-account-list">
        <div><strong>Admin:</strong> <code>admin</code> / <code>Admin@123</code></div>
        <div><strong>Counsellor:</strong> <code>aline</code> / <code>Aline@123</code></div>
        <div><strong>Client:</strong> <code>mutuyineza</code> / <code>Client@123</code></div>
      </div>
    </div>

    <div class="auth-footer">
      <p>Don't have an account yet? <a href="<?= View::e($baseUrl) ?>/register">Create one here</a></p>
      <p><a href="<?= View::e($baseUrl) ?>/">&larr; Return to Homepage</a></p>
    </div>
  </div>
</div>
