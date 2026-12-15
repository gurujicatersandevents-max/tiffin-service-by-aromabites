(function () {
  'use strict';

  const MEAL_COMBOS = {
    Breakfast: ['Breakfast', 'Breakfast + Lunch', 'Breakfast + Dinner', 'Breakfast + Lunch + Dinner'],
    Lunch: ['Lunch', 'Breakfast + Lunch', 'Lunch + Dinner', 'Breakfast + Lunch + Dinner'],
    Dinner: ['Dinner', 'Breakfast + Dinner', 'Lunch + Dinner', 'Breakfast + Lunch + Dinner'],
  };

  let currentMealSlot = 'Breakfast';

  /* =========================================================
   * 1. Preloader
   * ======================================================= */
  function initPreloader() {
    const preloader = document.getElementById('aroma-preloader');
    if (!preloader) return;

    const bar = document.getElementById('preloader-bar');
    const pct = document.getElementById('preloader-pct');

    // Skip animation immediately if returning with flash/validation feedback
    if (preloader.dataset.skip === 'true') {
      preloader.classList.add('hidden');
      return;
    }

    let progress = 10;
    const step = () => {
      progress = Math.min(100, progress + Math.floor(Math.random() * 18) + 12);
      if (bar) bar.style.width = progress + '%';
      if (pct) pct.textContent = progress + '%';

      if (progress >= 100) {
        setTimeout(() => {
          preloader.style.opacity = '0';
          setTimeout(() => preloader.classList.add('hidden'), 350);
        }, 180);
      } else {
        setTimeout(step, 140);
      }
    };

    window.addEventListener('load', () => {
      progress = 100;
      if (bar) bar.style.width = '100%';
      if (pct) pct.textContent = '100%';
      setTimeout(() => {
        preloader.style.opacity = '0';
        setTimeout(() => preloader.classList.add('hidden'), 350);
      }, 220);
    });

    setTimeout(step, 120);
  }

  /* =========================================================
   * 2. Sticky Header & Mobile Menu
   * ======================================================= */
  function initHeader() {
    const header = document.getElementById('site-header');
    if (header) {
      const alwaysSolid = header.dataset.solid === 'true';
      const updateScroll = () => {
        if (alwaysSolid || window.scrollY > 20) {
          header.classList.remove('bg-transparent', 'border-transparent');
          header.classList.add('bg-[#FFF9EB]/95', 'backdrop-blur-md', 'border-[#F0E5CF]', 'shadow-sm');
        } else {
          header.classList.add('bg-transparent', 'border-transparent');
          header.classList.remove('bg-[#FFF9EB]/95', 'backdrop-blur-md', 'border-[#F0E5CF]', 'shadow-sm');
        }
      };
      updateScroll();
      window.addEventListener('scroll', updateScroll, { passive: true });
    }

    const toggleBtn = document.getElementById('mobile-menu-toggle');
    const drawer = document.getElementById('mobile-drawer');
    const iconOpen = document.getElementById('mobile-icon-open');
    const iconClose = document.getElementById('mobile-icon-close');

    if (toggleBtn && drawer) {
      const setOpen = (open) => {
        drawer.classList.toggle('hidden', !open);
        if (iconOpen) iconOpen.classList.toggle('hidden', open);
        if (iconClose) iconClose.classList.toggle('hidden', !open);
        toggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (header && header.dataset.solid !== 'true') {
          if (open || window.scrollY > 20) {
            header.classList.remove('bg-transparent', 'border-transparent');
            header.classList.add('bg-[#FFF9EB]/95', 'backdrop-blur-md', 'border-[#F0E5CF]', 'shadow-sm');
          } else {
            header.classList.add('bg-transparent', 'border-transparent');
            header.classList.remove('bg-[#FFF9EB]/95', 'backdrop-blur-md', 'border-[#F0E5CF]', 'shadow-sm');
          }
        }
      };

      toggleBtn.addEventListener('click', () => {
        const isCurrentlyHidden = drawer.classList.contains('hidden');
        setOpen(isCurrentlyHidden);
      });

      drawer.querySelectorAll('a, button').forEach((el) => {
        el.addEventListener('click', () => setOpen(false));
      });
    }
  }

  /* =========================================================
   * 3. Personal Plan Modal & Dynamic Combo Dropdown
   * ======================================================= */
  function populateComboOptions(slot, preferredCombo) {
    const comboSelect = document.getElementById('plan-combo-select');
    if (!comboSelect) return;

    const options = MEAL_COMBOS[slot] || MEAL_COMBOS.Breakfast;
    comboSelect.innerHTML = '';

    options.forEach((opt) => {
      const el = document.createElement('option');
      el.value = opt;
      el.textContent = opt;
      comboSelect.appendChild(el);
    });

    if (preferredCombo && options.includes(preferredCombo)) {
      comboSelect.value = preferredCombo;
    } else {
      comboSelect.value = options[0];
    }
  }

  window.openPlanModal = function (planName, explicitSlot) {
    const modal = document.getElementById('plan-modal');
    if (!modal) {
      window.location.href = '/#pricing';
      return;
    }

    const slotSelect = document.getElementById('plan-package-select');
    const categorySelect = document.getElementById('plan-category-select');
    const tastingInput = document.getElementById('plan-tasting-slot');
    let targetSlot = explicitSlot || currentMealSlot || 'Breakfast';

    if (planName) {
      const lower = planName.toLowerCase();
      if (lower.includes('lunch')) targetSlot = 'Lunch';
      else if (lower.includes('dinner')) targetSlot = 'Dinner';
      else if (lower.includes('breakfast')) targetSlot = 'Breakfast';

      if (categorySelect) {
        if (lower.includes('classic')) categorySelect.value = 'Economy';
        else if (lower.includes('balanced')) categorySelect.value = 'Premium';
        else if (lower.includes('premium') || lower.includes('luxury') || lower.includes('platinum')) categorySelect.value = 'Luxury';
      }
    }

    if (slotSelect) {
      slotSelect.value = targetSlot;
    }
    if (tastingInput) {
      tastingInput.value = targetSlot + ' - Slot';
    }

    populateComboOptions(targetSlot, targetSlot);

    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.classList.add('overflow-hidden');
  };

  window.closePlanModal = function () {
    const modal = document.getElementById('plan-modal');
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.classList.remove('overflow-hidden');
  };

  function initPlanModal() {
    const modal = document.getElementById('plan-modal');
    if (!modal) return;

    const slotSelect = document.getElementById('plan-package-select');
    if (slotSelect) {
      const initialSlot = slotSelect.value || 'Breakfast';
      const initialCombo = slotSelect.dataset.oldCombo || '';
      populateComboOptions(initialSlot, initialCombo);

      slotSelect.addEventListener('change', (e) => {
        populateComboOptions(e.target.value, '');
      });
    }

    // Re-open automatically if Laravel validation returned errors
    if (modal.dataset.autoOpen === 'true') {
      modal.classList.remove('hidden');
      modal.classList.add('flex');
      document.body.classList.add('overflow-hidden');
    }

    modal.addEventListener('click', (e) => {
      if (e.target === modal) window.closePlanModal();
    });

    document.querySelectorAll('[data-open-plan]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const combo = btn.getAttribute('data-plan-combo') || '';
        const slot = btn.getAttribute('data-plan-slot') || '';
        window.openPlanModal(combo, slot);
      });
    });

    document.querySelectorAll('[data-close-plan]').forEach((btn) => {
      btn.addEventListener('click', () => window.closePlanModal());
    });
  }

  /* =========================================================
   * 4. Video Modal & Hover Video Cards
   * ======================================================= */
  window.openVideoModal = function (videoUrl) {
    const modal = document.getElementById('video-modal');
    const player = document.getElementById('modal-video-player');
    if (!modal || !player) return;

    if (videoUrl) {
      player.src = videoUrl;
    }

    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.classList.add('overflow-hidden');
    player.play().catch(() => {});
  };

  window.closeVideoModal = function () {
    const modal = document.getElementById('video-modal');
    const player = document.getElementById('modal-video-player');
    if (!modal) return;

    if (player) {
      player.pause();
      player.currentTime = 0;
    }
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.classList.remove('overflow-hidden');
  };

  function initVideoModal() {
    const modal = document.getElementById('video-modal');
    if (modal) {
      modal.addEventListener('click', (e) => {
        if (e.target === modal) window.closeVideoModal();
      });
    }

    document.querySelectorAll('[data-open-video]').forEach((el) => {
      el.addEventListener('click', () => {
        const src = el.getAttribute('data-video-src') || '';
        window.openVideoModal(src);
      });
    });

    document.querySelectorAll('[data-close-video]').forEach((btn) => {
      btn.addEventListener('click', () => window.closeVideoModal());
    });

    // Hover to preview videos in Testimonials
    document.querySelectorAll('[data-video-card]').forEach((card) => {
      const video = card.querySelector('video');
      if (!video) return;

      card.addEventListener('mouseenter', () => {
        video.play().catch(() => {});
      });
      card.addEventListener('mouseleave', () => {
        video.pause();
        video.currentTime = 0;
      });
    });
  }

  /* =========================================================
   * 5. Meal Plans Tabs (Breakfast / Lunch / Dinner)
   * ======================================================= */
  function initMealPlanTabs() {
    const tabButtons = document.querySelectorAll('[data-meal-tab]');
    const panels = document.querySelectorAll('[data-meal-grid]');
    if (!tabButtons.length || !panels.length) return;

    const activateSlot = (slot) => {
      currentMealSlot = slot;
      tabButtons.forEach((btn) => {
        const isSelected = btn.getAttribute('data-meal-tab') === slot;
        btn.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
        if (isSelected) {
          btn.classList.add('bg-[#E87524]', 'text-white', 'shadow-md', 'scale-100');
          btn.classList.remove('text-[#806F5C]', 'hover:text-[#402000]', 'hover:bg-white/60');
        } else {
          btn.classList.remove('bg-[#E87524]', 'text-white', 'shadow-md', 'scale-100');
          btn.classList.add('text-[#806F5C]', 'hover:text-[#402000]', 'hover:bg-white/60');
        }
      });

      panels.forEach((panel) => {
        const matches = panel.getAttribute('data-meal-grid') === slot;
        panel.classList.toggle('hidden', !matches);
      });
    };

    tabButtons.forEach((btn) => {
      btn.addEventListener('click', () => {
        activateSlot(btn.getAttribute('data-meal-tab'));
      });
    });
  }

  /* =========================================================
   * 6. Customer Reviews (Video Pages + Written Auto-Carousel)
   * ======================================================= */
  function initReviews() {
    // Video testimonial pages
    const videoPages = document.querySelectorAll('[data-video-page]');
    const prevVidBtn = document.getElementById('video-prev-btn');
    const nextVidBtn = document.getElementById('video-next-btn');
    let currentVideoPage = 0;

    if (videoPages.length > 1) {
      const showVideoPage = (idx) => {
        currentVideoPage = (idx + videoPages.length) % videoPages.length;
        videoPages.forEach((page, i) => {
          page.classList.toggle('hidden', i !== currentVideoPage);
        });
      };

      if (prevVidBtn) prevVidBtn.addEventListener('click', () => showVideoPage(currentVideoPage - 1));
      if (nextVidBtn) nextVidBtn.addEventListener('click', () => showVideoPage(currentVideoPage + 1));
    }

    // Written testimonials carousel
    const slides = document.querySelectorAll('[data-review-slide]');
    const dots = document.querySelectorAll('[data-review-dot]');
    const prevBtn = document.getElementById('review-prev-btn');
    const nextBtn = document.getElementById('review-next-btn');
    const container = document.getElementById('review-carousel-box');

    if (slides.length <= 1) return;

    let activeSlide = 0;
    let isPaused = false;

    const showSlide = (idx) => {
      activeSlide = (idx + slides.length) % slides.length;
      slides.forEach((s, i) => {
        if (i === activeSlide) {
          s.classList.remove('hidden');
          s.classList.add('animate-fadeIn');
        } else {
          s.classList.add('hidden');
          s.classList.remove('animate-fadeIn');
        }
      });
      dots.forEach((d, i) => {
        if (i === activeSlide) {
          d.classList.add('w-6', 'bg-[#E87524]');
          d.classList.remove('w-2', 'bg-[#F0E5CF]');
        } else {
          d.classList.remove('w-6', 'bg-[#E87524]');
          d.classList.add('w-2', 'bg-[#F0E5CF]');
        }
      });
    };

    if (prevBtn) prevBtn.addEventListener('click', () => showSlide(activeSlide - 1));
    if (nextBtn) nextBtn.addEventListener('click', () => showSlide(activeSlide + 1));
    dots.forEach((d, i) => d.addEventListener('click', () => showSlide(i)));

    if (container) {
      container.addEventListener('mouseenter', () => { isPaused = true; });
      container.addEventListener('mouseleave', () => { isPaused = false; });
    }

    setInterval(() => {
      if (!isPaused) {
        showSlide(activeSlide + 1);
      }
    }, 4000);
  }

  /* =========================================================
   * 7. FAQs Single-Open Accordion + View More Toggle
   * ======================================================= */
  function initFaqs() {
    const items = document.querySelectorAll('[data-faq-item]');
    if (!items.length) return;

    const setOpenState = (item, open) => {
      const btn = item.querySelector('[data-faq-btn]');
      const ans = item.querySelector('[data-faq-answer]');
      const iconWrap = item.querySelector('[data-faq-icon-wrap]');
      const plusIcon = item.querySelector('[data-faq-plus]');
      const minusIcon = item.querySelector('[data-faq-minus]');

      if (btn) btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (ans) ans.classList.toggle('hidden', !open);

      if (open) {
        item.classList.add('border-[#E87524]/60', 'shadow-md');
        item.classList.remove('border-[#F0E5CF]', 'shadow-2xs');
        if (iconWrap) {
          iconWrap.classList.add('bg-[#E87524]', 'text-white');
          iconWrap.classList.remove('bg-[#FFF9EB]', 'text-[#402000]');
        }
      } else {
        item.classList.remove('border-[#E87524]/60', 'shadow-md');
        item.classList.add('border-[#F0E5CF]', 'shadow-2xs');
        if (iconWrap) {
          iconWrap.classList.remove('bg-[#E87524]', 'text-white');
          iconWrap.classList.add('bg-[#FFF9EB]', 'text-[#402000]');
        }
      }

      if (plusIcon) plusIcon.classList.toggle('hidden', open);
      if (minusIcon) minusIcon.classList.toggle('hidden', !open);
    };

    items.forEach((item) => {
      const btn = item.querySelector('[data-faq-btn]');
      if (!btn) return;
      btn.addEventListener('click', () => {
        const isCurrentlyOpen = btn.getAttribute('aria-expanded') === 'true';
        items.forEach((other) => setOpenState(other, false));
        if (!isCurrentlyOpen) {
          setOpenState(item, true);
        }
      });
    });

    // View More / View Less FAQ toggle
    const toggleAllBtn = document.getElementById('faq-toggle-all');
    if (toggleAllBtn) {
      let expanded = false;
      const label = toggleAllBtn.querySelector('[data-faq-toggle-label]');
      const downIcon = toggleAllBtn.querySelector('[data-faq-chevron-down]');
      const upIcon = toggleAllBtn.querySelector('[data-faq-chevron-up]');

      toggleAllBtn.addEventListener('click', () => {
        expanded = !expanded;
        document.querySelectorAll('[data-faq-extra]').forEach((el) => {
          el.classList.toggle('hidden', !expanded);
        });
        if (label) label.textContent = expanded ? 'View Less Questions' : 'View More Questions';
        if (downIcon) downIcon.classList.toggle('hidden', expanded);
        if (upIcon) upIcon.classList.toggle('hidden', !expanded);
      });
    }
  }

  /* =========================================================
   * 8. Global ESC Shortcut for Modals
   * ======================================================= */
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      window.closePlanModal();
      window.closeVideoModal();
    }
  });

  document.addEventListener('DOMContentLoaded', () => {
    initPreloader();
    initHeader();
    initPlanModal();
    initVideoModal();
    initMealPlanTabs();
    initReviews();
    initFaqs();
  });
})();
