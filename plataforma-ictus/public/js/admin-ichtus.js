document.addEventListener('DOMContentLoaded', () => {
  const sidebar = document.querySelector('.admin-sidebar');
  const backdrop = document.querySelector('.admin-sidebar-backdrop');
  const toggle = document.querySelector('.admin-menu-toggle');

  const closeSidebar = () => {
    sidebar?.classList.remove('is-open');
    backdrop?.classList.remove('is-open');
  };

  toggle?.addEventListener('click', () => {
    sidebar?.classList.toggle('is-open');
    backdrop?.classList.toggle('is-open');
  });

  backdrop?.addEventListener('click', closeSidebar);

  document.querySelectorAll('form.admin-form').forEach((form) => {
    form.addEventListener('submit', () => {
      const btn = form.querySelector('.admin-btn-submit');
      btn?.classList.add('is-loading');
    });
  });

  document.querySelectorAll('.admin-file-drop').forEach((drop) => {
    const input = drop.querySelector('.admin-file-input');
    const nameEl = drop.querySelector('.admin-file-name');
    if (!input) return;

    const showName = () => {
      const file = input.files?.[0];
      if (nameEl) nameEl.textContent = file ? file.name : '';

      const preview = drop.querySelector('[data-media-preview]');
      if (!preview || !file) return;

      let img = preview.querySelector('[data-media-img]');
      if (!img) {
        preview.querySelector('[data-media-placeholder]')?.remove();
        img = document.createElement('img');
        img.dataset.mediaImg = '';
        img.alt = '';
        preview.appendChild(img);
      }
      img.onload = () => URL.revokeObjectURL(img.src);
      img.src = URL.createObjectURL(file);
    };

    input.addEventListener('change', showName);

    drop.addEventListener('dragover', (e) => {
      e.preventDefault();
      drop.classList.add('is-dragover');
    });
    drop.addEventListener('dragleave', () => drop.classList.remove('is-dragover'));
    drop.addEventListener('drop', (e) => {
      e.preventDefault();
      drop.classList.remove('is-dragover');
      if (e.dataTransfer?.files?.length) {
        input.files = e.dataTransfer.files;
        showName();
      }
    });
  });

  const slugSource = document.querySelector('[data-slug-from]');
  const slugTarget = document.querySelector('[data-slug-target]');
  if (slugSource && slugTarget && !slugTarget.value) {
    slugSource.addEventListener('input', () => {
      slugTarget.value = slugSource.value
        .toLowerCase()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '');
    });
  }

  document.querySelectorAll('form[data-confirm], form.admin-inline-form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (e) => {
      const msg = form.getAttribute('data-confirm');
      if (msg && !window.confirm(msg)) {
        e.preventDefault();
      }
    });
  });

  document.querySelectorAll('.admin-form-section').forEach((section) => {
    section.addEventListener('toggle', () => {
      if (section.open) {
        section.querySelector('.admin-form-section-body')?.animate(
          [{ opacity: 0, transform: 'translateY(-6px)' }, { opacity: 1, transform: 'translateY(0)' }],
          { duration: 220, easing: 'ease-out', fill: 'both' }
        );
      }
    });
  });

  initAdminToasts();
  initMenuManager();
  initAdminSessionSecurity();
});

function csrfToken() {
  return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
}

function dismissToast(toast) {
  if (!toast || toast.classList.contains('is-leaving')) return;
  toast.classList.add('is-leaving');
  toast.addEventListener('animationend', () => toast.remove(), { once: true });
}

function showAdminToast(message, type = 'success') {
  let stack = document.getElementById('adminToastStack');
  if (!stack) {
    stack = document.createElement('div');
    stack.id = 'adminToastStack';
    stack.className = 'admin-toast-stack';
    stack.setAttribute('aria-live', 'polite');
    document.body.appendChild(stack);
  }

  const toast = document.createElement('div');
  toast.className = `admin-toast admin-toast-${type}`;
  toast.innerHTML = `
    <i class="bi bi-${type === 'danger' ? 'exclamation-triangle-fill' : 'check-circle-fill'} admin-toast-icon"></i>
    <span class="admin-toast-text"></span>
    <button type="button" class="admin-toast-close" aria-label="Cerrar"><i class="bi bi-x"></i></button>
  `;
  toast.querySelector('.admin-toast-text').textContent = message;
  toast.querySelector('.admin-toast-close').addEventListener('click', () => dismissToast(toast));
  stack.appendChild(toast);

  window.setTimeout(() => dismissToast(toast), type === 'danger' ? 8000 : 6000);
}

function initAdminToasts() {
  document.querySelectorAll('.admin-toast[data-auto-dismiss]').forEach((toast) => {
    const ms = parseInt(toast.getAttribute('data-auto-dismiss') || '6000', 10);
    toast.querySelector('.admin-toast-close')?.addEventListener('click', () => dismissToast(toast));
    window.setTimeout(() => dismissToast(toast), ms);
  });
}

async function postMenuReorder(url, items) {
  const res = await fetch(url, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      Accept: 'application/json',
      'X-CSRF-TOKEN': csrfToken(),
    },
    body: JSON.stringify({ items }),
  });

  if (!res.ok) {
    const data = await res.json().catch(() => ({}));
    throw new Error(data.message || 'No se pudo guardar el orden.');
  }

  return res.json();
}

function syncMenuOrderNumbers(tbody) {
  tbody.querySelectorAll('.admin-menu-row').forEach((row, i) => {
    const num = row.querySelector('.admin-order-num');
    if (num) num.textContent = String(i + 1);
  });
}

function initMenuManager() {
  const tbody = document.querySelector('.admin-menu-sortable');
  if (!tbody) return;

  const reorderUrl = tbody.dataset.reorderUrl;
  let dragRow = null;

  const persistMainOrder = async () => {
    const items = [...tbody.querySelectorAll('.admin-menu-row')].map((row, i) => ({
      id: parseInt(row.dataset.menuId, 10),
      sort_order: i + 1,
    }));
    syncMenuOrderNumbers(tbody);
    try {
      const data = await postMenuReorder(reorderUrl, items);
      showAdminToast(data.message || 'Orden actualizado.');
    } catch (err) {
      showAdminToast(err.message, 'danger');
    }
  };

  const moveRow = (row, direction) => {
    const rows = [...tbody.querySelectorAll('.admin-menu-row')];
    const idx = rows.indexOf(row);
    const target = direction === 'up' ? idx - 1 : idx + 1;
    if (target < 0 || target >= rows.length) return;
    const sibling = rows[target];
    if (direction === 'up') {
      tbody.insertBefore(row, sibling);
    } else {
      tbody.insertBefore(sibling, row);
    }
    persistMainOrder();
  };

  tbody.querySelectorAll('.admin-menu-row').forEach((row) => {
    row.addEventListener('dragstart', (e) => {
      dragRow = row;
      row.classList.add('is-dragging');
      e.dataTransfer?.setData('text/plain', row.dataset.menuId || '');
      if (e.dataTransfer) e.dataTransfer.effectAllowed = 'move';
    });

    row.addEventListener('dragend', () => {
      row.classList.remove('is-dragging');
      tbody.querySelectorAll('.admin-menu-row').forEach((r) => r.classList.remove('is-drag-over'));
      dragRow = null;
    });

    row.addEventListener('dragover', (e) => {
      e.preventDefault();
      if (!dragRow || dragRow === row) return;
      row.classList.add('is-drag-over');
    });

    row.addEventListener('dragleave', () => {
      row.classList.remove('is-drag-over');
    });

    row.addEventListener('drop', (e) => {
      e.preventDefault();
      row.classList.remove('is-drag-over');
      if (!dragRow || dragRow === row) return;
      const rows = [...tbody.querySelectorAll('.admin-menu-row')];
      const dragIdx = rows.indexOf(dragRow);
      const dropIdx = rows.indexOf(row);
      if (dragIdx < dropIdx) {
        row.after(dragRow);
      } else {
        row.before(dragRow);
      }
      persistMainOrder();
    });

    row.querySelectorAll('.admin-order-btn:not(.admin-order-btn-sub)').forEach((btn) => {
      btn.addEventListener('click', () => {
        moveRow(row, btn.dataset.action);
      });
    });
  });

  tbody.querySelectorAll('.admin-order-btn-sub').forEach((btn) => {
    btn.addEventListener('click', async () => {
      const sub = btn.closest('.admin-cell-sub');
      const td = btn.closest('td');
      if (!sub || !td) return;

      const subs = [...td.querySelectorAll('.admin-cell-sub')];
      const idx = subs.indexOf(sub);
      const target = btn.dataset.action === 'up' ? idx - 1 : idx + 1;
      if (target < 0 || target >= subs.length) return;

      const sibling = subs[target];
      if (btn.dataset.action === 'up') {
        td.insertBefore(sub, sibling);
      } else {
        td.insertBefore(sibling, sub);
      }

      const items = [...td.querySelectorAll('.admin-cell-sub')].map((el, i) => ({
        id: parseInt(el.dataset.childId, 10),
        sort_order: i + 1,
      }));

      try {
        const data = await postMenuReorder(reorderUrl, items);
        showAdminToast(data.message || 'Orden de submenú actualizado.');
      } catch (err) {
        showAdminToast(err.message, 'danger');
      }
    });
  });

  document.querySelectorAll('.js-menu-visible').forEach((input) => {
    input.addEventListener('change', async () => {
      const url = input.dataset.url;
      if (!url) return;

      const row = input.closest('.admin-menu-row');
      const label = input.closest('.admin-switch')?.querySelector('.admin-switch-label');
      const prev = !input.checked;

      input.disabled = true;
      try {
        const res = await fetch(url, {
          method: 'PATCH',
          headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken(),
          },
          body: JSON.stringify({ is_visible: input.checked }),
        });
        const data = await res.json().catch(() => ({}));
        if (!res.ok) {
          throw new Error(data.message || 'No se pudo cambiar la visibilidad.');
        }
        if (label) label.textContent = data.is_visible ? 'Sí' : 'No';
        row?.classList.toggle('is-hidden-tab', !data.is_visible);
        showAdminToast(data.message || 'Visibilidad actualizada.');
      } catch (err) {
        input.checked = prev;
        showAdminToast(err.message, 'danger');
      } finally {
        input.disabled = false;
      }
    });
  });
}

const ADMIN_INTERNAL_NAV_KEY = 'ichtus_admin_internal_nav';
const ADMIN_TAB_STORAGE_PREFIX = 'ichtus_admin_tab_';

function adminConfig() {
  const body = document.body;
  return {
    logoutUrl: body.dataset.adminLogoutUrl || '',
    keepAliveUrl: body.dataset.adminKeepaliveUrl || '',
    closeUrl: body.dataset.adminCloseUrl || '',
    loginUrl: body.dataset.adminLoginUrl || '',
    idleMs: Math.max(1, parseInt(body.dataset.adminIdleMinutes || '5', 10)) * 60 * 1000,
    graceMs: Math.max(15, parseInt(body.dataset.adminIdleGraceSeconds || '60', 10)) * 1000,
    sessionId: body.dataset.adminSessionId || '',
    isTabBoot: body.dataset.adminTabBoot === '1',
  };
}

function adminTabStorageKey(sessionId) {
  return ADMIN_TAB_STORAGE_PREFIX + (sessionId || 'default');
}

function markAdminInternalNavigation() {
  try {
    sessionStorage.setItem(ADMIN_INTERNAL_NAV_KEY, '1');
  } catch (_) {
    /* ignore */
  }
}

function consumeAdminInternalNavigation() {
  try {
    const v = sessionStorage.getItem(ADMIN_INTERNAL_NAV_KEY);
    sessionStorage.removeItem(ADMIN_INTERNAL_NAV_KEY);
    return v === '1';
  } catch (_) {
    return false;
  }
}

function isAdminPanelUrl(url) {
  try {
    const u = new URL(url, window.location.href);
    if (u.origin !== window.location.origin) {
      return false;
    }
    const path = u.pathname;
    return path.includes('/admin') || path.endsWith('/logout');
  } catch (_) {
    return false;
  }
}

async function postAdminSession(url) {
  if (!url) return false;
  const fd = new FormData();
  fd.append('_token', csrfToken());
  try {
    const res = await fetch(url, {
      method: 'POST',
      body: fd,
      credentials: 'same-origin',
      headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
    });
    return res.ok;
  } catch (_) {
    return false;
  }
}

function postAdminSessionBeacon(url) {
  if (!url || !navigator.sendBeacon) {
    return postAdminSession(url);
  }
  const fd = new FormData();
  fd.append('_token', csrfToken());
  return navigator.sendBeacon(url, fd);
}

async function endAdminSessionSilent() {
  const cfg = adminConfig();
  await postAdminSession(cfg.closeUrl);
  try {
    const key = adminTabStorageKey(cfg.sessionId);
    sessionStorage.removeItem(key);
  } catch (_) {
    /* ignore */
  }
}

async function redirectToLoginAfterClose() {
  const cfg = adminConfig();
  await endAdminSessionSilent();
  window.location.replace(cfg.loginUrl || '/login');
}

function submitLogoutForm() {
  const form = document.querySelector('[data-admin-logout-form]');
  if (form) {
    markAdminInternalNavigation();
    form.requestSubmit();
    return;
  }
  void redirectToLoginAfterClose();
}

function initAdminSessionSecurity() {
  const cfg = adminConfig();
  if (!cfg.closeUrl || !cfg.loginUrl) {
    return;
  }

  const tabKey = adminTabStorageKey(cfg.sessionId);

  try {
    sessionStorage.setItem(tabKey, String(Date.now()));
  } catch (_) {
    /* ignore */
  }
  if (cfg.isTabBoot) {
    void postAdminSession(cfg.keepAliveUrl);
  }

  const idleModal = document.getElementById('adminIdleModal');
  const countdownEl = idleModal?.querySelector('[data-idle-countdown]');
  let idleTimer = null;
  let graceTimer = null;
  let graceInterval = null;
  let graceEndsAt = 0;

  const clearGraceTimers = () => {
    if (graceTimer) {
      clearTimeout(graceTimer);
      graceTimer = null;
    }
    if (graceInterval) {
      clearInterval(graceInterval);
      graceInterval = null;
    }
  };

  const hideIdleModal = () => {
    clearGraceTimers();
    idleModal?.setAttribute('hidden', '');
  };

  const scheduleIdleCheck = () => {
    if (idleTimer) {
      clearTimeout(idleTimer);
    }
    idleTimer = window.setTimeout(showIdleModal, cfg.idleMs);
  };

  const resetIdle = () => {
    hideIdleModal();
    scheduleIdleCheck();
  };

  const showIdleModal = () => {
    if (!idleModal) {
      void redirectToLoginAfterClose();
      return;
    }
    idleModal.removeAttribute('hidden');
    graceEndsAt = Date.now() + cfg.graceMs;

    const tick = () => {
      const left = Math.max(0, Math.ceil((graceEndsAt - Date.now()) / 1000));
      if (countdownEl) {
        countdownEl.textContent = String(left);
      }
      if (left <= 0 && graceInterval) {
        clearInterval(graceInterval);
        graceInterval = null;
      }
    };
    tick();
    graceInterval = window.setInterval(tick, 500);

    graceTimer = window.setTimeout(() => {
      hideIdleModal();
      void redirectToLoginAfterClose();
    }, cfg.graceMs);
  };

  const onActivity = () => {
    if (idleModal && !idleModal.hasAttribute('hidden')) {
      return;
    }
    scheduleIdleCheck();
  };

  ['mousemove', 'mousedown', 'keydown', 'scroll', 'touchstart', 'click'].forEach((ev) => {
    document.addEventListener(ev, onActivity, { passive: true });
  });

  idleModal?.querySelector('[data-idle-stay]')?.addEventListener('click', async () => {
    const ok = await postAdminSession(cfg.keepAliveUrl);
    if (!ok) {
      void redirectToLoginAfterClose();
      return;
    }
    resetIdle();
  });

  idleModal?.querySelector('[data-idle-logout]')?.addEventListener('click', () => {
    hideIdleModal();
    submitLogoutForm();
  });

  document.querySelectorAll('a[href]').forEach((link) => {
    link.addEventListener('click', (e) => {
      const href = link.getAttribute('href');
      if (!href || href.startsWith('#') || link.hasAttribute('download')) {
        return;
      }
      if (link.hasAttribute('data-admin-exit-link') || !isAdminPanelUrl(link.href)) {
        e.preventDefault();
        const msg =
          '¿Salir del panel de administración? Se cerrará su sesión por seguridad.';
        if (!window.confirm(msg)) {
          return;
        }
        const target = link.getAttribute('data-admin-exit-href') || link.href;
        const openNewTab = link.getAttribute('target') === '_blank';
        markAdminInternalNavigation();
        void (async () => {
          await endAdminSessionSilent();
          if (openNewTab) {
            window.open(target, '_blank', 'noopener');
            window.location.replace(cfg.loginUrl);
          } else {
            window.location.href = target;
          }
        })();
        return;
      }
      markAdminInternalNavigation();
    });
  });

  document.querySelectorAll('form').forEach((form) => {
    if (form.matches('[data-admin-logout-form]')) {
      form.addEventListener('submit', () => markAdminInternalNavigation());
      return;
    }
    form.addEventListener('submit', () => markAdminInternalNavigation());
  });

  window.addEventListener('pagehide', () => {
    if (consumeAdminInternalNavigation()) {
      return;
    }
    postAdminSessionBeacon(cfg.closeUrl);
    try {
      sessionStorage.removeItem(tabKey);
    } catch (_) {
      /* ignore */
    }
  });

  window.addEventListener('pageshow', (event) => {
    if (event.persisted) {
      try {
        if (!sessionStorage.getItem(tabKey)) {
          void redirectToLoginAfterClose();
        }
      } catch (_) {
        void redirectToLoginAfterClose();
      }
    }
  });

  scheduleIdleCheck();
}

document.addEventListener('DOMContentLoaded', () => {
  const widget = document.querySelector('[data-admin-bot]');
  if (!widget) return;

  const panel = widget.querySelector('.admin-bot-panel');
  const launcher = widget.querySelector('.admin-bot-launcher');
  const closeBtn = widget.querySelector('.admin-bot-close');
  const form = widget.querySelector('[data-admin-bot-form]');
  const input = widget.querySelector('.admin-bot-input');
  const messages = widget.querySelector('[data-admin-bot-messages]');
  const suggestionsWrap = widget.querySelector('[data-admin-bot-suggestions]');
  const askUrl = widget.dataset.adminBotAskUrl || '';
  const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

  let suggestions = [];
  try {
    suggestions = JSON.parse(widget.dataset.adminBotSuggestions || '[]');
  } catch (_) {
    suggestions = [];
  }

  const escapeHtml = (value) => String(value)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');

  const formatAnswer = (text) => escapeHtml(text)
    .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
    .replace(/\n/g, '<br>');

  const renderSuggestions = (items) => {
    if (!suggestionsWrap) return;
    suggestionsWrap.innerHTML = '';
    items.forEach((label) => {
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'admin-bot-suggestion';
      btn.textContent = label;
      btn.addEventListener('click', () => {
        if (input) input.value = label;
        form?.requestSubmit();
      });
      suggestionsWrap.appendChild(btn);
    });
  };

  const appendMessage = (type, html) => {
    if (!messages) return;
    const row = document.createElement('div');
    row.className = `admin-bot-msg admin-bot-msg--${type}`;
    if (type === 'bot') {
      const avatarSource = widget.querySelector('[data-admin-bot-avatar-clone]');
      if (avatarSource) {
        const avatar = avatarSource.cloneNode(true);
        avatar.removeAttribute('data-admin-bot-avatar-clone');
        row.appendChild(avatar);
      }
      const bubble = document.createElement('div');
      bubble.className = 'admin-bot-bubble';
      bubble.innerHTML = `<p>${html}</p>`;
      row.appendChild(bubble);
    } else {
      row.innerHTML = `<div class="admin-bot-bubble"><p>${html}</p></div>`;
    }
    messages.appendChild(row);
    messages.scrollTop = messages.scrollHeight;
  };

  const setOpen = (open) => {
    if (!panel || !launcher) return;
    panel.hidden = !open;
    panel.setAttribute('aria-hidden', open ? 'false' : 'true');
    launcher.setAttribute('aria-expanded', open ? 'true' : 'false');
    if (open) {
      renderSuggestions(suggestions);
      input?.focus();
    }
  };

  launcher?.addEventListener('click', () => setOpen(panel?.hidden !== false));
  closeBtn?.addEventListener('click', () => setOpen(false));

  form?.addEventListener('submit', async (event) => {
    event.preventDefault();
    const query = input?.value.trim() || '';
    if (!query || !askUrl) return;

    appendMessage('user', escapeHtml(query));
    if (input) input.value = '';
    renderSuggestions([]);

    const sendBtn = form.querySelector('.admin-bot-send');
    sendBtn?.setAttribute('disabled', 'disabled');

    try {
      const response = await fetch(askUrl, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
          'X-CSRF-TOKEN': csrf,
          'X-Requested-With': 'XMLHttpRequest',
        },
        body: JSON.stringify({ q: query }),
      });

      const data = await response.json();
      const answer = data.answer || 'No pude responder en este momento.';
      appendMessage('bot', formatAnswer(answer));

      const nextSuggestions = Array.isArray(data.suggestions) && data.suggestions.length
        ? data.suggestions
        : suggestions;
      renderSuggestions(nextSuggestions);
    } catch (_) {
      appendMessage('bot', 'Hubo un problema al consultar. Intenta de nuevo.');
      renderSuggestions(suggestions);
    } finally {
      sendBtn?.removeAttribute('disabled');
      input?.focus();
    }
  });
});
