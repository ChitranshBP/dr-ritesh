const fs = require('fs');
const path = require('path');

const BASE_DIR = __dirname;
const DOMAIN = 'https://drriteshamin.com';
const TODAY = new Date().toISOString().replace(/\.\d{3}Z$/, '+00:00');

const EXCLUDED_FILES = new Set([
  'header.php', 'footer.php', '_locations-tab.php', '_reviews-partial.php',
  '_ai-summary-partial.php', '_consultation-form-partial.php', '_tms-cta-banner.php',
  'router.php', 'service-template.php', 'generate_locations.py', 'generate_pages.py',
  'generate_seo_pages.py', 'build_sitemap.py', 'apply_changes.py',
  'apply_internal_links.php', 'apply_internal_links.py', 'copy_images.py',
  'fix_colors.py', 'make_unique_content.py', 'move_about.py',
  'reorder_sections.py', 'test_accordion.js', 'webhook.php',
  'generate_stroke_location_pages.js', 'build_sitemap.js', 'generate_all_pending_services.js',
  'generate_keyword_landing_pages.js'
]);

const urls = [];

function addUrl(urlPath, priority = '0.80', changefreq = 'weekly') {
  let clean = urlPath.replace(/\\/g, '/');
  if (clean.endsWith('.php')) {
    clean = clean.slice(0, -4);
  }
  if (clean.endsWith('/index')) {
    clean = clean.slice(0, -6);
  }
  if (!clean.startsWith('/')) {
    clean = '/' + clean;
  }
  if (clean === '/index' || clean === '') {
    clean = '/';
  }

  const fullLoc = DOMAIN + (clean !== '/' ? clean : '/');
  if (urls.some(u => u.loc === fullLoc)) {
    return;
  }

  urls.push({
    loc: fullLoc,
    lastmod: TODAY,
    changefreq,
    priority
  });
}

// 1. Root level pages
addUrl('/', '1.00', 'daily');
addUrl('/tms-therapy-nj', '0.95', 'daily');
addUrl('/tms-therapy-edison-nj', '0.90', 'weekly');
addUrl('/psychiatrist-edison-nj', '0.90', 'weekly');
addUrl('/mental-health-treatment-edison-nj', '0.90', 'weekly');
addUrl('/depression-treatment-edison-nj', '0.90', 'weekly');
addUrl('/dr-ritesh-amin', '0.90', 'weekly');
addUrl('/dr-nalin-ranasinghe', '0.85', 'weekly');
addUrl('/psychiatry-tms-therapy', '0.90', 'weekly');
addUrl('/neurology-tms-therapy', '0.90', 'weekly');
addUrl('/what-is-spravato', '0.90', 'weekly');
addUrl('/what-is-ketamine-therapy', '0.90', 'weekly');
addUrl('/insurance', '0.85', 'weekly');
addUrl('/faq', '0.85', 'weekly');
addUrl('/reviews', '0.85', 'weekly');
addUrl('/contact', '0.90', 'weekly');
addUrl('/medical-management', '0.80', 'monthly');
addUrl('/nad-plus', '0.80', 'monthly');
addUrl('/privacy-policy', '0.50', 'yearly');
addUrl('/terms', '0.50', 'yearly');

// 2. Psychiatry Silo
const psychFiles = fs.readdirSync(path.join(BASE_DIR, 'psychiatry')).sort();
for (const f of psychFiles) {
  if (f.endsWith('.php') && !EXCLUDED_FILES.has(f)) {
    addUrl(`/psychiatry/${f}`, '0.85', 'weekly');
  }
}

// 3. Neurology Silo
const neuroFiles = fs.readdirSync(path.join(BASE_DIR, 'neurology')).sort();
for (const f of neuroFiles) {
  if (f.endsWith('.php') && !EXCLUDED_FILES.has(f)) {
    addUrl(`/neurology/${f}`, '0.85', 'weekly');
  }
}

// 4. Areas We Serve (Existing 23 locations)
const areaFiles = fs.readdirSync(path.join(BASE_DIR, 'areas-we-serve')).sort();
for (const f of areaFiles) {
  if (f.endsWith('.php') && !EXCLUDED_FILES.has(f)) {
    addUrl(`/areas-we-serve/${f}`, '0.80', 'weekly');
  }
}

// 5. Blog Posts
if (fs.existsSync(path.join(BASE_DIR, 'blog'))) {
  const blogFiles = fs.readdirSync(path.join(BASE_DIR, 'blog')).sort();
  for (const f of blogFiles) {
    if (f.endsWith('.php') && !EXCLUDED_FILES.has(f) && !f.startsWith('generate-') && !f.startsWith('thumbnail-') && f !== 'blog-post-template.php') {
      addUrl(`/blog/${f}`, '0.75', 'weekly');
    }
  }
}

// 6. All root SEO pages
const rootFiles = fs.readdirSync(BASE_DIR).sort();
for (const f of rootFiles) {
  if (f.endsWith('.php') && !EXCLUDED_FILES.has(f)) {
    const clean = '/' + f.slice(0, -4);
    if (f === 'tms-therapy-near-me.php') {
      addUrl(clean, '0.95', 'daily');
    } else if (!urls.some(u => u.loc === DOMAIN + clean)) {
      addUrl(clean, '0.80', 'weekly');
    }
  }
}

// Build XML
const xmlLines = [
  '<?xml version="1.0" encoding="UTF-8"?>',
  '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"',
  '        xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"',
  '        xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9',
  '        http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">'
];

for (const u of urls) {
  xmlLines.push('  <url>');
  xmlLines.push(`    <loc>${u.loc}</loc>`);
  xmlLines.push(`    <lastmod>${u.lastmod}</lastmod>`);
  xmlLines.push(`    <changefreq>${u.changefreq}</changefreq>`);
  xmlLines.push(`    <priority>${u.priority}</priority>`);
  xmlLines.push('  </url>');
}

xmlLines.push('</urlset>');

const sitemapContent = xmlLines.join('\n') + '\n';
fs.writeFileSync(path.join(BASE_DIR, 'sitemap.xml'), sitemapContent, 'utf8');

console.log(`Generated complete sitemap.xml with ${urls.length} URLs.`);
