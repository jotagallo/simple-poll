# Simple Poll

Simple Poll is a headless polling platform composed of a Drupal 11 server for content and API logic, and a Next.js client for the public experience. The project is designed to be easy to run locally, easy to deploy, and easy to understand from a developer perspective.

## Why this structure

The repository uses a clear client/server split:

- [server](server) contains the Drupal application, custom module, and infrastructure-adjacent runtime files.
- [client](client) contains the Next.js application and its UI.
- [infra](infra) contains infrastructure and deployment automation assets such as AWS Elastic Beanstalk configuration.

This naming is more conventional for full-stack projects than using frontend/backend because it mirrors the runtime roles of the two applications more directly.

## Repository layout

```text
.
├── client/                 Next.js 15 application
├── docs/                   Optional developer docs (can be expanded later)
├── infra/                  Infrastructure and deployment configuration
│   └── php/                PHP runtime config for local/runtime environments
├── server/                 Drupal 11 application
│   ├── config/             Drupal config directory
│   ├── dump/               Database dump assets
│   └── web/                Drupal web root
├── Makefile                Convenience commands for local development
└── README.md               Developer guide
```

## Architecture overview

- Drupal remains the authoritative system for content management and vote persistence.
- The public vote experience is served by the Next.js client.
- The Drupal module exposes REST endpoints for listing polls, reading poll details, casting votes, and reading results.
- Voting is anonymous by default and uses an opaque voter token forwarded in the request header.

## Local development

### 1. Start the server environment

```bash
make server-up
```

### 2. Install Drupal and seed demo content

```bash
make server-install-seed
```

This single command will:
- install Drupal with the standard profile
- enable the custom Simple Poll module
- create a demo poll and sample options
- seed the database with example content for local testing

### 3. Start the client

```bash
make client-dev
```

Then visit:
- Client: http://localhost:3000
- Drupal admin: the Lando URL printed by the server startup command (default is usually https://simple-poll.lndo.site)

## Useful commands

```bash
make help
make server-down
make server-logs
make server-drush CMD="cr"
make client-build
```

## Infrastructure and deployment

The project now includes deployment-oriented assets under [infra](infra) and a GitHub Actions workflow at [.github/workflows/deploy-aws.yml](.github/workflows/deploy-aws.yml) for a more realistic AWS-based CI/CD flow.

The intended architecture is:

- the Next.js client on the default public route
- Drupal on a separate admin/API route or port
- both services published through AWS container infrastructure and deployed from GitHub Actions

The workflow builds container images for the client and server and pushes them to Amazon ECR, then triggers ECS service updates. The setup is intentionally production-minded and should be adapted with your real ECS task definitions, load balancer routing, and domain configuration.

## Documentation approach

This root README is the main developer guide. If the project grows further, the documentation can be split into a dedicated [docs](docs) folder while keeping this file as the entry point.
