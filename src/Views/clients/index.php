<?php
use App\Support\View;
use App\Support\Csrf;
?>

<div class="page-header">
  <div class="page-title-wrap">
    <h1 class="page-title">Clients Directory</h1>
    <p class="page-subtitle">Manage client contact profiles, phone numbers, and consultation histories.</p>
  </div>
  <div class="page-actions">
    <a href="#client-form" class="btn btn--primary">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      Add Client
    </a>
  </div>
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
      <span class="stat-label">Total Clients</span>
      <span class="stat-tag">Active Patients</span>
    </div>
  </div>
  <div class="stat-card stat-card--scheduled">
    <div class="stat-number">100%</div>
    <div class="stat-meta">
      <span class="stat-label">Confidential Records</span>
      <span class="stat-tag">Secure Data</span>
    </div>
  </div>
</section>

<!-- Client Add/Edit Form -->
<section class="content-card" id="client-form">
  <div class="content-card-header">
    <h2 class="content-card-title">
      <?= $editing ? '✏️ Edit Client #' . (int)$editing['client_id'] : '➕ Register New Client' ?>
    </h2>
    <?php if ($editing): ?>
      <a href="<?= View::e($baseUrl) ?>/clients" class="btn btn--outline-sm">Cancel Edit</a>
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

  <form method="post" action="<?= View::e($baseUrl) ?>/clients/save" class="app-form">
    <?= Csrf::field() ?>

    <?php if ($editing): ?>
      <input type="hidden" name="id" value="<?= (int)$editing['client_id'] ?>">
    <?php endif; ?>

    <div class="form-grid-3">
      <!-- Full Name -->
      <div class="form-group">
        <label for="full_name">
          <span>Client Full Name <em>*</em></span>
        </label>
        <input type="text" name="full_name" id="full_name" required minlength="3" maxlength="100" class="form-control"
               placeholder="e.g. Joselyne Mutuyineza"
               value="<?= View::e($old['full_name'] ?? $editing['full_name'] ?? '') ?>">
      </div>

      <!-- Phone Number -->
      <div class="form-group">
        <label for="phone">
          <span>Phone Number <em>*</em></span>
        </label>
        <input type="text" name="phone" id="phone" required minlength="6" maxlength="20" class="form-control"
               placeholder="e.g. +250 788 123 456"
               value="<?= View::e($old['phone'] ?? $editing['phone'] ?? '') ?>">
      </div>

      <!-- Email Address -->
      <div class="form-group">
        <label for="email">
          <span>Email Address <em>*</em></span>
        </label>
        <input type="email" name="email" id="email" required class="form-control"
               placeholder="e.g. joselyne@gmail.com"
               value="<?= View::e($old['email'] ?? $editing['email'] ?? '') ?>">
      </div>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn--primary">
        <?= $editing ? 'Update Client' : 'Save Client' ?>
      </button>
      <?php if ($editing): ?>
        <a href="<?= View::e($baseUrl) ?>/clients" class="btn btn--ghost">Cancel</a>
      <?php endif; ?>
    </div>
  </form>
</section>

<!-- Clients Table -->
<section class="content-card">
  <div class="content-card-header table-toolbar">
    <div class="toolbar-title-group">
      <h2 class="content-card-title">
        All Registered Clients <span class="badge-count" id="client-count-badge"><?= count($clients) ?></span>
      </h2>
    </div>

    <!-- Live Async Search Field -->
    <div class="search-box">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="search-icon"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      <input type="search" id="live-search-clients" placeholder="Search client name, phone, email..." class="search-input" data-api-endpoint="<?= View::e($baseUrl) ?>/api/search/clients">
    </div>
  </div>

  <?php if (empty($clients)): ?>
    <div class="empty-state">
      <div class="empty-state-icon">👥</div>
      <h3>No clients registered yet</h3>
      <p class="muted">Add the first client profile using the form above.</p>
    </div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="data-table" id="clients-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Client Name</th>
            <th>Contact Phone</th>
            <th>Email Address</th>
            <th>Sessions</th>
            <th>Registered</th>
            <th class="text-right">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($clients as $i => $cl): ?>
            <tr data-search="<?= View::e(strtolower($cl['full_name'] . ' ' . $cl['phone'] . ' ' . $cl['email'])) ?>">
              <td class="col-num"><?= $i + 1 ?></td>
              <td>
                <div class="avatar-cell">
                  <div class="avatar-circle avatar-circle--teal">
                    <?= strtoupper(substr(trim($cl['full_name']), 0, 1)) ?>
                  </div>
                  <div>
                    <strong><?= View::e($cl['full_name']) ?></strong>
                    <div class="muted small">Client #<?= (int)$cl['client_id'] ?></div>
                  </div>
                </div>
              </td>
              <td>
                <span class="phone-tag"><?= View::e($cl['phone']) ?></span>
              </td>
              <td>
                <a href="mailto:<?= View::e($cl['email']) ?>" class="table-email-link">
                  <?= View::e($cl['email']) ?>
                </a>
              </td>
              <td>
                <a href="<?= View::e($baseUrl) ?>/sessions" class="sessions-link-badge">
                  <?= (int)$cl['total_sessions'] ?> session(s)
                </a>
              </td>
              <td class="muted small"><?= date('d M Y', strtotime($cl['created_at'])) ?></td>
              <td class="text-right">
                <div class="table-actions">
                  <a href="<?= View::e($baseUrl) ?>/clients?edit=<?= (int)$cl['client_id'] ?>" class="btn btn--sm btn--outline" title="Edit client">
                    Edit
                  </a>
                  <form method="post" action="<?= View::e($baseUrl) ?>/clients/delete" class="delete-form" data-label="Client <?= View::e($cl['full_name']) ?>">
                    <?= Csrf::field() ?>
                    <input type="hidden" name="id" value="<?= (int)$cl['client_id'] ?>">
                    <button type="submit" class="btn btn--sm btn--danger" title="Delete client">
                      Delete
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>
