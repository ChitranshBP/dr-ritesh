#!/usr/bin/env python3
"""Build sitemap.xml with exactly the live, indexable, self-canonical URLs.

A .php file is listed only if:
  - no unconditional .htaccess RewriteRule 404s or 301s its clean URL,
  - it renders (php-cli) without a noindex robots meta,
  - its rendered canonical equals its own clean URL.
lastmod is the file's last git commit date (file mtime if uncommitted).

Run from anywhere: python3 build_sitemap.py   (needs `php` and `git` on PATH)
"""
import os
import re
import subprocess
import sys
from datetime import datetime, timezone

ROOT = os.path.dirname(os.path.abspath(__file__))
DOMAIN = "https://drriteshamin.com"
SKIP_DIRS = {".git", "node_modules", "assets", "css", "js", ".claude", ".vscode"}


def htaccess_rules():
    """Unconditional RewriteRules that 404 or redirect (R= flag)."""
    rules, prev = [], ""
    for line in open(os.path.join(ROOT, ".htaccess"), encoding="utf-8"):
        s = line.strip()
        if not s or s.startswith("#"):
            continue
        m = re.match(r"RewriteRule\s+(\S+)\s+(\S+)\s+\[([^\]]*)\]", s)
        if m and "R=" in m.group(3) and not prev.startswith("RewriteCond"):
            rules.append(re.compile(m.group(1)))
        prev = s
    return rules


def clean_path(rel):
    p = rel[:-4]  # drop .php
    if p == "index":
        return "/"
    if p.endswith("/index"):
        return "/" + p[:-5]
    return "/" + p


def render(rel, path):
    code = (
        "$_SERVER['REQUEST_URI']=$argv[1];$_SERVER['HTTP_HOST']='drriteshamin.com';"
        "$_SERVER['HTTPS']='on';$_SERVER['REQUEST_METHOD']='GET';"
        "chdir(dirname($argv[2]));include $argv[2];"
    )
    r = subprocess.run(["php", "-d", "display_errors=0", "-r", code, path, os.path.join(ROOT, rel)],
                       capture_output=True, text=True, timeout=60)
    return r.stdout


def lastmod(rel):
    out = subprocess.run(["git", "-C", ROOT, "log", "-1", "--format=%cI", "--", rel],
                         capture_output=True, text=True).stdout.strip()
    dirty = subprocess.run(["git", "-C", ROOT, "status", "--porcelain", "--", rel],
                           capture_output=True, text=True).stdout.strip()
    if out and not dirty:
        return out
    ts = os.path.getmtime(os.path.join(ROOT, rel))
    return datetime.fromtimestamp(ts, timezone.utc).replace(microsecond=0).isoformat()


def main():
    rules = htaccess_rules()
    assert rules, "no RewriteRules parsed from .htaccess"
    entries, skipped = [], []
    for dirpath, dirnames, files in os.walk(ROOT):
        dirnames[:] = [d for d in dirnames if d not in SKIP_DIRS]
        for f in files:
            if not f.endswith(".php"):
                continue
            rel = os.path.relpath(os.path.join(dirpath, f), ROOT).replace(os.sep, "/")
            path = clean_path(rel)
            if any(r.search(path.lstrip("/")) or r.search(rel) for r in rules):
                skipped.append((path, "htaccess"))
                continue
            html = render(rel, path)
            if "<html" not in html.lower():
                skipped.append((path, "not a page"))
                continue
            if re.search(r'<meta[^>]+name="robots"[^>]+noindex', html, re.I):
                skipped.append((path, "noindex"))
                continue
            m = re.search(r'<link[^>]+rel="canonical"[^>]+href="([^"]+)"', html, re.I)
            if not m or m.group(1) != DOMAIN + path:
                skipped.append((path, "canonical " + (m.group(1) if m else "missing")))
                continue
            entries.append((DOMAIN + path, lastmod(rel)))

    entries.sort(key=lambda e: (e[0] != DOMAIN + "/", e[0]))
    lines = ['<?xml version="1.0" encoding="UTF-8"?>',
             '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">']
    for loc, mod in entries:
        lines += ["  <url>", f"    <loc>{loc}</loc>", f"    <lastmod>{mod}</lastmod>", "  </url>"]
    lines.append("</urlset>")
    with open(os.path.join(ROOT, "sitemap.xml"), "w", encoding="utf-8") as fh:
        fh.write("\n".join(lines) + "\n")
    for path, why in sorted(skipped):
        print(f"skip {path}: {why}", file=sys.stderr)
    print(f"sitemap.xml: {len(entries)} URLs ({len(skipped)} skipped)")


if __name__ == "__main__":
    main()
