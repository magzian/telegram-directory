# Exotic Telegram Directory Architecture

## MVP boundary

The MVP is a country-first public directory and an operational channel register. It deliberately does not claim confirmed Telegram joins unless an authorized invite-link integration is installed. A click to Telegram, a confirmed join, and total subscriber change remain separate measures.

## Stack

Laravel 13 provides the server-rendered application boundary, jobs, security controls and data model. Inertia with Vue 3 provides the public and authenticated application screens without splitting the product into a separate API and SPA. SQLite is suitable locally; production should use PostgreSQL, Redis queues/cache, object storage and a managed scheduler.

## Bounded contexts

| Context | Owns | MVP status |
| --- | --- | --- |
| Directory | Countries, categories, public channel profiles, discovery | Implemented foundation |
| Channel operations | Telegram identifiers, primary links, verification, snapshots | Channel register, reviewed CSV importer, change audit records and link-health operations implemented; automated verification next |
| Measurement | Click rollups, future confirmed-join aggregates, KPI definitions | Consent-aware aggregate directory events, join-click rollup and basic operations dashboard implemented |
| Trust | Listing status, reports, review/audit records | Report intake, moderator queue, suspension, change auditing and partner approval implemented; legal access controls next |
| Editorial | Country content, metadata, review/publish lifecycle | Country/category administration and public metadata implemented; audit records next |

## Key data rules

- The immutable internal `channels.id` is the product identifier. Telegram usernames are mutable external attributes.
- Only `status=live` channels can appear publicly or be joined.
- A primary link must be active before a join destination is exposed.
- Subscriber snapshots are timestamped observations. Missing permission and insufficient history are explicit states, never zero.
- Public analytics are aggregates; no Telegram member identities or DMs are stored.

## Public request flow

```text
Visitor → country URL → live channel query → Vue/Inertia page
Visitor → /channel/{slug}/join → daily click rollup → approved Telegram URL
Visitor → report form → moderation report → reviewer queue → resolution or listing suspension
```

## Delivery order

1. Import the verified Socials register; do not use the demonstration seeder in production.
2. Add authenticated CRUD and approval/audit workflow for Socials, SEO and moderation roles.
3. Add Bot API credential vault, scheduled snapshot jobs, freshness alerts and explicit availability states.
4. Configure consent-aware GA4/GSC plus destination-site UTM validation.
5. Add partner workflow, invite attribution and rankings only after permissions and historical data exist.

## Security and operations

Admin access requires verified accounts, MFA and role checks before production. Store Telegram credentials outside the database in a secret manager. Webhooks must be idempotent; polling jobs need rate limiting and retry/backoff. Add backup restoration tests, dependency monitoring and audit logging before launch.

## Public indexing

`/sitemap.xml` contains the homepage, published active country pages and live channels belonging to those countries. Search and ownership filter combinations retain the country page as their canonical URL and return `noindex,follow`, preventing filter combinations from becoming crawl traps.

## Legal trust controls

Public directory pages present an adult-only notice until the visitor records an acknowledgement in an HTTP-only cookie. Privacy, terms and reporting-policy pages are intentionally marked as draft copy: compliance must approve their wording and the country-specific access approach before launch.
