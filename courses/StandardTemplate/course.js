(function () {
  function getMeta(name) {
    return document.querySelector(`meta[name="${name}"]`)?.getAttribute('content') || '';
  }

  const state = {
    currentSlide: 1,
    totalSlides: 0,
    slides: [],
    fallbackQuizAnswers: { 1: 'A', 2: 'B', 3: 'C', 4: 'D', 5: 'A' },
  };

  function updateProgress() {
    const fill = document.getElementById('progress-fill');
    if (!fill || state.totalSlides <= 1) return;
    const progress = ((state.currentSlide - 1) / (state.totalSlides - 1)) * 100;
    fill.style.width = progress + '%';
  }

  function showSlide(n) {
    if (window.EDU_SHELL_COURSE && typeof window.__EDU_SHELL_SHOW_SLIDE === 'function') {
      window.__EDU_SHELL_SHOW_SLIDE(n);
      return;
    }
    if (!state.totalSlides) return;
    if (n < 1) n = 1;
    if (n > state.totalSlides) n = state.totalSlides;

    state.slides.forEach((slide, idx) => {
      slide.classList.toggle('active', idx === n - 1);
    });

    state.currentSlide = n;
    updateProgress();
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  function nextSlide() {
    if (window.EDU_SHELL_COURSE && typeof window.__EDU_SHELL_NEXT_SLIDE === 'function') {
      window.__EDU_SHELL_NEXT_SLIDE();
      return;
    }
    showSlide(state.currentSlide + 1);
  }

  function prevSlide() {
    if (window.EDU_SHELL_COURSE && typeof window.__EDU_SHELL_PREV_SLIDE === 'function') {
      window.__EDU_SHELL_PREV_SLIDE();
      return;
    }
    showSlide(state.currentSlide - 1);
  }

  function getCorrectAnswer(qNum) {
    const container = document.getElementById(`quiz${qNum}-options`);
    return container?.getAttribute('data-correct-answer') || state.fallbackQuizAnswers[qNum] || '';
  }

  function selectOption(qNum, answer, el) {
    const container = document.getElementById(`quiz${qNum}-options`);
    const feedbackDiv = document.getElementById(`quizFeedback${qNum}`);
    const explanationDiv = document.getElementById(`quiz${qNum}-explanation`);
    if (!container) return;

    const correctAnswer = getCorrectAnswer(qNum);
    const options = container.querySelectorAll('.quiz-option');

    options.forEach((opt) => {
      opt.classList.add('disabled');
    });

    el.classList.add('selected');

    const isCorrect = answer === correctAnswer;

    if (feedbackDiv) {
      if (isCorrect) {
        feedbackDiv.innerHTML =
          '<div class="highlight-box success"><h4><i class="fas fa-check-circle"></i> Correct!</h4><p>Good template behavior: correct answers should reinforce the highest-yield point, not random trivia.</p></div>';
      } else {
        feedbackDiv.innerHTML =
          '<div class="highlight-box" style="background-color: #fee; border-left: 4px solid var(--danger);"><h4><i class="fas fa-times-circle"></i> Incorrect</h4><p>The correct answer is highlighted below. Make sure the explanation teaches the learner something clinically useful.</p></div>';
      }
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

    if (explanationDiv) explanationDiv.style.display = 'block';

    if (qNum === 5) {
      const msg = document.getElementById('completion-message');
      if (msg) msg.style.display = 'block';
    }
  }

  function closeAuthorBox() {
    const el = document.getElementById('author-box');
    if (el) el.style.display = 'none';
  }

  function showCopyrightInfo() {
    const authorName = getMeta('course-author') || 'Emergency Medicine Education';
    const year = getMeta('course-year') || new Date().getFullYear();
    alert(`© ${year} ${authorName}\n\nThis is an internal authoring scaffold.\n\nCopy it into a real course directory before publishing.`);
  }

  function handleCourseCompletion() {
    const courseId = parseInt(getMeta('course-id') || '0', 10);
    const csrfToken = getMeta('csrf-token');
    if (!courseId || !csrfToken) {
      alert('Template review finished. Publish from a copied real course directory, not from StandardTemplate.');
      return;
    }
    if (typeof window.markCourseAsCompleted === 'function') {
      window.markCourseAsCompleted(courseId, csrfToken);
    }
  }

  function bindUi() {
    document.addEventListener('keydown', function (e) {
      if (window.EDU_SHELL_COURSE) {
        return;
      }
      if (['INPUT', 'TEXTAREA'].includes(e.target.tagName) || e.target.isContentEditable) return;

      switch (e.key) {
        case 'ArrowRight':
        case 'ArrowDown':
          e.preventDefault();
          nextSlide();
          break;
        case 'ArrowLeft':
        case 'ArrowUp':
          e.preventDefault();
          prevSlide();
          break;
        case 'Home':
          e.preventDefault();
          showSlide(1);
          break;
        case 'End':
          e.preventDefault();
          showSlide(state.totalSlides);
          break;
      }

      if ((e.ctrlKey || e.metaKey) && ['c', 's', 'u'].includes(e.key.toLowerCase())) {
        e.preventDefault();
      }
    });

    if (!window.EDU_SHELL_COURSE) {
      document.querySelectorAll('[data-nav="next"]').forEach((btn) => btn.addEventListener('click', nextSlide));
      document.querySelectorAll('[data-nav="prev"]').forEach((btn) => btn.addEventListener('click', prevSlide));
      document.querySelectorAll('[data-slide-target]').forEach((btn) => {
        btn.addEventListener('click', () => {
          const target = parseInt(btn.getAttribute('data-slide-target') || '1', 10);
          showSlide(target);
        });
      });
    }

    document.querySelectorAll('.js-complete-btn').forEach((btn) => btn.addEventListener('click', handleCourseCompletion));

    document.querySelectorAll('.quiz-option[data-q][data-answer]').forEach((opt) => {
      opt.addEventListener('click', () => {
        const q = parseInt(opt.getAttribute('data-q') || '0', 10);
        const a = opt.getAttribute('data-answer') || '';
        if (!q || !a) return;
        selectOption(q, a, opt);
      });
    });
  }

  function init() {
    document.addEventListener('contextmenu', (e) => e.preventDefault());

    state.slides = Array.from(document.querySelectorAll('.slide'));
    state.totalSlides = state.slides.length;

    bindUi();
    showSlide(1);

    window.showSlide = showSlide;
    window.nextSlide = nextSlide;
    window.prevSlide = prevSlide;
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
