# AWS Elastic Beanstalk deployment notes

This folder contains starter deployment assets for hosting the client and server behind the same public domain.

Suggested layout:
- client application served from the default public route
- Drupal server served from a separate admin/API route or port
- a reverse-proxy layer or load balancer to route traffic appropriately

This is intentionally a lightweight example scaffold for future deployment automation.
