<?php
use App\Support\View;
use App\Support\Csrf;
$base = $baseUrl ?? '/online-mental-health/public';
?>
</main> <!-- End main-content -->

<!-- MindCare Global Footer -->
<footer class="site-footer" id="contact">
  <div class="footer-inner">
    <div class="footer-top">
      <div class="footer-col footer-brand-col">
        <div class="footer-brand">
          <svg width="28" height="28" viewBox="0 0 34 34" fill="none" aria-hidden="true">
            <circle cx="17" cy="17" r="17" fill="#E6FFFA"/>
            <path d="M17 26s-7-4.5-9.5-8.8C5.2 13.2 7.4 9 11.8 9c2.4 0 4.1 1.3 5.2 2.8 1.1-1.5 2.8-2.8 5.2-2.8 4.4 0 6.6 4.2 4.3 8.2C24 21.5 17 26 17 26z" fill="#0F766E"/>
          </svg>
          <span class="footer-brand-title">MindCare</span>
        </div>
        <p class="footer-desc">
          Professional, confidential, and empathetic online mental health support designed to help you manage stress, navigate life transitions, and thrive.
        </p>
        <div class="footer-contact-items">
          <div class="contact-item">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
            <span>support@mindcare.rw</span>
          </div>
          <div class="contact-item">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            <span>KG 549 St, Kigali, Rwanda</span>
          </div>
        </div>
      </div>

      <div class="footer-col">
        <h4 class="footer-heading">Platform</h4>
        <ul class="footer-links">
          <li><a href="<?= View::e($base) ?>/">Home</a></li>
          <li><a href="<?= View::e($base) ?>/sessions">Therapy Sessions</a></li>
          <li><a href="<?= View::e($base) ?>/counsellors">Our Counsellors</a></li>
          <li><a href="<?= View::e($base) ?>/clients">Client Directory</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4 class="footer-heading">Services</h4>
        <ul class="footer-links">
          <li><a href="<?= View::e($base) ?>/#services">Individual Therapy</a></li>
          <li><a href="<?= View::e($base) ?>/#services">CBT &amp; Stress Management</a></li>
          <li><a href="<?= View::e($base) ?>/#services">Family Counseling</a></li>
          <li><a href="<?= View::e($base) ?>/#services">Crisis &amp; Grief Support</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4 class="footer-heading">Security &amp; Standards</h4>
        <div class="trust-badge">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0F766E" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
          <span>100% Confidential &amp; Encrypted Sessions</span>
        </div>
        <p class="trust-note">Compliant with health data privacy best practices and professional counseling ethics.</p>
      </div>
    </div>

    <div class="footer-bottom">
      <div class="footer-copy">
        &copy; <?= date('Y') ?> <strong>MindCare Support</strong> &bull; Student Project: MUTUYINEZA JOSELYNE (224012018)
      </div>
      <div class="footer-motto">
        Better Mind. Brighter Future. &hearts;
      </div>
    </div>
  </div>
</footer>

<!-- Clinical Notes Modal (AJAX) -->
<div id="notes-modal" class="modal-overlay hidden" aria-hidden="true" role="dialog">
  <div class="modal-box">
    <div class="modal-header">
      <h3 class="modal-title" id="modal-notes-title">Clinical Session Notes</h3>
      <button type="button" class="modal-close" data-close-modal aria-label="Close modal">&times;</button>
    </div>
    <div class="modal-body">
      <div class="modal-session-meta" id="modal-session-meta">
        <!-- Injected via JS -->
      </div>
      <form id="notes-form" method="post" action="<?= View::e($base) ?>/sessions/notes">
        <?= Csrf::field() ?>
        <input type="hidden" name="id" id="notes-session-id" value="">
        <div class="form-group form-group--full">
          <label for="modal-notes-textarea">
            <span>Counsellor Clinical Notes &amp; Observations</span>
          </label>
          <textarea id="modal-notes-textarea" name="notes" rows="6" class="form-control" placeholder="Enter session progress, client feedback, therapeutic interventions, and follow-up recommendations..."></textarea>
        </div>
        <div class="modal-actions">
          <button type="button" class="btn btn--outline" data-close-modal>Cancel</button>
          <button type="submit" class="btn btn--primary">Save Notes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- JavaScript Application Bundle -->
<script>
  window.MINDCARE = {
    baseUrl: '<?= View::e($base) ?>',
    csrfToken: '<?= View::e(Csrf::token()) ?>'
  };
</script>
<script src="<?= View::e($base) ?>/assets/app.js"></script>
</body>
</html>
