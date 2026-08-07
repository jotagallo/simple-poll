# Simple Poll

Headless poll platform with:

- Drupal 11 server for content, admin management, and API logic.
- Next.js client for the public voting experience.

## Daily use

1. Copy environment defaults:

```bash
cp .env.example .env
```

2. Start backend stack:

```bash
make server-up
```

3. Install and seed backend:

```bash
make server-install-seed
```

4. Start frontend:

```bash
make client-install
make client-dev
```

## Common commands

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

## Docs

- [docs/installation-macos.md](docs/installation-macos.md)
- [docs/installation-linux.md](docs/installation-linux.md)
- [docs/installation-windows.md](docs/installation-windows.md)
- [docs/architecture.md](docs/architecture.md)
- [docs/seeding.md](docs/seeding.md)
- [docs/testing.md](docs/testing.md)

## Project layout

```text
.
├── client/
├── config/
├── docs/
├── infra/
├── server/
└── Makefile
```
