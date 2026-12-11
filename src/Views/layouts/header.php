<?php
use App\Support\View;
use App\Support\Auth;
use App\Support\Csrf;

$base = $baseUrl ?? '/online-mental-health/public';
$current = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if ($base !== '' && str_starts_with($current, $base)) {
    $current = substr($current, strlen($base));
}
$current = rtrim($current, '/');
if ($current === '' || $current === '/index.php') $current = '/';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= View::e($title ?? 'MindCare — Online Mental Health Support') ?></title>
  <meta name="description" content="MindCare is an online mental health support platform to book therapy sessions and track counsellor clinical notes.">
  <meta name="csrf-token" content="<?= View::e(Csrf::token()) ?>">
  <link rel="stylesheet" href="<?= View::e($base) ?>/assets/style.css">
</head>
<body>

<!-- MindCare Main Navigation Bar -->
<header class="topbar">
  <div class="topbar-inner">
    <!-- Brand Logo -->
    <a href="<?= View::e($base) ?>/" class="topbar-brand">
      <span class="brand-icon">
        <svg width="34" height="34" viewBox="0 0 34 34" fill="none" aria-hidden="true">
          <circle cx="17" cy="17" r="17" fill="#E6FFFA"/>
          <path d="M17 26s-7-4.5-9.5-8.8C5.2 13.2 7.4 9 11.8 9c2.4 0 4.1 1.3 5.2 2.8 1.1-1.5 2.8-2.8 5.2-2.8 4.4 0 6.6 4.2 4.3 8.2C24 21.5 17 26 17 26z" fill="#0F766E"/>
          <path d="M17 11.5c-1.8 0-3.2 1.4-3.2 3.2 0 1.2.6 2.3 1.6 2.8-.2.5-.4 1-.4 1.5 0 1.1.9 2 2 2s2-.9 2-2c0-.5-.2-1-.4-1.5 1-.5 1.6-1.6 1.6-2.8 0-1.8-1.4-3.2-3.2-3.2z" fill="#5EEAD4"/>
        </svg>
      </span>
      <div class="brand-text">
        <span class="brand-name">MindCare</span>
        <span class="brand-tagline">Talk. Heal. Thrive.</span>
      </div>
    </a>

    <!-- Navigation Links -->
    <nav class="topbar-nav" id="topbar-nav">
      <a href="<?= View::e($base) ?>/" class="nav-link<?= $current === '/' ? ' active' : '' ?>">Home</a>
      
      <?php if (Auth::check()): ?>
        <a href="<?= View::e($base) ?>/sessions" class="nav-link<?= str_starts_with($current, '/sessions') ? ' active' : '' ?>">
          <span><?= Auth::isClient() ? 'My Sessions' : 'Therapy Sessions' ?></span>
        </a>
        <a href="<?= View::e($base) ?>/counsellors" class="nav-link<?= str_starts_with($current, '/counsellors') ? ' active' : '' ?>">
          <span>Counsellors</span>
        </a>
        <?php if (Auth::isCounsellor()): ?>
          <a href="<?= View::e($base) ?>/clients" class="nav-link<?= str_starts_with($current, '/clients') ? ' active' : '' ?>">
            <span>Clients Directory</span>
          </a>
        <?php endif; ?>
        <?php if (Auth::isAdmin()): ?>
          <a href="<?= View::e($base) ?>/users" class="nav-link<?= str_starts_with($current, '/users') ? ' active' : '' ?>">
            <span>Users &amp; Roles</span>
          </a>
        <?php endif; ?>
      <?php else: ?>
        <a href="<?= View::e($base) ?>/#about" class="nav-link">About</a>
        <a href="<?= View::e($base) ?>/#services" class="nav-link">Services</a>
        <a href="<?= View::e($base) ?>/#counsellors" class="nav-link">Counsellors</a>
        <a href="<?= View::e($base) ?>/#contact" class="nav-link">Contact</a>
      <?php endif; ?>
    </nav>

    <!-- Topbar Actions -->
    <div class="topbar-actions">
      <?php if (Auth::check()): ?>
        <div class="user-pill">
          <span class="user-avatar-badge"><?= strtoupper(substr(Auth::username(), 0, 1)) ?></span>
          <div class="user-details-mini">
            <span class="user-name-mini"><?= View::e(Auth::username()) ?></span>
            <span class="user-role-badge role-<?= View::e(Auth::role()) ?>"><?= ucfirst(View::e(Auth::role())) ?></span>
          </div>
        </div>
        <a href="<?= View::e($base) ?>/logout" class="btn btn--outline-sm">Log Out</a>
      <?php else: ?>
        <a href="<?= View::e($base) ?>/login" class="btn btn--outline-sm">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          Login
        </a>
        <a href="<?= View::e($base) ?>/register" class="btn btn--primary-sm">
          Sign Up
        </a>
      <?php endif; ?>

      <!-- Mobile Menu Toggle Button -->
      <button type="button" class="mobile-toggle" id="mobile-toggle" aria-label="Toggle navigation">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
      </button>
    </div>
  </div>
</header>

<main class="main-content">
