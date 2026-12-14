/**
 * Main Javascript for Dr. Ritesh Amin TMS Homepage
 */

document.addEventListener('DOMContentLoaded', () => {
    const navbar = document.getElementById('navbar');
    const stickyBar = document.getElementById('mobileStickyCta');
    const stickyBookBtn = document.getElementById('mobileStickyBookBtn');
    if (stickyBookBtn && !document.getElementById('consultation-form')) {
        stickyBookBtn.setAttribute('href', '/contact');
    }

    // 1. Batched rAF Scroll Handler (Navbar + Mobile Sticky Bar)
    let scrollTicking = false;
    const handleScroll = () => {
        scrollTicking = false;
        const scrollTop = window.scrollY || document.documentElement.scrollTop || 0;
        if (navbar) {
            if (scrollTop > 15) navbar.classList.add('scrolled');
            else navbar.classList.remove('scrolled');
        }
        if (stickyBar) {
            if (scrollTop > 260) stickyBar.classList.add('is-visible');
            else stickyBar.classList.remove('is-visible');
        }
    };
    handleScroll();
    window.addEventListener('scroll', () => {
        if (!scrollTicking) {
            scrollTicking = true;
            window.requestAnimationFrame(handleScroll);
        }
    }, { passive: true });

    // 2. Scroll Reveal Animations via IntersectionObserver (zero scroll layout thrash)
    const revealElements = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window && revealElements.length) {
        const revealObserver = new IntersectionObserver((entries, obs) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    obs.unobserve(entry.target);
                }
            });
        }, { rootMargin: '0px 0px -60px 0px', threshold: 0.01 });
        revealElements.forEach((el) => revealObserver.observe(el));
    } else {
        revealElements.forEach((el) => el.classList.add('active'));
    }

    // 2b. Mobile Responsive Table Wrapper (prevents horizontal overflow on wide tables)
    document.querySelectorAll('table').forEach((tbl) => {
        if (tbl.closest('.table-responsive, .overflow-x-auto')) return;
        const wrapper = document.createElement('div');
        wrapper.className = 'table-responsive';
        tbl.parentNode.insertBefore(wrapper, tbl);
        wrapper.appendChild(tbl);
    });

    // 3. Smooth Scrolling for Anchor Links (global coverage for all CTAs)
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href');
            if (!targetId || targetId === '#') return;

            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                e.preventDefault();
                const navHeight = navbar ? navbar.offsetHeight : 80;
                const elementPosition = targetElement.getBoundingClientRect().top;
                const offsetPosition = elementPosition + window.pageYOffset - navHeight - 16;

                window.scrollTo({
                    top: Math.max(0, offsetPosition),
                    behavior: 'smooth'
                });
            } else if (targetId === '#consultation-form') {
                e.preventDefault();
                window.location.href = '/contact.php';
            }
        });
    });

    // 3b. Mobile Sticky Conversion Bar handled inside rAF handleScroll above

    // 3c. GTM / GA4 / Meta Conversion & Engagement Tracking (respects Consent Mode v2)
    const pushTrackEvent = (eventName, params) => {
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push(Object.assign({ event: eventName }, params || {}));
        if (typeof window.gtag === 'function') {
            try { window.gtag('event', eventName, params || {}); } catch (e) {}
        }
        if (typeof window.fbq === 'function') {
            try {
                if (eventName === 'generate_lead') window.fbq('track', 'Lead', params || {});
                else if (eventName === 'phone_call_click') window.fbq('trackCustom', 'PhoneCallClick', params || {});
            } catch (e) {}
        }
    };

    document.addEventListener('click', (e) => {
        const telLink = e.target.closest ? e.target.closest('a[href^="tel:"]') : null;
        if (telLink) {
            const loc = telLink.closest('nav') ? 'navbar' : (telLink.closest('footer') ? 'footer' : (telLink.closest('#mobileStickyCta') ? 'mobile_sticky' : (telLink.closest('#consultation-form') ? 'consultation_section' : 'page_body')));
            pushTrackEvent('phone_call_click', {
                phone_number: telLink.getAttribute('href').replace('tel:', ''),
                click_location: loc,
                link_text: (telLink.textContent || '').trim().slice(0, 60),
                page_path: window.location.pathname
            });
            return;
        }

        const mailLink = e.target.closest ? e.target.closest('a[href^="mailto:"]') : null;
        if (mailLink) {
            pushTrackEvent('email_click', {
                page_path: window.location.pathname
            });
            return;
        }

        const ctaLink = e.target.closest ? e.target.closest('a[href="#consultation-form"], a[href="/contact"], .nav-cta, #mobileStickyBookBtn') : null;
        if (ctaLink) {
            pushTrackEvent('cta_consultation_click', {
                link_text: (ctaLink.textContent || '').trim().slice(0, 60),
                target_href: ctaLink.getAttribute('href') || '',
                page_path: window.location.pathname
            });
        }
    });

    // MakeForms embed submission listener & iframe interaction check
    let makeformsEngaged = false;
    let makeformsSubmitted = false;
    window.addEventListener('message', (event) => {
        if (!event.origin || event.origin.indexOf('makeforms.co') === -1) return;
        let payload = event.data;
        if (typeof payload === 'string') {
            try { payload = JSON.parse(payload); } catch (err) {}
        }
        const serialized = typeof payload === 'string' ? payload : JSON.stringify(payload || {});
        if (/submit|thank|completed|lead|success/i.test(serialized) && !makeformsSubmitted) {
            makeformsSubmitted = true;
            pushTrackEvent('generate_lead', {
                lead_source: 'makeforms_embed',
                page_path: window.location.pathname
            });
        }
    });

    window.addEventListener('blur', () => {
        const active = document.activeElement;
        if (active && active.tagName === 'IFRAME' && (active.src || '').indexOf('makeforms.co') !== -1 && !makeformsEngaged) {
            makeformsEngaged = true;
            pushTrackEvent('form_start', {
                form_provider: 'makeforms',
                page_path: window.location.pathname
            });
        }
    });

    // 4. Services Horizontal Scroll
    const servicesTrack = document.getElementById('servicesTrack');
    const prevBtn = document.querySelector('.prev-btn');
    const nextBtn = document.querySelector('.next-btn');

    if (servicesTrack && prevBtn && nextBtn) {
        const scrollAmount = 300; // Approximate card width + gap

        prevBtn.addEventListener('click', () => {
            servicesTrack.scrollBy({
                left: -scrollAmount,
                behavior: 'smooth'
            });
        });

        nextBtn.addEventListener('click', () => {
            servicesTrack.scrollBy({
                left: scrollAmount,
                behavior: 'smooth'
            });
        });
    }

    // 4. Mobile Menu Toggle
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mobileNav = document.getElementById('mobileNav');
    
    if (mobileMenuBtn && mobileNav) {
        mobileMenuBtn.addEventListener('click', () => {
            mobileNav.classList.toggle('active');
            mobileMenuBtn.classList.toggle('active');
            if (navbar) {
                navbar.classList.toggle('active');
            }
            document.body.style.overflow = mobileNav.classList.contains('active') ? 'hidden' : '';
        });
        
        // Close menu when clicking a link (if not an accordion toggle)
        mobileNav.querySelectorAll('.mobile-link:not(.accordion-toggle), .accordion-panel a').forEach(link => {
            link.addEventListener('click', () => {
                mobileNav.classList.remove('active');
                mobileMenuBtn.classList.remove('active');
                if (navbar) {
                    navbar.classList.remove('active');
                }
                document.body.style.overflow = '';
            });
        });
    }

    // 5. Mobile Accordion Toggles
    const mobileAccordions = document.querySelectorAll('.mobile-accordion');
    mobileAccordions.forEach(acc => {
        const toggle = acc.querySelector('.accordion-toggle');
        if (toggle) {
            toggle.addEventListener('click', () => {
                acc.classList.toggle('active');
            });
        }
    });
    // 5. TMS Accordion Interaction
    const accordionItems = document.querySelectorAll('.accordion-item');

    accordionItems.forEach(item => {
        const header = item.querySelector('.accordion-header');
        
        header.addEventListener('click', () => {
            // Check if this item is already active
            const isActive = item.classList.contains('active');
            
            // Close all items first (Accordian behavior: only one open at a time)
            accordionItems.forEach(otherItem => {
                otherItem.classList.remove('active');
            });
            
            // If it wasn't active before, open it now
            if (!isActive) {
                item.classList.add('active');
            }
        });
    });

    // 6. Global BI FAQ Accordion Interaction
    document.addEventListener('click', (e) => {
        const header = e.target.closest('.bi-faq-header');
        if (!header) return;

        e.preventDefault();
        e.stopPropagation();

        const item = header.closest('.bi-faq-item');
        if (!item) return;

        const content = item.querySelector('.bi-faq-content');
        const icon = item.querySelector('.bi-faq-icon');
        const wasActive = item.classList.contains('active');

        // Close all in this accordion
        const accordion = item.closest('.bi-faq-accordion') || document;
        accordion.querySelectorAll('.bi-faq-item').forEach(otherItem => {
            otherItem.classList.remove('active');
            const otherContent = otherItem.querySelector('.bi-faq-content');
            if (otherContent) {
                otherContent.classList.remove('is-open', 'max-h-[1000px]', 'opacity-100');
                otherContent.classList.add('max-h-0', 'opacity-0');
                otherContent.style.maxHeight = null;
                otherContent.style.opacity = '0';
            }
            const otherIcon = otherItem.querySelector('.bi-faq-icon');
            if (otherIcon) {
                otherIcon.classList.remove('is-open', 'rotate-45');
                otherIcon.style.transform = '';
            }
        });

        // Toggle clicked item
        if (!wasActive) {
            item.classList.add('active');
            if (content) {
                content.classList.add('is-open');
                content.classList.remove('max-h-0', 'opacity-0');
                const scrollH = content.scrollHeight || 300;
                content.style.maxHeight = (scrollH + 60) + 'px';
                content.style.opacity = '1';
            }
            if (icon) {
                icon.classList.add('is-open', 'rotate-45');
                icon.style.transform = 'rotate(45deg)';
            }
        }
    });
});
