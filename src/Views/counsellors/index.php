<?php
use App\Support\View;
use App\Support\Auth;
use App\Support\Csrf;
?>

<div class="page-header">
  <div class="page-title-wrap">
    <h1 class="page-title">
      <?= (!Auth::isAdmin() && Auth::isCounsellor()) ? 'Counsellor Profile & Directory' : 'Counsellors Directory' ?>
    </h1>
    <p class="page-subtitle">
      <?= (!Auth::isAdmin() && Auth::isCounsellor()) 
          ? 'Manage your professional clinical credentials, specialization, and view peer directory.' 
          : 'Licensed mental health professionals, clinical specializations, and booking credentials.' ?>
    </p>
  </div>
  <?php if (Auth::isAdmin()): ?>
    <div class="page-actions">
      <a href="#counsellor-form" class="btn btn--primary">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Add Counsellor
      </a>
    </div>
  <?php endif; ?>
</div>

<?php if (!empty($flash)): ?>
  <div class="flash flash--<?= View::e($flash['type']) ?>">
    <span class="flash-icon"><?= $flash['type'] === 'success' ? '✓' : ($flash['type'] === 'error' ? '✕' : 'ℹ') ?></span>
    <span class="flash-text"><?= View::e($flash['message']) ?></span>
    <button type="button" class="flash-dismiss" onclick="this.parentElement.remove()">&times;</button>
  </div>
<?php endif; ?>

<!-- Stats Row -->
<section class="stats-row">
  <div class="stat-card stat-card--total">
    <div class="stat-number"><?= (int)$counts['total'] ?></div>
    <div class="stat-meta">
      <span class="stat-label">Total Counsellors</span>
      <span class="stat-tag">Active Roster</span>
    </div>
  </div>
  <div class="stat-card stat-card--completed">
    <div class="stat-number">100%</div>
    <div class="stat-meta">
      <span class="stat-label">Licensed Credentials</span>
      <span class="stat-tag">Verified Care</span>
    </div>
  </div>
</section>

<!-- If logged in as Counsellor: Display "My Professional Profile" with Edit option -->
<?php if (!Auth::isAdmin() && Auth::isCounsellor() && !empty($myProfile)): ?>
  <section class="content-card profile-spotlight-card" id="my-profile">
    <div class="spotlight-header">
      <div class="avatar-cell">
        <div class="avatar-circle avatar-circle--role-counsellor" style="width: 52px; height: 52px; font-size: 1.3rem;">
          <?= strtoupper(substr(trim($myProfile['full_name']), 0, 1)) ?>
        </div>
        <div>
          <span class="badge-role-tag">My Practitioner Profile</span>
          <h2 class="spotlight-name"><?= View::e($myProfile['full_name']) ?></h2>
          <span class="spotlight-spec"><?= View::e($myProfile['specialization']) ?></span> &bull; 
          <span class="muted small"><?= View::e($myProfile['email']) ?></span>
        </div>
      </div>
    </div>

    <div class="content-card-header" style="margin-top: 1rem; padding-bottom: 0.75rem;">
      <h3 class="content-card-title" style="font-size: 1.1rem;">✏️ Update My Profile Details</h3>
    </div>

    <form method="post" action="<?= View::e($baseUrl) ?>/counsellors/save" class="app-form">
      <?= Csrf::field() ?>
      <input type="hidden" name="id" value="<?= (int)$myProfile['counsellor_id'] ?>">
      <input type="hidden" name="email" value="<?= View::e($myProfile['email']) ?>">

      <div class="form-grid-2">
        <div class="form-group">
          <label for="my_full_name">
            <span>My Full Name &amp; Title <em>*</em></span>
          </label>
          <input type="text" name="full_name" id="my_full_name" required minlength="3" maxlength="100" class="form-control"
                 value="<?= View::e($old['full_name'] ?? $myProfile['full_name'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label for="my_specialization">
            <span>My Clinical Specialization <em>*</em></span>
          </label>
          <input type="text" name="specialization" id="my_specialization" required minlength="3" maxlength="100" class="form-control"
                 placeholder="e.g. Cognitive Behavioral Therapy (CBT), Trauma Recovery"
                 value="<?= View::e($old['specialization'] ?? $myProfile['specialization'] ?? '') ?>">
        </div>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn--primary">
          Save Profile Changes
        </button>
      </div>
    </form>
  </section>
<?php endif; ?>

<!-- Counsellor Add/Edit Form (Restricted to Administrator) -->
<?php if (Auth::isAdmin()): ?>
  <section class="content-card" id="counsellor-form">
    <div class="content-card-header">
      <h2 class="content-card-title">
        <?= $editing ? '✏️ Edit Counsellor #' . (int)$editing['counsellor_id'] : '➕ Register New Counsellor' ?>
      </h2>
      <?php if ($editing): ?>
        <a href="<?= View::e($baseUrl) ?>/counsellors" class="btn btn--outline-sm">Cancel Edit</a>
      <?php endif; ?>
    </div>

    <?php if (!empty($errors)): ?>
      <div class="alert-box alert-box--danger">
        <strong>Please correct the following errors:</strong>
        <ul class="error-list">
          <?php foreach ($errors as $e): ?>
            <li><?= View::e($e) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post" action="<?= View::e($baseUrl) ?>/counsellors/save" class="app-form">
      <?= Csrf::field() ?>

      <?php if ($editing): ?>
        <input type="hidden" name="id" value="<?= (int)$editing['counsellor_id'] ?>">
      <?php endif; ?>

      <div class="form-grid-3">
        <!-- Full Name -->
        <div class="form-group">
          <label for="full_name">
            <span>Full Name &amp; Title <em>*</em></span>
          </label>
          <input type="text" name="full_name" id="full_name" required minlength="3" maxlength="100" class="form-control"
                 placeholder="e.g. Dr. Aline Uwimana"
                 value="<?= View::e($old['full_name'] ?? $editing['full_name'] ?? '') ?>">
        </div>

        <!-- Specialization -->
        <div class="form-group">
          <label for="specialization">
            <span>Clinical Specialization <em>*</em></span>
          </label>
          <input type="text" name="specialization" id="specialization" required minlength="3" maxlength="100" class="form-control"
                 placeholder="e.g. Cognitive Behavioral Therapy (CBT)"
                 value="<?= View::e($old['specialization'] ?? $editing['specialization'] ?? '') ?>">
        </div>

        <!-- Professional Email -->
        <div class="form-group">
          <label for="email">
            <span>Official Email Address <em>*</em></span>
          </label>
          <input type="email" name="email" id="email" required class="form-control"
                 placeholder="e.g. aline.uwimana@mindcare.rw"
                 value="<?= View::e($old['email'] ?? $editing['email'] ?? '') ?>">
        </div>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn btn--primary">
          <?= $editing ? 'Update Counsellor' : 'Save Counsellor' ?>
        </button>
        <?php if ($editing): ?>
          <a href="<?= View::e($baseUrl) ?>/counsellors" class="btn btn--ghost">Cancel</a>
        <?php endif; ?>
      </div>
    </form>
  </section>
<?php endif; ?>

<!-- Counsellors Table -->
<section class="content-card">
  <div class="content-card-header table-toolbar">
    <div class="toolbar-title-group">
      <h2 class="content-card-title">
        All Counsellors Directory <span class="badge-count" id="counsellor-count-badge"><?= count($counsellors) ?></span>
      </h2>
    </div>

    <!-- Live Async Search Field -->
    <div class="search-box">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="search-icon"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      <input type="search" id="live-search-counsellors" placeholder="Search name, specialization, email..." class="search-input" data-api-endpoint="<?= View::e($baseUrl) ?>/api/search/counsellors">
    </div>
  </div>

  <?php if (empty($counsellors)): ?>
    <div class="empty-state">
      <div class="empty-state-icon">👨‍⚕️</div>
      <h3>No counsellors registered yet</h3>
      <p class="muted">Check back soon for available licensed practitioners.</p>
    </div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="data-table" id="counsellors-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Counsellor</th>
            <th>Clinical Specialization</th>
            <th>Official Email</th>
            <th>Associated Sessions</th>
            <th class="text-right">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($counsellors as $i => $c): ?>
            <?php $isMe = !empty($myCounsellorId) && (int)$c['counsellor_id'] === (int)$myCounsellorId; ?>
            <tr data-search="<?= View::e(strtolower($c['full_name'] . ' ' . $c['specialization'] . ' ' . $c['email'])) ?>" <?= $isMe ? 'style="background-color: var(--clr-primary-aura); font-weight: 500;"' : '' ?>>
              <td class="col-num"><?= $i + 1 ?></td>
              <td>
                <div class="avatar-cell">
                  <div class="avatar-circle">
                    <?= strtoupper(substr(trim($c['full_name']), 0, 1)) ?>
                  </div>
                  <div>
                    <strong><?= View::e($c['full_name']) ?></strong>
                    <?php if ($isMe): ?>
                      <span class="badge-role-tag" style="font-size: 0.65rem; margin-left: 0.35rem;">You (My Profile)</span>
                    <?php endif; ?>
                    <div class="muted small">ID: #<?= (int)$c['counsellor_id'] ?></div>
                  </div>
                </div>
              </td>
              <td>
                <span class="spec-tag"><?= View::e($c['specialization']) ?></span>
              </td>
              <td>
                <a href="mailto:<?= View::e($c['email']) ?>" class="table-email-link">
                  <?= View::e($c['email']) ?>
                </a>
              </td>
              <td>
                <span class="sessions-link-badge">
                  <?= (int)$c['total_sessions'] ?> session(s)
                </span>
              </td>
              <td class="text-right">
                <div class="table-actions">
                  <?php if (Auth::isAdmin()): ?>
                    <a href="<?= View::e($baseUrl) ?>/counsellors?edit=<?= (int)$c['counsellor_id'] ?>" class="btn btn--sm btn--outline" title="Edit counsellor">
                      Edit
                    </a>
                    <form method="post" action="<?= View::e($baseUrl) ?>/counsellors/delete" class="delete-form" data-label="Dr/Counsellor <?= View::e($c['full_name']) ?>">
                      <?= Csrf::field() ?>
                      <input type="hidden" name="id" value="<?= (int)$c['counsellor_id'] ?>">
                      <button type="submit" class="btn btn--sm btn--danger" title="Delete counsellor">
                        Delete
                      </button>
                    </form>
                  <?php elseif ($isMe): ?>
                    <a href="#my-profile" class="btn btn--sm btn--outline">
                      Edit My Profile
                    </a>
                  <?php else: ?>
                    <a href="<?= View::e($baseUrl) ?>/sessions?counsellor_id=<?= (int)$c['counsellor_id'] ?>" class="btn btn--sm btn--primary">
                      Book Session
                    </a>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>
