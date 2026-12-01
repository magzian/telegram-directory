# VPS deployment

The GitHub Actions workflow runs checks on every pull request and on `main`:

- Composer validation and dependency audit
- PHP formatting and the Laravel test suite
- npm dependency audit and production asset build
- Docker Compose image build

Only a passing push to `main` reaches the deployment job. It connects to `/srv/exotic/stacks/tg-directory`, checks out the exact `origin/main` commit in detached HEAD mode, rebuilds the Compose stack, runs production migrations, caches Laravel configuration, and prints service status.

## One-time VPS setup

On the VPS, clone this repository at `/srv/exotic/stacks/tg-directory`, create a production-only `.env.docker` from `.env.docker.example`, set a unique `APP_KEY`, strong database passwords, and the final `APP_URL`. The deploy user must be able to run Docker without an interactive password prompt.

Configure repository Actions secrets:

- `DEPLOY_HOST`: `65.98.29.11`
- `DEPLOY_USER`: `magz`
- `DEPLOY_SSH_PRIVATE_KEY`: a dedicated deploy key whose public half is authorized for `magz`
- `DEPLOY_PORT`: optional; defaults to `22`

Create a GitHub Environment named `production` and require approval for its deployment job. Add a branch protection rule for `main` that requires the `verify` check before merge.

Do not add `.env.docker`, backups, or private keys to Git. The reverse proxy and domain/TLS routing are deliberately deferred until a domain is available.
