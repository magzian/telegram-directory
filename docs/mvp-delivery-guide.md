# Exotic Telegram Directory MVP Delivery Guide

## Purpose

This guide defines the smallest product that is useful to visitors and maintainable by the Socials team. The MVP is successful when a visitor can discover a relevant, reviewed Telegram channel and safely follow a working join link, while the team can maintain the listings and understand basic usage.

The directory is country-first. It prioritizes Exotic-owned channels and may show manually approved partners only when they are clearly labelled.

## MVP outcome

```text
Socials maintains verified channels
        ↓
Visitor chooses a country and finds a channel
        ↓
Visitor opens a listing and joins Telegram
        ↓
The directory records a join-link click
        ↓
The team can resolve reports and broken links
```

## In scope

### 1. Public directory

- Homepage with a clear directory purpose and country selection.
- Indexable country pages with a short, editable local introduction.
- Live channels only, with Exotic-owned channels listed before partner channels.
- Search by channel name/topic and filters for country, ownership, category, language and status where relevant.
- Clear labels for Official Exotic, approved partner, and featured placement. Featured must never be presented as popularity.
- Responsive, keyboard-accessible channel cards and detail pages.
- Empty states that state when no verified inventory exists; do not publish thin country/category pages.

### 2. Channel listings and join flow

Every public channel needs:

- Stable internal ID, Telegram username/chat ID where available, canonical slug and primary join URL.
- Title, summary, country, category, language, ownership type and listing status.
- Last-verified time and an honest availability/freshness message.
- A Join Telegram button that records one `channel_join_click` before redirecting to the approved primary link.
- A safe unavailable state when the primary link is missing, disabled or expired.
- A report-channel form for broken links, scams, illegal content and other issues.

### 3. Channel operations admin

Socials must be able to manage the initial channel inventory without a developer:

- Secure login with role-based permissions.
- Add, edit, archive and publish channels.
- Add and verify primary Telegram links; only active, approved links can be public.
- Import the initial approximately 40 owned channels from a reviewed CSV template.
- Manage countries, categories, ownership labels and country feature order.
- See channels that are draft, inactive, unavailable, suspended or archived.

Changes to channel ownership, primary join URLs and Telegram permissions require an approval/audit record.

### 4. Moderation, compliance and trust

- Adult-only notice and links to privacy, terms and reporting policies.
- Manual review before any partner listing is public.
- Moderator queue containing report reason, listing, submitted time, reviewer, status and resolution.
- Ability to suspend or remove a listing quickly without redirecting visitors to an unrelated destination.
- No republishing of explicit Telegram content or ingestion of Telegram member identities, private messages or private content.

### 5. Basic measurement

- Consent-aware analytics for page views, searches/filters, visible channel-card impressions, channel join clicks and Exotic outbound clicks.
- Daily aggregate click records by channel, country, placement and campaign.
- Join clicks reported separately from confirmed joins and total channel subscriber change.
- Basic operations view for link health, reports and the recent click count by channel/country.

### 6. SEO and deployment essentials

- Clean country and channel URLs, unique page title/meta fields, canonical URLs and an XML sitemap.
- `noindex`/canonical strategy for filtered search URLs.
- Mobile-first pages usable at 360px width.
- Docker deployment with PostgreSQL, Redis, queue worker, scheduler, application logs and routine database backup plan.

## Definition of done

The MVP is ready for controlled public launch when all conditions below are true.

- Socials can import and publish the verified owned-channel register without developer intervention.
- A visitor can complete homepage → country → channel → Telegram on a mobile browser.
- Each public Join Telegram action is recorded once, and disabled links cannot be joined.
- The Nigeria launch page has useful local copy, official listings first, and a clearly labelled contextual Exotic link when configured.
- A report reaches the moderation queue and can be resolved with a recorded outcome.
- A non-authorized user cannot alter channel ownership, links or publication state.
- Public pages have valid titles, canonicals and sitemap entries; filter combinations do not create crawl traps.
- Deployment restores successfully from a clean database plus migration/seed or approved import, and application/queue/scheduler logs are reachable.
- Legal/compliance approves the adult-access approach and partner-listing policy for launch countries.

## Explicitly deferred

Do not delay the usable directory for these features:

- Confirmed join attribution from Telegram invite links and bot/admin events.
- Subscriber polling, post/reaction/view collectors, 7/30-day growth and trending rankings.
- Partner self-service portal, paid listings, cross-promotion agreements and finance reporting.
- City pages, recommendations, bookmarks, A/B tests and push/email automation.
- Full language localisation beyond reviewed launch-market content.
- Retention cohorts and cross-platform user-level attribution.

These require permissions, historical data, legal review or operational maturity. Until then, show availability and data-coverage limitations rather than estimates.

## Delivery sequence

1. **Channel operations:** Admin roles, channel CRUD, primary-link verification, CSV import, country/category management and audit records.
2. **Trust controls:** Adult notice, policies, reporting queue, suspension flow and manual partner approval.
3. **Public completion:** Full filters, editable country content, SEO metadata/sitemap and broken-link handling.
4. **Measurement:** Consent-aware event implementation, basic operations dashboard and documented KPI definitions.
5. **Launch readiness:** Import real inventory, run mobile/accessibility/SEO QA, verify backup recovery and receive compliance sign-off.

## Decisions needed before implementation continues

- Launch countries and the verified Socials-owned channel register.
- Role-to-permission matrix and MFA/identity-provider choice.
- Adult access and country-specific legal policy approved by compliance.
- Production analytics consent model, GA4 property IDs and approved conversion events.
- CSV import format, channel ownership verification process and the responsible reviewer for link changes.

## Current setup command

After registering an account, an existing administrator can grant access to the channel register:

```bash
docker compose exec app php artisan directory:grant-role user@example.com socials
```

## Pre-launch data check

Run this after importing the reviewed register and resolving operations work:

```bash
docker compose exec app php artisan directory:launch-readiness
```

It fails when a published country lacks local copy, a live channel has no active primary link, partner listings await review, or moderation reports remain open. It does not replace compliance approval, accessibility QA, or a backup-restore test.

Read [backup recovery](backup-recovery.md) before scheduling backups or running a recovery drill.

Use `admin` only for technical administrators. Socials users can manage the channel register but should not receive broader infrastructure permissions.
