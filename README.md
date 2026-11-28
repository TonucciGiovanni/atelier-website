# Nusiq WordPress theme

Custom lightweight WordPress theme for the Nusiq digital studio. It retains the approved lighter interface, three connected service groups, seven services, selected work, project planner, and private enquiry workflow.

## Local development (Phase 7)

- Work on `develop`. Reserve `main` for a tested release.
- In LocalWP, run WordPress with the Nusiq theme active. The theme folder should be the Git working copy inside `wp-content/themes/` (or the local copy must be synchronized into that folder).
- Pull with `git pull --ff-only origin develop` after confirming the working tree is clean. Restart or refresh LocalWP as needed.
- After updating from an earlier version, open WordPress Admin once as an administrator. The theme provisions missing core pages, including Cookies and Insights, without replacing existing pages, projects or their content. Existing front-page configuration is retained. Check Settings → Reading and Settings → Permalinks.
- The public brand is Nusiq. Existing theme-folder names, repository name, text domain, custom post types and internal keys remain unchanged for compatibility with existing WordPress data. Opening WordPress Admin updates a recognized legacy site title to Nusiq. Check Settings → General for the site title and review any previously entered page, portfolio or insight copy for references to the former brand.
- The header uses the original three-ring Nusiq mark, with a continuous, hypnotic outward-and-inward rhythm on hover and keyboard focus. Each ring moves at a staggered phase, and the motion stops when the interaction ends. Reduced-motion preferences are respected. The included SVG is also the fallback favicon when no custom WordPress Site Icon is configured.
- Use Pages to add optional editor content to the existing designed sections. Existing Privacy, Terms and Cookies page content overrides the starter policy text if nonempty.
- Use Work to manage published portfolio entries. Supply a title, excerpt, full case study and approved featured image. Use `atelier_classification` (or the earlier `_atelier_classification`) for an honest project label, and use Order to control display. An illustrative fallback image is labelled as such; it is not an actual project screenshot. No confidential client material should be published without permission.
- Use Services to override a service description: create a service with the exact name of one of the seven services (Web Design, Website Redesign, Web Development, E-commerce, Mobile App Development, SEO, Marketing), and publish a short excerpt. The approved three-group structure remains unchanged.
- Use Posts for real insights. The home Insights section remains hidden when there are no published articles other than the WordPress sample post. Add genuine testimonials through the page editor only when approved for publication.
- Use Appearance → Customize → Nusiq settings to update indicative exchange rates (KES per unit of USD, GBP, EUR and ZAR) and their date, and to add approved public social profile URLs. Empty social links are hidden. The stored rates are configurable planning rates rather than a live exchange-rate feed. Customer-facing options are USD, GBP, EUR and ZAR; the original KES base amounts remain internal so the existing project scope and pricing structure are preserved.
- The default snapshot is [CBK indicative rates](https://www.centralbank.go.ke/new-rates/) dated 27 November 2026: USD 130.14, GBP 170.82, EUR 142.89 and ZAR 7.48, expressed as KES per currency unit. ZAR estimates round upward to R100. An administrator opening WordPress Admin once refreshes older stored rate settings to this snapshot; newer dated settings are preserved.
- The approved Instagram profile is `https://www.instagram.com/volt_nova/`. The footer icon and Contact page link share the same configurable profile setting. Opening WordPress Admin once saves the initial approved URL; later changes or clearing the setting are respected.
- The project and general contact forms use the same private Enquiries records and `wp_mail` notification workflow. The administrator email is configured in WordPress, not exposed in the page templates.

## Phase 8: local release checks

Run the lightweight JavaScript logic tests from the theme directory using Node.js:

```bash
node tests/site-regression.cjs
node tests/theme-structure.cjs
```

These tests inspect the theme and exercise its JavaScript with a simulated DOM. They do not replace real-browser, PHP or WordPress testing.

Use LocalWP's Site Shell to lint PHP files with the local PHP interpreter. On Windows PowerShell, from the theme root:

```powershell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
```

Before approving a local release, check:

- [ ] Home, About, Services, Process, Work, Start a Project, Contact, Insights, Privacy, Cookies, Terms and a nonexistent URL render without errors.
- [ ] All three service groups include the original seven services. Images are loaded locally, text is legible, links and hover states work, and no placeholder client claims or unapproved location/contact details appear.
- [ ] Check mobile (375px), tablet (768px), laptop and desktop widths. No horizontal scroll, clipped headings, inaccessible controls or broken navigation. Test keyboard focus, Escape, and reduced-motion settings.
- [ ] Test the planner in a fresh visitor session: USD by default, order USD/GBP/EUR/ZAR, expected rounded amounts, scope review for mobile/SEO/undecided projects, and selection persistence into the project brief.
- [ ] Submit a valid project brief and a general contact enquiry using dummy test data, allowing at least one minute between successful submissions. Confirm private Enquiries records, details, consent, a different enquiry type for Contact, confirmation modal, and notification emails in LocalWP Mailpit.
- [ ] Verify required fields, consent, message length and recent-submission warnings. No duplicate enquiry or email should be created by an accidentally repeated submission.
- [ ] Review the real, authorised portfolio posts, featured images, excerpts, project links and classifications. No generated or illustrative asset should be offered as evidence of actual client work.
- [ ] Review privacy, cookies and terms with the actual business identity, retention policy, hosting/email processors, installed plugins, and applicable requirements. The theme provides starter copy, not legal advice or a compliance certification.
- [ ] Confirm the default exchange-rate date and configured rates, only real social profile links, and the correct WordPress administrator email. Replace any starter page content that is not ready for publication.
- [ ] Confirm WordPress can render editorial content and save additional service descriptions, projects and insights. Review accessibility and performance in actual browsers.
- [ ] Ensure production credentials, database exports, uploads containing client data and environment configuration are never committed to the public repository.

Only approve the local release after the checks pass. Back up the local WordPress database and uploads separately, since they are not part of the theme Git repository.

## Phases 9–10: provision hosting and private staging

1. Obtain the selected HostPinnacle hosting account and domain when ready. Keep the account and credentials under the studio's control. Confirm the agreed PHP version, database, SSL, backups/restores, available resources, SMTP and staging support in the actual purchased account.
2. Create an independent private WordPress staging environment. Restrict access with host authentication and turn on the WordPress discourage-indexing setting. Install trusted updates and configure HTTPS, the appropriate PHP/runtime settings, and minimum necessary plugins.
3. Migrate the theme, database and approved media from LocalWP using the hosting provider's supported migration/import workflow. Use a WordPress-aware URL replacement if needed; do not use plain SQL text substitution on serialized data. Keep a backup before migration.
4. Configure production-intended notification delivery through authenticated SMTP using the studio's approved business email. Configure the email domain's SPF, DKIM and DMARC with the hosting/email provider. Verify test mail delivery and enquiry storage on staging.
5. Re-run the Phase 8 checks on staging. Verify the real mobile and desktop layout, HTTPS, canonical URLs, sitemap, page metadata, visibility, backup/restore, privacy pages, and actual portfolio permissions. Test with fictitious enquiry details, not client information.
6. Obtain final local and staging release approval before publishing or merging to `main`.

## Phase 11: production deployment

- Back up staging and the target production site; record the known-good release commit.
- Publish the approved theme and WordPress content using the agreed hosting workflow. Verify the domain DNS, SSL, redirects, permalinks, no mixed content, and website visibility. Remove staging-only access controls from production only; keep staging private.
- Confirm the privacy/terms/cookies policies and data flows. Configure optional analytics or consent mechanisms only if required and approved. Verify the XML sitemap and submit through the approved Search Console account when available.
- Perform a production smoke test: homepage, navigation, service pages, portfolio, estimator, both enquiry routes, email delivery, robots/canonical metadata and backups. Use safe test data.
- If a critical issue occurs, revert to the known-good theme release and appropriate backup, then investigate on staging.

## Phase 12: post-launch monitoring

- Check enquiry receipt, email delivery, errors, forms, SSL, backups and restore capability regularly.
- Review WordPress/plugin updates in staging before production. Follow up on site performance, accessibility and SEO indexing as content grows.
- Maintain approved rates, genuine content, social profiles, work permissions and policy information. Keep credentials and private enquiry data out of Git.

The theme source can be completed independently of hosting. Actual LocalWP validation, domain purchase, private staging, production release and monitoring require the owner's environment and release decisions.

## Images

Original generated editorial assets created for the theme under `assets/images/`:

- `studio-hero.webp`: bright studio workspace with a laptop, design materials and clear negative space.
- `service-design.webp`: art-directed wireframes, typography, tablet and swatches.
- `service-build.webp`: conceptual unbranded desktop and mobile interfaces.
- `service-grow.webp`: conceptual marketing/analytics planning materials.
- `studio-share.jpg`: resized social-preview derivative of the studio hero.

These are illustrative visual assets, not photographs of Nusiq personnel or evidence of client deliverables. The web assets are optimized for local hosting and do not need a remote image service.

