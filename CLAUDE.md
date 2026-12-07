# NCPD Website — Rebuild Plan

This is the rebuild of the portal of the National Council for Persons with Disabilities (المجلس القومي للأشخاص ذوي الإعاقة), ncpd.gov.eg.
The current site is WordPress + OceanWP + Elementor plus three overlapping addon packs. It failed its audit on accessibility, legal compliance, SEO and performance.
The rebuild stays on WordPress so that non-technical staff can keep publishing. It drops the page-builder stack and builds a lean, accessible, Arabic-first custom theme.

## Source material (`myscripts/Website/`) — read before changing scope or design

| File | What it decides |
|---|---|
| `NCPD_Web_Scoping_Report.docx` | Full audit (finding IDs S-/A-/F-/C-/E-/P-/U-), remediation roadmap, server report, staffing, benchmark |
| `current-scoping-report.md` | Short English summary of the audit |
| `NCPD_Sitemap_Proposal.xlsx` | **The information architecture**: 7 main tabs, their sub-pages, the footer pages, the homepage section order, and content owners |
| `NCPD-Brand-Style-Guide-OnePager.png` | **Design tokens**: colours, type, components, contrast ratios, tone |
| `NCPD Interactive Prototype (*).html` | Approved UX: header, homepage, inner page, complaint wizard, tracking/enquiry, a11y tools. They are bundled React apps; unpack them with a script and don't edit them |
| `WhatsApp Image …jpeg` | Official logo |
| `mohp report/` | Accessibility-toolbar features that work and fail on comparable gov sites |

When the sitemap and the prototype conflict, the sitemap wins on structure and the prototype wins on interaction and layout.

## Non-negotiables

1. **WCAG 2.1 AA minimum (target 2.2 AA).** Exactly one H1 per page, alt text on every image, labelled fields, visible 3px focus ring, keyboard-first navigation, no `aria-hidden` on focusable content, Esc closes overlays, no autoplay motion.
2. **Arabic-first RTL, plus English.** Every page has an AR and an EN URL with reciprocal `hreflang`, and the language switcher actually switches.
3. **Legal pages ship at launch:** Privacy Policy, Terms, Cookie policy with a consent banner, Accessibility Statement, Copyright, and an HTML sitemap.
4. **Performance budget:** TTFB ≤ 200 ms, LCP ≤ 2.5 s, page weight ≤ 500 KB on the homepage, Lighthouse ≥ 90 in every category.
5. **Honest content.** No lorem ipsum and no placeholder statistics. Every figure carries its source and date. Pages with nothing published yet show a designed empty state, not dummy content.
6. **No page builders and no addon packs.** Each plugin must justify itself and needs owner approval to add.

## Brand tokens (from the style guide)

- Functional colours: green `#1F6B2E` (identity, nav, submit), crimson `#B4005F` (primary action only: file a complaint, errors), blue `#0F5F8E` (links, assistant), burnt orange `#B35A00` (notices only).
- Neutrals: `#14241A` `#26332C` `#5C6B62` `#DCE4DD` `#F4F8F4` `#FFFFFF`.
- The logo colours `#8CC63F` `#E6007E` `#1D80C0` `#F07E13` are for graphics and backgrounds only. **Never use them for text** (`#8CC63F` on white is 1.8:1).
- Usage mix: 60% white/light, 30% deep green, 10% crimson.
- Type: IBM Plex Sans Arabic, self-hosted and subset. H1 40/700, H2 28/600, card title 20/600, body 17px with 1.85 line height, minimum text size 14px.
- Spacing scale 4·8·12·16·24·32·44. Radii: button 9, card 12, pill 99. Touch targets at least 48×48.
- Tone: people in active context, varied, "persons with disabilities" (never "المعاقون"), no pity framing, documented consent for photos.

## Stack

- **Runtime:** Docker Compose (`docker-compose.yml`) on a Linux host running WordPress (PHP 8.3) and MariaDB 11. Production adds Nginx or Caddy for TLS, Redis object cache, a full-page cache and a CDN. This follows the server report's move from Windows to LEMP.
- **Theme:** custom block theme `ncpd` built with `theme.json`, block patterns, templates and a few custom blocks. Editors assemble pages from locked, accessible patterns.
- **Content model:** custom post types for news, events (with dates), projects/initiatives, success stories, publications (reports, guides, studies, with PDF plus easy-read variants), legislation, branches (with geo data), tenders, jobs and FAQ. Stats counters come from an options page where every number has a source and date.
- **Plugins (proposed, minimal):** multilingual (WPML is already licensed; Polylang is the fallback), an SEO plugin (Yoast is already licensed; it must actually be configured this time), a forms plugin (Fluent Forms is already licensed), Wordfence with 2FA enforced and strict lockout, and a backup plugin. Not carried over: Elementor, its addons, Eventin, and Health Check.
- **Accessibility toolbar:** built in-house as a small vanilla-JS widget: text size, contrast and dark mode, line and letter spacing, link and heading highlight, stop motion, reading mask, dyslexia-friendly font, hide images. Don't use a third-party overlay. The mohp report lists which features actually work elsewhere.

## Repo layout (target)

```
docker-compose.yml           # dev stack; prod override in compose.prod.yml
wp-content/themes/ncpd/      # the theme (git-tracked)
wp-content/plugins/ncpd-core/ # CPTs, taxonomies, options, custom blocks (git-tracked)
wp-content/mu-plugins/       # hardening: disable XML-RPC, block ?author=, remove default pages
scripts/                     # seed content, export/import, a11y/perf checks
myscripts/Website/           # source material (read-only)
```

Core, uploads and the database are not in git. Uploads and the database are backed up instead.

## Phases

1. **Foundation:** compose stack with dev and prod variants, empty `ncpd` theme with `theme.json` tokens and self-hosted fonts, `ncpd-core` plugin skeleton, hardening mu-plugin, AR/EN routing working end to end.
2. **Design system:** header (hotline 16736, email, hours, search, a11y tools, crimson complaint button, sticky), mega menu (7 tabs, mobile/RTL touch-safe), footer (mega footer and legal links), buttons, cards, form fields with inline error text, status pills, breadcrumbs, empty states. Accessibility toolbar.
3. **Content model and templates:** the CPTs above, archive and single templates, inner-page layout with an "in this section" sidebar and PDF and easy-read downloads.
4. **Homepage:** sections in the sitemap's order (hero with video and CTAs, stats, mandate cards, top e-services, news, events calendar, projects, success stories, media gallery, partners, newsletter), each a block pattern.
5. **Services:** a multi-step complaint wizard (national ID validation with 14 digits, governorate, preferred contact channel including sign language, attachments, consent, review, CAPTCHA, reference number and SLA), complaint tracking and enquiry, sign-language interpretation request, jobs/volunteering, a policy-feedback form, and FAQ. Complaints go to the council's existing complaints system (see open questions).
6. **Legal and SEO:** all footer legal pages, cookie consent, accessibility statement, meta titles and descriptions per language, schema (GovernmentOrganization, Event, NewsArticle), XML sitemap, robots, Search Console. Default and dev pages are never public.
7. **Content migration:** move the real content off the current site, owner by owner according to the sitemap's responsibility table. Redirect map from old URLs with 301s and no chains.
8. **QA and launch:** axe, WAVE, Lighthouse CI and a manual screen-reader pass (NVDA in Arabic), keyboard-only pass, broken-link crawl, load test against the server's upload capacity, editor training, and handover docs for publishing and approval workflows.

## Open questions (owner: NCPD / Husky)

- Does the complaint wizard post into the existing complaints system (منظومة الشكاوى / مرصد الشكاوى), or does WordPress store complaints? This decides how personal data is handled.
- User accounts for persons with disabilities (requested in the sessions): needed in v1 or later?
- Chatbot / "ask" assistant: which provider, and is it in scope for v1?
- Which prototype is the approved one, "standalone (2)" or "Orange-Blue"?
- Keep WPML/Yoast/Fluent licences, or switch to free alternatives?
- Hosting: the council's own server after the Linux migration, or a cloud VM (the current staging is 172.232.195.35)?

## Working rules

- Arabic copy is the source of truth. English is a translation, not a separate site.
- Every UI change gets checked with keyboard only and at 200% zoom, in RTL and LTR.
- Use real content or a designed empty state. Never fake data.
- Don't commit secrets. The DB password in `docker-compose.yml` is a dev placeholder; prod reads it from `.env`.
