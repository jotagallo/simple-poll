# Poll Seeding

The poll seed source is a YAML file at:

- `server/config/seeds/simple_poll_questions.yml`

## File format

```yaml
polls:
  - question: "Your question"
    langcode: en
    show_results: true
    status: true
    options:
      - title: "Option A"
      - title: "Option B"
```

Rules:

- `polls` must be a list.
- each poll needs a non-empty `question`.
- each poll needs at least two `options`.
- each option needs a non-empty `title`.
- seeding is idempotent by `question + langcode` (existing polls are skipped).

## Seed commands

Seed only:

```bash
make server-seed
```

Install + seed:

```bash
make server-install-seed
```

## Notes

- You can edit the YAML and run `make server-seed` again.
- Existing polls with the same question/langcode are not duplicated.
