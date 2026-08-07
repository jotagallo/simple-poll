# Installation Guide (macOS)

This project uses:

- Lando for local orchestration
- Docker runtime via Colima (default)
- Make targets for day-to-day commands

## 1. Install prerequisites

Install Homebrew if needed, then:

```bash
brew install colima docker lando
```

## 2. Start Colima

```bash
colima start
```

Optional: choose profile/CPU/memory:

```bash
colima start --profile default --cpu 4 --memory 8 --disk 60
```

## 3. Configure project environment

From repository root:

```bash
cp .env.example .env
```

Default `.env` uses Colima:

```dotenv
LANDO_DOCKER_CONTEXT=colima
LANDO_COLIMA_PROFILE=default
LANDO_DOCKER_HOST=
```

## 4. Start backend and install

```bash
make server-up
make server-install-seed
```

## 5. Start frontend

```bash
make client-install
make client-dev
```

## 6. Access

- Frontend: http://localhost:3000
- Drupal admin/API: URL shown by `make server-up` (usually `https://simple-poll.lndo.site`)

## Alternative: Docker Desktop

If you prefer Docker Desktop:

1. Start Docker Desktop.
2. Update `.env`:

```dotenv
LANDO_DOCKER_CONTEXT=desktop-linux
LANDO_DOCKER_HOST=
```

3. Start stack again:

```bash
make server-up
```

## Troubleshooting

### Check Docker runtime status

```bash
docker context ls
colima status
```

### Rebuild backend stack

```bash
make server-destroy
make server-up
```

### View backend logs

```bash
make server-logs
```
