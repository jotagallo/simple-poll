# Simple Poll

<p align="center">
  <img src="docs/assets/screenshot1.jpeg" alt="Poll — voting view" width="48%" />
  &nbsp;
  <img src="docs/assets/screenshot2.jpeg" alt="Poll — results view" width="48%" />
</p>
Simple Poll is a production-style headless polling platform designed as both a practical codebase and a portfolio-grade full-stack reference.

It combines:
- **Drupal 11** for content entities, admin workflows, and REST resources.
- **Next.js 15** for a modern, real-time public voting experience.
- **Make + Lando** automation for reliable local developer operations.

## What This Project Demonstrates

- Custom Drupal entity modeling for polls, options, and votes.
- Poll-centric admin UX for managing options and vote history in context.
- Public REST API with CORS and anonymous vote deduplication via `X-Voter-Token`.
- Headless architecture with clear separation between backend domain logic and frontend presentation.
- Repeatable local workflows for install, seeding, and maintenance.

## Quick Start

```bash
# 1. Copy environment defaults
cp .env.example .env
cp client/.env.example client/.env.local

# 2. Start local services and install frontend dependencies
make up

# 3. Install Drupal, enable REST API, and seed sample data
make server-install-seed

# 4. Run the frontend
make client-dev

# 5. Stop local services when finished
make down
```

Open **http://localhost:3000** to vote and see live results.  
Drupal admin is at **https://simple-poll.lndo.site** (user: `admin` / pass: `admin`).

> **First time after a fresh install?** `server-install-seed` already runs `server-api-setup` for you. If you reinstall the module later, run `make server-api-setup` to re-enable the REST resources and permissions.

## Useful Commands

```bash
make help                        # Full command reference
make up                          # Start backend stack + install frontend deps
make down                        # Stop local containers/services
make server-up                   # Start only the backend stack
make server-down                 # Stop only the backend stack
make server-api-setup            # (Re-)enable REST endpoints + permissions
make server-db-export            # Export DB → server/dump/database.sql.gz
make server-db-import            # Restore DB from server/dump/database.sql.gz
make server-seed                 # Re-seed demo poll content
make server-reinstall-simple-poll # Wipe + reinstall module (dev only)
make server-cr                   # Rebuild Drupal caches
make server-test-simple-poll     # Run Drupal functional tests
make client-build                # Production build
```

## API Reference

The Drupal REST API is fully documented with a ready-to-import Postman collection at [`postman/`](postman/README.md).

| Method | Path | Description |
|--------|------|-------------|
| `GET` | `/api/simple-poll/polls` | List active polls |
| `GET` | `/api/simple-poll/polls/:id` | Get poll with options |
| `POST` | `/api/simple-poll/polls/:id/vote?_format=json` | Cast a vote |
| `GET` | `/api/simple-poll/polls/:id/results` | Live vote results |
| `GET` | `/api/simple-poll/languages` | Available site languages |

Vote deduplication uses the `X-Voter-Token` request header. A second vote with the same token returns `409 Conflict`.

## Documentation

- [docs/installation-macos.md](docs/installation-macos.md)
- [docs/installation-linux.md](docs/installation-linux.md)
- [docs/installation-windows.md](docs/installation-windows.md)
- [docs/architecture.md](docs/architecture.md)
- [docs/seeding.md](docs/seeding.md)
- [docs/testing.md](docs/testing.md)

## Repository Layout

```text
.
├── client/      # Next.js 15 frontend
├── docs/        # Architecture, setup, and testing documentation
├── infra/       # Container/runtime configuration
├── postman/     # Postman collection and environment files
├── server/      # Drupal 11 backend + simple_poll custom module
└── Makefile     # Unified local task runner
```

