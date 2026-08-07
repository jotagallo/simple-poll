# Architecture

## Overview

Simple Poll is split into two runtime applications:

- Drupal 11 (`server`) for CMS/admin, persistence, and REST endpoints.
- Next.js (`client`) for the public experience.

## Logical flow

```mermaid
flowchart LR
    Admin[Admin User] -->|Manage Polls| Drupal[Drupal 11]
    Voter[Voter Browser] -->|Open UI| Next[Next.js Client]
    Next -->|Fetch Polls / Vote / Results| Drupal
    Drupal -->|MariaDB Reads/Writes| DB[(MariaDB)]
```

## Repository structure

- `client`: Next.js app router project.
- `server`: Drupal project and custom module `simple_poll`.
- `infra`: runtime/deployment assets.
- `server/config/seeds`: question seed source files.
- `docs`: installation and architecture documentation.

## Backend responsibilities

- Custom entities: poll, poll option, poll vote.
- REST resources for listing polls, reading details, voting, and getting results.
- Poll-centric admin management tree:
    - `Sp` admin menu entry
    - poll list as the main entrypoint
    - options and votes managed in the context of a specific poll
    - global vote review page for moderation/audit
- Seed service that reads YAML files from `server/config/seeds`.

## Access policy

- Anonymous users can access only:
    - `/api/simple-poll/*` (public API)
    - `/user/*` (authentication pages)
- Anonymous HTML requests to other pages are redirected to `/user`.
- `/` redirects by auth state:
    - anonymous -> `/user`
    - authenticated -> `/admin`
- Default front page is set to `/user` during module install.

## Module lifecycle in development

- This module is currently in active development.
- We use uninstall/reinstall to apply schema and install-time behavior changes.
- We intentionally avoid adding incremental `hook_update_N()` for this phase.

## Frontend responsibilities

- Poll browsing and voting UI.
- API integration with Drupal endpoints.
- User-facing rendering only (Drupal remains source of truth).

## Environment strategy

- Makefile reads variables from root `.env`.
- Default runtime: Colima (`LANDO_DOCKER_CONTEXT=colima`).
- Alternative runtime: Docker Desktop (`LANDO_DOCKER_CONTEXT=desktop-linux`).
- Optional socket override: `LANDO_DOCKER_HOST`.
