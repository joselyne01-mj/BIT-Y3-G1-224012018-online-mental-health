<?php
use App\Support\View;
use App\Support\Auth;
use App\Support\Csrf;
?>

<div class="page-header">
  <div class="page-title-wrap">
    <h1 class="page-title">
      <?= !empty($isClient) 
          ? 'My Therapy Sessions' 
          : (!empty($isCounsellor) ? 'My Caseload & Therapy Sessions' : 'All Therapy Sessions') ?>
    </h1>
    <p class="page-subtitle">
      <?= !empty($isClient) 
          ? 'Track your booked therapy appointments, session modes, and counsellor feedback.' 
          : (!empty($isCounsellor) 
              ? 'Review your assigned client bookings, confirm session requests, and track clinical notes.' 
              : 'Manage client appointment bookings, therapeutic modalities, and clinical notes.') ?>
    </p>
  </div>
  <div class="page-actions">
    <a href="#booking-form" class="btn btn--primary">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      <?= !empty($isClient) ? 'Book a Session' : 'Schedule New Session' ?>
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

<!-- Stats Bar (Dynamically filtered to current client or counsellor) -->
<section class="stats-row">
  <a href="<?= View::e($baseUrl) ?>/sessions" class="stat-card stat-card--total<?= empty($statusFilter) ? ' is-active' : '' ?>">
    <div class="stat-number"><?= (int)$counts['total'] ?></div>
    <div class="stat-meta">
      <span class="stat-label">
        <?= !empty($isClient) ? 'My Sessions' : (!empty($isCounsellor) ? 'My Caseload' : 'Total Sessions') ?>
      </span>
      <span class="stat-tag">
        <?= !empty($isClient) ? 'Your Bookings' : (!empty($isCounsellor) ? 'Assigned to Me' : 'All Records') ?>
      </span>
    </div>
  </a>

  <a href="<?= View::e($baseUrl) ?>/sessions?status=Scheduled" class="stat-card stat-card--scheduled<?= $statusFilter === 'Scheduled' ? ' is-active' : '' ?>">
    <div class="stat-number"><?= (int)$counts['scheduled'] ?></div>
    <div class="stat-meta">
      <span class="stat-label">Scheduled</span>
      <span class="stat-tag">Upcoming</span>
    </div>
  </a>

  <a href="<?= View::e($baseUrl) ?>/sessions?status=Completed" class="stat-card stat-card--completed<?= $statusFilter === 'Completed' ? ' is-active' : '' ?>">
    <div class="stat-number"><?= (int)$counts['completed'] ?></div>
    <div class="stat-meta">
      <span class="stat-label">Completed</span>
      <span class="stat-tag">With Notes</span>
    </div>
  </a>

  <a href="<?= View::e($baseUrl) ?>/sessions?status=Cancelled" class="stat-card stat-card--cancelled<?= $statusFilter === 'Cancelled' ? ' is-active' : '' ?>">
    <div class="stat-number"><?= (int)$counts['cancelled'] ?></div>
    <div class="stat-meta">
      <span class="stat-label">Cancelled</span>
      <span class="stat-tag">Reschedule</span>
    </div>
  </a>
</section>

<!-- Session Booking Form (Add or Edit) -->
<section class="content-card" id="booking-form">
  <div class="content-card-header">
    <h2 class="content-card-title">
      <?= $editing ? '✏️ Edit Session #' . (int)$editing['session_id'] : '📅 Book a Therapy Session' ?>
    </h2>
    <?php if ($editing): ?>
      <a href="<?= View::e($baseUrl) ?>/sessions" class="btn btn--outline-sm">Cancel Edit</a>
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

  <form method="post" action="<?= View::e($baseUrl) ?>/sessions/save" class="app-form">
    <?= Csrf::field() ?>

    <?php if ($editing): ?>
      <input type="hidden" name="id" value="<?= (int)$editing['session_id'] ?>">
    <?php endif; ?>

    <div class="form-grid-3">
      <!-- Counsellor Selector -->
      <div class="form-group">
        <label for="counsellor_id">
          <span>Assigned Counsellor <em>*</em></span>
        </label>
        <?php 
          $preselectedCounsellor = (int)($_GET['counsellor_id'] ?? (!empty($myCounsellorId) ? $myCounsellorId : 0));
          $curCounsellor = (int)($old['counsellor_id'] ?? $editing['counsellor_id'] ?? $preselectedCounsellor); 
        ?>
        <select name="counsellor_id" id="counsellor_id" required class="form-control">
          <option value="">&mdash; Choose a Counsellor &mdash;</option>
          <?php foreach ($counsellors as $c): ?>
            <option value="<?= (int)$c['counsellor_id'] ?>" <?= $curCounsellor === (int)$c['counsellor_id'] ? 'selected' : '' ?>>
              <?= View::e($c['label']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <!-- Client Selector or Self-Profile for Clients -->
      <?php if (!empty($isClient)): ?>
        <div class="form-group">
          <label for="client_name_static">
            <span>Booking As (Client) <em>*</em></span>
          </label>
          <input type="text" id="client_name_static" class="form-control" readonly disabled
                 value="<?= View::e(Auth::username()) ?> (<?= View::e(Auth::user()['email'] ?? '') ?>)">
          <input type="hidden" name="client_id" value="<?= (int)$myClientId ?>">
        </div>
      <?php else: ?>
        <div class="form-group">
          <label for="client_id">
            <span>Client <em>*</em></span>
          </label>
          <?php $curClient = (int)($old['client_id'] ?? $editing['client_id'] ?? 0); ?>
          <select name="client_id" id="client_id" required class="form-control">
            <option value="">&mdash; Choose Client &mdash;</option>
            <?php foreach ($clients as $cl): ?>
              <option value="<?= (int)$cl['client_id'] ?>" <?= $curClient === (int)$cl['client_id'] ? 'selected' : '' ?>>
                <?= View::e($cl['label']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      <?php endif; ?>

      <!-- Session Date & Time -->
      <div class="form-group">
        <label for="session_date">
          <span>Date &amp; Time <em>*</em></span>
        </label>
        <?php
          $rawDate = $old['session_date'] ?? $editing['session_date'] ?? '';
          $formattedDate = '';
          if (!empty($rawDate)) {
              $formattedDate = date('Y-m-d\TH:i', strtotime($rawDate));
          }
        ?>
        <input type="datetime-local" name="session_date" id="session_date" required class="form-control"
               value="<?= View::e($formattedDate) ?>">
      </div>
    </div>

    <div class="form-grid-2">
      <!-- Session Mode -->
      <div class="form-group">
        <label for="mode">
          <span>Therapy Mode <em>*</em></span>
        </label>
        <?php $curMode = $old['mode'] ?? $editing['mode'] ?? 'Online Video'; ?>
        <select name="mode" id="mode" class="form-control">
          <?php foreach (['Online Video', 'In-Person', 'Phone Call', 'Live Chat'] as $m): ?>
            <option value="<?= $m ?>" <?= $curMode === $m ? 'selected' : '' ?>><?= $m ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <!-- Session Status -->
      <div class="form-group">
        <label for="status">
          <span>Session Status <em>*</em></span>
        </label>
        <?php 
          $curStatus = $old['status'] ?? $editing['status'] ?? 'Scheduled'; 
        ?>
        <?php if (!empty($isClient) && !$editing): ?>
          <input type="text" class="form-control" readonly disabled value="Scheduled (New Booking)">
          <input type="hidden" name="status" value="Scheduled">
        <?php else: ?>
          <select name="status" id="status" class="form-control">
            <?php foreach (['Scheduled', 'Completed', 'Cancelled'] as $st): ?>
              <option value="<?= $st ?>" <?= $curStatus === $st ? 'selected' : '' ?>><?= $st ?></option>
            <?php endforeach; ?>
          </select>
        <?php endif; ?>
      </div>
    </div>

    <!-- Notes field -->
    <div class="form-group form-group--full">
      <label for="notes">
        <span><?= !empty($isClient) ? 'Reason for Consultation / Initial Thoughts (Optional)' : 'Counsellor Clinical Notes &amp; Observations' ?></span>
        <small class="muted"><?= !empty($isClient) ? '(Share any concerns, goals, or topics you want to explore with your therapist)' : '(Document clinical observations, progress notes, and coping techniques)' ?></small>
      </label>
      <textarea name="notes" id="notes" rows="3" class="form-control"
                placeholder="<?= !empty($isClient) ? 'e.g. Experiencing heightened stress and sleep troubles lately...' : 'Document clinical observations, cognitive assessments, and recommendations...' ?>"><?= View::e($old['notes'] ?? $editing['notes'] ?? '') ?></textarea>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn--primary">
        <?= $editing ? 'Update Session' : 'Confirm Booking' ?>
      </button>
      <?php if ($editing): ?>
        <a href="<?= View::e($baseUrl) ?>/sessions" class="btn btn--ghost">Cancel</a>
      <?php endif; ?>
    </div>
  </form>
</section>

<!-- Sessions Data Table -->
<section class="content-card">
  <div class="content-card-header table-toolbar">
    <div class="toolbar-title-group">
      <h2 class="content-card-title">
        <?= !empty($isClient) ? 'My Sessions History' : (!empty($isCounsellor) ? 'My Assigned Patient Sessions' : 'All Therapy Sessions') ?> 
        <span class="badge-count" id="session-count-badge"><?= count($sessions) ?></span>
      </h2>
      <?php if (!empty($statusFilter)): ?>
        <span class="filter-pill">Filtered by: <strong><?= View::e($statusFilter) ?></strong> <a href="<?= View::e($baseUrl) ?>/sessions" class="filter-clear">&times;</a></span>
      <?php endif; ?>
    </div>

    <!-- Live Async Search Field -->
    <div class="search-box">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="search-icon"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      <input type="search" id="live-search-sessions" placeholder="Live search counsellor, client, mode, notes..." class="search-input" data-api-endpoint="<?= View::e($baseUrl) ?>/api/search/sessions">
    </div>
  </div>

  <?php if (empty($sessions)): ?>
    <div class="empty-state">
      <div class="empty-state-icon">📅</div>
      <h3><?= !empty($isClient) ? 'You have no therapy sessions yet' : (!empty($isCounsellor) ? 'No client session bookings assigned yet' : 'No therapy sessions found') ?></h3>
      <p class="muted">
        <?= !empty($isClient) 
            ? 'Schedule your first session using the booking form above!' 
            : (!empty($isCounsellor) 
                ? 'Client appointment requests will appear here dynamically as they book with you.' 
                : 'Schedule a new session using the booking form above.') ?>
      </p>
    </div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="data-table" id="sessions-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Date &amp; Time</th>
            <?php if (empty($isClient)): ?>
              <th>Client Details</th>
            <?php endif; ?>
            <th>Counsellor</th>
            <th>Mode</th>
            <th>Status</th>
            <th>Clinical Notes</th>
            <th class="text-right">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($sessions as $i => $s): ?>
            <tr data-search="<?= View::e(strtolower($s['client_name'] . ' ' . $s['counsellor_name'] . ' ' . $s['specialization'] . ' ' . $s['mode'] . ' ' . $s['status'] . ' ' . ($s['notes'] ?? ''))) ?>">
              <td class="col-num"><?= $i + 1 ?></td>
              <td>
                <div class="session-date-display">
                  <strong><?= date('D, d M Y', strtotime($s['session_date'])) ?></strong>
                  <span class="time-badge"><?= date('h:i A', strtotime($s['session_date'])) ?></span>
                </div>
              </td>
              <?php if (empty($isClient)): ?>
                <td>
                  <div class="person-cell">
                    <strong><?= View::e($s['client_name']) ?></strong>
                    <span class="muted small"><?= View::e($s['client_phone']) ?></span>
                  </div>
                </td>
              <?php endif; ?>
              <td>
                <div class="person-cell">
                  <strong><?= View::e($s['counsellor_name']) ?></strong>
                  <span class="muted small"><?= View::e($s['specialization']) ?></span>
                </div>
              </td>
              <td>
                <span class="mode-badge mode-<?= View::e(strtolower(str_replace([' ', '-'], '_', $s['mode']))) ?>">
                  <?= View::e($s['mode']) ?>
                </span>
              </td>
              <td>
                <span class="status-pill status-<?= View::e(strtolower($s['status'])) ?>">
                  <?= View::e($s['status']) ?>
                </span>
              </td>
              <td>
                <div class="notes-preview-cell">
                  <?php if (!empty($s['notes'])): ?>
                    <p class="notes-snippet"><?= View::e(mb_strimwidth($s['notes'], 0, 50, '...')) ?></p>
                    <?php if (Auth::isCounsellor()): ?>
                      <button type="button" class="btn-link-action" data-open-notes data-id="<?= (int)$s['session_id'] ?>">View / Edit Note</button>
                    <?php endif; ?>
                  <?php else: ?>
                    <span class="muted small italic"><?= !empty($isClient) ? 'No notes yet' : 'No notes recorded' ?></span>
                    <?php if (Auth::isCounsellor()): ?>
                      <button type="button" class="btn-link-action" data-open-notes data-id="<?= (int)$s['session_id'] ?>">+ Add Notes</button>
                    <?php endif; ?>
                  <?php endif; ?>
                </div>
              </td>
              <td class="text-right">
                <div class="table-actions">
                  <!-- Counsellor Quick Confirmation & Completion Actions -->
                  <?php if (Auth::isCounsellor()): ?>
                    <?php if ($s['status'] === 'Scheduled'): ?>
                      <form method="post" action="<?= View::e($baseUrl) ?>/sessions/status" style="display:inline;">
                        <?= Csrf::field() ?>
                        <input type="hidden" name="id" value="<?= (int)$s['session_id'] ?>">
                        <input type="hidden" name="status" value="Scheduled">
                        <button type="submit" class="btn btn--sm btn--success" title="Confirm patient request">
                          ✓ Confirm
                        </button>
                      </form>
                      <form method="post" action="<?= View::e($baseUrl) ?>/sessions/status" style="display:inline;">
                        <?= Csrf::field() ?>
                        <input type="hidden" name="id" value="<?= (int)$s['session_id'] ?>">
                        <input type="hidden" name="status" value="Completed">
                        <button type="submit" class="btn btn--sm btn--outline" title="Mark session completed">
                          ✓ Complete
                        </button>
                      </form>
                    <?php elseif ($s['status'] === 'Cancelled'): ?>
                      <form method="post" action="<?= View::e($baseUrl) ?>/sessions/status" style="display:inline;">
                        <?= Csrf::field() ?>
                        <input type="hidden" name="id" value="<?= (int)$s['session_id'] ?>">
                        <input type="hidden" name="status" value="Scheduled">
                        <button type="submit" class="btn btn--sm btn--outline" title="Re-confirm booking">
                          ↻ Confirm
                        </button>
                      </form>
                    <?php endif; ?>
                  <?php endif; ?>

                  <a href="<?= View::e($baseUrl) ?>/sessions?edit=<?= (int)$s['session_id'] ?>" class="btn btn--sm btn--outline" title="Edit session">
                    Edit
                  </a>
                  <form method="post" action="<?= View::e($baseUrl) ?>/sessions/delete" class="delete-form" data-label="Session on <?= date('d M Y', strtotime($s['session_date'])) ?>" style="display:inline;">
                    <?= Csrf::field() ?>
                    <input type="hidden" name="id" value="<?= (int)$s['session_id'] ?>">
                    <button type="submit" class="btn btn--sm btn--danger" title="Cancel/Delete session">
                      <?= !empty($isClient) ? 'Cancel' : 'Delete' ?>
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
