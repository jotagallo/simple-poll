# Installation Guide (Windows)

This is a basic Windows setup path. macOS guide remains the primary reference.

## Option A: WSL2 recommended

Use Ubuntu on WSL2 and follow the Linux guide from inside WSL.

## Option B: Native Windows tools

Install Docker Desktop, Lando, and GNU Make equivalent.

## Environment

Create `.env` from example:

```dotenv
LANDO_DOCKER_CONTEXT=desktop-linux
LANDO_DOCKER_HOST=
```

## Run

```bash
make server-up
make server-install-seed
make client-install
make client-dev
```
