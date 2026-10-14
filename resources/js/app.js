// PREPTORA Luxury Home Appliances - Interactive Engine
import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    initHeroCarousel();
    initStickyHeader();
    initMobileNav();
    initHeroVideoModal();
    initCategoryTabs();
    initEnquiryModal();
    initFaqAccordion();
    initProductGallery();
});

/**
 * 1. PREPTORA Hero Carousel Engine (Phase 4 Requirement)
 * Exact 3 slides, smooth autoplay, touch swipe, keyboard, dot pagination
 */
function initHeroCarousel() {
    const sliderContainer = document.getElementById('preptora-hero-carousel');
    if (!sliderContainer) return;

    const slides = sliderContainer.querySelectorAll('.hero-slide');
    const dots = sliderContainer.querySelectorAll('.carousel-dot');
    const prevBtn = document.getElementById('carousel-prev');
    const nextBtn = document.getElementById('carousel-next');

    if (!slides.length) return;

    let currentIndex = 0;
    let autoplayTimer = null;
    const autoplayInterval = 5500;
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function goToSlide(index) {
        if (index < 0) {
            currentIndex = slides.length - 1;
        } else if (index >= slides.length) {
            currentIndex = 0;
        } else {
            currentIndex = index;
        }

        slides.forEach((slide, i) => {
            if (i === currentIndex) {
                slide.classList.add('active');
                slide.setAttribute('aria-hidden', 'false');
            } else {
                slide.classList.remove('active');
                slide.setAttribute('aria-hidden', 'true');
            }
        });

        dots.forEach((dot, i) => {
            if (i === currentIndex) {
                dot.className = 'carousel-dot transition-all duration-300 bg-gold w-8 sm:w-10 h-2.5 rounded-full shadow-md';
                dot.setAttribute('aria-current', 'true');
            } else {
                dot.className = 'carousel-dot transition-all duration-300 w-2.5 h-2.5 rounded-full border border-white/60 bg-white/20 hover:bg-white/60';
                dot.removeAttribute('aria-current');
            }
        });
    }

    function nextSlide() {
        goToSlide(currentIndex + 1);
    }

    function prevSlide() {
        goToSlide(currentIndex - 1);
    }

    function startAutoplay() {
        if (prefersReducedMotion) return;
        stopAutoplay();
        autoplayTimer = setInterval(nextSlide, autoplayInterval);
    }

    function stopAutoplay() {
        if (autoplayTimer) {
            clearInterval(autoplayTimer);
            autoplayTimer = null;
        }
    }

    // Controls
    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            nextSlide();
            startAutoplay();
        });
    }

    if (prevBtn) {
        prevBtn.addEventListener('click', () => {
            prevSlide();
            startAutoplay();
        });
    }

    dots.forEach((dot) => {
        dot.addEventListener('click', () => {
            const targetIndex = parseInt(dot.getAttribute('data-slide-to'), 10);
            if (!isNaN(targetIndex)) {
                goToSlide(targetIndex);
                startAutoplay();
            }
        });
    });

    // Pause on Hover
    sliderContainer.addEventListener('mouseenter', stopAutoplay);
    sliderContainer.addEventListener('mouseleave', startAutoplay);
    sliderContainer.addEventListener('focusin', stopAutoplay);
    sliderContainer.addEventListener('focusout', startAutoplay);

    // Keyboard navigation
    sliderContainer.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') {
            prevSlide();
            startAutoplay();
        } else if (e.key === 'ArrowRight') {
            nextSlide();
            startAutoplay();
        }
    });

    // Touch Swipe Support for Mobile
    let touchStartX = 0;
    let touchEndX = 0;

    sliderContainer.addEventListener('touchstart', (e) => {
        touchStartX = e.changedTouches[0].screenX;
        stopAutoplay();
    }, { passive: true });

    sliderContainer.addEventListener('touchend', (e) => {
        touchEndX = e.changedTouches[0].screenX;
        handleSwipe();
        startAutoplay();
    }, { passive: true });

    function handleSwipe() {
        const swipeDistance = touchEndX - touchStartX;
        if (Math.abs(swipeDistance) > 40) {
            if (swipeDistance > 0) {
                prevSlide();
            } else {
                nextSlide();
            }
        }
    }

    // Initialize first slide and start autoplay
    goToSlide(0);
    startAutoplay();
}

/**
 * 2. Sticky Header Elevation on scroll
 * Ensures the entire two-level header unit receives an elevation shadow on scroll
 */
function initStickyHeader() {
    const stickyHeader = document.getElementById('preptora-sticky-header');
    const mainNav = document.getElementById('preptora-main-nav');
    if (!stickyHeader) return;

    const handleScroll = () => {
        if (window.scrollY > 20) {
            stickyHeader.classList.add('shadow-lg');
            if (mainNav) {
                mainNav.classList.add('shadow-sm');
            }
        } else {
            stickyHeader.classList.remove('shadow-lg');
        }
    };

    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();
}

/**
 * 3. Responsive Mobile Menu Drawer
 */
function initMobileNav() {
    const menuBtn = document.getElementById('mobile-menu-toggle');
    const drawer = document.getElementById('mobile-menu-drawer');
    const closeBtn = document.getElementById('mobile-menu-close');
    const backdrop = document.getElementById('mobile-menu-backdrop');

    if (!menuBtn || !drawer) return;

    function openMenu() {
        drawer.classList.remove('translate-x-full');
        if (backdrop) backdrop.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeMenu() {
        drawer.classList.add('translate-x-full');
        if (backdrop) backdrop.classList.add('hidden');
        document.body.style.overflow = '';
    }

    menuBtn.addEventListener('click', openMenu);
    if (closeBtn) closeBtn.addEventListener('click', closeMenu);
    if (backdrop) backdrop.addEventListener('click', closeMenu);

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !drawer.classList.contains('translate-x-full')) {
            closeMenu();
        }
    });

    // Submenu accordion toggles inside mobile drawer
    const submenuToggles = drawer.querySelectorAll('[data-drawer-toggle]');
    submenuToggles.forEach(toggle => {
        toggle.addEventListener('click', (e) => {
            e.preventDefault();
            const targetId = toggle.getAttribute('data-drawer-toggle');
            const targetMenu = document.getElementById(targetId);
            const chevron = toggle.querySelector('.drawer-chevron');
            if (targetMenu) {
                const isHidden = targetMenu.classList.contains('hidden');
                targetMenu.classList.toggle('hidden');
                toggle.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
                if (chevron) {
                    chevron.classList.toggle('rotate-180', isHidden);
                }
            }
        });
    });
}

/**
 * 4. Homepage Category Filter Tabs (Phase 7 Requirement)
 * Working interactive tabs: All Products, Kitchen Chimney, RO Water Purifier
 */
function initCategoryTabs() {
    const tabButtons = document.querySelectorAll('.category-tab-btn, .cat-filter-btn');
    const productItems = document.querySelectorAll('.product-item-card, .featured-product-card');

    if (!tabButtons.length || !productItems.length) return;

    tabButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const targetCat = btn.getAttribute('data-filter') || btn.getAttribute('data-cat-slug');

            tabButtons.forEach(b => {
                b.classList.remove('bg-gold', 'text-navy-deep', 'shadow-md');
                b.classList.add('bg-white', 'text-navy-deep', 'border', 'border-slate-200');
            });

            btn.classList.add('bg-gold', 'text-navy-deep', 'shadow-md');
            btn.classList.remove('bg-white', 'border-slate-200');

            productItems.forEach(item => {
                const itemCat = item.getAttribute('data-category') || item.getAttribute('data-product-cat');
                if (targetCat === 'all' || itemCat === targetCat) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });

            const roEmptyState = document.getElementById('ro-water-purifier-empty-state');
            if (roEmptyState) {
                if (targetCat === 'ro-water-purifier') {
                    roEmptyState.classList.remove('hidden');
                } else {
                    roEmptyState.classList.add('hidden');
                }
            }
        });
    });
}

/**
 * 5. Quick Product Enquiry Modal & AJAX Submission
 */
function initEnquiryModal() {
    const modal = document.getElementById('quick-enquiry-modal');
    if (!modal) return;

    const modalBackdrop = document.getElementById('enquiry-modal-backdrop');
    const closeBtn = document.getElementById('enquiry-modal-close');
    const form = document.getElementById('quick-enquiry-form');
    const feedbackBox = document.getElementById('enquiry-modal-feedback');

    // Trigger buttons
    const triggerButtons = document.querySelectorAll('[data-open-enquiry]');

    function openModal(category = '', model = '', name = '') {
        const catInput = modal.querySelector('#enquiry-input-cat');
        const modelInput = modal.querySelector('#enquiry-input-model');
        const nameInput = modal.querySelector('#enquiry-input-prodname');

        if (catInput && category) catInput.value = category;
        if (modelInput && model) modelInput.value = model;
        if (nameInput && name) nameInput.value = name;

        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
        if (feedbackBox) feedbackBox.classList.add('hidden');
    }

    triggerButtons.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const cat = btn.getAttribute('data-enquiry-cat') || btn.getAttribute('data-product-category') || '';
            const model = btn.getAttribute('data-enquiry-model') || '';
            const name = btn.getAttribute('data-enquiry-name') || btn.getAttribute('data-product-name') || '';
            openModal(cat, model, name);
        });
    });

    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    if (modalBackdrop) modalBackdrop.addEventListener('click', closeModal);

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });

    // Form submission
    if (form) {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn ? submitBtn.innerText : 'Submit';

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerText = 'Submitting...';
            }

            const formData = new FormData(form);

            try {
                const response = await fetch('/enquiry/submit', {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    body: formData
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    if (feedbackBox) {
                        feedbackBox.className = 'p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium mb-4';
                        feedbackBox.innerText = data.message || 'Thank you! Your enquiry has been registered.';
                        feedbackBox.classList.remove('hidden');
                    }
                    form.reset();
                    setTimeout(() => {
                        closeModal();
                    }, 2500);
                } else {
                    throw new Error(data.message || 'Validation error');
                }
            } catch (err) {
                if (feedbackBox) {
                    feedbackBox.className = 'p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium mb-4';
                    feedbackBox.innerText = err.message || 'Something went wrong. Please check your inputs.';
                    feedbackBox.classList.remove('hidden');
                }
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerText = originalText;
                }
            }
        });
    }
}

/**
 * 6. FAQ Accordion Interaction
 */
function initFaqAccordion() {
    const accordions = document.querySelectorAll('.faq-accordion-item, .faq-item');
    accordions.forEach(item => {
        const header = item.querySelector('.faq-question-btn, button');
        const body = item.querySelector('.faq-answer-body, div:last-child');
        const icon = item.querySelector('.faq-icon, span:last-child');

        if (!header || !body) return;

        header.addEventListener('click', () => {
            const isHidden = body.classList.contains('hidden');
            body.classList.toggle('hidden');
            if (icon && (icon.innerText === '+' || icon.innerText === '−')) {
                icon.innerText = isHidden ? '−' : '+';
            }
        });
    });
}

/**
 * 7. Product Detail Image Gallery Switcher
 */
function initProductGallery() {
    const mainImg = document.getElementById('product-main-view-image');
    const thumbnails = document.querySelectorAll('.product-thumb-btn');

    if (!mainImg || !thumbnails.length) return;

    thumbnails.forEach(thumb => {
        thumb.addEventListener('click', () => {
            const targetSrc = thumb.getAttribute('data-image-target');
            if (targetSrc) {
                mainImg.src = targetSrc;
                thumbnails.forEach(t => t.classList.remove('border-gold', 'ring-2', 'ring-gold'));
                thumb.classList.add('border-gold', 'ring-2', 'ring-gold');
            }
        });
    });
}

/**
 * 8. Hero Video Modal Engine
 */
function initHeroVideoModal() {
    const modal = document.getElementById('hero-video-modal');
    if (!modal) return;

    const openBtns = document.querySelectorAll('[data-open-video]');
    const closeBtn = document.getElementById('hero-video-close');
    const backdrop = document.getElementById('hero-video-backdrop');
    const iframe = document.getElementById('hero-video-player');

    function openModal() {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
        if (iframe) {
            const currentSrc = iframe.src;
            iframe.src = currentSrc;
        }
    }

    openBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            openModal();
        });
    });

    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    if (backdrop) backdrop.addEventListener('click', closeModal);

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });
}
