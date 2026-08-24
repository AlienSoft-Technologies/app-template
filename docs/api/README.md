# AlienSoft REST API

The API lets your own application authenticate with AlienSoft and retrieve the signed-in profile and the organisations it can access.

Base URL: `/api/v1`

## Authentication

Create an API key from **Settings > Security > API tokens**. Give each integration a meaningful name, copy the key when it is revealed, and store it in a secret manager. The token is stored hashed and is never displayed again.

Send it on each protected request:

```bash
Authorization: Bearer YOUR_API_KEY
Accept: application/json
```

## API routes

Choose an endpoint from the left navigation. The older `/tokens` and `/user` endpoints remain available for existing integrations.

## Errors

Protected routes return `401 Unauthorized` when the bearer token is missing, malformed, or revoked. Always send `Accept: application/json` so validation failures are returned as JSON.
