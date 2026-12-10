<?php
// Renders a "Sources" section from $page_sources (url => label). Used before footer.php on condition/treatment pages.
if (!empty($page_sources)): ?>
<section class="py-12 bg-beige" id="sources" aria-label="Sources">
    <div class="container mx-auto px-4 max-w-4xl">
        <h2 class="text-2xl font-serif text-midnight font-bold mb-4">Sources</h2>
        <ul class="space-y-2 text-base">
<?php foreach ($page_sources as $src_url => $src_label): ?>
            <li><a href="<?= htmlspecialchars($src_url) ?>" rel="noopener" target="_blank" class="text-gold font-semibold hover:underline"><?= htmlspecialchars($src_label) ?></a></li>
<?php endforeach; ?>
        </ul>
    </div>
</section>
<?php endif; ?>
