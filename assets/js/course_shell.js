(function () {
  const FOCUS_STORAGE_KEY = 'edu_em_course_shell_focus_mode';
  const DESKTOP_DRAWER_QUERY = '(min-width: 1200px)';
  const REDUCED_MOTION_QUERY = '(prefers-reduced-motion: reduce)';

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

  function clamp(value, min, max) {
    return Math.min(Math.max(value, min), max);
  }

  const state = {
    currentSlide: 1,
    totalSlides: 0,
    slides: [],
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
    progressFill: null,
    drawer: null,
    drawerToggle: null,
    drawerBackdrop: null,
    announcer: null,
    focusToggle: null,
    bookmarkToggle: null,
    progressLabel: null,
    currentLabel: null,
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

  function updateProgress() {
    if (!elements.progressFill || state.totalSlides < 1) {
      return;
    }

    const progress = state.totalSlides === 1
      ? 100
      : ((state.currentSlide - 1) / (state.totalSlides - 1)) * 100;

    elements.progressFill.style.width = progress + '%';
  }

  function updateTopbarState() {
    const slide = getSlideObject(state.currentSlide);
    if (!slide) {
      return;
    }

    if (elements.currentLabel) {
      elements.currentLabel.textContent = slide.navLabel || `Slide ${state.currentSlide}`;
    }

    if (elements.progressLabel) {
      elements.progressLabel.textContent = `${state.currentSlide} / ${state.totalSlides}`;
    }
  }

  function announceSlide(slide) {
    if (!elements.announcer || !slide) {
      return;
    }

    const kind = slide.kind ? `${slide.kind}. ` : '';
    elements.announcer.textContent = `Slide ${state.currentSlide} of ${state.totalSlides}. ${kind}${slide.navLabel || `Slide ${state.currentSlide}`}`;
  }

  function updateDrawerNav(shouldRevealActiveItem) {
    const slide = getSlideObject(state.currentSlide);
    if (!slide) {
      return;
    }

    elements.navItems.forEach((item) => {
      const itemTarget = parseInt(item.getAttribute('data-slide-target') || '0', 10);
      const isActive = itemTarget === state.currentSlide;
      item.classList.toggle('is-active', isActive);
      item.setAttribute('aria-current', isActive ? 'true' : 'false');

      if (isActive && shouldRevealActiveItem !== false) {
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

    updateFocusButton();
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
    if (!window.URLSearchParams) {
      return 1;
    }

    const params = new URLSearchParams(window.location.search || '');
    const requestedSlide = (params.get('slide') || '').trim();
    if (!requestedSlide) {
      return 1;
    }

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
      window.alert('Bookmark info is missing. Please refresh the page and try again.');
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
      window.alert(error.message || 'Could not update bookmark.');
    } finally {
      state.bookmarks.pending = false;
      state.bookmarks.pendingAction = 'save';
      updateBookmarkButton();
    }
  }

  function showSlide(n, options) {
    if (!state.totalSlides) {
      return;
    }

    const shouldScroll = !(options && options.scroll === false);
    const revealActiveNav = !(options && options.revealActiveNav === false);
    const nextSlide = clamp(n, 1, state.totalSlides);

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

    const activeSlide = getSlideObject(nextSlide);
    if (activeSlide) {
      announceSlide(activeSlide);
      emitSlideChange(activeSlide);
    }

    updateBookmarkButton();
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
    showSlide(state.currentSlide + 1);
  }

  function prevSlide() {
    showSlide(state.currentSlide - 1);
  }

  function getCorrectAnswer(qNum) {
    const container = document.getElementById(`quiz${qNum}-options`);
    return container?.getAttribute('data-correct-answer') || '';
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

    container.setAttribute('data-answered', '1');
    options.forEach((opt) => {
      opt.classList.add('disabled');
      opt.setAttribute('aria-disabled', 'true');
      opt.setAttribute('aria-pressed', 'false');
    });

    el.classList.add('selected');
    el.setAttribute('aria-pressed', 'true');

    const isCorrect = answer === correctAnswer;

    if (feedbackDiv) {
      feedbackDiv.innerHTML = isCorrect
        ? '<div class="highlight-box success"><h4><i class="fas fa-check-circle"></i> Correct!</h4><p>Well done. That answer matches the safest course principle from this module.</p></div>'
        : '<div class="highlight-box danger"><h4><i class="fas fa-times-circle"></i> Incorrect</h4><p>The correct answer is highlighted below. Review the explanation before moving on.</p></div>';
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

    if (explanationDiv) {
      explanationDiv.style.display = 'block';
    }

    const isFinalQuestion = !document.getElementById(`quiz${qNum + 1}-options`);
    if (isFinalQuestion) {
      const message = document.getElementById('completion-message');
      if (message) {
        message.style.display = 'block';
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
    alert(`© ${year} ${authorName}\n\nAll content is for educational purposes only and is not intended as individual medical advice.`);
  }

  function handleCourseCompletion() {
    const courseId = parseInt(getMeta('course-id') || '0', 10);
    const csrfToken = getMeta('csrf-token');
    if (!courseId || !csrfToken) {
      alert('Missing course info. Please refresh the page.');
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
      'a, button, input, textarea, select, option, label, summary, details, [contenteditable], .quiz-option, .nav-buttons, .course-shell-topbar, .course-shell-drawer, table, iframe, video, audio'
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

      if (Math.abs(deltaX) < 72 || Math.abs(deltaX) < Math.abs(deltaY) * 1.25) {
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
          showSlide(1);
          break;
        case 'End':
          event.preventDefault();
          showSlide(state.totalSlides);
          break;
      }

      if ((event.ctrlKey || event.metaKey) && ['c', 's', 'u'].includes(event.key.toLowerCase())) {
        event.preventDefault();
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

    if (elements.bookmarkToggle) {
      elements.bookmarkToggle.addEventListener('click', () => {
        handleBookmarkToggle();
      });
    }

    if (state.desktopMedia) {
      const handleViewportChange = () => {
        applyResponsiveDrawerDefaults();
      };

      if (typeof state.desktopMedia.addEventListener === 'function') {
        state.desktopMedia.addEventListener('change', handleViewportChange);
      } else if (typeof state.desktopMedia.addListener === 'function') {
        state.desktopMedia.addListener(handleViewportChange);
      }
    }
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
    elements.progressFill = document.getElementById('progress-fill');
    elements.drawer = document.getElementById('course-shell-drawer');
    elements.drawerToggle = document.getElementById('course-shell-drawer-toggle');
    elements.drawerBackdrop = document.getElementById('course-shell-backdrop');
    elements.announcer = document.getElementById('course-shell-announcer');
    elements.focusToggle = document.getElementById('course-shell-focus-toggle');
    elements.bookmarkToggle = document.getElementById('course-shell-bookmark-toggle');
    elements.progressLabel = document.getElementById('course-shell-progress-label');
    elements.currentLabel = document.getElementById('course-shell-current-label');
    elements.stage = document.getElementById('course-shell-stage');
    elements.navItems = Array.from(document.querySelectorAll('[data-shell-nav-item]'));
  }

  function init() {
    document.addEventListener('contextmenu', (event) => event.preventDefault());

    captureElements();
    collectSlides();
    ensureDrawerNavItems();
    readBookmarkConfig();
    if (!state.totalSlides) {
      return;
    }

    const savedFocusPreference = safeStorageGet(FOCUS_STORAGE_KEY) === '1';
    state.focusMode = savedFocusPreference;
    state.drawerOpen = isDesktopLayout() && !state.focusMode;

    bindUi();
    bindLegacySlideObserver();
    syncShellLayout();
    showSlide(resolveInitialSlideFromLocation(), { scroll: false, revealActiveNav: false });
    updateDrawerNav(true);

    window.showSlide = showSlide;
    window.nextSlide = nextSlide;
    window.prevSlide = prevSlide;
    window.__EDU_SHELL_SHOW_SLIDE = showSlide;
    window.__EDU_SHELL_NEXT_SLIDE = nextSlide;
    window.__EDU_SHELL_PREV_SLIDE = prevSlide;
    window.selectOption = selectOption;
    window.handleCourseCompletion = handleCourseCompletion;
    window.closeAuthorBox = closeAuthorBox;
    window.showCopyrightInfo = showCopyrightInfo;
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
