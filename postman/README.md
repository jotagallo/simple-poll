# SimplePoll – Postman Collection

## Files

| File | Description |
|---|---|
| `SimplePoll.postman_collection.json` | Full API collection with example responses |
| `SimplePoll.local.postman_environment.json` | Environment variables for local Lando dev |

## Import into Postman

1. Open Postman → **Import** (top-left button)
2. Drag & drop both JSON files (or *Upload Files* to select them)
3. Select the **SimplePoll – Local (Lando)** environment from the environment picker
4. Run any request

## Endpoints

| Method | Path | Description |
|---|---|---|
| `GET` | `/api/simple-poll/polls` | List all active polls |
| `GET` | `/api/simple-poll/polls/:id` | Get a single poll with options |
| `POST` | `/api/simple-poll/polls/:id/vote` | Cast a vote |
| `GET` | `/api/simple-poll/polls/:id/results` | Get live vote results |
| `GET` | `/api/simple-poll/languages` | List site languages |

## Vote deduplication

The `POST /vote` endpoint uses the `X-Voter-Token` header as the voter identifier.  
Change the `voter_token` environment variable to simulate a different voter.

```
X-Voter-Token: local-demo-001
```

A second request with the same token returns **409 Conflict**.

## Base URLs

| Environment | Base URL |
|---|---|
| Local (Lando) | `http://simple-poll.lndo.site/api/simple-poll` |
