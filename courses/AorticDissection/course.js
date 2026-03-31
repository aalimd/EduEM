(function () {
  function getMeta(name) {
    return document.querySelector(`meta[name="${name}"]`)?.getAttribute('content') || '';
  }

  const state = {
    currentSlide: 1,
    totalSlides: 0,
    slides: [],
    quizAnswers: { 1: 'B', 2: 'C', 3: 'B', 4: 'B', 5: 'C' },
  };

  function updateProgress() {
    const fill = document.getElementById('progress-fill');
    if (!fill || state.totalSlides <= 1) return;
    const progress = ((state.currentSlide - 1) / (state.totalSlides - 1)) * 100;
    fill.style.width = progress + '%';
  }

  function showSlide(n) {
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
    showSlide(state.currentSlide + 1);
  }

  function prevSlide() {
    showSlide(state.currentSlide - 1);
  }

  function selectOption(qNum, answer, el) {
    const container = document.getElementById(`quiz${qNum}-options`);
    const feedbackDiv = document.getElementById(`quizFeedback${qNum}`);
    const explanationDiv = document.getElementById(`quiz${qNum}-explanation`);
    if (!container) return;

    const options = container.querySelectorAll('.quiz-option');

    options.forEach((opt) => {
      opt.classList.add('disabled');
    });

    el.classList.add('selected');

    const isCorrect = answer === state.quizAnswers[qNum];

    if (feedbackDiv) {
      if (isCorrect) {
        feedbackDiv.innerHTML =
          '<div class="highlight-box success"><h4><i class="fas fa-check-circle"></i> Correct!</h4><p>Well done! Your answer is correct.</p></div>';
      } else {
        feedbackDiv.innerHTML =
          '<div class="highlight-box" style="background-color: #fee; border-left: 4px solid var(--danger);"><h4><i class="fas fa-times-circle"></i> Incorrect</h4><p>That\\\'s not the correct answer. The correct answer is highlighted below.</p></div>';
      }
      feedbackDiv.style.display = 'block';
    }

    if (isCorrect) {
      el.classList.add('correct');
      // Add a pop animation to the selected option
      el.style.transform = 'scale(1.05)';
      setTimeout(() => el.style.transform = '', 300);
    } else {
      el.classList.add('incorrect');
      options.forEach((opt) => {
        if (opt.getAttribute('data-answer') === state.quizAnswers[qNum]) {
          opt.classList.add('correct');
        }
      });
      // Shake animation for incorrect
      el.style.animation = 'wiggle 0.5s ease';
      setTimeout(() => el.style.animation = '', 500);
    }

    if (explanationDiv) {
      explanationDiv.style.display = 'block';
      explanationDiv.classList.add('animate-fade-in-up');
    }

    if (qNum === 5 && isCorrect) {
      const msg = document.getElementById('completion-message');
      if (msg) {
        msg.style.display = 'block';
        msg.classList.add('animate-bounce');
        triggerConfetti();
      }
    } else if (qNum === 5) {
      const msg = document.getElementById('completion-message');
      if (msg) {
        msg.style.display = 'block';
        msg.classList.add('animate-fade-in');
      }
    }
  }

  function triggerConfetti() {
    const colors = ['#6366f1', '#0ea5e9', '#f43f5e', '#10b981', '#f59e0b'];
    for (let i = 0; i < 50; i++) {
      const confetti = document.createElement('div');
      confetti.classList.add('confetti-particle');
      confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
      confetti.style.left = Math.random() * 100 + 'vw';
      confetti.style.top = '-10px';

      // Randomize animation duration and delay
      const duration = Math.random() * 3 + 2;
      const delay = Math.random() * 2;

      confetti.style.animation = `fall ${duration}s ease-in ${delay}s forwards`;
      document.body.appendChild(confetti);

      // Cleanup
      setTimeout(() => {
        confetti.remove();
      }, (duration + delay) * 1000);
    }
  }

  function closeAuthorBox() {
    const el = document.getElementById('author-box');
    if (el) el.style.display = 'none';
  }

  function showCopyrightInfo() {
    const authorName = getMeta('course-author') || 'Emergency Medicine Education';
    const year = getMeta('course-year') || new Date().getFullYear();
    alert(`© ${year} ${authorName}\n\nAll content is for educational purposes only and is not intended as medical advice.\n\nReferences and guidelines cited are current as of ${year}.`);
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

  function bindUi() {
    document.addEventListener('keydown', function (e) {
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

    document.querySelectorAll('[data-nav="next"]').forEach((btn) => btn.addEventListener('click', nextSlide));
    document.querySelectorAll('[data-nav="prev"]').forEach((btn) => btn.addEventListener('click', prevSlide));
    document.querySelectorAll('[data-slide-target]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const target = parseInt(btn.getAttribute('data-slide-target') || '1', 10);
        showSlide(target);
      });
    });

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

