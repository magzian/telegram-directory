# Remaining Product Priorities

## Purpose

This is the delivery register for work still required by the original **Exotic Telegram Directory Functional Requirements** document. It was reconciled against the implemented repository on 15 December 2026. It complements [functional-specification.md](functional-specification.md): that document defines the product strategy and release sequencing; this one names the remaining deliverables, prerequisites, and acceptance evidence.

“Implemented foundation” means the data model or workflow exists in this repository. It does not mean that production evidence, permissions, legal approval, or real-data validation is complete.

## What is already materially implemented

- Country-first public directory, country/category/language/ownership discovery, public channel detail pages, tracked Telegram join redirects, reports, moderation, suspension, canonical URLs, and sitemap controls.
- Channel register CRUD, audit records, reviewed all-or-nothing CSV import, link health checks, manual metric snapshots, dormant metric collection structure, operations alerts, and invite-link registry.
- Partner review/submission/agreement foundations, time-limited partner featured placements, campaign UTM registration, controlled directory-to-Exotic redirects, and aggregate referral-click reporting.
- Google sign-in foundation, production super-admin configuration, role management, Docker, CI checks, queue, scheduler, backup command, and recovery guidance.

## Launch gates: required before a controlled public launch

| Priority | Remaining requirement | Original requirement area | Owner and evidence |
| --- | --- | --- | --- |
| P0 | Import the reviewed owned-channel register and verify ownership, country, category, primary URL, and live status samples. | CH-01, CH-02, ADM-02 | Socials; approved source register plus import/review evidence. |
| P0 | Replace draft legal copy and approve age-access, country restrictions, partner rules, reporting/takedown procedure, and retention/deletion basis. | SAFE-01 to SAFE-08 | Compliance; signed approval and effective dates. |
| P0 | Configure production domain/TLS, Google OAuth callback, secrets, GA4, Search Console, direct Exotic destinations, and UTM dictionary. | ADM-01, AN-01, AN-04, AN-15 | Engineering and Marketing; production validation records. |
| P0 | Run mobile 360px, keyboard, screen-reader/semantic, error-state, metadata, canonical, sitemap, and Core Web Vitals QA. | PUB-02, PUB-04, SEO-01 to SEO-04, technical requirements | QA/SEO; checklist with defects resolved. |
| P0 | Run and record a disposable backup-restore drill, including migrations, scheduler, queue, and health checks. | ADM-10, reliability requirements | Engineering; dated restore result and recovery time. |
| P0 | Enforce production MFA and complete the role-to-permission matrix. | ADM-01 | Engineering/Compliance; tested access matrix. |

## Highest-value builds next

### 1. Telegram Posting Bot

The original document assigns Socials ownership of Telegram posting and requires authorized new/edited channel-post updates (TG-04). The directory needs an internal, approval-controlled publisher for Exotic-owned channels; it must not publish explicit previews to the public directory or collect member identities.

Initial scope:

- Implemented foundation: internal text/media/button templates, administrator template and campaign approval, multi-channel campaigns with random approved-template selection, optional end date and repeating interval, dedicated queue, Bot API delivery, delivery/failure history, and per-channel readiness checks.
- Draft text posts for an eligible Exotic-owned channel with an optional approved CTA URL.
- Socials creates drafts; an administrator approves and can publish immediately or schedule a future post.
- A queued job sends only an approved post through the Telegram Bot API after verifying channel, permission-readiness, environment configuration, and scheduled time.
- A minute scheduler dispatches due posts. Failures are explicit and auditable; no silent retries that duplicate a post.
- Store Telegram message ID, published time, author, approver, schedule, status, and a safe failure code. Bot tokens remain environment secrets, never database/browser values.

Follow-on scope:

- Receive permitted `channel_post` and `edited_channel_post` updates and reconcile them against directory-published posts.
- Record approved minimal post metadata, then permitted reaction/view/forward snapshots where access allows.
- Add campaign-specific CTA/UTM allow-lists, asset-virus scanning, revisions, renewal/reminder notifications, and post-performance reporting only after permissions and content-compliance rules are approved.

Acceptance evidence: a bot that is an administrator in a non-production test channel receives exactly one approved scheduled post; an unavailable permission, disabled integration, or failed Telegram API response does not create a duplicate post and leaves a visible failure state.

### 2. Authorized Telegram data collection

| Requirement | Remaining work | Dependency |
| --- | --- | --- |
| TG-01 | Central credential/permission registry beyond the current per-channel readiness record. | Secret manager and Socials authorization. |
| TG-02, TG-03, TG-08 to TG-10 | Enable member-count snapshots, retries/backoff, fresh/unavailable states, and permission/freshness alerts. | Bot admin permissions, Telegram eligibility, rate limits. |
| TG-04 to TG-07 | Channel-post updates, reaction counters, views/forwards through authorized MTProto where eligible, and channel statistics. | Separate Bot API/MTProto security review. |
| TG-11, TG-12 | Bot-created source-specific invite links and aggregate confirmed joins. | Rights to create links and receive reliable join events. |

### 3. Editorial and SEO workflow

- Complete CMS scope for homepage, category, article, FAQ, and channel editorial content (SEO-01).
- Add content draft → review → approved → published lifecycle, revision history, ownership, and last-substantive-update log (SEO-05, SEO-10).
- Add structured breadcrumbs and eligible schema, then reviewed translations/hreflang and language switching (SEO-03, SEO-06, SEO-08).
- Add controlled redirect management and eligible related-country/category links (SEO-09, LOC-08).
- Keep city pages gated by inventory, unique reviewed content, SEO approval, and demand (LOC-07); they are not a launch requirement.

### 4. Measurement and operational reporting

- Validate GA4 destination sessions, engaged sessions, key events, conversions, source/country/destination breakdowns, and tracking-gap monitoring (AN-04, AN-07, AN-15, AN-20, AN-25 to AN-27).
- Add a reconciled KPI dictionary showing formula, source, freshness, aggregation level, and permission caveats (AN-30).
- Add controlled CSV exports, baseline/target configuration, scheduled internal reports, and country/channel reviews (AN-13, AN-29).
- Build invite-confirmed joins, cross-promotion attribution, cost tracking, and retention cohorts only where lawful permissions and sufficient historical data exist (AN-09, AN-17, AN-21 to AN-24).
- Add anomaly checks for duplicate delivery, suspicious traffic/click patterns, removed links, and partner claims (AN-28).

### 5. Rankings and public discovery expansion

- Build ranking inputs only after verified, fresh history exists: popular, growth, trending, most-viewed posts, and engagement (TR-01 to TR-07).
- Every ranking must display time window, source, freshness, eligibility threshold, exclusions, and insufficient-data state. Promotional placements remain separate (TR-04, TR-08).
- Add similar channels and permitted post links to channel detail pages only after the related-data policy is approved (CH-09).

### 6. Partner commercial maturity

- Public partner submission intake with controlled contact consent, ownership proof, review states, and ongoing rechecks (PAR-01 to PAR-03, SAFE-05).
- Renewal reminders and removal controls for promotional placements; an expired feature must not remove an approved editorial listing (PAR-06, PAR-07).
- Partner-restricted portal, campaign/delivery evidence, exposure reporting, and controlled CSV exports (ADM-11, partner P2 requirements).
- Invoice, payment, refund, discount, net-cash, operating-cost, and currency reporting. Barter exposure must remain noncash (AN-22, AN-23).

### 7. Trust, security, and operations hardening

- Add report urgency/evidence, takedown escalation, appeal handling, and documented response ownership where Compliance approves the process (SAFE-02 to SAFE-08, ADM-07, ADM-08).
- Add auditable approval/rollback workflow for text, settings, and placement changes (ADM-03, ADM-12).
- Add production secret-manager integration, dependency monitoring, cache/uptime health, webhook idempotency, deployment rollback verification, and queue failure escalation.
- Add channel-register/content metadata export and prove recovery against the exported/backup data (ADM-10).

## Explicitly deferred until prerequisites exist

- City directories, broader localization, richer editorial collections, related-location navigation, recommendations, bookmarks, A/B testing, and opt-in push/email promotion.
- Personalized or cross-platform identity attribution, member-list ingestion, private-message ingestion, private-content ingestion, or automatic explicit-media previews.
- Subscriber-growth or post-popularity rankings with insufficient history; missing data must remain unavailable, never zero.

## Requirement reconciliation note

The original Word document has a broader ambition than the MVP delivery guide. The items above are therefore the complete known backlog at the product-requirement level, grouped by dependency rather than treated as an unprioritized feature list. Before each new increment, add the requirement ID, release target, owner, data/permission dependency, compliance impact, acceptance test, and monitoring signal to the relevant specification and tests.
