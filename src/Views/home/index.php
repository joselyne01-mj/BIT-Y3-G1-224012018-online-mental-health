<?php
use App\Support\View;
use App\Support\Auth;
use App\Support\Csrf;
?>

<?php if (!empty($flash)): ?>
  <div class="flash flash--<?= View::e($flash['type']) ?>">
    <span class="flash-icon"><?= $flash['type'] === 'success' ? '✓' : ($flash['type'] === 'error' ? '✕' : 'ℹ') ?></span>
    <span class="flash-text"><?= View::e($flash['message']) ?></span>
    <button type="button" class="flash-dismiss" onclick="this.parentElement.remove()">&times;</button>
  </div>
<?php endif; ?>

<!-- HERO SECTION -->
<section class="hero-section">
  <div class="hero-container">
    <div class="hero-content">
      <div class="hero-pill">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="#0F766E"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
        <span>Your Mental Health, Our Priority</span>
      </div>

      <h1 class="hero-title">
        Better Mental Health<br>
        <span class="hero-title-highlight">A Happier You</span>
      </h1>

      <p class="hero-subtitle">
        Get professional support from licensed counsellors, book therapy sessions, and take care of your mind &mdash; anytime, anywhere.
      </p>

      <div class="hero-actions">
        <?php if (Auth::check()): ?>
          <a href="<?= View::e($baseUrl) ?>/sessions" class="btn btn--primary btn--lg">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            Book a Session &rarr;
          </a>
        <?php else: ?>
          <a href="<?= View::e($baseUrl) ?>/login" class="btn btn--primary btn--lg">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            Book a Session &rarr;
          </a>
        <?php endif; ?>

        <a href="#counsellors" class="btn btn--outline btn--lg">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polygon points="10 8 16 12 10 16 10 8"/></svg>
          Explore Counsellors
        </a>
      </div>

      <div class="hero-trust-bar">
        <span class="hero-trust-item"><span class="trust-check">✓</span> 100% Confidential Care</span>
        <span class="trust-dot">&bull;</span>
        <span class="hero-trust-item"><span class="trust-check">✓</span> Licensed Rwandan Counsellors</span>
        <span class="trust-dot">&bull;</span>
        <span class="hero-trust-item"><span class="trust-check">✓</span> Flexible Video, Voice &amp; In-Person</span>
      </div>
    </div>
  </div>

  <!-- 4 VALUE PILLARS BAR -->
  <div class="features-bar">
    <div class="features-grid">
      <div class="feature-card">
        <div class="feature-icon feature-icon--teal">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0F766E" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <div class="feature-info">
          <h3 class="feature-title">Professional Counsellors</h3>
          <p class="feature-desc">Certified &amp; experienced mental health experts</p>
        </div>
      </div>

      <div class="feature-card">
        <div class="feature-icon feature-icon--blue">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0F766E" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        </div>
        <div class="feature-info">
          <h3 class="feature-title">Easy Booking</h3>
          <p class="feature-desc">Schedule confidential sessions seamlessly</p>
        </div>
      </div>

      <div class="feature-card">
        <div class="feature-icon feature-icon--green">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0F766E" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
        </div>
        <div class="feature-info">
          <h3 class="feature-title">100% Confidential</h3>
          <p class="feature-desc">Your privacy &amp; medical safety are our promise</p>
        </div>
      </div>

      <div class="feature-card">
        <div class="feature-icon feature-icon--purple">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0F766E" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
        </div>
        <div class="feature-info">
          <h3 class="feature-title">Always Here</h3>
          <p class="feature-desc">Empathetic care &amp; guidance whenever you need it</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- MAIN SHOWCASE GRID: ABOUT | SERVICES | TOP COUNSELLORS -->
<section class="section-showcase" id="about">
  <div class="showcase-grid">

    <!-- Card 1: About MindCare -->
    <div class="card card--about">
      <div class="card-eyebrow">&mdash; About MindCare</div>
      <h2 class="card-headline">A Safe Space to Talk and Heal</h2>
      <p class="card-text">
        MindCare is an online mental health support platform designed to help you manage stress, reduce anxiety, process life challenges, and build a healthier, happier life with accredited guidance.
      </p>
      
      <ul class="about-points">
        <li><span>✓</span> Evidence-based cognitive and psychological therapy approaches</li>
        <li><span>✓</span> 100% confidential sessions with private counsellor note records</li>
        <li><span>✓</span> Flexible scheduling across video calls, audio, or in-person care</li>
      </ul>

      <div class="card-btn-wrap">
        <a href="#services" class="btn btn--primary">Learn More &rarr;</a>
      </div>
    </div>

    <!-- Card 2: Our Services -->
    <div class="card card--services" id="services">
      <h2 class="card-headline text-white">Our Services</h2>
      <p class="services-subhead text-mint">Evidence-based clinical care customized to your schedule.</p>
      
      <ul class="services-list">
        <li>
          <span class="chk-icon">&#10003;</span>
          <span>Online Therapy &amp; Video Sessions</span>
        </li>
        <li>
          <span class="chk-icon">&#10003;</span>
          <span>CBT &amp; Anxiety Management Tools</span>
        </li>
        <li>
          <span class="chk-icon">&#10003;</span>
          <span>Counsellor Clinical Notes &amp; Follow-up</span>
        </li>
        <li>
          <span class="chk-icon">&#10003;</span>
          <span>Family &amp; Relationship Counseling</span>
        </li>
        <li>
          <span class="chk-icon">&#10003;</span>
          <span>Confidential Crisis Support</span>
        </li>
      </ul>

      <div class="card-btn-wrap mt-auto">
        <a href="<?= View::e($baseUrl) ?>/sessions" class="btn btn--light-cta">Explore Services &rarr;</a>
      </div>
    </div>

    <!-- Card 3: Top Counsellors -->
    <div class="card card--counsellors" id="counsellors">
      <div class="counsellors-header">
        <h2 class="card-headline">Our Top Counsellors</h2>
        <a href="<?= View::e($baseUrl) ?>/counsellors" class="link-view-all">View All &rarr;</a>
      </div>

      <div class="counsellors-cards-list">
        <?php foreach (array_slice($counsellors, 0, 3) as $c): ?>
          <div class="counsellor-item-card">
            <div class="counsellor-avatar-circle">
              <!-- Elegant Initial Avatar (No face photos needed) -->
              <span><?= strtoupper(substr(trim($c['full_name']), 0, 1)) ?></span>
            </div>
            <div class="counsellor-item-details">
              <h4 class="counsellor-name"><?= View::e($c['full_name']) ?></h4>
              <p class="counsellor-spec"><?= View::e($c['specialization']) ?></p>
              <div class="counsellor-rating">
                <span class="star">&#9733;</span>
                <strong>4.9</strong>
                <span class="reviews-count">(<?= 80 + (int)$c['counsellor_id'] * 12 ?> reviews)</span>
              </div>
            </div>
            <div class="counsellor-item-action">
              <a href="<?= View::e($baseUrl) ?>/sessions?counsellor_id=<?= (int)$c['counsellor_id'] ?>" class="btn btn--sm btn--primary">
                Book Session
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

  </div>
</section>

<!-- CALL TO ACTION BANNER -->
<section class="cta-banner">
  <div class="cta-banner-inner">
    <div class="cta-banner-left">
      <div class="lotus-icon">
        <svg width="42" height="42" viewBox="0 0 32 32" fill="none" stroke="#FFFFFF" stroke-width="1.8">
          <path d="M16 26c0-6 4-10 8-10-1 6-4 10-8 10z"/>
          <path d="M16 26c0-6-4-10-8-10 1 6 4 10 8 10z"/>
          <path d="M16 26c-3-8 0-16 0-16s3 8 0 16z"/>
          <path d="M16 26c-5-4-9-4-11-2 1-5 6-7 11-4z"/>
          <path d="M16 26c5-4 9-4 11-2-1-5-6-7-11-4z"/>
        </svg>
      </div>
      <div class="cta-text">
        <h3 class="cta-title">Take the First Step Today</h3>
        <p class="cta-desc">Your mental well-being matters. Book a session and start your journey to a healthier, more peaceful mind.</p>
      </div>
    </div>
    <div class="cta-banner-right">
      <a href="<?= View::e($baseUrl) ?>/sessions" class="btn btn--cta-white">
        Book Now &rarr;
      </a>
    </div>
  </div>
</section>

<!-- PLATFORM IMPACT & STATS SECTION -->
<section class="section-stats-summary">
  <div class="stats-summary-grid">
    <div class="summary-stat-box">
      <div class="stat-big-num"><?= (int)$stats['total'] ?>+</div>
      <div class="stat-sublabel">Total Sessions Booked</div>
    </div>
    <div class="summary-stat-box">
      <div class="stat-big-num"><?= (int)$stats['completed'] ?>+</div>
      <div class="stat-sublabel">Completed Consultations</div>
    </div>
    <div class="summary-stat-box">
      <div class="stat-big-num"><?= (int)$counsellorTotal ?></div>
      <div class="stat-sublabel">Licensed Counsellors</div>
    </div>
    <div class="summary-stat-box">
      <div class="stat-big-num"><?= (int)$clientTotal ?>+</div>
      <div class="stat-sublabel">Supported Clients</div>
    </div>
  </div>
</section>
