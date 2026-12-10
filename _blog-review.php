<?php
// Blog posts: reviewer byline at the top of $content, a Sources list at the end, and reviewedBy schema.
// Expects $content, $title, $date, $reviewed_slug; optional $page_sources (url => label).
$rb_url = 'https://drriteshamin.com/blog/' . $reviewed_slug;
$rb_fmt = date('F j, Y', strtotime($date));
$content = '<p class="post-reviewed-by" style="font-family:var(--font-sans);font-size:.85rem;line-height:1.6;color:var(--color-text-light);border-left:3px solid var(--color-gold);padding-left:.75rem;margin-bottom:1.75rem;">'
    . 'Written by <a href="/dr-ritesh-amin">Dr. Ritesh Amin, MD</a> &middot; Medically reviewed by <a href="/dr-ritesh-amin">Dr. Ritesh Amin, MD</a>, ABPN board-certified psychiatrist &middot; Updated <time datetime="' . htmlspecialchars($date) . '">' . $rb_fmt . '</time></p>'
    . $content;
if (!empty($page_sources)) {
    $content .= "\n<h2 id=\"sources\">Sources</h2>\n<ul class=\"post-sources\">\n";
    foreach ($page_sources as $src_url => $src_label) {
        $content .= '<li><a href="' . htmlspecialchars($src_url) . '" rel="noopener" target="_blank">' . htmlspecialchars($src_label) . "</a></li>\n";
    }
    $content .= "</ul>\n";
}
$page_schema_json = json_encode([
    '@context'     => 'https://schema.org',
    '@type'        => 'MedicalWebPage',
    '@id'          => $rb_url . '#webpage',
    'url'          => $rb_url,
    'name'         => $title,
    'lastReviewed' => $date,
    'reviewedBy'   => [
        '@type'    => 'Person',
        'name'     => 'Dr. Ritesh Amin, MD',
        'jobTitle' => 'Board-Certified Psychiatrist',
        'url'      => 'https://drriteshamin.com/dr-ritesh-amin',
    ],
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
