/* ═══════════════════════════════════════════════════════════
   AUDIT & DIAGNOSTICS — main.js
══════════════════════════════════════════════════════════════ */
(function () {
  'use strict';

  /* ════════════════════════════════════════════
     PRELOADER
  ════════════════════════════════════════════ */
  const preloader = document.getElementById('preloader');
  const fill      = document.getElementById('preloaderFill');
  const pctEl     = document.getElementById('preloaderPercent');

  const LOAD_DURATION = 1800;
  const loadStart = performance.now();

  (function tickLoader(now) {
    const p      = Math.min(1, (now - loadStart) / LOAD_DURATION);
    const eased  = 1 - Math.pow(1 - p, 3); // ease-out cubic
    const v      = Math.round(eased * 100);
    fill.style.width    = v + '%';
    pctEl.textContent   = v + '%';
    if (p < 1) {
      requestAnimationFrame(tickLoader);
    } else {
      setTimeout(() => preloader.classList.add('hidden'), 400);
    }
  })(loadStart);


  /* ════════════════════════════════════════════
     HEADER — scroll state
  ════════════════════════════════════════════ */
  const header = document.getElementById('siteHeader');

  function onScroll() {
    header.classList.toggle('scrolled', window.scrollY > 60);
  }

  window.addEventListener('scroll', onScroll, { passive: true });


  /* ════════════════════════════════════════════
     BURGER MENU
  ════════════════════════════════════════════ */
  const burger    = document.getElementById('navBurger');
  const mobileNav = document.getElementById('navMobile');

  burger.addEventListener('click', () => mobileNav.classList.toggle('open'));

  mobileNav.querySelectorAll('a').forEach(a =>
    a.addEventListener('click', () => mobileNav.classList.remove('open'))
  );


  /* ════════════════════════════════════════════
     CONTACT FORM
  ════════════════════════════════════════════ */
  const form       = document.getElementById('contactForm');
  const successBox = document.getElementById('formSuccess');

  if (form) {
    form.addEventListener('submit', e => {
      e.preventDefault();

      let valid = true;
      form.querySelectorAll('[required]').forEach(field => {
        const bad = field.type === 'checkbox' ? !field.checked : !field.value.trim();
        if (bad) {
          valid = false;
          field.style.outline = '2px solid #e74c3c';
          const clear = () => { field.style.outline = ''; };
          field.addEventListener('input',  clear, { once: true });
          field.addEventListener('change', clear, { once: true });
        }
      });

      if (!valid) return;

      const btn = form.querySelector('[type="submit"]');
      btn.textContent = 'Envoi en cours…';
      btn.disabled    = true;

      setTimeout(() => {
        successBox.classList.add('visible');
        form.reset();
        btn.textContent = 'Envoyer ma demande';
        btn.disabled    = false;
        successBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      }, 1200);
    });
  }

})();


/* ════════════════════════════════════════════
   PROCESS SCROLL STORY
════════════════════════════════════════════ */
(function () {
  const processEl = document.getElementById('processStory');
  if (!processEl) return;

  const steps  = Array.from(document.querySelectorAll('.process-story__step'));
  const bgNum  = document.getElementById('processBgNum');
  const fillEl = document.getElementById('processProgressFill');
  const labels = Array.from(document.querySelectorAll('.process-story__progress-labels span'));
  const NUMS   = ['01', '02', '03', '04'];
  let currentStep = -1;

  // Même logique scroll pour desktop ET mobile (sticky conservé sur mobile)
  function updateProcess() {
    const rect       = processEl.getBoundingClientRect();
    const scrollable = processEl.offsetHeight - window.innerHeight;
    if (scrollable <= 0) return;

    const progress = Math.max(0, Math.min(1, -rect.top / scrollable));
    const stepIdx  = Math.min(Math.floor(progress * 4), 3);

    if (fillEl) fillEl.style.height = (progress * 100) + '%';

    if (stepIdx === currentStep) return;
    currentStep = stepIdx;

    if (bgNum) bgNum.textContent = NUMS[stepIdx];
    steps.forEach(function (step, i) { step.classList.toggle('ps--active', i === stepIdx); });
    labels.forEach(function (lbl, i) { lbl.classList.toggle('ps-label-active', i === stepIdx); });
  }

  window.addEventListener('scroll', updateProcess, { passive: true });
  window.addEventListener('resize', updateProcess);
  updateProcess();
})();


/* ════════════════════════════════════════════
   REVIEWS CAROUSEL
════════════════════════════════════════════ */
(function () {
  const track   = document.getElementById('reviewsTrack');
  const prevBtn = document.getElementById('reviewsPrev');
  const nextBtn = document.getElementById('reviewsNext');
  const dots    = document.querySelectorAll('.reviews__dot');
  const cards   = document.querySelectorAll('.review-card');

  if (!track || cards.length === 0) return;

  let current  = 0;
  let autoTimer = null;

  function getVisible() {
    if (window.innerWidth <= 580) return 1;
    if (window.innerWidth <= 900) return 2;
    return 3;
  }

  function maxIndex() {
    return Math.max(0, cards.length - getVisible());
  }

  function goTo(index) {
    current = Math.max(0, Math.min(index, maxIndex()));
    const cardWidth = cards[0].offsetWidth + 24; // gap 1.5rem ≈ 24px
    track.style.transform = `translateX(-${current * cardWidth}px)`;
    dots.forEach((d, i) => d.classList.toggle('reviews__dot--active', i === current));
  }

  function startAuto() {
    autoTimer = setInterval(() => goTo(current >= maxIndex() ? 0 : current + 1), 4000);
  }

  function resetAuto() {
    clearInterval(autoTimer);
    startAuto();
  }

  prevBtn && prevBtn.addEventListener('click', () => { goTo(current - 1); resetAuto(); });
  nextBtn && nextBtn.addEventListener('click', () => { goTo(current + 1); resetAuto(); });

  dots.forEach(dot => dot.addEventListener('click', () => {
    goTo(parseInt(dot.dataset.index, 10));
    resetAuto();
  }));

  // Swipe tactile
  let touchStartX = 0;
  track.addEventListener('touchstart', e => { touchStartX = e.touches[0].clientX; }, { passive: true });
  track.addEventListener('touchend', e => {
    const diff = touchStartX - e.changedTouches[0].clientX;
    if (Math.abs(diff) > 50) { goTo(diff > 0 ? current + 1 : current - 1); resetAuto(); }
  });

  window.addEventListener('resize', () => goTo(current));

  startAuto();
})();


/* ════════════════════════════════════════════
   TYPEFORM MODAL
════════════════════════════════════════════ */
(function () {
  const modal     = document.getElementById('typeformModal');
  const closeBtn  = document.getElementById('typeformModalClose');
  const btnRappel = document.getElementById('btnRappel');
  const btnDevis  = document.getElementById('btnDevis');

  if (!modal) return;

  function openModal() {
    modal.classList.add('open');
    document.body.style.overflow = 'hidden';
  }

  function closeModal() {
    modal.classList.remove('open');
    document.body.style.overflow = '';
  }

  btnRappel && btnRappel.addEventListener('click', openModal);
  btnDevis  && btnDevis.addEventListener('click', openModal);
  closeBtn  && closeBtn.addEventListener('click', closeModal);

  modal.addEventListener('click', e => {
    if (e.target === modal) closeModal();
  });

  document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && modal.classList.contains('open')) closeModal();
  });
})();


/* ════════════════════════════════════════════
   FAQ ACCORDION
════════════════════════════════════════════ */
(function () {
  const accordion = document.getElementById('faqAccordion');
  if (!accordion) return;

  const items = Array.from(accordion.querySelectorAll('.faq__item'));

  items.forEach(function (item) {
    const btn    = item.querySelector('.faq__question');
    const answer = item.querySelector('.faq__answer');

    btn.addEventListener('click', function () {
      const isOpen = btn.getAttribute('aria-expanded') === 'true';

      // Ferme tout
      items.forEach(function (other) {
        const otherBtn    = other.querySelector('.faq__question');
        const otherAnswer = other.querySelector('.faq__answer');
        otherBtn.setAttribute('aria-expanded', 'false');
        otherAnswer.style.maxHeight = null;
      });

      // Ouvre si c'était fermé
      if (!isOpen) {
        btn.setAttribute('aria-expanded', 'true');
        answer.style.maxHeight = answer.scrollHeight + 'px';
      }
    });
  });
})();


/* ════════════════════════════════════════════
   DIAG CAROUSEL (mobile only)
════════════════════════════════════════════ */
(function () {
  const track   = document.getElementById('diagTrack');
  const prevBtn = document.getElementById('diagPrev');
  const nextBtn = document.getElementById('diagNext');
  const dots    = document.querySelectorAll('.diag-dot');
  const cards   = document.querySelectorAll('.diag-card');

  if (!track || cards.length === 0) return;

  // Only activate on mobile; re-check on resize
  let current   = 0;
  let autoTimer = null;
  let active    = false;

  function goTo(index) {
    current = Math.max(0, Math.min(index, cards.length - 1));
    const cardWidth = cards[0].offsetWidth + 24; // gap 1.5rem ≈ 24px
    track.style.transform = `translateX(-${current * cardWidth}px)`;
    dots.forEach((d, i) => d.classList.toggle('diag-dot--active', i === current));
  }

  function startAuto() {
    autoTimer = setInterval(() => goTo(current >= cards.length - 1 ? 0 : current + 1), 4000);
  }

  function resetAuto() {
    clearInterval(autoTimer);
    startAuto();
  }

  function activate() {
    if (active) return;
    active = true;
    goTo(0);
    startAuto();
    prevBtn && prevBtn.addEventListener('click', onPrev);
    nextBtn && nextBtn.addEventListener('click', onNext);
    dots.forEach(dot => dot.addEventListener('click', onDot));
    track.addEventListener('touchstart', onTouchStart, { passive: true });
    track.addEventListener('touchend', onTouchEnd);
  }

  function deactivate() {
    if (!active) return;
    active = false;
    clearInterval(autoTimer);
    track.style.transform = '';
    prevBtn && prevBtn.removeEventListener('click', onPrev);
    nextBtn && nextBtn.removeEventListener('click', onNext);
    dots.forEach(dot => dot.removeEventListener('click', onDot));
    track.removeEventListener('touchstart', onTouchStart);
    track.removeEventListener('touchend', onTouchEnd);
  }

  function onPrev() { goTo(current - 1); resetAuto(); }
  function onNext() { goTo(current + 1); resetAuto(); }
  function onDot() { goTo(parseInt(this.dataset.index, 10)); resetAuto(); }

  let touchStartX = 0;
  function onTouchStart(e) { touchStartX = e.touches[0].clientX; }
  function onTouchEnd(e) {
    const diff = touchStartX - e.changedTouches[0].clientX;
    if (Math.abs(diff) > 50) { goTo(diff > 0 ? current + 1 : current - 1); resetAuto(); }
  }

  function checkBreakpoint() {
    if (window.innerWidth <= 768) {
      activate();
    } else {
      deactivate();
    }
  }

  window.addEventListener('resize', checkBreakpoint);
  checkBreakpoint();
})();
