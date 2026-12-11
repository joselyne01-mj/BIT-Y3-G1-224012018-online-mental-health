<?php
use App\Support\View;
use App\Support\Csrf;
?>

<div class="page-header">
  <div class="page-title-wrap">
    <h1 class="page-title">User Accounts &amp; Roles</h1>
    <p class="page-subtitle">Manage authenticated user credentials, access privileges, and RBAC security tiers.</p>
  </div>
  <div class="page-actions">
    <a href="#user-form" class="btn btn--primary">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      Add User Account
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
      <span class="stat-label">Total Users</span>
      <span class="stat-tag">All Accounts</span>
    </div>
  </div>

  <div class="stat-card stat-card--completed">
    <div class="stat-number"><?= (int)$counts['admins'] ?></div>
    <div class="stat-meta">
      <span class="stat-label">Administrators</span>
      <span class="stat-tag">Full Access</span>
    </div>
  </div>

  <div class="stat-card stat-card--scheduled">
    <div class="stat-number"><?= (int)$counts['counsellors'] ?></div>
    <div class="stat-meta">
      <span class="stat-label">Counsellors</span>
      <span class="stat-tag">Clinical Staff</span>
    </div>
  </div>

  <div class="stat-card stat-card--cancelled">
    <div class="stat-number"><?= (int)$counts['clients'] ?></div>
    <div class="stat-meta">
      <span class="stat-label">Clients</span>
      <span class="stat-tag">Patient Tier</span>
    </div>
  </div>
</section>

<!-- User Add/Edit Form -->
<section class="content-card" id="user-form">
  <div class="content-card-header">
    <h2 class="content-card-title">
      <?= $editing ? '✏️ Edit User #' . (int)$editing['user_id'] : '➕ Create New User Account' ?>
    </h2>
    <?php if ($editing): ?>
      <a href="<?= View::e($baseUrl) ?>/users" class="btn btn--outline-sm">Cancel Edit</a>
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

  <form method="post" action="<?= View::e($baseUrl) ?>/users/save" class="app-form">
    <?= Csrf::field() ?>

    <?php if ($editing): ?>
      <input type="hidden" name="id" value="<?= (int)$editing['user_id'] ?>">
    <?php endif; ?>

    <div class="form-grid-4">
      <!-- Username -->
      <div class="form-group">
        <label for="username">
          <span>Username <em>*</em></span>
        </label>
        <input type="text" name="username" id="username" required minlength="3" maxlength="50" class="form-control"
               placeholder="e.g. joselyne_m"
               value="<?= View::e($old['username'] ?? $editing['username'] ?? '') ?>">
      </div>

      <!-- Email Address -->
      <div class="form-group">
        <label for="email">
          <span>Email Address <em>*</em></span>
        </label>
        <input type="email" name="email" id="email" required class="form-control"
               placeholder="e.g. user@mindcare.rw"
               value="<?= View::e($old['email'] ?? $editing['email'] ?? '') ?>">
      </div>

      <!-- Role Selector -->
      <div class="form-group">
        <label for="role">
          <span>Access Role <em>*</em></span>
        </label>
        <?php $curRole = $old['role'] ?? $editing['role'] ?? 'client'; ?>
        <select name="role" id="role" class="form-control">
          <option value="client" <?= $curRole === 'client' ? 'selected' : '' ?>>Client (Patient Access)</option>
          <option value="counsellor" <?= $curRole === 'counsellor' ? 'selected' : '' ?>>Counsellor (Clinical Staff)</option>
          <option value="admin" <?= $curRole === 'admin' ? 'selected' : '' ?>>Administrator (Full Control)</option>
        </select>
      </div>

      <!-- Password -->
      <div class="form-group">
        <label for="password">
          <span><?= $editing ? 'New Password <small>(leave blank to keep)</small>' : 'Password <em>*</em>' ?></span>
        </label>
        <input type="password" name="password" id="password" <?= $editing ? '' : 'required' ?> minlength="6" class="form-control"
               placeholder="<?= $editing ? 'Enter only to change' : 'Min. 6 characters' ?>">
      </div>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn--primary">
        <?= $editing ? 'Update Account' : 'Create User' ?>
      </button>
      <?php if ($editing): ?>
        <a href="<?= View::e($baseUrl) ?>/users" class="btn btn--ghost">Cancel</a>
      <?php endif; ?>
    </div>
  </form>
</section>

<!-- Users Table -->
<section class="content-card">
  <div class="content-card-header table-toolbar">
    <div class="toolbar-title-group">
      <h2 class="content-card-title">
        All System Users <span class="badge-count" id="user-count-badge"><?= count($users) ?></span>
      </h2>
    </div>

    <!-- Live Search -->
    <div class="search-box">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="search-icon"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      <input type="search" id="live-search-users" placeholder="Search username, email, role..." class="search-input">
    </div>
  </div>

  <div class="table-responsive">
    <table class="data-table" id="users-table">
      <thead>
        <tr>
          <th>#</th>
          <th>User Account</th>
          <th>Email Address</th>
          <th>Role Tier</th>
          <th>Account Created</th>
          <th class="text-right">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $i => $u): ?>
          <tr data-search="<?= View::e(strtolower($u['username'] . ' ' . $u['email'] . ' ' . $u['role'])) ?>">
            <td class="col-num"><?= $i + 1 ?></td>
            <td>
              <div class="avatar-cell">
                <div class="avatar-circle avatar-circle--role-<?= View::e($u['role']) ?>">
                  <?= strtoupper(substr(trim($u['username']), 0, 1)) ?>
                </div>
                <div>
                  <strong><?= View::e($u['username']) ?></strong>
                  <div class="muted small">User #<?= (int)$u['user_id'] ?></div>
                </div>
              </div>
            </td>
            <td>
              <a href="mailto:<?= View::e($u['email']) ?>" class="table-email-link">
                <?= View::e($u['email']) ?>
              </a>
            </td>
            <td>
              <span class="user-role-badge role-<?= View::e($u['role']) ?>">
                <?= ucfirst(View::e($u['role'])) ?>
              </span>
            </td>
            <td class="muted small"><?= date('d M Y, h:i A', strtotime($u['created_at'])) ?></td>
            <td class="text-right">
              <div class="table-actions">
                <a href="<?= View::e($baseUrl) ?>/users?edit=<?= (int)$u['user_id'] ?>" class="btn btn--sm btn--outline" title="Edit user">
                  Edit
                </a>
                <form method="post" action="<?= View::e($baseUrl) ?>/users/delete" class="delete-form" data-label="User account <?= View::e($u['username']) ?>">
                  <?= Csrf::field() ?>
                  <input type="hidden" name="id" value="<?= (int)$u['user_id'] ?>">
                  <button type="submit" class="btn btn--sm btn--danger" title="Delete user">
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
</section>
