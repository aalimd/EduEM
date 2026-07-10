(function () {
  const FOCUS_STORAGE_KEY = 'edu_em_course_shell_focus_mode';
  const DESKTOP_DRAWER_QUERY = '(min-width: 1200px)';
  const REDUCED_MOTION_QUERY = '(prefers-reduced-motion: reduce)';
  let slideSaveTimeout = null;
  let notesDraftTimeout = null;
  const NOTES_DRAFT_PREFIX = 'edu_notes_draft_';

  function getMeta(name) {
    return document.querySelector(`meta[name="${name}"]`)?.getAttribute('content') || '';
  }

  function safeStorageGet(key) {
    try {
      return window.localStorage.getItem(key);
    } catch (error) {
      return null;
    }
  }

  function safeStorageSet(key, value) {
    try {
      window.localStorage.setItem(key, value);
    } catch (error) {
      // Ignore private browsing or storage policy failures.
    }
  }

  function safeStorageRemove(key) {
    try {
      window.localStorage.removeItem(key);
    } catch (error) {
      // Ignore
    }
  }

  function prefersReducedMotion() {
    return !!(window.matchMedia && window.matchMedia(REDUCED_MOTION_QUERY).matches);
  }

  function scrollToTop() {
    try {
      window.scrollTo({ top: 0, behavior: prefersReducedMotion() ? 'auto' : 'smooth' });
    } catch (error) {
      window.scrollTo(0, 0);
    }
  }

  function saveSlidePositionToServer(slideNumber) {
    const courseId = parseInt(getMeta('course-id') || '0', 10);
    if (!courseId) return;

    const csrfToken = getMeta('csrf-token') || '';
    const headers = {
      'Content-Type': 'application/json',
      'X-Requested-With': 'XMLHttpRequest'
    };
    if (csrfToken) {
      headers['X-CSRF-Token'] = csrfToken;
    }

    fetch('../../api/save_slide_position.php', {
      method: 'POST',
      headers: headers,
      body: JSON.stringify({
        course_id: courseId,
        slide_number: slideNumber,
        csrf_token: csrfToken
      }),
      credentials: 'same-origin'
    }).catch(() => {});
  }

  function debouncedSaveSlide(slideNumber) {
    if (slideSaveTimeout) clearTimeout(slideSaveTimeout);
    slideSaveTimeout = setTimeout(() => {
      saveSlidePositionToServer(slideNumber);
    }, 2000);
  }

  function showToast(message, type) {
    var toast = document.createElement('div');
    toast.className = 'course-shell-toast course-shell-toast--' + (type || 'info');
    var icon = type === 'error' ? '⚠️' : type === 'success' ? '✓' : 'ℹ️';
    toast.innerHTML = '<span class="course-shell-toast__icon">' + icon + '</span><span class="course-shell-toast__text">' + message + '</span>';
    document.body.appendChild(toast);
    requestAnimationFrame(function () { toast.classList.add('course-shell-toast--visible'); });
    setTimeout(function () {
      toast.classList.remove('course-shell-toast--visible');
      setTimeout(function () { toast.remove(); }, 300);
    }, 4000);
  }

  function clamp(value, min, max) {
    return Math.min(Math.max(value, min), max);
  }

  const state = {
    currentSlide: 1,
    totalSlides: 0,
    slides: [],
    review: {
      available: false,
      enabled: false,
      label: 'Quick Review',
      slideIds: new Set(),
      reviewMinutes: 0,
      fullMinutes: 0,
    },
    drawerOpen: false,
    focusMode: false,
    bookmarks: {
      enabled: false,
      toggleUrl: '',
      listUrl: '',
      pending: false,
      pendingAction: 'save',
      slideIds: new Set(),
    },
    notes: {
      enabled: true,
      featureAvailable: null,
      listUrl: '../../api/list_student_notes.php',
      saveUrl: '../../api/save_student_note.php',
      deleteUrl: '../../api/delete_student_note.php',
      maxLength: 2000,
      panelOpen: false,
      pending: false,
      scopeType: 'slide',
      notesByKey: new Map(),
      draftsByKey: new Map(),
      loadedCourseId: 0,
      statusMessage: 'Notes save only when you choose Save.',
    },
    touch: {
      tracking: false,
      startX: 0,
      startY: 0,
      lastX: 0,
      lastY: 0,
    },
    desktopMedia: window.matchMedia ? window.matchMedia(DESKTOP_DRAWER_QUERY) : null,
  };

  const elements = {
    body: null,
    topbar: null,
    topbarPrimary: null,
    topbarCenter: null,
    topbarMeta: null,
    progressFill: null,
    drawer: null,
    drawerToggle: null,
    drawerBackdrop: null,
    announcer: null,
    focusToggle: null,
    reviewToggle: null,
    bookmarkToggle: null,
    notesToggle: null,
    notesSheet: null,
    notesBackdrop: null,
    notesClose: null,
    notesScopeButtons: [],
    notesContext: null,
    notesTextarea: null,
    notesStatus: null,
    notesCount: null,
    notesDelete: null,
    notesSave: null,
    notesMyNotesLink: null,
    progressLabel: null,
    currentLabel: null,
    timeLabel: null,
    drawerTimeLabel: null,
    drawerStopLabel: null,
    stage: null,
    navItems: [],
  };

  let activeSlideObserver = null;

  function isDesktopLayout() {
    return !!(state.desktopMedia && state.desktopMedia.matches);
  }

  function getSlideObject(slideNumber) {
    return state.slides[slideNumber - 1] || null;
  }

  function getCurrentSlideObject() {
    return getSlideObject(state.currentSlide);
  }

  function readBookmarkConfig() {
    const config = window.EDU_SHELL_BOOKMARKS || {};
    const initialSlideIds = Array.isArray(config.initialSlideIds) ? config.initialSlideIds : [];

    state.bookmarks.enabled = !!config.enabled;
    state.bookmarks.toggleUrl = typeof config.toggleUrl === 'string' ? config.toggleUrl : '';
    state.bookmarks.listUrl = typeof config.listUrl === 'string' ? config.listUrl : '';
    state.bookmarks.slideIds = new Set(initialSlideIds.filter((slideId) => typeof slideId === 'string' && slideId));
    state.bookmarks.pending = false;
    state.bookmarks.pendingAction = 'save';
  }

  function readReviewConfig() {
    const config = window.EDU_SHELL_REVIEW || {};
    const configuredSlideIds = Array.isArray(config.slideIds)
      ? config.slideIds.filter((slideId) => typeof slideId === 'string' && slideId)
      : [];
    const derivedConfig = configuredSlideIds.length >= 3 ? null : deriveAutoReviewConfig();
    const slideIds = configuredSlideIds.length >= 3
      ? configuredSlideIds
      : (derivedConfig ? derivedConfig.slideIds : []);
    const reviewMinutes = parseInt(String(config.reviewMinutes || '0'), 10);
    const fullMinutes = parseInt(String(config.fullMinutes || getMeta('course-estimated-minutes') || '0'), 10);
    const label = (typeof config.label === 'string' ? config.label : '').trim() || 'Quick Review';
    const available = (config.enabled !== false) && slideIds.length >= 3;
    const reviewRequested = isReviewRequestedFromLocation();

    state.review.available = available;
    state.review.enabled = available && (reviewRequested || !!config.defaultEnabled);
    state.review.label = label;
    state.review.slideIds = new Set(slideIds);
    state.review.reviewMinutes = Number.isFinite(reviewMinutes) && reviewMinutes > 0
      ? reviewMinutes
      : (derivedConfig ? derivedConfig.reviewMinutes : 0);
    state.review.fullMinutes = Number.isFinite(fullMinutes) && fullMinutes > 0 ? fullMinutes : 0;
  }

  function readNotesConfig() {
    const config = window.EDU_SHELL_NOTES || {};
    const maxLength = parseInt(String(config.maxLength || '2000'), 10);

    state.notes.enabled = config.enabled !== false;
    state.notes.listUrl = typeof config.listUrl === 'string' && config.listUrl.trim()
      ? config.listUrl.trim()
      : '../../api/list_student_notes.php';
    state.notes.saveUrl = typeof config.saveUrl === 'string' && config.saveUrl.trim()
      ? config.saveUrl.trim()
      : '../../api/save_student_note.php';
    state.notes.deleteUrl = typeof config.deleteUrl === 'string' && config.deleteUrl.trim()
      ? config.deleteUrl.trim()
      : '../../api/delete_student_note.php';
    state.notes.maxLength = Number.isFinite(maxLength) && maxLength > 0 ? Math.min(maxLength, 4000) : 2000;
    state.notes.featureAvailable = config.featureAvailable === false ? false : null;
  }

  function getCourseId() {
    return parseInt(getMeta('course-id') || '0', 10);
  }

  function isReviewRequestedFromLocation() {
    if (!window.URLSearchParams) {
      return false;
    }

    const params = new URLSearchParams(window.location.search || '');
    const review = (params.get('review') || '').trim().toLowerCase();
    return ['1', 'true', 'yes', 'review'].includes(review);
  }

  function normalizeForReviewLabel(value) {
    return String(value || '')
      .replace(/\s+/g, ' ')
      .trim()
      .toLowerCase();
  }

  function deriveAutoReviewConfig() {
    const total = state.slides.length;
    if (total < 6) {
      return null;
    }

    const seen = new Set();
    const selected = [];
    const targetCount = Math.min(total - 1, Math.max(6, Math.ceil(total * 0.45)));
    const keywordPattern = /goal|objective|summary|takeaway|pearl|review|red flag|danger|algorithm|triage|recognition|assessment|approach|management|treatment|shock|resusc|disposition|complication|escalation|imaging|first|critical|airway|stroke|sepsis|diagnosis|differential|quadrant|exam|physical|history|presentation/i;

    const addSlide = (slide) => {
      if (!slide || seen.has(slide.slideId)) {
        return;
      }

      seen.add(slide.slideId);
      selected.push(slide);
    };

    state.slides.forEach((slide, index) => {
      const label = normalizeForReviewLabel(slide.navLabel);
      if (index === 0 || slide.kind === 'quiz' || slide.kind === 'completion') {
        addSlide(slide);
        return;
      }

      if (index <= 2 && /goal|objective|start/.test(label)) {
        addSlide(slide);
        return;
      }

      if (keywordPattern.test(label)) {
        addSlide(slide);
      }
    });

    if (selected.length < targetCount) {
      const remaining = state.slides.filter((slide) => !seen.has(slide.slideId) && slide.kind === 'content');
      const needed = Math.min(targetCount - selected.length, remaining.length);
      if (needed > 0) {
        const step = remaining.length / needed;
        for (let i = 0; i < needed; i += 1) {
          const candidate = remaining[Math.min(remaining.length - 1, Math.floor(i * step))];
          addSlide(candidate);
        }
      }
    }

    const ordered = state.slides.filter((slide) => seen.has(slide.slideId));
    if (ordered.length < 3 || ordered.length >= total) {
      return null;
    }

    const fullMinutes = parseInt(String(getMeta('course-estimated-minutes') || '0'), 10);
    const reviewMinutes = fullMinutes > 0
      ? Math.max(3, Math.min(fullMinutes, Math.ceil(fullMinutes * 0.45)))
      : 0;

    return {
      slideIds: ordered.map((slide) => slide.slideId),
      reviewMinutes,
    };
  }

  function getNotesScopeKey(scopeType, slideId) {
    return `${scopeType}:${scopeType === 'course' ? '' : (slideId || '')}`;
  }

  function getCurrentNotesScopeMeta(scopeType) {
    const normalizedScope = scopeType === 'course' ? 'course' : 'slide';
    const slide = getCurrentSlideObject();

    if (normalizedScope === 'course') {
      return {
        scopeType: 'course',
        slideId: '',
        slideKind: '',
        slideIndex: null,
        navLabel: 'Course Note',
        contextLabel: 'Course overview note',
      };
    }

    return {
      scopeType: 'slide',
      slideId: slide?.slideId || '',
      slideKind: slide?.kind || 'content',
      slideIndex: slide?.index || state.currentSlide,
      navLabel: slide?.navLabel || `Slide ${state.currentSlide}`,
      contextLabel: slide?.navLabel || `Slide ${state.currentSlide}`,
    };
  }

  function getCurrentNotesKey(scopeType) {
    const meta = getCurrentNotesScopeMeta(scopeType || state.notes.scopeType);
    return getNotesScopeKey(meta.scopeType, meta.slideId);
  }

  function getCurrentSavedNote(scopeType) {
    return state.notes.notesByKey.get(getCurrentNotesKey(scopeType)) || null;
  }

  function getCurrentDraftNote(scopeType) {
    return state.notes.draftsByKey.get(getCurrentNotesKey(scopeType)) || '';
  }

  function updateNotesCharCount(value) {
    if (!elements.notesCount) {
      return;
    }

    const length = value.length;
    elements.notesCount.textContent = `${length} / ${state.notes.maxLength}`;
    elements.notesCount.classList.toggle('is-near-limit', length >= Math.max(0, state.notes.maxLength - 150));
  }

  function isSlideVisibleInCurrentMode(slide) {
    if (!slide) {
      return false;
    }

    if (!state.review.available || !state.review.enabled) {
      return true;
    }

    return state.review.slideIds.has(slide.slideId);
  }

  function getVisibleSlides() {
    if (!state.review.available || !state.review.enabled) {
      return state.slides;
    }

    return state.slides.filter((slide) => state.review.slideIds.has(slide.slideId));
  }

  function getVisibleSlideCount() {
    const visibleSlides = getVisibleSlides();
    return visibleSlides.length || state.totalSlides || 1;
  }

  function getVisiblePosition(slideNumber) {
    const visibleSlides = getVisibleSlides();
    const position = visibleSlides.findIndex((slide) => slide.index === slideNumber);
    return position === -1 ? 0 : position + 1;
  }

  function getFirstVisibleSlideNumber() {
    return getVisibleSlides()[0]?.index || 1;
  }

  function getLastVisibleSlideNumber() {
    const visibleSlides = getVisibleSlides();
    return visibleSlides[visibleSlides.length - 1]?.index || state.totalSlides || 1;
  }

  function resolveVisibleSlideNumber(slideNumber) {
    const requested = clamp(slideNumber, 1, state.totalSlides);
    const requestedSlide = getSlideObject(requested);
    if (!requestedSlide || isSlideVisibleInCurrentMode(requestedSlide)) {
      return requested;
    }

    const visibleSlides = getVisibleSlides();
    const nextVisible = visibleSlides.find((slide) => slide.index >= requested);
    if (nextVisible) {
      return nextVisible.index;
    }

    return visibleSlides[visibleSlides.length - 1]?.index || requested;
  }

  function getReviewMinutesLabel() {
    if (state.review.enabled && state.review.reviewMinutes > 0) {
      return `${state.review.label} ${state.review.reviewMinutes} min`;
    }

    if (state.review.fullMinutes > 0) {
      return `Estimated ${state.review.fullMinutes} min`;
    }

    const fallbackMinutes = parseInt(getMeta('course-estimated-minutes') || '0', 10);
    return fallbackMinutes > 0 ? `Estimated ${fallbackMinutes} min` : 'Estimated time';
  }

  function updateProgress() {
    if (!elements.progressFill || state.totalSlides < 1) {
      return;
    }

    const visibleCount = getVisibleSlideCount();
    const visiblePosition = getVisiblePosition(state.currentSlide) || 1;
    const progress = visibleCount === 1
      ? 100
      : ((visiblePosition - 1) / (visibleCount - 1)) * 100;

    elements.progressFill.style.width = progress + '%';
  }

  function updateTopbarState() {
    const slide = getSlideObject(state.currentSlide);
    if (!slide) {
      return;
    }

    const visibleCount = getVisibleSlideCount();
    const visiblePosition = getVisiblePosition(state.currentSlide) || 1;

    if (elements.currentLabel) {
      elements.currentLabel.textContent = slide.navLabel || `Slide ${state.currentSlide}`;
    }

    if (elements.progressLabel) {
      elements.progressLabel.textContent = `${visiblePosition} / ${visibleCount}`;
    }

    if (elements.timeLabel) {
      elements.timeLabel.textContent = getReviewMinutesLabel();
    }

    if (elements.drawerTimeLabel) {
      elements.drawerTimeLabel.textContent = getReviewMinutesLabel();
    }

    if (elements.drawerStopLabel) {
      elements.drawerStopLabel.textContent = state.review.enabled
        ? `${visibleCount} high-yield stops`
        : `${state.totalSlides} stops`;
    }

    syncTopbarDensity();
  }

  function syncTopbarDensity() {
    if (!elements.body || !elements.topbar || !elements.topbarPrimary || !elements.topbarMeta) {
      return;
    }

    if (window.innerWidth <= 960) {
      elements.body.classList.remove('shell-topbar-compact');
      return;
    }

    const topbarWidth = elements.topbar.clientWidth || 0;
    const primaryWidth = elements.topbarPrimary.offsetWidth || 0;
    const metaWidth = elements.topbarMeta.scrollWidth || 0;
    const minimumCenterWidth = elements.topbarCenter ? 220 : 0;
    const reserveGap = 56;
    const shouldCompact = topbarWidth > 0
      && (primaryWidth + metaWidth + minimumCenterWidth + reserveGap) > topbarWidth;

    elements.body.classList.toggle('shell-topbar-compact', shouldCompact);
  }

  function announceSlide(slide) {
    if (!elements.announcer || !slide) {
      return;
    }

    const kind = slide.kind ? `${slide.kind}. ` : '';
    const visibleCount = getVisibleSlideCount();
    const visiblePosition = getVisiblePosition(state.currentSlide) || 1;
    const prefix = state.review.enabled ? `${state.review.label} stop` : 'Slide';
    elements.announcer.textContent = `${prefix} ${visiblePosition} of ${visibleCount}. ${kind}${slide.navLabel || `Slide ${state.currentSlide}`}`;
  }

  function updateDrawerNav(shouldRevealActiveItem) {
    const slide = getSlideObject(state.currentSlide);
    if (!slide) {
      return;
    }

    elements.navItems.forEach((item) => {
      const itemTarget = parseInt(item.getAttribute('data-slide-target') || '0', 10);
      const itemSlideId = item.getAttribute('data-shell-nav-item') || '';
      const visibleInReview = !state.review.enabled || !state.review.available || state.review.slideIds.has(itemSlideId);
      const isActive = itemTarget === state.currentSlide;

      item.hidden = !visibleInReview;
      item.classList.toggle('is-active', isActive);
      item.setAttribute('aria-current', isActive ? 'true' : 'false');

      if (isActive && visibleInReview && shouldRevealActiveItem !== false) {
        try {
          item.scrollIntoView({
            block: 'nearest',
            inline: 'nearest',
            behavior: prefersReducedMotion() ? 'auto' : 'smooth',
          });
        } catch (error) {
          item.scrollIntoView(false);
        }
      }
    });
  }

  function updateFocusButton() {
    if (!elements.focusToggle) {
      return;
    }

    const icon = elements.focusToggle.querySelector('i');
    const label = elements.focusToggle.querySelector('span');
    elements.focusToggle.setAttribute('aria-pressed', state.focusMode ? 'true' : 'false');
    elements.focusToggle.setAttribute('aria-label', state.focusMode ? 'Exit focus mode' : 'Enter focus mode');

    if (icon) {
      icon.classList.toggle('fa-expand', !state.focusMode);
      icon.classList.toggle('fa-compress', state.focusMode);
    }

    if (label) {
      label.textContent = state.focusMode ? 'Exit Focus' : 'Focus';
    }
  }

  function updateReviewButton() {
    if (!elements.reviewToggle) {
      return;
    }

    const icon = elements.reviewToggle.querySelector('i');
    const label = elements.reviewToggle.querySelector('span');
    const active = state.review.available && state.review.enabled;

    elements.reviewToggle.hidden = !state.review.available;
    elements.reviewToggle.classList.toggle('is-active', active);
    elements.reviewToggle.setAttribute('aria-pressed', active ? 'true' : 'false');
    elements.reviewToggle.setAttribute('aria-label', active ? 'Exit quick review mode' : 'Enter quick review mode');

    if (icon) {
      icon.classList.toggle('fa-bolt', !active);
      icon.classList.toggle('fa-book-open', active);
    }

    if (label) {
      label.textContent = active ? 'Full Course' : state.review.label;
    }
  }

  function injectReviewUi() {
    const topbarCluster = document.querySelector('.course-shell-topbar__cluster--meta');
    if (!topbarCluster || document.getElementById('course-shell-review-toggle')) {
      return;
    }

    const reviewButton = document.createElement('button');
    reviewButton.type = 'button';
    reviewButton.className = 'course-shell-review-btn';
    reviewButton.id = 'course-shell-review-toggle';
    reviewButton.setAttribute('aria-pressed', 'false');
    reviewButton.setAttribute('aria-label', 'Enter quick review mode');
    reviewButton.innerHTML = '<i class="fas fa-bolt"></i><span>Quick Review</span>';

    const bookmarkButton = document.getElementById('course-shell-bookmark-toggle');
    const notesButton = document.getElementById('course-shell-notes-toggle');
    const focusButton = document.getElementById('course-shell-focus-toggle');
    const referenceNode = bookmarkButton || notesButton || focusButton;

    if (referenceNode && referenceNode.parentNode === topbarCluster) {
      topbarCluster.insertBefore(reviewButton, referenceNode);
    } else {
      topbarCluster.appendChild(reviewButton);
    }
  }

  function injectNotesUi() {
    if (!state.notes.enabled || !getCourseId()) {
      return;
    }

    const topbarCluster = document.querySelector('.course-shell-topbar__cluster--meta');
    if (!topbarCluster) {
      return;
    }

    if (!document.getElementById('course-shell-notes-toggle')) {
      const notesButton = document.createElement('button');
      notesButton.type = 'button';
      notesButton.className = 'course-shell-notes-btn';
      notesButton.id = 'course-shell-notes-toggle';
      notesButton.setAttribute('aria-pressed', 'false');
      notesButton.setAttribute('aria-label', 'Open study notes');
      notesButton.innerHTML = '<i class="fas fa-note-sticky"></i><span>Notes</span>';

      const focusButton = document.getElementById('course-shell-focus-toggle');
      if (focusButton && focusButton.parentNode === topbarCluster) {
        topbarCluster.insertBefore(notesButton, focusButton);
      } else {
        topbarCluster.appendChild(notesButton);
      }
    }

    if (!document.getElementById('course-shell-notes-sheet')) {
      const courseId = getCourseId();
      const wrapper = document.createElement('div');
      wrapper.innerHTML = `
        <div class="course-shell-notes-backdrop" id="course-shell-notes-backdrop" hidden aria-hidden="true"></div>
        <aside class="course-shell-notes-sheet" id="course-shell-notes-sheet" aria-hidden="true" aria-label="Study notes">
          <div class="course-shell-notes-sheet__header">
            <div class="course-shell-notes-sheet__copy">
              <p class="course-shell-notes-sheet__eyebrow">Study Notes</p>
              <h2>Save what matters in your own words</h2>
              <p class="course-shell-notes-sheet__context" id="course-shell-notes-context">This slide</p>
            </div>
            <div class="course-shell-notes-sheet__header-actions">
              <a href="../../student/notes.php?course_id=${courseId}" class="course-shell-notes-sheet__link" id="course-shell-notes-library-link">
                <i class="fas fa-up-right-from-square"></i>
                My Notes
              </a>
              <button type="button" class="course-shell-notes-sheet__close" id="course-shell-notes-close" aria-label="Close study notes">
                <i class="fas fa-times"></i>
              </button>
            </div>
          </div>

          <div class="course-shell-notes-scope" role="tablist" aria-label="Note scope">
            <button type="button" class="course-shell-notes-scope__btn is-active" data-notes-scope="slide" aria-selected="true">This Slide</button>
            <button type="button" class="course-shell-notes-scope__btn" data-notes-scope="course" aria-selected="false">Course Note</button>
          </div>

          <div class="course-shell-notes-body">
            <textarea
              id="course-shell-notes-textarea"
              class="course-shell-notes-textarea"
              rows="10"
              maxlength="${state.notes.maxLength}"
              placeholder="Write the key thing you want to remember from this part of the course..."
            ></textarea>
            <div class="course-shell-notes-meta">
              <p class="course-shell-notes-status" id="course-shell-notes-status">Notes save only when you choose Save.</p>
              <span class="course-shell-notes-count" id="course-shell-notes-count">0 / ${state.notes.maxLength}</span>
            </div>
          </div>

          <div class="course-shell-notes-actions">
            <button type="button" class="course-shell-notes-action course-shell-notes-action--secondary" id="course-shell-notes-delete">
              <i class="fas fa-trash-can"></i>
              Delete
            </button>
            <button type="button" class="course-shell-notes-action course-shell-notes-action--primary" id="course-shell-notes-save">
              <i class="fas fa-floppy-disk"></i>
              Save Note
            </button>
          </div>
        </aside>
      `;

      const main = document.querySelector('.course-shell-main') || document.body;
      Array.from(wrapper.children).forEach((node) => {
        main.appendChild(node);
      });
    }
  }

  function setNotesStatus(message, tone) {
    if (!elements.notesStatus) {
      return;
    }

    elements.notesStatus.textContent = message;
    elements.notesStatus.classList.remove('is-success', 'is-danger', 'is-muted');
    if (tone) {
      elements.notesStatus.classList.add(`is-${tone}`);
    }
  }

  function updateNotesButton() {
    if (!elements.notesToggle) {
      return;
    }

    const hasSavedNote = !!getCurrentSavedNote('slide') || !!getCurrentSavedNote('course');
    const hasDraftNote = !!getCurrentDraftNote('slide') || !!getCurrentDraftNote('course');
    const highlighted = hasSavedNote || hasDraftNote;

    elements.notesToggle.hidden = !state.notes.enabled;
    elements.notesToggle.classList.toggle('has-note', highlighted);
    elements.notesToggle.classList.toggle('is-active', state.notes.panelOpen);
    elements.notesToggle.setAttribute('aria-pressed', state.notes.panelOpen ? 'true' : 'false');
    elements.notesToggle.setAttribute('aria-label', state.notes.panelOpen ? 'Close study notes' : 'Open study notes');
  }

  function syncNotesLayout() {
    if (!elements.body) {
      return;
    }

    elements.body.classList.toggle('shell-notes-open', state.notes.panelOpen);

    if (elements.notesSheet) {
      elements.notesSheet.setAttribute('aria-hidden', state.notes.panelOpen ? 'false' : 'true');
    }

    if (elements.notesBackdrop) {
      const showBackdrop = state.notes.panelOpen && !isDesktopLayout();
      elements.notesBackdrop.hidden = !showBackdrop;
      elements.notesBackdrop.setAttribute('aria-hidden', showBackdrop ? 'false' : 'true');
    }

    updateNotesButton();
  }

  function emitBookmarkChange(slide, bookmarked) {
    if (!slide) {
      return;
    }

    try {
      document.dispatchEvent(new CustomEvent('course-shell:bookmarkchange', {
        detail: {
          slideNumber: state.currentSlide,
          slideId: slide.slideId,
          slideKind: slide.kind,
          navLabel: slide.navLabel,
          bookmarked: !!bookmarked,
        },
      }));
    } catch (error) {
      // Ignore browsers without CustomEvent support.
    }
  }

  function updateBookmarkButton() {
    if (!elements.bookmarkToggle) {
      return;
    }

    const slide = getCurrentSlideObject();
    const enabled = state.bookmarks.enabled && !!slide;
    const icon = elements.bookmarkToggle.querySelector('i');
    const label = elements.bookmarkToggle.querySelector('span');

    elements.bookmarkToggle.hidden = !enabled;
    elements.bookmarkToggle.disabled = !enabled || state.bookmarks.pending;

    if (!enabled) {
      return;
    }

    const isSaved = state.bookmarks.slideIds.has(slide.slideId);
    const actionLabel = state.bookmarks.pending
      ? (state.bookmarks.pendingAction === 'remove' ? 'Removing...' : 'Saving...')
      : (isSaved ? 'Saved' : 'Save Slide');

    elements.bookmarkToggle.classList.toggle('is-saved', isSaved);
    elements.bookmarkToggle.classList.toggle('is-pending', state.bookmarks.pending);
    elements.bookmarkToggle.setAttribute('aria-pressed', isSaved ? 'true' : 'false');
    elements.bookmarkToggle.setAttribute('aria-label', isSaved ? `Remove bookmark for ${slide.navLabel}` : `Save bookmark for ${slide.navLabel}`);
    elements.bookmarkToggle.setAttribute('title', isSaved ? `Saved: ${slide.navLabel}` : `Save: ${slide.navLabel}`);

    if (icon) {
      icon.classList.toggle('far', !isSaved);
      icon.classList.toggle('fas', isSaved);
      icon.classList.toggle('fa-bookmark', true);
    }

    if (label) {
      label.textContent = actionLabel;
    }
  }

  function syncFlashcardState(card, isFlipped) {
    if (!(card instanceof HTMLElement)) {
      return;
    }

    const revealLabel = card.getAttribute('data-flashcard-front-label') || 'Reveal flashcard';
    const hideLabel = card.getAttribute('data-flashcard-back-label') || 'Hide flashcard';
    const frontFace = card.querySelector('.course-shell-flashcard__face--front');
    const backFace = card.querySelector('.course-shell-flashcard__face--back');

    card.classList.toggle('is-flipped', !!isFlipped);
    card.setAttribute('aria-pressed', isFlipped ? 'true' : 'false');
    card.setAttribute('aria-expanded', isFlipped ? 'true' : 'false');
    card.setAttribute('aria-label', isFlipped ? hideLabel : revealLabel);

    if (frontFace instanceof HTMLElement) {
      frontFace.setAttribute('aria-hidden', isFlipped ? 'true' : 'false');
    }

    if (backFace instanceof HTMLElement) {
      backFace.setAttribute('aria-hidden', isFlipped ? 'false' : 'true');
    }
  }

  function bindFlashcards() {
    document.querySelectorAll('[data-flashcard]').forEach((card) => {
      if (!(card instanceof HTMLElement) || card.dataset.flashcardBound === '1') {
        return;
      }

      card.dataset.flashcardBound = '1';
      syncFlashcardState(card, card.classList.contains('is-flipped'));
      card.addEventListener('click', () => {
        syncFlashcardState(card, !card.classList.contains('is-flipped'));
      });
    });
  }

  function showMicroCheckFeedback(container, isCorrect) {
    const feedback = container.querySelector('[data-microcheck-feedback]');
    const explanation = container.querySelector('[data-microcheck-explanation]');
    const successMessage = container.getAttribute('data-success-message') || 'Correct.';
    const failureMessage = container.getAttribute('data-failure-message') || 'Review the explanation and try again next time.';

    if (feedback instanceof HTMLElement) {
      const box = document.createElement('div');
      const heading = document.createElement('h4');
      const icon = document.createElement('i');
      const body = document.createElement('p');

      box.className = isCorrect ? 'highlight-box success' : 'highlight-box danger';
      icon.className = isCorrect ? 'fas fa-check-circle' : 'fas fa-times-circle';
      heading.appendChild(icon);
      heading.appendChild(document.createTextNode(isCorrect ? ' Correct' : ' Not yet'));
      body.textContent = isCorrect ? successMessage : failureMessage;
      box.appendChild(heading);
      box.appendChild(body);

      feedback.hidden = false;
      feedback.classList.toggle('is-correct', !!isCorrect);
      feedback.classList.toggle('is-incorrect', !isCorrect);
      feedback.replaceChildren(box);
    }

    if (explanation instanceof HTMLElement) {
      explanation.hidden = false;
    }
  }

  function selectMicroCheckOption(container, option) {
    if (!(container instanceof HTMLElement) || !(option instanceof HTMLElement)) {
      return;
    }

    if (container.getAttribute('data-answered') === '1') {
      return;
    }

    const correctAnswer = container.getAttribute('data-correct-answer') || '';
    const selectedAnswer = option.getAttribute('data-microcheck-option') || '';
    if (!correctAnswer || !selectedAnswer) {
      return;
    }

    const isCorrect = selectedAnswer === correctAnswer;
    const options = Array.from(container.querySelectorAll('[data-microcheck-option]'));

    container.setAttribute('data-answered', '1');
    options.forEach((candidate) => {
      candidate.classList.add('is-disabled');
      candidate.setAttribute('aria-disabled', 'true');
      candidate.setAttribute('aria-pressed', 'false');

      const candidateAnswer = candidate.getAttribute('data-microcheck-option') || '';
      if (candidateAnswer === correctAnswer) {
        candidate.classList.add('is-correct');
      }
    });

    option.setAttribute('aria-pressed', 'true');
    option.classList.add(isCorrect ? 'is-correct' : 'is-incorrect');
    showMicroCheckFeedback(container, isCorrect);
  }

  function bindMicroChecks() {
    document.querySelectorAll('[data-microcheck]').forEach((container) => {
      if (!(container instanceof HTMLElement) || container.dataset.microcheckBound === '1') {
        return;
      }

      container.dataset.microcheckBound = '1';
      container.querySelectorAll('[data-microcheck-option]').forEach((option) => {
        option.addEventListener('click', () => {
          selectMicroCheckOption(container, option);
        });
      });
    });
  }

  function setElementTabIndexState(element, disabled) {
    if (!(element instanceof HTMLElement)) {
      return;
    }

    if (!Object.prototype.hasOwnProperty.call(element.dataset, 'shellOriginalTabindex')) {
      element.dataset.shellOriginalTabindex = element.hasAttribute('tabindex')
        ? element.getAttribute('tabindex') || ''
        : '__none__';
    }

    if (disabled) {
      element.setAttribute('tabindex', '-1');
      return;
    }

    const original = element.dataset.shellOriginalTabindex;
    if (original === '__none__') {
      element.removeAttribute('tabindex');
    } else {
      element.setAttribute('tabindex', original);
    }
  }

  function syncDrawerInteraction(drawerVisible) {
    if (!elements.drawer) {
      return;
    }

    if ('inert' in elements.drawer) {
      elements.drawer.inert = !drawerVisible;
      return;
    }

    elements.navItems.forEach((item) => {
      setElementTabIndexState(item, !drawerVisible);
    });
  }

  function focusDrawerActiveItem() {
    const target = elements.navItems.find((item) => item.classList.contains('is-active'))
      || elements.navItems[0];

    if (!target) {
      return;
    }

    window.requestAnimationFrame(() => {
      try {
        target.focus({ preventScroll: true });
      } catch (error) {
        target.focus();
      }
    });
  }

  function syncShellLayout() {
    if (!elements.body) {
      return;
    }

    const drawerVisible = state.drawerOpen && !state.focusMode;
    const overlayVisible = drawerVisible && !isDesktopLayout();

    elements.body.classList.toggle('shell-drawer-open', drawerVisible);
    elements.body.classList.toggle('shell-overlay-open', overlayVisible);
    elements.body.classList.toggle('shell-focus-mode', state.focusMode);
    elements.body.classList.toggle('shell-review-mode', state.review.enabled);
    elements.body.classList.toggle('shell-notes-open', state.notes.panelOpen);

    if (elements.drawer) {
      elements.drawer.setAttribute('aria-hidden', drawerVisible ? 'false' : 'true');
    }

    syncDrawerInteraction(drawerVisible);

    if (elements.drawerToggle) {
      elements.drawerToggle.setAttribute('aria-expanded', drawerVisible ? 'true' : 'false');
      elements.drawerToggle.setAttribute('aria-label', drawerVisible ? 'Close course map' : 'Open course map');
    }

    if (elements.drawerBackdrop) {
      elements.drawerBackdrop.hidden = !overlayVisible;
      elements.drawerBackdrop.setAttribute('aria-hidden', overlayVisible ? 'false' : 'true');
    }

    if (elements.notesBackdrop) {
      const notesOverlayVisible = state.notes.panelOpen && !isDesktopLayout();
      elements.notesBackdrop.hidden = !notesOverlayVisible;
      elements.notesBackdrop.setAttribute('aria-hidden', notesOverlayVisible ? 'false' : 'true');
    }

    updateFocusButton();
    updateReviewButton();
    updateNotesButton();
    syncTopbarDensity();
  }

  function setDrawerOpen(isOpen, options) {
    const restoreFocus = !!(options && options.restoreFocus);
    const nextState = !state.focusMode && !!isOpen;

    if (state.drawerOpen === nextState) {
      syncShellLayout();
      return;
    }

    state.drawerOpen = nextState;
    syncShellLayout();

    if (state.drawerOpen) {
      focusDrawerActiveItem();
    }

    if (!state.drawerOpen && restoreFocus && elements.drawerToggle) {
      elements.drawerToggle.focus();
    }
  }

  function setFocusMode(isEnabled, options) {
    const shouldPersist = !(options && options.persist === false);
    state.focusMode = !!isEnabled;

    if (shouldPersist) {
      safeStorageSet(FOCUS_STORAGE_KEY, state.focusMode ? '1' : '0');
    }

    if (state.focusMode) {
      state.drawerOpen = false;
    } else if (isDesktopLayout()) {
      state.drawerOpen = true;
    }

    syncShellLayout();
  }

  function applyResponsiveDrawerDefaults() {
    if (state.focusMode) {
      setDrawerOpen(false);
      return;
    }

    setDrawerOpen(isDesktopLayout());
  }

  function emitSlideChange(slide) {
    try {
      document.dispatchEvent(new CustomEvent('course-shell:slidechange', {
        detail: {
          slideNumber: state.currentSlide,
          slideId: slide.slideId,
          slideKind: slide.kind,
          navLabel: slide.navLabel,
        },
      }));
    } catch (error) {
      // Ignore browsers without CustomEvent support.
    }
  }

  function resolveInitialSlideFromLocation() {
    if (window.URLSearchParams) {
      const params = new URLSearchParams(window.location.search || '');
      const requestedSlide = (params.get('slide') || '').trim();
      if (requestedSlide) {
        const parsed = parseInt(requestedSlide, 10);
        if (parsed > 0) return parsed;
      }
    }

    const savedSlide = parseInt(window.EDU_INITIAL_SLIDE || '0', 10);
    if (savedSlide > 1) {
      return Math.min(savedSlide, state.totalSlides);
    }

    return 1;

    if (/^\d+$/.test(requestedSlide)) {
      return clamp(parseInt(requestedSlide, 10), 1, state.totalSlides);
    }

    const matchingSlide = state.slides.find((slide) => slide.slideId === requestedSlide);
    if (!matchingSlide) {
      return 1;
    }

    return clamp(matchingSlide.index, 1, state.totalSlides);
  }

  async function handleBookmarkToggle() {
    if (!state.bookmarks.enabled || !state.bookmarks.toggleUrl || state.bookmarks.pending) {
      return;
    }

    const slide = getCurrentSlideObject();
    const courseId = parseInt(getMeta('course-id') || '0', 10);
    const csrfToken = getMeta('csrf-token');

    if (!slide || !courseId || !csrfToken) {
      showToast('Bookmark info is missing. Please refresh the page.');
      return;
    }

    state.bookmarks.pending = true;
    state.bookmarks.pendingAction = state.bookmarks.slideIds.has(slide.slideId) ? 'remove' : 'save';
    updateBookmarkButton();

    try {
      const body = new URLSearchParams();
      body.set('course_id', String(courseId));
      body.set('slide_id', slide.slideId);
      body.set('slide_kind', slide.kind || 'content');
      body.set('slide_index', String(slide.index || state.currentSlide));
      body.set('nav_label', slide.navLabel || `Slide ${state.currentSlide}`);
      body.set('csrf_token', csrfToken);

      const response = await fetch(state.bookmarks.toggleUrl, {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
        },
        body: body.toString(),
      });

      const payload = await response.json();
      if (!response.ok || !payload || payload.success !== true) {
        throw new Error((payload && payload.message) || 'Could not update bookmark.');
      }

      if (payload.bookmarked) {
        state.bookmarks.slideIds.add(slide.slideId);
      } else {
        state.bookmarks.slideIds.delete(slide.slideId);
      }

      emitBookmarkChange(slide, payload.bookmarked);
    } catch (error) {
      showToast(error.message || 'Could not update bookmark.', 'error');
    } finally {
      state.bookmarks.pending = false;
      state.bookmarks.pendingAction = 'save';
      updateBookmarkButton();
    }
  }

  async function ensureNotesLoaded() {
    if (!state.notes.enabled || !state.notes.listUrl) {
      return false;
    }

    const courseId = getCourseId();
    if (!courseId) {
      return false;
    }

    if (state.notes.loadedCourseId === courseId && state.notes.featureAvailable !== null) {
      return state.notes.featureAvailable !== false;
    }

    const url = new URL(state.notes.listUrl, window.location.href);
    url.searchParams.set('course_id', String(courseId));
    url.searchParams.set('limit', '250');

    const response = await fetch(url.toString(), {
      method: 'GET',
      credentials: 'same-origin',
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
      },
    });

    const payload = await response.json();
    if (!response.ok || !payload || payload.success !== true) {
      throw new Error((payload && payload.message) || 'Could not load study notes.');
    }

    state.notes.notesByKey.clear();
    (Array.isArray(payload.data?.notes) ? payload.data.notes : []).forEach((note) => {
      const scopeType = note.scope_type === 'course' ? 'course' : 'slide';
      const slideId = scopeType === 'course' ? '' : String(note.slide_id || '');
      state.notes.notesByKey.set(getNotesScopeKey(scopeType, slideId), note);
    });

    state.notes.loadedCourseId = courseId;
    state.notes.featureAvailable = payload.data?.feature_available !== false;

    if (state.notes.featureAvailable === false) {
      setNotesStatus('Study notes are not available yet in this environment.', 'danger');
    }

    updateNotesButton();
    return state.notes.featureAvailable !== false;
  }

  function renderNotesPanel() {
    if (!elements.notesTextarea || !elements.notesContext) {
      return;
    }

    const meta = getCurrentNotesScopeMeta(state.notes.scopeType);
    const noteKey = getNotesScopeKey(meta.scopeType, meta.slideId);
    const savedNote = state.notes.notesByKey.get(noteKey) || null;
    var draftNote = state.notes.draftsByKey.get(noteKey);
    if (typeof draftNote !== 'string') {
      var stored = safeStorageGet(NOTES_DRAFT_PREFIX + noteKey);
      if (stored) {
        try {
          var parsed = JSON.parse(stored);
          if (parsed && typeof parsed.text === 'string') {
            draftNote = parsed.text;
            state.notes.draftsByKey.set(noteKey, draftNote);
          }
        } catch (e) {}
      }
    }
    const value = typeof draftNote === 'string'
      ? draftNote
      : (savedNote?.note_text || '');

    if (elements.notesScopeButtons.length) {
      elements.notesScopeButtons.forEach((button) => {
        const isActive = (button.getAttribute('data-notes-scope') || 'slide') === meta.scopeType;
        button.classList.toggle('is-active', isActive);
        button.setAttribute('aria-selected', isActive ? 'true' : 'false');
      });
    }

    elements.notesContext.textContent = meta.contextLabel;
    elements.notesTextarea.value = value;
    elements.notesTextarea.placeholder = meta.scopeType === 'course'
      ? 'Write the big-picture note you want to remember about this course...'
      : 'Write the key thing you want to remember from this part of the course...';

    if (elements.notesMyNotesLink) {
      const libraryUrl = new URL(elements.notesMyNotesLink.getAttribute('href') || '../../student/notes.php', window.location.href);
      libraryUrl.searchParams.set('course_id', String(getCourseId()));
      libraryUrl.searchParams.set('scope', meta.scopeType);
      elements.notesMyNotesLink.setAttribute('href', libraryUrl.toString());
    }

    const hasSavedNote = !!savedNote;
    const hasDraft = typeof draftNote === 'string' && draftNote !== savedNote?.note_text;
    elements.notesDelete.disabled = !hasSavedNote && !hasDraft;
    setNotesStatus(
      hasDraft
        ? 'Unsaved draft. Choose Save when you are ready.'
        : (hasSavedNote ? 'Saved note loaded. Update it anytime.' : 'Notes save only when you choose Save.'),
      hasDraft ? 'muted' : (hasSavedNote ? 'success' : 'muted')
    );
    updateNotesCharCount(value);
    updateNotesButton();
  }

  function setNotesOpen(isOpen, options) {
    const restoreFocus = !!(options && options.restoreFocus);
    state.notes.panelOpen = !!isOpen;

    if (state.notes.panelOpen) {
      setDrawerOpen(false);
    }

    syncNotesLayout();

    if (!state.notes.panelOpen && restoreFocus && elements.notesToggle) {
      elements.notesToggle.focus();
    }
  }

  async function openNotesPanel(scopeType) {
    if (!state.notes.enabled) {
      return;
    }

    if (scopeType === 'course' || scopeType === 'slide') {
      state.notes.scopeType = scopeType;
    }

    setNotesOpen(true);
    setNotesStatus('Loading your study notes…', 'muted');

    try {
      const available = await ensureNotesLoaded();
      if (!available) {
        return;
      }

      renderNotesPanel();
      if (elements.notesTextarea) {
        window.requestAnimationFrame(() => {
          try {
            elements.notesTextarea.focus({ preventScroll: true });
          } catch (error) {
            elements.notesTextarea.focus();
          }
        });
      }
    } catch (error) {
      setNotesStatus(error.message || 'Could not load study notes.', 'danger');
    }
  }

  function handleNotesDraftInput(value) {
    const meta = getCurrentNotesScopeMeta(state.notes.scopeType);
    const noteKey = getNotesScopeKey(meta.scopeType, meta.slideId);
    const normalizedValue = value.slice(0, state.notes.maxLength);
    state.notes.draftsByKey.set(noteKey, normalizedValue);
    if (notesDraftTimeout) clearTimeout(notesDraftTimeout);
    notesDraftTimeout = setTimeout(function () {
      safeStorageSet(NOTES_DRAFT_PREFIX + noteKey, JSON.stringify({ text: normalizedValue, updatedAt: Date.now() }));
    }, 2000);
    setNotesStatus('Unsaved draft. Choose Save when you are ready.', 'muted');
    updateNotesCharCount(normalizedValue);
    updateNotesButton();
  }

  async function saveCurrentNote() {
    if (state.notes.pending || !state.notes.saveUrl) {
      return;
    }

    const courseId = getCourseId();
    const csrfToken = getMeta('csrf-token');
    const meta = getCurrentNotesScopeMeta(state.notes.scopeType);
    const noteText = (elements.notesTextarea?.value || '').trim();

    if (!courseId || !csrfToken) {
      showToast('Note info is missing. Please refresh the page.');
      return;
    }

    if (!noteText) {
      setNotesStatus('Write a short note before saving.', 'danger');
      return;
    }

    state.notes.pending = true;
    let finalStatusMessage = '';
    let finalStatusTone = 'muted';
    setNotesStatus('Saving your study note…', 'muted');
    if (elements.notesSave) {
      elements.notesSave.disabled = true;
    }
    if (elements.notesDelete) {
      elements.notesDelete.disabled = true;
    }

    try {
      const body = new URLSearchParams();
      body.set('csrf_token', csrfToken);
      body.set('course_id', String(courseId));
      body.set('scope_type', meta.scopeType);
      body.set('slide_id', meta.slideId);
      body.set('slide_kind', meta.slideKind || '');
      body.set('slide_index', meta.slideIndex ? String(meta.slideIndex) : '');
      body.set('nav_label', meta.navLabel);
      body.set('note_text', noteText);

      const response = await fetch(state.notes.saveUrl, {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
        },
        body: body.toString(),
      });

      const payload = await response.json();
      if (!response.ok || !payload || payload.success !== true) {
        throw new Error((payload && payload.message) || 'Could not save study note.');
      }

      const note = payload.data?.note || null;
      const noteKey = getNotesScopeKey(meta.scopeType, meta.slideId);
      if (note) {
        state.notes.notesByKey.set(noteKey, note);
      }
      state.notes.draftsByKey.delete(noteKey);
      safeStorageRemove(NOTES_DRAFT_PREFIX + noteKey);
      finalStatusMessage = 'Study note saved.';
      finalStatusTone = 'success';
    } catch (error) {
      finalStatusMessage = error.message || 'Could not save study note.';
      finalStatusTone = 'danger';
    } finally {
      state.notes.pending = false;
      if (elements.notesSave) {
        elements.notesSave.disabled = false;
      }
      renderNotesPanel();
      if (finalStatusMessage) {
        setNotesStatus(finalStatusMessage, finalStatusTone);
      }
    }
  }

  async function deleteCurrentNote() {
    if (state.notes.pending || !state.notes.deleteUrl) {
      return;
    }

    const courseId = getCourseId();
    const csrfToken = getMeta('csrf-token');
    const meta = getCurrentNotesScopeMeta(state.notes.scopeType);
    const noteKey = getNotesScopeKey(meta.scopeType, meta.slideId);
    const hasSavedNote = state.notes.notesByKey.has(noteKey);
    const hasDraft = state.notes.draftsByKey.has(noteKey);

    if (!hasSavedNote && !hasDraft) {
      return;
    }

    if (!courseId || !csrfToken) {
      showToast('Note info is missing. Please refresh the page.');
      return;
    }

    if (!hasSavedNote) {
      state.notes.draftsByKey.delete(noteKey);
      safeStorageRemove(NOTES_DRAFT_PREFIX + noteKey);
      renderNotesPanel();
      return;
    }

    state.notes.pending = true;
    let finalStatusMessage = '';
    let finalStatusTone = 'muted';
    setNotesStatus('Removing your study note…', 'muted');
    if (elements.notesSave) {
      elements.notesSave.disabled = true;
    }
    if (elements.notesDelete) {
      elements.notesDelete.disabled = true;
    }

    try {
      const body = new URLSearchParams();
      body.set('csrf_token', csrfToken);
      body.set('course_id', String(courseId));
      body.set('scope_type', meta.scopeType);
      body.set('slide_id', meta.slideId);

      const response = await fetch(state.notes.deleteUrl, {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
        },
        body: body.toString(),
      });

      const payload = await response.json();
      if (!response.ok || !payload || payload.success !== true) {
        throw new Error((payload && payload.message) || 'Could not delete study note.');
      }

      state.notes.notesByKey.delete(noteKey);
      state.notes.draftsByKey.delete(noteKey);
      safeStorageRemove(NOTES_DRAFT_PREFIX + noteKey);
      finalStatusMessage = 'Study note removed.';
      finalStatusTone = 'success';
    } catch (error) {
      finalStatusMessage = error.message || 'Could not delete study note.';
      finalStatusTone = 'danger';
    } finally {
      state.notes.pending = false;
      if (elements.notesSave) {
        elements.notesSave.disabled = false;
      }
      renderNotesPanel();
      if (finalStatusMessage) {
        setNotesStatus(finalStatusMessage, finalStatusTone);
      }
    }
  }

  function syncReviewUrlState() {
    if (!window.URL || !window.history || typeof window.history.replaceState !== 'function') {
      return;
    }

    try {
      const url = new URL(window.location.href);
      if (state.review.available && state.review.enabled) {
        url.searchParams.set('review', '1');
      } else {
        url.searchParams.delete('review');
      }

      window.history.replaceState(window.history.state, '', url.toString());
    } catch (error) {
      // Ignore URL state sync errors.
    }
  }

  function showSlide(n, options) {
    if (!state.totalSlides) {
      return;
    }

    const shouldScroll = !(options && options.scroll === false);
    const revealActiveNav = !(options && options.revealActiveNav === false);
    const nextSlide = resolveVisibleSlideNumber(n);

    state.slides.forEach((slide, index) => {
      const isActive = index === nextSlide - 1;
      slide.element.classList.toggle('active', isActive);
      slide.element.setAttribute('aria-hidden', isActive ? 'false' : 'true');
      if ('inert' in slide.element) {
        slide.element.inert = !isActive;
      }
    });

    state.currentSlide = nextSlide;
    updateProgress();
    updateTopbarState();
    updateDrawerNav(revealActiveNav);

    if (shouldScroll) {
      scrollToTop();
    }

    debouncedSaveSlide(nextSlide);

    const activeSlide = getSlideObject(nextSlide);
    if (activeSlide) {
      announceSlide(activeSlide);
      emitSlideChange(activeSlide);
    }

    updateBookmarkButton();
    if (state.notes.panelOpen) {
      renderNotesPanel();
    } else {
      updateNotesButton();
    }
  }

  function toggleReviewMode(forceEnabled) {
    if (!state.review.available) {
      return;
    }

    const nextEnabled = typeof forceEnabled === 'boolean' ? forceEnabled : !state.review.enabled;
    if (state.review.enabled === nextEnabled) {
      updateTopbarState();
      updateDrawerNav(false);
      syncShellLayout();
      return;
    }

    state.review.enabled = nextEnabled;
    syncReviewUrlState();
    syncShellLayout();

    const targetSlide = state.review.enabled
      ? resolveVisibleSlideNumber(state.currentSlide)
      : clamp(state.currentSlide, 1, state.totalSlides);

    showSlide(targetSlide, { revealActiveNav: true });
  }

  function syncStateFromDomActiveSlide() {
    if (!state.totalSlides) {
      return;
    }

    const activeIndex = state.slides.findIndex((slide) => slide.element.classList.contains('active'));
    if (activeIndex === -1) {
      return;
    }

    const nextSlide = activeIndex + 1;
    if (nextSlide === state.currentSlide) {
      return;
    }

    if (state.review.enabled) {
      const activeSlide = getSlideObject(nextSlide);
      if (activeSlide && !isSlideVisibleInCurrentMode(activeSlide)) {
        return;
      }
    }

    state.currentSlide = nextSlide;
    updateProgress();
    updateTopbarState();
    updateDrawerNav(false);

    const activeSlide = getSlideObject(nextSlide);
    if (activeSlide) {
      announceSlide(activeSlide);
      emitSlideChange(activeSlide);
    }

    updateBookmarkButton();
    if (state.notes.panelOpen) {
      renderNotesPanel();
    } else {
      updateNotesButton();
    }
  }

  function bindLegacySlideObserver() {
    if (typeof MutationObserver !== 'function' || activeSlideObserver || !state.slides.length) {
      return;
    }

    activeSlideObserver = new MutationObserver(() => {
      syncStateFromDomActiveSlide();
    });

    state.slides.forEach((slide) => {
      activeSlideObserver.observe(slide.element, {
        attributes: true,
        attributeFilter: ['class', 'aria-hidden'],
      });
    });
  }

  function nextSlide() {
    const visibleSlides = getVisibleSlides();
    const currentPosition = visibleSlides.findIndex((slide) => slide.index === state.currentSlide);
    const target = currentPosition === -1
      ? visibleSlides[0]?.index
      : visibleSlides[Math.min(currentPosition + 1, visibleSlides.length - 1)]?.index;

    if (target) {
      showSlide(target);
    }
  }

  function prevSlide() {
    const visibleSlides = getVisibleSlides();
    const currentPosition = visibleSlides.findIndex((slide) => slide.index === state.currentSlide);
    const target = currentPosition === -1
      ? visibleSlides[0]?.index
      : visibleSlides[Math.max(currentPosition - 1, 0)]?.index;

    if (target) {
      showSlide(target);
    }
  }

  function getCorrectAnswer(qNum) {
    const container = document.getElementById(`quiz${qNum}-options`);
    return container?.getAttribute('data-correct-answer') || '';
  }

  function escapeHtml(value) {
    return String(value || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function getQuizOptionDetails(container, answerKey) {
    if (!(container instanceof HTMLElement) || !answerKey) {
      return { key: String(answerKey || ''), text: '' };
    }

    const options = Array.from(container.querySelectorAll('.quiz-option[data-answer]'));
    const match = options.find((option) => option.getAttribute('data-answer') === answerKey);
    const text = match?.querySelector('.option-text')?.textContent?.replace(/\s+/g, ' ').trim() || '';

    return {
      key: String(answerKey || ''),
      text,
    };
  }

  function renderQuizExplanation(explanationDiv, isCorrect, details) {
    if (!(explanationDiv instanceof HTMLElement)) {
      return;
    }

    const heading = explanationDiv.querySelector('h4');
    const paragraph = explanationDiv.querySelector('p');
    const baseExplanation = String(details.explanation || '').trim()
      || paragraph?.textContent?.replace(/\s+/g, ' ').trim()
      || (isCorrect
        ? 'This answer matches the key principle the course is reinforcing.'
        : 'Review the best answer and reasoning before moving on.');

    let summary = explanationDiv.querySelector('.quiz-explanation__summary');
    if (!(summary instanceof HTMLElement)) {
      summary = document.createElement('div');
      summary.className = 'quiz-explanation__summary';
      explanationDiv.insertBefore(summary, paragraph || explanationDiv.firstChild);
    }

    const selectedLabel = details.selected.text
      ? `${details.selected.key}. ${details.selected.text}`
      : details.selected.key;
    const correctLabel = details.correct.text
      ? `${details.correct.key}. ${details.correct.text}`
      : details.correct.key;

    if (heading instanceof HTMLElement) {
      heading.innerHTML = isCorrect
        ? '<i class="fas fa-info-circle"></i> Why this is right'
        : '<i class="fas fa-info-circle"></i> Why the correct answer is better';
    }

    summary.innerHTML = isCorrect
      ? `
        <span class="quiz-explanation__summary-label">You chose</span>
        <strong>${escapeHtml(selectedLabel)}</strong>
      `
      : `
        <span class="quiz-explanation__summary-label">You chose</span>
        <strong>${escapeHtml(selectedLabel)}</strong>
        <span class="quiz-explanation__summary-label">Best answer</span>
        <strong>${escapeHtml(correctLabel)}</strong>
      `;

    if (paragraph instanceof HTMLElement) {
      paragraph.textContent = baseExplanation;
    }

    explanationDiv.dataset.state = isCorrect ? 'correct' : 'incorrect';
    explanationDiv.style.display = 'block';
    explanationDiv.classList.add('show');
  }

  function recordQuestionAttempt(payload) {
    if (!window.fetch || !window.FormData) {
      return;
    }

    const courseId = parseInt(getMeta('course-id') || '0', 10);
    const csrfToken = getMeta('csrf-token');
    if (!courseId || !csrfToken) {
      return;
    }

    let endpoint = '';
    try {
      endpoint = new URL('../../api/save_question_attempt.php', window.location.href).toString();
    } catch (error) {
      return;
    }

    const formData = new FormData();
    formData.append('csrf_token', csrfToken);
    formData.append('course_id', String(courseId));
    formData.append('question_key', String(payload.questionKey || ''));
    formData.append('question_prompt', String(payload.questionPrompt || ''));
    formData.append('selected_answer_key', String(payload.selectedAnswerKey || ''));
    formData.append('selected_answer_text', String(payload.selectedAnswerText || ''));
    formData.append('correct_answer_key', String(payload.correctAnswerKey || ''));
    formData.append('correct_answer_text', String(payload.correctAnswerText || ''));
    formData.append('explanation', String(payload.explanation || ''));
    formData.append('slide_id', String(payload.slideId || ''));
    formData.append('slide_index', String(payload.slideIndex || ''));
    formData.append('nav_label', String(payload.navLabel || ''));
    formData.append('is_correct', payload.isCorrect ? '1' : '0');

    fetch(endpoint, {
      method: 'POST',
      credentials: 'same-origin',
      headers: {
        'X-Requested-With': 'XMLHttpRequest',
      },
      body: formData,
    }).catch(() => {
      // Silent failure: quiz feedback should never break because review tracking is unavailable.
    });
  }

  function selectOption(qNum, answer, el) {
    const container = document.getElementById(`quiz${qNum}-options`);
    const feedbackDiv = document.getElementById(`quizFeedback${qNum}`);
    const explanationDiv = document.getElementById(`quiz${qNum}-explanation`);

    if (!container || !el || container.getAttribute('data-answered') === '1') {
      return;
    }

    const correctAnswer = getCorrectAnswer(qNum);
    const options = container.querySelectorAll('.quiz-option');
    const slide = container.closest('.slide');

    container.setAttribute('data-answered', '1');
    options.forEach((opt) => {
      opt.classList.add('disabled');
      opt.setAttribute('aria-disabled', 'true');
      opt.setAttribute('aria-pressed', 'false');
    });

    el.classList.add('selected');
    el.setAttribute('aria-pressed', 'true');

    const isCorrect = answer === correctAnswer;
    const selectedOption = getQuizOptionDetails(container, answer);
    const correctOption = getQuizOptionDetails(container, correctAnswer);
    const questionPrompt = container.getAttribute('data-question-prompt') || '';
    const explanation = container.getAttribute('data-question-explanation') || '';
    const rawQuestionKey = container.getAttribute('data-question-key') || `quiz-${qNum}`;
    const courseId = parseInt(getMeta('course-id') || '0', 10);
    const questionKey = courseId ? `course-${courseId}:${rawQuestionKey}` : rawQuestionKey;

    if (feedbackDiv) {
      feedbackDiv.innerHTML = isCorrect
        ? `<div class="highlight-box success"><h4><i class="fas fa-check-circle"></i> Correct</h4><p>You chose <strong>${escapeHtml(selectedOption.key)}</strong>${selectedOption.text ? `: ${escapeHtml(selectedOption.text)}` : ''}. That matches the key teaching point on this question.</p></div>`
        : `<div class="highlight-box danger"><h4><i class="fas fa-times-circle"></i> Not the best answer</h4><p>You chose <strong>${escapeHtml(selectedOption.key)}</strong>${selectedOption.text ? `: ${escapeHtml(selectedOption.text)}` : ''}. Review why <strong>${escapeHtml(correctOption.key)}</strong>${correctOption.text ? `: ${escapeHtml(correctOption.text)}` : ''} is the safer choice.</p></div>`;
      feedbackDiv.style.display = 'block';
    }

    if (isCorrect) {
      el.classList.add('correct');
    } else {
      el.classList.add('incorrect');
      options.forEach((opt) => {
        if (opt.getAttribute('data-answer') === correctAnswer) {
          opt.classList.add('correct');
        }
      });
    }

    renderQuizExplanation(explanationDiv, isCorrect, {
      selected: selectedOption,
      correct: correctOption,
      explanation,
    });

    recordQuestionAttempt({
      questionKey,
      questionPrompt,
      selectedAnswerKey: selectedOption.key,
      selectedAnswerText: selectedOption.text,
      correctAnswerKey: correctOption.key,
      correctAnswerText: correctOption.text,
      explanation,
      slideId: slide?.getAttribute('data-slide-id') || '',
      slideIndex: slide?.getAttribute('data-slide-index') || '',
      navLabel: slide?.getAttribute('data-nav-label') || `Question ${qNum}`,
      isCorrect,
    });

    const isFinalQuestion = !document.getElementById(`quiz${qNum + 1}-options`);
    if (isFinalQuestion) {
      const message = document.getElementById('completion-message');
      if (message) {
        message.style.display = 'block';
      }
      var correctCount = 0;
      var totalCount = 0;
      state.slides.forEach(function (slide) {
        if (slide && slide.quizResults) {
          totalCount++;
          if (slide.quizResults.isCorrect) correctCount++;
        }
      });
      if (totalCount > 0) {
        var summaryEl = document.createElement('div');
        summaryEl.className = 'quiz-score-summary';
        summaryEl.innerHTML = '<div class="quiz-score-summary__score">' + correctCount + ' / ' + totalCount + '</div><div class="quiz-score-summary__label">Knowledge Check Complete</div>';
        var completionContainer = (message && message.parentNode) || document.querySelector('.quiz-completion');
        if (completionContainer) completionContainer.appendChild(summaryEl);
      }
    }
  }

  function closeAuthorBox() {
    const element = document.getElementById('author-box');
    if (element) {
      element.style.display = 'none';
    }
  }

  function showCopyrightInfo() {
    const authorName = getMeta('course-author') || 'Emergency Medicine Education';
    const year = getMeta('course-year') || new Date().getFullYear();
    showToast('© ' + year + ' ' + authorName + ' — For educational purposes only.');
  }

  function handleCourseCompletion() {
    const courseId = parseInt(getMeta('course-id') || '0', 10);
    const csrfToken = getMeta('csrf-token');
    if (!courseId || !csrfToken) {
      showToast('Missing course info. Please refresh the page.');
      return;
    }

    if (typeof window.markCourseAsCompleted === 'function') {
      window.markCourseAsCompleted(courseId, csrfToken);
    }
  }

  function shouldIgnoreSwipeTarget(target) {
    if (!(target instanceof Element)) {
      return true;
    }

    return !!target.closest(
      'a, button, input, textarea, select, option, label, summary, details, [contenteditable], .quiz-option, .nav-buttons, .course-shell-topbar, .course-shell-drawer, .course-shell-notes-sheet, table, iframe, video, audio'
    );
  }

  function resetTouchTracking() {
    state.touch.tracking = false;
    state.touch.startX = 0;
    state.touch.startY = 0;
    state.touch.lastX = 0;
    state.touch.lastY = 0;
  }

  function bindSwipeNavigation() {
    if (!elements.stage) {
      return;
    }

    elements.stage.addEventListener('touchstart', (event) => {
      if (event.touches.length !== 1) {
        resetTouchTracking();
        return;
      }

      const target = event.target;
      if (shouldIgnoreSwipeTarget(target)) {
        resetTouchTracking();
        return;
      }

      const touch = event.changedTouches[0];
      state.touch.tracking = true;
      state.touch.startX = touch.clientX;
      state.touch.startY = touch.clientY;
      state.touch.lastX = touch.clientX;
      state.touch.lastY = touch.clientY;
    }, { passive: true });

    elements.stage.addEventListener('touchmove', (event) => {
      if (!state.touch.tracking) {
        return;
      }

      const touch = event.changedTouches[0];
      state.touch.lastX = touch.clientX;
      state.touch.lastY = touch.clientY;

      const deltaX = state.touch.lastX - state.touch.startX;
      const deltaY = state.touch.lastY - state.touch.startY;
      if (Math.abs(deltaY) > 28 && Math.abs(deltaY) > Math.abs(deltaX) * 1.1) {
        resetTouchTracking();
      }
    }, { passive: true });

    elements.stage.addEventListener('touchend', () => {
      if (!state.touch.tracking) {
        return;
      }

      const deltaX = state.touch.lastX - state.touch.startX;
      const deltaY = state.touch.lastY - state.touch.startY;
      resetTouchTracking();

      if (Math.abs(deltaX) < 50 || Math.abs(deltaX) < Math.abs(deltaY) * 1.25) {
        return;
      }

      if (deltaX < 0) {
        nextSlide();
      } else {
        prevSlide();
      }
    }, { passive: true });

    elements.stage.addEventListener('touchcancel', resetTouchTracking, { passive: true });
  }

  function bindKeyboardNavigation() {
    document.addEventListener('keydown', (event) => {
      const target = event.target;
      if (target && (['INPUT', 'TEXTAREA', 'SELECT'].includes(target.tagName) || target.isContentEditable)) {
        return;
      }

      if (event.key === 'Escape' && state.notes.panelOpen) {
        event.preventDefault();
        setNotesOpen(false, { restoreFocus: true });
        return;
      }

      if (event.key === 'Escape' && state.drawerOpen) {
        event.preventDefault();
        setDrawerOpen(false, { restoreFocus: true });
        return;
      }

      if (target instanceof Element && target.closest('.course-shell-drawer')) {
        return;
      }

      switch (event.key) {
        case 'ArrowRight':
        case 'ArrowDown':
          event.preventDefault();
          nextSlide();
          break;
        case 'ArrowLeft':
        case 'ArrowUp':
          event.preventDefault();
          prevSlide();
          break;
        case 'Home':
          event.preventDefault();
          showSlide(getFirstVisibleSlideNumber());
          break;
        case 'End':
          event.preventDefault();
          showSlide(getLastVisibleSlideNumber());
          break;
      }

    });
  }

  function bindUi() {
    bindKeyboardNavigation();
    bindSwipeNavigation();
    bindFlashcards();
    bindMicroChecks();

    document.querySelectorAll('[data-nav="next"]').forEach((button) => {
      button.addEventListener('click', nextSlide);
    });

    document.querySelectorAll('[data-nav="prev"]').forEach((button) => {
      button.addEventListener('click', prevSlide);
    });

    document.querySelectorAll('[data-slide-target]').forEach((button) => {
      button.addEventListener('click', () => {
        const target = parseInt(button.getAttribute('data-slide-target') || '1', 10);
        showSlide(target);
        if (!isDesktopLayout()) {
          setDrawerOpen(false);
        }
      });
    });

    document.querySelectorAll('.js-complete-btn').forEach((button) => {
      if (button.hasAttribute('data-on-click')) {
        return;
      }

      button.addEventListener('click', handleCourseCompletion);
    });

    document.querySelectorAll('.quiz-option[data-q][data-answer]').forEach((option) => {
      option.addEventListener('click', () => {
        const q = parseInt(option.getAttribute('data-q') || '0', 10);
        const answer = option.getAttribute('data-answer') || '';
        if (!q || !answer) {
          return;
        }
        selectOption(q, answer, option);
      });

      option.addEventListener('keydown', (event) => {
        if (event.key !== 'Enter' && event.key !== ' ') {
          return;
        }

        event.preventDefault();
        const q = parseInt(option.getAttribute('data-q') || '0', 10);
        const answer = option.getAttribute('data-answer') || '';
        if (!q || !answer) {
          return;
        }
        selectOption(q, answer, option);
      });
    });

    document.querySelectorAll('.quiz-option').forEach((option) => {
      if (!(option instanceof HTMLElement)) {
        return;
      }

      if (!option.hasAttribute('role')) {
        option.setAttribute('role', 'button');
      }
      if (!option.hasAttribute('tabindex')) {
        option.setAttribute('tabindex', '0');
      }
      if (option.dataset.shellGenericQuizKeybound === '1') {
        return;
      }

      option.dataset.shellGenericQuizKeybound = '1';
      option.addEventListener('keydown', (event) => {
        if (event.key !== 'Enter' && event.key !== ' ') {
          return;
        }

        event.preventDefault();
        option.click();
      });
    });

    if (elements.drawerToggle) {
      elements.drawerToggle.addEventListener('click', () => {
        setDrawerOpen(!state.drawerOpen);
      });
    }

    if (elements.drawerBackdrop) {
      elements.drawerBackdrop.addEventListener('click', () => {
        setDrawerOpen(false, { restoreFocus: true });
      });
    }

    if (elements.focusToggle) {
      elements.focusToggle.addEventListener('click', () => {
        setFocusMode(!state.focusMode);
      });
    }

    if (elements.reviewToggle) {
      elements.reviewToggle.addEventListener('click', () => {
        toggleReviewMode();
      });
    }

    if (elements.bookmarkToggle) {
      elements.bookmarkToggle.addEventListener('click', () => {
        handleBookmarkToggle();
      });
    }

    if (elements.notesToggle) {
      elements.notesToggle.addEventListener('click', () => {
        if (state.notes.panelOpen) {
          setNotesOpen(false, { restoreFocus: true });
          return;
        }

        openNotesPanel(state.notes.scopeType);
      });
    }

    if (elements.notesBackdrop) {
      elements.notesBackdrop.addEventListener('click', () => {
        setNotesOpen(false, { restoreFocus: true });
      });
    }

    if (elements.notesClose) {
      elements.notesClose.addEventListener('click', () => {
        setNotesOpen(false, { restoreFocus: true });
      });
    }

    if (elements.notesScopeButtons.length) {
      elements.notesScopeButtons.forEach((button) => {
        button.addEventListener('click', () => {
          const nextScope = (button.getAttribute('data-notes-scope') || 'slide') === 'course' ? 'course' : 'slide';
          state.notes.scopeType = nextScope;
          renderNotesPanel();
        });
      });
    }

    if (elements.notesTextarea) {
      elements.notesTextarea.addEventListener('input', (event) => {
        handleNotesDraftInput(event.target.value || '');
      });
    }

    if (elements.notesSave) {
      elements.notesSave.addEventListener('click', () => {
        saveCurrentNote();
      });
    }

    if (elements.notesDelete) {
      elements.notesDelete.addEventListener('click', () => {
        deleteCurrentNote();
      });
    }

    if (state.desktopMedia) {
      const handleViewportChange = () => {
        applyResponsiveDrawerDefaults();
        syncTopbarDensity();
      };

      if (typeof state.desktopMedia.addEventListener === 'function') {
        state.desktopMedia.addEventListener('change', handleViewportChange);
      } else if (typeof state.desktopMedia.addListener === 'function') {
        state.desktopMedia.addListener(handleViewportChange);
      }
    }

    window.addEventListener('resize', syncTopbarDensity, { passive: true });
  }

  function deriveLegacySlideLabel(slide, index) {
    if (!(slide instanceof HTMLElement)) {
      return `Slide ${index + 1}`;
    }

    const heading = slide.querySelector('.header h1, h1, .section-title, h2');
    const headingText = (heading?.textContent || '').replace(/\s+/g, ' ').trim();
    if (headingText) {
      return headingText;
    }

    return `Slide ${index + 1}`;
  }

  function deriveLegacySlideKind(slide, index, totalSlides) {
    const label = deriveLegacySlideLabel(slide, index).toLowerCase();
    if (index === 0) {
      return 'intro';
    }
    if (index === totalSlides - 1 || /course completed|completion|finish|congratulations/.test(label)) {
      return 'completion';
    }
    if (/quiz|question|assessment|knowledge/.test(label)) {
      return 'quiz';
    }
    return 'content';
  }

  function ensureDrawerNavItems() {
    const navContainer = document.getElementById('course-shell-drawer-nav');
    if (!navContainer || elements.navItems.length) {
      return;
    }

    const kindLabels = {
      intro: 'Start',
      content: 'Module',
      quiz: 'Quiz',
      completion: 'Finish',
    };

    state.slides.forEach((slide) => {
      const button = document.createElement('button');
      button.type = 'button';
      button.className = 'course-shell-drawer__item';
      button.setAttribute('data-slide-target', String(slide.index));
      button.setAttribute('data-shell-nav-item', slide.slideId);
      button.innerHTML = `
        <span class="course-shell-drawer__item-index">${String(slide.index).padStart(2, '0')}</span>
        <span class="course-shell-drawer__item-copy">
          <span class="course-shell-drawer__item-kind">${kindLabels[slide.kind] || 'Module'}</span>
          <span class="course-shell-drawer__item-label">${slide.navLabel || `Slide ${slide.index}`}</span>
        </span>
      `;
      navContainer.appendChild(button);
    });

    elements.navItems = Array.from(document.querySelectorAll('[data-shell-nav-item]'));
    injectDrawerCloseButton();
  }

  function injectDrawerCloseButton() {
    var drawer = elements.drawer;
    if (!drawer) return;
    var existing = drawer.querySelector('.course-shell-drawer__close-btn');
    if (existing) return;
    var header = drawer.querySelector('.course-shell-drawer__header');
    if (!header) return;
    var closeBtn = document.createElement('button');
    closeBtn.className = 'course-shell-drawer__close-btn';
    closeBtn.setAttribute('aria-label', 'Close navigation');
    closeBtn.innerHTML = '<i class="fas fa-times"></i>';
    closeBtn.addEventListener('click', function () { setDrawerOpen(false); });
    header.appendChild(closeBtn);
  }

  function collectSlides() {
    let slideElements = Array.from(document.querySelectorAll('.slide[data-slide-id]'));
    const useLegacyFallback = slideElements.length === 0;
    if (useLegacyFallback) {
      slideElements = Array.from(document.querySelectorAll('.slide[id^="slide"]'));
    }

    state.slides = slideElements.map((slide, index) => {
      const parsedIndex = parseInt(slide.getAttribute('data-slide-index') || String(index + 1), 10);
      const slideId = slide.getAttribute('data-slide-id') || slide.getAttribute('id') || `slide-${index + 1}`;
      const navLabel = slide.getAttribute('data-nav-label') || deriveLegacySlideLabel(slide, index);
      const kind = slide.getAttribute('data-slide-kind') || deriveLegacySlideKind(slide, index, slideElements.length);

      if (useLegacyFallback) {
        slide.setAttribute('data-slide-id', slideId);
        slide.setAttribute('data-slide-kind', kind);
        slide.setAttribute('data-nav-label', navLabel);
        slide.setAttribute('data-slide-index', String(parsedIndex));
      }

      return {
        element: slide,
        slideId,
        kind,
        navLabel,
        index: parsedIndex,
      };
    });

    state.totalSlides = state.slides.length;
  }

  function captureElements() {
    elements.body = document.body;
    elements.topbar = document.getElementById('course-shell-topbar');
    elements.topbarPrimary = elements.topbar?.querySelector('.course-shell-topbar__cluster');
    elements.topbarCenter = elements.topbar?.querySelector('.course-shell-topbar__center');
    elements.topbarMeta = elements.topbar?.querySelector('.course-shell-topbar__cluster--meta');
    elements.progressFill = document.getElementById('progress-fill');
    elements.drawer = document.getElementById('course-shell-drawer');
    elements.drawerToggle = document.getElementById('course-shell-drawer-toggle');
    elements.drawerBackdrop = document.getElementById('course-shell-backdrop');
    elements.announcer = document.getElementById('course-shell-announcer');
    elements.focusToggle = document.getElementById('course-shell-focus-toggle');
    elements.reviewToggle = document.getElementById('course-shell-review-toggle');
    elements.bookmarkToggle = document.getElementById('course-shell-bookmark-toggle');
    elements.notesToggle = document.getElementById('course-shell-notes-toggle');
    elements.notesSheet = document.getElementById('course-shell-notes-sheet');
    elements.notesBackdrop = document.getElementById('course-shell-notes-backdrop');
    elements.notesClose = document.getElementById('course-shell-notes-close');
    elements.notesScopeButtons = Array.from(document.querySelectorAll('[data-notes-scope]'));
    elements.notesContext = document.getElementById('course-shell-notes-context');
    elements.notesTextarea = document.getElementById('course-shell-notes-textarea');
    elements.notesStatus = document.getElementById('course-shell-notes-status');
    elements.notesCount = document.getElementById('course-shell-notes-count');
    elements.notesDelete = document.getElementById('course-shell-notes-delete');
    elements.notesSave = document.getElementById('course-shell-notes-save');
    elements.notesMyNotesLink = document.getElementById('course-shell-notes-library-link');
    elements.progressLabel = document.getElementById('course-shell-progress-label');
    elements.currentLabel = document.getElementById('course-shell-current-label');
    elements.timeLabel = document.getElementById('course-shell-time-label');
    elements.drawerTimeLabel = document.getElementById('course-shell-drawer-time-label');
    elements.drawerStopLabel = document.getElementById('course-shell-drawer-stop-label');
    elements.stage = document.getElementById('course-shell-stage');
    elements.navItems = Array.from(document.querySelectorAll('[data-shell-nav-item]'));
  }

  function optimizeStageImages() {
    const stage = elements.stage || document.getElementById('course-shell-stage');
    if (!stage) {
      return;
    }

    Array.from(stage.querySelectorAll('img')).forEach((img) => {
      if (!img.hasAttribute('decoding')) {
        img.setAttribute('decoding', 'async');
      }

      if (!img.hasAttribute('loading')) {
        const slide = img.closest('.slide');
        const rawIndex = slide ? (slide.getAttribute('data-slide-index') || '') : '';
        const slideIndex = parseInt(rawIndex || '0', 10);
        img.setAttribute('loading', slideIndex === 1 ? 'eager' : 'lazy');
      }
    });
  }

  function init() {
    collectSlides();
    readBookmarkConfig();
    readReviewConfig();
    injectReviewUi();
    readNotesConfig();
    injectNotesUi();
    captureElements();
    optimizeStageImages();
    ensureDrawerNavItems();
    injectDrawerCloseButton();
    if (!state.totalSlides) {
      return;
    }

    const savedFocusPreference = safeStorageGet(FOCUS_STORAGE_KEY) === '1';
    state.focusMode = savedFocusPreference;
    state.drawerOpen = isDesktopLayout() && !state.focusMode;

    bindUi();
    syncShellLayout();

    window.addEventListener('beforeunload', () => {
      saveSlidePositionToServer(state.currentSlide);
    });

    showSlide(resolveInitialSlideFromLocation(), { scroll: false, revealActiveNav: false });
    updateDrawerNav(true);

    if (window.URLSearchParams) {
      const params = new URLSearchParams(window.location.search || '');
      if (params.get('notes') === '1') {
        const requestedScope = (params.get('note_scope') || '').trim().toLowerCase() === 'course' ? 'course' : 'slide';
        openNotesPanel(requestedScope);
      }
    }

    startHeartbeat();

    window.showSlide = showSlide;
    window.nextSlide = nextSlide;
    window.prevSlide = prevSlide;
    window.__EDU_SHELL_SHOW_SLIDE = showSlide;
    window.__EDU_SHELL_NEXT_SLIDE = nextSlide;
    window.__EDU_SHELL_PREV_SLIDE = prevSlide;
    window.__EDU_SHELL_TOGGLE_REVIEW = toggleReviewMode;
    window.__EDU_SHELL_OPEN_NOTES = openNotesPanel;
    window.selectOption = selectOption;
    window.handleCourseCompletion = handleCourseCompletion;
    window.closeAuthorBox = closeAuthorBox;
    window.showCopyrightInfo = showCopyrightInfo;
  }

  var HEARTBEAT_INTERVAL_MS = 600000; // 10 minutes

  function startHeartbeat() {
    function ping() {
      fetch('../../api/heartbeat.php', {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
      }).catch(function () {});
    }
    ping();
    setInterval(ping, HEARTBEAT_INTERVAL_MS);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
