<?php
http_response_code(404);
$noindex = true;
$page_title = 'Page Not Found | Dr. Ritesh Amin – Psychiatry & TMS in Edison, NJ';
$page_desc = 'That page could not be found. Visit the Dr. Ritesh Amin homepage or call (732) 379-1797.';
$body_class = 'bg-beige font-sans';
$extra_css = '
    .nf-hero { padding: 10rem 0 7rem; background: var(--color-midnight); min-height: 70vh; display: flex; align-items: center; }
    .nf-links a { color: var(--color-gold-light); text-decoration: underline; }
';
include __DIR__ . '/header.php';
?>
    <section class="nf-hero">
        <div class="container mx-auto px-4 max-w-7xl">
            <div class="max-w-2xl mx-auto text-center">
                <h1 class="text-5xl lg:text-6xl font-serif text-white leading-tight mb-4">Page not found</h1>
                <p class="text-lg text-white/80 leading-relaxed mb-8">
                    The page you were looking for may have moved or no longer exists. These pages may help.
                </p>
                <p class="nf-links text-white/80 mb-10">
                    <a href="/tms-therapy-nj">TMS therapy</a> &middot;
                    <a href="/spravato-treatment-edison-nj">Spravato</a> &middot;
                    <a href="/insurance">Insurance</a> &middot;
                    <a href="/blog/">Blog</a> &middot;
                    <a href="/contact">Contact</a>
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="/" class="btn btn-primary py-3 px-8 text-center text-sm tracking-wide">Back to Homepage</a>
                    <a href="tel:+17323791797" class="btn py-3 px-8 text-center text-sm tracking-wide text-white border border-white/30 rounded-full">Call (732) 379-1797</a>
                </div>
            </div>
        </div>
    </section>
<?php include __DIR__ . '/footer.php'; ?>
