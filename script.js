document.addEventListener('DOMContentLoaded', () => {
    /* ==========================================================================
       1. STICKY NAVBAR & SCROLL STATE
       ========================================================================== */
    const navbar = document.querySelector('.navbar');
    const handleScroll = () => {
        if (!navbar) return;
        if (window.scrollY > 30) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    };
    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();

    /* ==========================================================================
       2. MOBILE SLIDE-OUT NAVIGATION DRAWER
       ========================================================================== */
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');
    const navOverlay = document.getElementById('navOverlay');

    const closeMobileMenu = () => {
        if (!navToggle || !navMenu) return;
        navMenu.classList.remove('active');
        if (navOverlay) navOverlay.classList.remove('active');
        navToggle.setAttribute('aria-expanded', 'false');
        const icon = navToggle.querySelector('i');
        if (icon) {
            icon.classList.remove('fa-xmark');
            icon.classList.add('fa-bars');
        }
    };

    const toggleMobileMenu = () => {
        if (!navToggle || !navMenu) return;
        const isOpen = navMenu.classList.toggle('active');
        if (navOverlay) navOverlay.classList.toggle('active', isOpen);
        navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        const icon = navToggle.querySelector('i');
        if (icon) {
            icon.classList.toggle('fa-bars', !isOpen);
            icon.classList.toggle('fa-xmark', isOpen);
        }
    };

    if (navToggle && navMenu) {
        navToggle.addEventListener('click', toggleMobileMenu);
        if (navOverlay) {
            navOverlay.addEventListener('click', closeMobileMenu);
        }
        navMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', closeMobileMenu);
        });
    }

    /* ==========================================================================
       3. HERO AMBIENT CURSOR GLOW (DESKTOP ONLY)
       ========================================================================== */
    const heroSection = document.getElementById('hero');
    const heroGlow = document.getElementById('heroGlow');
    const isCoarsePointer = window.matchMedia('(pointer: coarse)').matches;

    if (heroSection && heroGlow && !isCoarsePointer) {
        heroSection.addEventListener('mousemove', (e) => {
            const rect = heroSection.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            heroGlow.style.opacity = '1';
            heroGlow.style.left = `${x}px`;
            heroGlow.style.top = `${y}px`;
        });

        heroSection.addEventListener('mouseleave', () => {
            heroGlow.style.opacity = '0';
        });
    }

    /* ==========================================================================
       4. INTERACTIVE HERO PHONE SCREEN SWITCHER (TAP PILLS OR SWIPE PHONE)
       ========================================================================== */
    const heroPhoneScreen = document.getElementById('heroPhoneScreen');
    const screenPills = Array.from(document.querySelectorAll('.screen-pill'));

    const activateScreenPill = (pill) => {
        if (!heroPhoneScreen || !pill) return;
        const newSrc = pill.getAttribute('data-screen');
        const newAlt = pill.getAttribute('data-alt') || 'Tursyn Movies App Preview';
        if (!newSrc || heroPhoneScreen.getAttribute('src') === newSrc) return;

        screenPills.forEach((btn) => {
            const isTarget = btn === pill;
            btn.classList.toggle('active', isTarget);
            btn.setAttribute('aria-pressed', isTarget ? 'true' : 'false');
        });

        heroPhoneScreen.style.opacity = '0.25';
        heroPhoneScreen.style.transform = 'scale(0.98)';

        setTimeout(() => {
            heroPhoneScreen.setAttribute('src', newSrc);
            heroPhoneScreen.setAttribute('alt', newAlt);
            heroPhoneScreen.style.opacity = '1';
            heroPhoneScreen.style.transform = 'scale(1)';
        }, 160);
    };

    if (heroPhoneScreen && screenPills.length > 0) {
        screenPills.forEach((pill) => {
            pill.addEventListener('click', () => activateScreenPill(pill));
        });

        // Allow mobile users to swipe left/right directly on the phone mockup
        let touchStartX = 0;
        heroPhoneScreen.addEventListener('touchstart', (e) => {
            if (e.changedTouches && e.changedTouches[0]) {
                touchStartX = e.changedTouches[0].screenX;
            }
        }, { passive: true });

        heroPhoneScreen.addEventListener('touchend', (e) => {
            if (!e.changedTouches || !e.changedTouches[0]) return;
            const touchEndX = e.changedTouches[0].screenX;
            const deltaX = touchEndX - touchStartX;
            if (Math.abs(deltaX) < 40) return;

            const currentIndex = screenPills.findIndex((p) => p.classList.contains('active'));
            if (currentIndex === -1) return;

            const nextIndex = deltaX < 0
                ? (currentIndex + 1) % screenPills.length
                : (currentIndex - 1 + screenPills.length) % screenPills.length;

            activateScreenPill(screenPills[nextIndex]);
        }, { passive: true });
    }

    /* ==========================================================================
       5. INTERACTIVE TAP-TO-COMPLETE SETUP CHECKLIST (SAVED IN LOCALSTORAGE)
       ========================================================================== */
    const STORAGE_KEY = 'tm_setup_steps_v1';
    const timelineItems = Array.from(document.querySelectorAll('#interactiveTimeline .timeline-item'));
    const progressText = document.getElementById('setupProgressText');
    const progressFill = document.getElementById('setupProgressFill');
    const resetStepsBtn = document.getElementById('resetStepsBtn');

    const loadSavedSteps = () => {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            const parsed = raw ? JSON.parse(raw) : [];
            return Array.isArray(parsed) ? parsed : [];
        } catch {
            return [];
        }
    };

    const saveSteps = (completedSteps) => {
        try {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(completedSteps));
        } catch {
            // Ignore storage errors in private browsing mode
        }
    };

    const updateChecklistUI = () => {
        if (timelineItems.length === 0) return;
        const completedCount = timelineItems.filter((item) => item.classList.contains('completed')).length;
        const totalCount = timelineItems.length;
        const percent = Math.round((completedCount / totalCount) * 100);

        if (progressText) {
            progressText.textContent = completedCount === totalCount
                ? `All ${totalCount} Steps Completed! Ready to Stream`
                : `${completedCount} / ${totalCount} Completed`;
        }
        if (progressFill) {
            progressFill.style.width = `${percent}%`;
        }
    };

    if (timelineItems.length > 0) {
        const savedSteps = loadSavedSteps();
        timelineItems.forEach((item) => {
            const stepId = item.getAttribute('data-step');
            if (stepId && savedSteps.includes(stepId)) {
                item.classList.add('completed');
                item.setAttribute('aria-pressed', 'true');
            }

            const toggleStep = () => {
                const isCompleted = item.classList.toggle('completed');
                item.setAttribute('aria-pressed', isCompleted ? 'true' : 'false');

                const currentCompleted = timelineItems
                    .filter((el) => el.classList.contains('completed'))
                    .map((el) => el.getAttribute('data-step'))
                    .filter(Boolean);

                saveSteps(currentCompleted);
                updateChecklistUI();
            };

            item.addEventListener('click', toggleStep);
            item.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    toggleStep();
                }
            });
        });

        if (resetStepsBtn) {
            resetStepsBtn.addEventListener('click', () => {
                timelineItems.forEach((item) => {
                    item.classList.remove('completed');
                    item.setAttribute('aria-pressed', 'false');
                });
                saveSteps([]);
                updateChecklistUI();
            });
        }

        updateChecklistUI();
    }

    /* ==========================================================================
       6. SCREENSHOT GALLERY FULLSCREEN LIGHTBOX (SAFE DOM CREATION)
       ========================================================================== */
    const galleryItems = document.querySelectorAll('.gallery-item');
    let activeLightbox = null;

    const closeLightbox = () => {
        if (!activeLightbox) return;
        activeLightbox.classList.remove('active');
        const toRemove = activeLightbox;
        activeLightbox = null;
        setTimeout(() => {
            if (toRemove.parentNode) {
                toRemove.parentNode.removeChild(toRemove);
            }
        }, 220);
    };

    galleryItems.forEach((item) => {
        item.addEventListener('click', () => {
            const img = item.querySelector('img');
            if (!img) return;
            const rawSrc = img.getAttribute('src') || '';
            // Security validation: only allow local relative assets/screenshots paths
            if (!rawSrc.startsWith('assets/')) return;

            if (activeLightbox) closeLightbox();

            const overlay = document.createElement('div');
            overlay.className = 'lightbox-overlay';
            overlay.setAttribute('role', 'dialog');
            overlay.setAttribute('aria-modal', 'true');
            overlay.setAttribute('aria-label', 'Screenshot Preview');

            const closeBtn = document.createElement('button');
            closeBtn.type = 'button';
            closeBtn.className = 'lightbox-close';
            closeBtn.setAttribute('aria-label', 'Close screenshot preview');
            const closeIcon = document.createElement('i');
            closeIcon.className = 'fa-solid fa-xmark';
            closeBtn.appendChild(closeIcon);

            const fullImg = document.createElement('img');
            fullImg.className = 'lightbox-img';
            fullImg.src = rawSrc;
            fullImg.alt = img.getAttribute('alt') || 'App Screenshot';

            overlay.appendChild(closeBtn);
            overlay.appendChild(fullImg);
            document.body.appendChild(overlay);

            requestAnimationFrame(() => {
                overlay.classList.add('active');
            });

            activeLightbox = overlay;

            closeBtn.addEventListener('click', closeLightbox);
            overlay.addEventListener('click', (e) => {
                if (e.target === overlay) closeLightbox();
            });
        });
    });

    /* ==========================================================================
       7. FAQ ACCORDION
       ========================================================================== */
    const faqItems = document.querySelectorAll('.faq-item');
    faqItems.forEach((item) => {
        const questionBtn = item.querySelector('.faq-question');
        const answer = item.querySelector('.faq-answer');
        if (!questionBtn || !answer) return;

        questionBtn.addEventListener('click', () => {
            const isOpen = item.classList.contains('active');

            // Close other open FAQ items for a clean mobile view
            faqItems.forEach((otherItem) => {
                const otherBtn = otherItem.querySelector('.faq-question');
                const otherAnswer = otherItem.querySelector('.faq-answer');
                otherItem.classList.remove('active');
                if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
                if (otherAnswer) otherAnswer.style.maxHeight = null;
            });

            if (!isOpen) {
                item.classList.add('active');
                questionBtn.setAttribute('aria-expanded', 'true');
                answer.style.maxHeight = `${answer.scrollHeight}px`;
            }
        });
    });

    /* ==========================================================================
       8. ONE-TAP SHA-256 CHECKSUM COPY BUTTON (DOWNLOAD VERIFICATION PAGE)
       ========================================================================== */
    const copyChecksumBtn = document.getElementById('copyChecksumBtn');
    const checksumText = document.getElementById('checksumText');

    if (copyChecksumBtn && checksumText) {
        copyChecksumBtn.addEventListener('click', async () => {
            const hashValue = (copyChecksumBtn.getAttribute('data-hash') || checksumText.textContent || '').trim();
            if (!hashValue || hashValue === 'Unavailable') return;

            let copied = false;
            if (navigator.clipboard && window.isSecureContext) {
                try {
                    await navigator.clipboard.writeText(hashValue);
                    copied = true;
                } catch {
                    copied = false;
                }
            }

            if (!copied) {
                const tempInput = document.createElement('textarea');
                tempInput.value = hashValue;
                tempInput.setAttribute('readonly', '');
                tempInput.style.position = 'fixed';
                tempInput.style.opacity = '0';
                document.body.appendChild(tempInput);
                tempInput.select();
                try {
                    copied = document.execCommand('copy');
                } catch {
                    copied = false;
                }
                document.body.removeChild(tempInput);
            }

            if (copied) {
                copyChecksumBtn.classList.add('copied');
                copyChecksumBtn.innerHTML = '<i class="fa-solid fa-check"></i> <span>Copied!</span>';
                setTimeout(() => {
                    copyChecksumBtn.classList.remove('copied');
                    copyChecksumBtn.innerHTML = '<i class="fa-regular fa-copy"></i> <span>Copy Hash</span>';
                }, 2200);
            }
        });
    }

    /* ==========================================================================
       9. TOUCH / CLICK RIPPLE FEEDBACK ON PRIMARY BUTTONS
       ========================================================================== */
    const rippleButtons = document.querySelectorAll('.btn-ripple');
    rippleButtons.forEach((btn) => {
        btn.addEventListener('click', function (e) {
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const ripple = document.createElement('span');
            ripple.className = 'ripple-span';
            ripple.style.width = `${size}px`;
            ripple.style.height = `${size}px`;
            ripple.style.left = `${e.clientX - rect.left - size / 2}px`;
            ripple.style.top = `${e.clientY - rect.top - size / 2}px`;

            this.appendChild(ripple);
            setTimeout(() => {
                if (ripple.parentNode) ripple.parentNode.removeChild(ripple);
            }, 650);
        });
    });

    /* ==========================================================================
       10. MOBILE BOTTOM THUMB DOCK ACTIVE SECTION OBSERVER
       ========================================================================== */
    const dockItems = Array.from(document.querySelectorAll('.mobile-bottom-dock .dock-item'));
    const observedSections = ['hero', 'download', 'tutorial', 'help']
        .map((id) => document.getElementById(id))
        .filter(Boolean);

    if (dockItems.length > 0 && observedSections.length > 0 && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const activeId = `#${entry.target.id}`;
                dockItems.forEach((link) => {
                    const href = link.getAttribute('href') || '';
                    link.classList.toggle('active', href === activeId || href.endsWith(activeId));
                });
            });
        }, {
            rootMargin: '-35% 0px -45% 0px',
            threshold: 0
        });

        observedSections.forEach((sec) => observer.observe(sec));
    }

    /* ==========================================================================
       11. GLOBAL ESCAPE KEY HANDLER
       ========================================================================== */
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeMobileMenu();
            closeLightbox();
        }
    });
});