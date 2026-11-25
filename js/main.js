/**
 * Main Javascript for Dr. Ritesh Amin TMS Homepage
 */

document.addEventListener('DOMContentLoaded', () => {
    // 1. Sticky Navbar
    const navbar = document.getElementById('navbar');
    
    const checkScroll = () => {
        const scrollTop = window.scrollY || document.documentElement.scrollTop || document.body.scrollTop || 0;
        if (scrollTop > 15) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    };

    checkScroll();
    window.addEventListener('scroll', checkScroll, { passive: true });

    // 2. Scroll Reveal Animations
    const revealElements = document.querySelectorAll('.reveal');
    
    const revealOnScroll = () => {
        const windowHeight = window.innerHeight;
        const revealPoint = 100;
        
        revealElements.forEach((el) => {
            const elementTop = el.getBoundingClientRect().top;
            if (elementTop < windowHeight - revealPoint) {
                el.classList.add('active');
            }
        });
    };
    
    // Initial check
    revealOnScroll();
    
    // Check on scroll
    window.addEventListener('scroll', revealOnScroll);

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

    // 3b. Mobile Sticky Conversion Bar
    const stickyBar = document.getElementById('mobileStickyCta');
    const stickyBookBtn = document.getElementById('mobileStickyBookBtn');
    if (stickyBar) {
        if (stickyBookBtn && !document.getElementById('consultation-form')) {
            stickyBookBtn.setAttribute('href', '/contact.php');
        }
        const toggleStickyBar = () => {
            const scrollTop = window.scrollY || document.documentElement.scrollTop || 0;
            if (scrollTop > 260) {
                stickyBar.classList.add('is-visible');
            } else {
                stickyBar.classList.remove('is-visible');
            }
        };
        toggleStickyBar();
        window.addEventListener('scroll', toggleStickyBar, { passive: true });
    }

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
