# MVP Requirement Traceability

| Requirement area | Foundation delivered | Next implementation increment |
| --- | --- | --- |
| PUB-01 to PUB-06 | Responsive home, country route, public labels, search plus ownership/category/language filters, canonical URLs and filter `noindex` | Optional sort options |
| LOC-01 to LOC-06 | Country/category administration, editable country content and country-page metadata | Country feature-order administration |
| CH-01 to CH-06 | Stable IDs, Telegram metadata, status, safe tracked join route, reports and link-health view | Link verifier and visible freshness details |
| TG-01 to TG-10 | Snapshot/link schema, per-channel readiness, dormant collector structure, and Bot API posting foundation | Credential registry, inbound Bot API updates, authorized metrics collector, queue monitoring, and freshness alerts |
| BOT-01 | Administrator-approved templates, media/buttons, repeating multi-channel campaigns, random selection, scheduled dispatch, dedicated queue, Bot API delivery history, alerts, and no-duplicate retry posture | Non-production Bot API acceptance test, incoming post reconciliation, asset scanning/revisions, UTM allow-lists, and post-performance reporting |
| AN-01 to AN-20 | Consent-aware first-party aggregate page views, filters, card impressions, join clicks and seven-day channel/country operations view | Optional GA4 configuration and broader KPI rollups |
| ADM-01 to ADM-10 | Breeze auth, role checks, channel register, reviewed CSV importer, country/category administration and audit trail | MFA and policies |
| SAFE-01 to SAFE-10 | Live-only exposure, rate limits, report intake, resolution, suspension, change auditing, partner approval, adult notice and draft policy pages | Compliance approval of the adult-access and legal-policy wording, plus monitoring |
| SEO-01 to SEO-05 | Canonical public URLs, filtered-page `noindex` strategy and XML sitemap for published country/live channel pages | Production metadata review and Search Console submission |

## Decisions still required before production

- Final domain and country rollout order.
- Legal age/access design and country-specific restrictions.
- Verified Socials channel inventory, approved join URLs and bot/admin permissions.
- Production analytics consent model, GA4 property IDs and approved conversion events.
- Identity provider/MFA choice and the operational role-to-permission matrix.
