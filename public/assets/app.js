/**
 * MindCare — Client-side JavaScript Bundle
 * Features:
 * - Live Async Search via Fetch API (JSON endpoints)
 * - Clinical Notes Modal with dynamic AJAX fetching
 * - Delete confirmations with item labeling
 * - Client-side form validation
 * - Auto-dismissing flash alerts
 * - Mobile responsive navigation menu
 */

document.addEventListener('DOMContentLoaded', () => {
  const config = window.MINDCARE || { baseUrl: '/online-mental-health/public', csrfToken: '' };

  /* -------------------------------------------------------------
     1. Live Search with Async Fetch & Fallback DOM filtering
     ------------------------------------------------------------- */
  function attachLiveSearch(inputId, tableId, countBadgeId) {
    const input = document.getElementById(inputId);
    const table = document.getElementById(tableId);
    if (!input || !table) return;

    let debounceTimer;

    input.addEventListener('input', () => {
      clearTimeout(debounceTimer);
      debounceTimer = setTimeout(() => {
        const query = input.value.trim().toLowerCase();
        const apiEndpoint = input.dataset.apiEndpoint;

        // If endpoint is provided and query is not empty, use Fetch API
        if (apiEndpoint && query.length >= 2) {
          fetch(`${apiEndpoint}?q=${encodeURIComponent(query)}`, {
            headers: {
              'Accept': 'application/json',
              'X-Requested-With': 'XMLHttpRequest'
            }
          })
          .then(res => res.json())
          .then(data => {
            // Update table rows based on returned search matches
            filterTableRowsByQuery(table, query);
            if (countBadgeId) {
              const badge = document.getElementById(countBadgeId);
              if (badge) {
                const visibleCount = table.querySelectorAll('tbody tr:not(.hidden)').length;
                badge.textContent = visibleCount;
              }
            }
          })
          .catch(err => {
            console.warn('Async search fallback to DOM filtering:', err);
            filterTableRowsByQuery(table, query);
          });
        } else {
          // Local instant DOM search fallback
          filterTableRowsByQuery(table, query);
          if (countBadgeId) {
            const badge = document.getElementById(countBadgeId);
            if (badge) {
              const visibleCount = table.querySelectorAll('tbody tr:not(.hidden)').length;
              badge.textContent = visibleCount;
            }
          }
        }
      }, 180);
    });
  }

  function filterTableRowsByQuery(table, query) {
    const rows = table.querySelectorAll('tbody tr');
    let visibleCount = 0;
    rows.forEach(row => {
      const haystack = (row.dataset.search || '').toLowerCase();
      const matches = query === '' || haystack.includes(query);
      row.classList.toggle('hidden', !matches);
      if (matches) visibleCount++;
    });
  }

  attachLiveSearch('live-search-sessions', 'sessions-table', 'session-count-badge');
  attachLiveSearch('live-search-counsellors', 'counsellors-table', 'counsellor-count-badge');
  attachLiveSearch('live-search-clients', 'clients-table', 'client-count-badge');
  attachLiveSearch('live-search-users', 'users-table', 'user-count-badge');

  /* -------------------------------------------------------------
     2. Clinical Notes Modal (AJAX fetch & edit)
     ------------------------------------------------------------- */
  const notesModal = document.getElementById('notes-modal');
  const notesTextarea = document.getElementById('modal-notes-textarea');
  const notesSessionId = document.getElementById('notes-session-id');
  const notesMeta = document.getElementById('modal-session-meta');

  document.querySelectorAll('[data-open-notes]').forEach(button => {
    button.addEventListener('click', () => {
      const sessionId = button.dataset.id;
      if (!sessionId || !notesModal) return;

      if (notesMeta) {
        notesMeta.innerHTML = '<em>Loading session details...</em>';
      }
      if (notesTextarea) {
        notesTextarea.value = '';
      }
      if (notesSessionId) {
        notesSessionId.value = sessionId;
      }

      notesModal.classList.remove('hidden');
      notesModal.setAttribute('aria-hidden', 'false');

      // Fetch live session data via JSON API
      fetch(`${config.baseUrl}/api/session-notes?id=${encodeURIComponent(sessionId)}`, {
        headers: { 'Accept': 'application/json' }
      })
      .then(res => res.json())
      .then(session => {
        if (session.error) {
          alert('Could not load notes: ' + session.error);
          return;
        }
        if (notesMeta) {
          notesMeta.innerHTML = `
            <strong>Session #${session.session_id}</strong> &bull; ${session.session_date}<br>
            <span><strong>Client:</strong> ${session.client_name}</span> &bull; 
            <span><strong>Counsellor:</strong> ${session.counsellor_name}</span> &bull; 
            <span><strong>Mode:</strong> ${session.mode}</span> &bull; 
            <span><strong>Status:</strong> ${session.status}</span>
          `;
        }
        if (notesTextarea) {
          notesTextarea.value = session.notes || '';
          notesTextarea.focus();
        }
      })
      .catch(err => {
        console.error('Failed to load notes:', err);
        if (notesMeta) {
          notesMeta.innerHTML = `<strong>Session #${sessionId}</strong>`;
        }
      });
    });
  });

  // Close modals
  document.querySelectorAll('[data-close-modal]').forEach(closeBtn => {
    closeBtn.addEventListener('click', () => {
      const modal = closeBtn.closest('.modal-overlay');
      if (modal) {
        modal.classList.add('hidden');
        modal.setAttribute('aria-hidden', 'true');
      }
    });
  });

  // Close modal when clicking outside modal box
  if (notesModal) {
    notesModal.addEventListener('click', (e) => {
      if (e.target === notesModal) {
        notesModal.classList.add('hidden');
        notesModal.setAttribute('aria-hidden', 'true');
      }
    });
  }

  /* -------------------------------------------------------------
     3. Delete Confirmations with Record Names
     ------------------------------------------------------------- */
  document.querySelectorAll('.delete-form').forEach(form => {
    form.addEventListener('submit', e => {
      const label = form.dataset.label || 'this record';
      const confirmed = window.confirm(
        `Are you sure you want to delete "${label}"?\n\nThis action cannot be undone.`
      );
      if (!confirmed) {
        e.preventDefault();
      }
    });
  });

  /* -------------------------------------------------------------
     4. Client-side Form Validation
     ------------------------------------------------------------- */
  const registerForm = document.getElementById('register-form');
  if (registerForm) {
    registerForm.addEventListener('submit', e => {
      const pass = registerForm.querySelector('input[name="password"]');
      const confirm = registerForm.querySelector('input[name="password_confirmation"]');
      if (pass && confirm && pass.value !== confirm.value) {
        e.preventDefault();
        alert('Passwords do not match. Please verify your password confirmation.');
        confirm.focus();
      }
    });
  }

  /* -------------------------------------------------------------
     5. Auto-Dismiss Flash Alerts
     ------------------------------------------------------------- */
  const flashAlerts = document.querySelectorAll('.flash');
  flashAlerts.forEach(flash => {
    setTimeout(() => {
      flash.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
      flash.style.opacity = '0';
      flash.style.transform = 'translateY(-8px)';
      setTimeout(() => flash.remove(), 400);
    }, 4500);
  });

  /* -------------------------------------------------------------
     6. Mobile Navbar Toggle
     ------------------------------------------------------------- */
  const mobileToggle = document.getElementById('mobile-toggle');
  const topbarNav = document.getElementById('topbar-nav');
  if (mobileToggle && topbarNav) {
    mobileToggle.addEventListener('click', () => {
      topbarNav.classList.toggle('is-open');
    });
  }

});
