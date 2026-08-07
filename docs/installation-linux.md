# Installation Guide (Linux)

This is a basic Linux setup path. macOS guide remains the primary reference.

## 1. Install prerequisites

Install Docker Engine (or compatible runtime), Lando, and Make.

## 2. Configure environment

```bash
cp .env.example .env
```

Set a context available on your machine, for example:

```dotenv
LANDO_DOCKER_CONTEXT=default
LANDO_DOCKER_HOST=
```

If you use a custom Docker socket/host, set `LANDO_DOCKER_HOST` explicitly.

## 3. Start backend and install

```bash
make server-up
make server-install-seed
```

## 4. Start frontend

```bash
make client-install
make client-dev
```
