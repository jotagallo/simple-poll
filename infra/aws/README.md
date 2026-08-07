# AWS deployment plan

This folder contains an example deployment blueprint for a realistic AWS setup.

## Suggested architecture

- A public Application Load Balancer fronts both services.
- The Next.js client is served from the default public route.
- The Drupal server is exposed behind a separate path or port, such as `/api` and `/admin`.
- Both services are deployed as ECS services and pushed to ECR through GitHub Actions.

## Required GitHub secrets

Set these in GitHub Actions:
- AWS_REGION
- AWS_ROLE_TO_ASSUME
- ECS_CLUSTER
- ECS_CLIENT_SERVICE
- ECS_SERVER_SERVICE
- ECR_CLIENT_REPOSITORY
- ECR_SERVER_REPOSITORY

## Notes

This is intentionally a starter example and should be adapted to your actual VPC, security groups, task definitions, and domain routing setup.
