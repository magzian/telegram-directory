# Exotic Adult Telegram Directory: Functional Specification

## Purpose and status

This is the living product specification for the Exotic Telegram Directory. It turns the original product-requirements document into a build sequence that can be implemented, tested, operated, and approved safely. It supersedes no legal decision or market-specific compliance requirement.

The product is a country-first, adult Telegram channel directory operated by Exotic. It helps visitors find reviewed channels, grows owned Telegram audiences, and measures referral traffic to approved Exotic destinations. It may later support curated partners and paid placements. It is not an open crawler, a booking product, or a repository of Telegram member data, direct messages, or explicit media.

## Product principles

1. **Trust before scale.** A reviewed owned listing with a working join link is more valuable than a large unverified catalog.
2. **Country first.** Countries are the launch unit. City pages need enough unique inventory, editorial value, and proven search demand before indexing.
3. **Never manufacture data.** Join clicks, confirmed joins, total subscriber change, and website conversions are separate measures. Missing telemetry is shown as unavailable, not zero.
4. **Exotic-owned channels lead.** Partner and promotional placements are clearly labelled and never represented as editorial popularity.
5. **Explicit content stays in Telegram.** The directory publishes safe metadata and editorial descriptions, not scraped private content or automatic explicit previews.
6. **Every operational claim needs an owner.** Socials owns channels and links; Marketing owns campaign/GA4 validation; Compliance owns policy approval; Engineering owns platform health and backup recovery.

## Business outcomes and KPI hierarchy

The scorecard must keep four primary outcomes distinct:

| KPI | Definition | Earliest release | Source of truth |
| --- | --- | --- | --- |
| Directory-attributed Telegram joins | Confirmed joins through approved directory-specific invite links where permissions allow | P2 | Telegram invite/member telemetry |
| Directory-to-Exotic outcomes | Destination GA4 sessions, agreed key events, and qualified conversions from tagged direct links | Launch readiness | Destination GA4 property |
| Cross-promotion joins | Confirmed partner-campaign joins via a distinct tracked invite link | P2 | Telegram invite/member telemetry |
| Listing revenue | Cash collected less refunds; never barter value | P2 | Finance/payment record |

Supporting metrics are page and card impressions, search/filter use, join clicks, link health, verified-listing share, organic search performance, subscriber snapshots, attribution coverage, and moderation response time. A click is not a confirmed join; a subscriber delta is not directory attribution; a Telegram-to-Exotic visit is not automatically a directory-assisted conversion.

## Current foundation

The following is already implemented and remains the baseline:

- Public homepage, country and channel pages, owned/partner labels, search and country/category/language filters.
- Live-listing-only public exposure, canonical/filter `noindex` strategy, XML sitemap, editable country copy and metadata.
- Channel register CRUD, reviewed CSV validation/import, active primary links, audit records, reports, moderation resolution, suspension, and partner review.
- Consent-aware first-party aggregates for page views, filters, visible-card impressions, and join clicks.
- Operations view for link health, open reports, pending partner reviews, and recent clicks.
- Google sign-in foundation, production super-admin configuration, and role administration; OAuth remains disabled until an HTTPS domain callback is available.
- Docker stack, CI checks, PostgreSQL/Redis, worker/scheduler, backup command, and recovery runbook.

The launch requirements below are not automatically satisfied by this foundation: real inventory, legal approval, mobile/accessibility QA, production analytics configuration, a tested restore, and a domain/TLS setup are still external gates.

## Roles and authority

| Role | Core authority | Must not do without approval |
| --- | --- | --- |
| Super admin | All routes, user access, technical recovery | Bypass legal or finance governance |
| Socials | Manage owned channel register, links, verification, imports | Publish unreviewed partners |
| SEO/content | Country copy, metadata, translations, indexing review | Alter ownership, invite links, or publication state without the required workflow |
| Marketing/analyst | Campaign metadata, UTM validation, reporting access | Claim unverified attribution |
| Moderator/compliance | Review reports, suspend/remove listings, record outcomes | Alter infrastructure or financial terms |
| Partner coordinator | Partner workflow, agreements, placement dates and proof | Publish before trust/compliance approval |
| Partner user | P2: only their submission and campaign status | Access other listings or internal metrics |

Production login is Google-only when enabled. The configured super-admin email is infrastructure configuration, not database seed data. All non-super-admin access must be assigned through the user-access screen and remain auditable.

## Public experience requirements

### Discovery and page architecture

| ID | Requirement | Release | Acceptance signal |
| --- | --- | --- | --- |
| PUB-01 | Homepage explains the directory, adult-access context, countries, and featured verified inventory | Done | Visitor can enter a country path without ambiguity |
| PUB-02 | Country pages show useful local editorial copy before or alongside live listings without burying mobile discovery | Done, QA pending | Listings remain readily reachable at 360px |
| PUB-03 | Search and filters support country, category, ownership and language | Done | Filtered URLs retain the country canonical and `noindex,follow` |
| PUB-04 | Channel cards show ownership, category, availability/freshness and a clear action | Done, QA pending | No live card has a disabled/unknown destination presented as joinable |
| PUB-05 | Channel detail pages explain the listing and provide an approved tracked Telegram join route | Done | One click records one aggregate join-click event before redirect |
| PUB-06 | Country FAQ, translations, related editorial links, and city pages are added only where reviewed content and demand justify them | P2/P3 | No thin indexable page is published |

### Trust and safety

| ID | Requirement | Release | Acceptance signal |
| --- | --- | --- | --- |
| SAFE-01 | Legally approved adult-access model and launch-market restrictions | Launch gate | Compliance sign-off recorded before public launch |
| SAFE-02 | Public report path for broken links, scams, illegal material, and other concerns | Done | Report enters queue with outcome and reviewer |
| SAFE-03 | Immediate suspension removes public exposure and never redirects to unrelated channels | Done | Suspended listing cannot be joined |
| SAFE-04 | Partner listings are manually screened for ownership, content, agreement, and compliance | Done foundation | No pending partner can become public |
| SAFE-05 | Privacy, terms, and reporting policies contain approved—not draft—copy | Launch gate | Approved version and effective date are published |

## Channel operations and data

### Channel register

Every channel has an immutable internal ID, country, category, language, owner type, status, canonical slug, Telegram identifiers where available, summary, primary approved link, verification time, and change audit trail. A public channel requires `live` status and an active primary link.

| ID | Requirement | Release | Dependency |
| --- | --- | --- | --- |
| CH-01 | Import reviewed owned inventory with all-or-nothing CSV validation | Done; real-data gate | Socials-reviewed source register |
| CH-02 | Link verification state, expiry, and safe unavailable state | Done foundation | Operations review process |
| CH-03 | Automated link verifier with retry/backoff and incident task | Next build | Approved verification method and rate limits |
| CH-04 | Subscriber snapshot collector with source, freshness, permission state, and availability labels | P2 | Bot/admin/MTProto eligibility and secret store |
| CH-05 | Invite-link registry for controlled source attribution | P2 | Socials admin rights and consented measurement design |
| CH-06 | Explicit data-quality fields: last synced, insufficient history, unavailable, failed | P2 | Collector implementation |

No collector may ingest Telegram member identities, private messages, or private content. Store only the minimum aggregate data needed for approved metrics.

### Telegram publishing

| ID | Requirement | Release | Acceptance signal |
| --- | --- | --- | --- |
| BOT-01 | Internal approval-controlled Telegram publishing to Exotic-owned channels through the Bot API | Foundation complete; production configuration gate | Socials can draft reusable text/media/button templates; administrators approve templates and campaigns; a campaign randomly selects an approved template and creates one post per target channel at each interval; successful delivery records Telegram’s message ID; failed/uncertain delivery creates an operations alert and requires manual channel verification |

BOT-01 stores post copy and an optional approved Telegram-to-Exotic call-to-action button internally. It supports approved JPEG/PNG/WebP images, MP4 video, and PDF documents uploaded to private application storage. Campaign schedules have a start/end time and a minimum 15-minute interval; a delayed scheduler creates one due set, rather than a catch-up flood. It does not show post copy on public directory pages, consume incoming updates, ingest member identities, or retry sends automatically: a timed-out request may already have produced a message, so duplicate avoidance takes priority over blind retry. The bot token stays in the production environment only, and `TELEGRAM_POSTING_ENABLED` remains false until Socials has confirmed the bot’s administrator rights in each target channel.

### Partner and commercial workflow

| ID | Requirement | Release | Acceptance signal |
| --- | --- | --- | --- |
| PAR-01 | Internal partner review queue and approval audit | Done foundation | Moderator/compliance workflow signed off |
| PAR-02 | Submission form with ownership evidence, contact consent, and terms | P2 | Legal/privacy copy and owner assignment |
| PAR-03 | Cross-promotion agreement with deliverables, dates, tracked links, and proof | P2 | Partnership process |
| PAR-04 | Featured placement start/end dates and automatic expiry | P2 | Placement model and disclosure design |
| PAR-05 | Partner portal restricted to own listings/campaigns | P2 | Identity and authorization review |
| PAR-06 | Invoice, paid, refunded, and net-cash reporting | P2 | Finance system/data owner |

## Editorial, SEO, and acquisition

### SEO and content

The directory must be an independent discovery property, not a proxy for escort-directory booking searches. Every indexable page needs unique reviewed value, title/meta, canonical, and appropriate internal links.

| ID | Requirement | Release | Acceptance signal |
| --- | --- | --- | --- |
| SEO-01 | Homepage, published country pages and live channels in sitemap | Done | Sitemap contains no draft/invalid pages |
| SEO-02 | Filter combinations noindex to prevent crawl traps | Done | Canonical remains the base country page |
| SEO-03 | Country keyword/page mapping, local copy, and country rollout order | Launch gate | SEO approves initial country set |
| SEO-04 | Reviewed translations, language switcher, and hreflang | P2 | Editorial translators and quality review |
| SEO-05 | City pages only with demand, local inventory, and unique copy | P3 | City eligibility checklist passes |
| SEO-06 | Search Console property, monitoring, and structured production metadata review | Launch gate | Property verified and baseline captured |

### Acquisition and UTM rules

All direct links from the directory to an Exotic destination use a controlled UTM convention. Telegram-post links, blog/tube/partner inbound links, and direct directory outbound links are distinct journeys. Required fields are source, medium, campaign, content, destination property, country, placement, and owner.

Campaign data should be stored as a first-class entity in P2. It must support start/end dates, destination, creative/placement, country, owning team, and validation result. Do not claim a destination conversion from an outbound click without the destination GA4 event.

## Measurement roadmap

| Phase | Capability | Rule |
| --- | --- | --- |
| Current | Consent-aware directory aggregates and join clicks | Aggregate only; no Telegram-person identities |
| Launch readiness | GA4/GSC configuration, approved UTM dictionary, direct Exotic outbound event validation | Report direct directory-to-Exotic outcomes separately |
| P2 | Authorized invite-link confirmed joins, channel snapshots, sync health, source coverage | Count only explicit eligible telemetry |
| P2 | Weekly scorecard, CSV export, country/channel/source comparisons | Show freshness and coverage beside every metric |
| P3 | Cohorts, experimentation, unit economics, and richer attribution analysis | Only after data reliability and legal basis are confirmed |

The management scorecard should show: confirmed directory joins; directory-to-Exotic sessions/key events; cross-promotion joins; listing cash revenue; total subscriber change; join-click rate; link health; data coverage; and the observed-as-of time.

## Non-functional requirements

| Area | Requirement |
| --- | --- |
| Accessibility | WCAG 2.2 AA target; keyboard-operable filters/forms/dialogs, visible focus, labels, errors, contrast, and responsive 360px flow |
| Performance | Server-rendered indexable HTML; target field-data p75 LCP ≤2.5s, INP ≤200ms, CLS ≤0.1 where feasible |
| Security | HTTPS, production Google sign-in, role gates, least privilege, CSRF/server validation, secret management, audit logging, dependency audits |
| Reliability | PostgreSQL, Redis, queue worker, scheduler, health/log access, idempotent retries for future Telegram jobs |
| Resilience | Daily encrypted off-host backup, documented recovery objective, disposable restore drill, deployment rollback procedure |
| Privacy | Minimal personal data; retention/deletion policy; consent-aware analytics; no prohibited Telegram ingestion |

## Delivery roadmap

### Release 0: controlled-launch readiness

This is the immediate priority before additional product scope.

1. Obtain a domain, TLS, final `APP_URL`, and Google OAuth redirect configuration.
2. Configure the super admin, invite initial operators, and enable Google OAuth only after the callback works over HTTPS.
3. Import the verified owned-channel register; resolve link, country-copy, partner-review, and moderation exceptions.
4. Replace draft policy wording with compliance-approved launch-country copy.
5. Configure GA4, GSC, approved direct Exotic destinations, and UTM naming; validate real destination sessions.
6. Run mobile, keyboard, screen-reader/semantic, metadata, sitemap, and error-state QA.
7. Run and record a disposable backup-restore drill.
8. Run `directory:launch-readiness`, launch one country, and monitor before expanding.

### Release 1: verified operations and data collection

Build the link-verification job, collector credential registry, queue monitoring, snapshot schedule, sync history, data-quality warnings, and operational alerting. Do not add a public ranking until snapshots are sufficiently fresh and authorized.

### Release 2: attribution, partner operations, and rankings

Add directory-specific invite links, confirmed-join aggregates, campaign placements, partner submission/agreement workflow, scheduled internal reporting, and transparent rankings. A ranking must disclose its inputs, time window, freshness, minimum observations, and exclusions; promoted placement must remain separate.

### Release 3: localized scale and optimization

Add reviewed translations/hreflang, carefully eligible city hubs, richer editorial collections, partner self-service, exports, experiments, and automation. Add recommendations only when there is sufficient coverage and a defensible relevance signal.

## Release gates

No release may pass merely because the code deploys. Each gate needs named evidence.

| Gate | Required evidence |
| --- | --- |
| Inventory | Reviewed register imported; ownership, link, country, category, and status samples checked |
| Compliance | Adult access, policies, partner rules, reporting/takedown procedure, and launch-country restrictions approved |
| Security | Google OAuth and super-admin tested on HTTPS; least-privilege users reviewed; secrets absent from Git |
| Measurement | GA4/GSC property access confirmed; UTM dictionary tested on destination properties; coverage caveats documented |
| Quality | Mobile 360px, keyboard, core flows, reports/suspension, SEO metadata/canonicals/sitemap QA completed |
| Recovery | Fresh backup restored in a disposable environment; migrations, health, and launch readiness pass; time/result recorded |
| Operations | Logs, queue, scheduler, link issues, and escalation owner are reachable |

## Explicitly deferred

Do not treat these as launch blockers: city pages, full localization, partner self-service, paid-listing finance automation, user bookmarks, personalized recommendations, A/B tests, push/email promotion, confirmed join attribution where Telegram permissions are absent, subscriber growth rankings without history, and cross-platform individual-level attribution.

## Requirement lifecycle

For each new increment, add or update: the requirement ID, owner, release target, acceptance test, data source/permission dependency, privacy/compliance impact, and monitoring signal. Update [MVP traceability](mvp-traceability.md) after delivery, but use this document for full-scope prioritization and product decisions.

## Research notes

The benchmark supports three design choices:

- [ChatCrawler](https://chatcrawler.app/) demonstrates fast global search, language/category discovery, transparent “no data” handling, and rankings based on stated measures; its mass public-crawl model is not appropriate for Exotic’s curated adult directory.
- [Telemetrio’s Nigeria catalog](https://telemetr.io/en/catalog/nigeria) demonstrates country-hub SEO, filters, explicit metric columns, charts, and verification signals; Exotic should adopt metric transparency only when authorized data is available, not display superficial rankings.
- [TGStat](https://tgstat.com/) is a useful benchmark for channel analytics and catalog depth, but the product should differentiate through owned-channel trust, local editorial usefulness, compliance, and attributable Exotic referral outcomes rather than catalog size.

The original requirements document remains the source for detailed requirement identifiers, Telegram data limitations, role responsibilities, event dictionary, and acceptance criteria. This specification deliberately sequences those ambitions so launch work does not depend on unavailable Telegram permissions or unapproved legal/commercial processes.
