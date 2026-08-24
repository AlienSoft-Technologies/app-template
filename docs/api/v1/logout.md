# Logout

Use the logout endpoints to revoke API tokens that are no longer needed.

## Logout this client

`DELETE /api/v1/logout`

Revokes only the bearer token sent with the request. It responds with `204 No Content` and leaves other integrations connected.

## Logout all clients

`DELETE /api/v1/logout-all`

Revokes every API token belonging to the authenticated account. Use this if a token may have been exposed; each integration will need a newly generated key.

## Headers

```bash
Authorization: Bearer YOUR_API_KEY
Accept: application/json
```

## Errors

Both endpoints return `401 Unauthorized` when the bearer token is invalid.
