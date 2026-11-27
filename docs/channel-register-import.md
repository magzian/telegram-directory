# Channel Register CSV Import

## Purpose

Socials can load the reviewed owned-channel register without a developer from **Dashboard → Open channel register → Import CSV**. The importer is deliberately limited to `.csv` files, validates every row before writing any data, and updates an existing listing when its `slug` matches.

## Safe workflow

1. Download the template from the import screen.
2. Populate it with the reviewed register. `country_iso_code` must be an existing two-letter country code, and `category_slug` must be an existing active category slug.
3. Keep **Validate only** selected and submit the file.
4. Correct every reported row issue. No records are created during validation.
5. Clear **Validate only** and import the same reviewed file.
6. Inspect the channel register, then open a sample public channel and verify the Telegram join destination.

## Required values

`title`, `slug`, `summary`, `country_iso_code`, `locale`, `owner_type`, and `status` are required. Use `exotic` or `partner` for ownership, and an allowed listing status such as `draft`, `pending_verification`, or `live`.

For a public channel, set `status` to `live`, give it a valid `primary_url`, and set `link_is_active` to `true`. A live listing with an unavailable or inactive primary link remains safely unavailable from the public join flow.

## Guardrails

- The column headings must remain exactly as provided by the template.
- Maximum upload size is 2 MB.
- Import errors prevent all writes; a bad row never creates a partial register.
- The importer does not create countries or categories. Create and review those records before the import.
