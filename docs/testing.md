# Testing

This project includes Drupal functional tests for the Simple Poll module.

## Scope

Current tests cover:

- anonymous/public access policy (API open, admin/content pages locked)
- root redirect behavior (`/user` for anonymous, `/admin` for authenticated)
- poll-centric admin workflow (create poll, create/edit option, review votes)

Test classes:

- `server/web/modules/custom/simple_poll/tests/src/Functional/SimplePollAccessControlTest.php`
- `server/web/modules/custom/simple_poll/tests/src/Functional/SimplePollAdminWorkflowTest.php`

## Run tests

From repository root:

```bash
make server-test-simple-poll
```

This runs:

```bash
lando phpunit -c web/core/phpunit.xml.dist web/modules/custom/simple_poll/tests/src/Functional
```

## Dev workflow note

Because this module is still in development, install-time changes are applied by reinstalling the module:

```bash
make server-reinstall-simple-poll
```

After reinstall, run tests again.

## CI recommendation

When adding this to pipeline, run at least:

1. backend boot (`make server-up`)
2. module reinstall (`make server-reinstall-simple-poll`)
3. functional test suite (`make server-test-simple-poll`)
