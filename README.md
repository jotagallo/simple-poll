# Simple Poll

Simple Poll is a production-style headless polling platform designed as both a practical codebase and a portfolio-grade full-stack reference.

It combines:
- Drupal 11 for content entities, admin workflows, and REST resources.
- Next.js for a modern public voting experience.
- Make + Lando automation for reliable local developer operations.

## What This Project Demonstrates

- Custom Drupal entity modeling for polls, options, and votes.
- Poll-centric admin UX for managing options and vote history in context.
- Access control patterns for anonymous/public API boundaries.
- Headless architecture with clear separation between backend domain logic and frontend presentation.
- Repeatable local workflows for install, seeding, and maintenance.

## Quick Start

1. Copy local environment defaults.

```bash
cp .env.example .env
```

2. Start backend services.

```bash
make server-up
```

3. Install Drupal and seed sample poll data.

```bash
make server-install-seed
```

4. Install and run the Next.js client.

```bash
make client-install
make client-dev
```

## Useful Commands

```bash
make help
make server-down
make server-logs
make server-cr
make server-anydrush CMD="status"
make server-reinstall-simple-poll
make server-seed
make server-test-simple-poll
make client-build
```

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
├── client/      # Next.js application
├── docs/        # Architecture, setup, and testing documentation
├── infra/       # Container/runtime configuration
├── server/      # Drupal backend and custom Simple Poll module
└── Makefile     # Unified local task runner
```
