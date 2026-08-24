# Profile

`GET /api/v1/profile`

Returns the account authenticated by the bearer token. Use this as a lightweight connection and credential check.

## Headers

```bash
Authorization: Bearer YOUR_API_KEY
Accept: application/json
```

## Response

`200 OK` returns the authenticated user record inside `data`. The `id` and `email` fields identify the account; clients should not rely on other fields remaining unchanged.

## Errors

`401 Unauthorized` means the bearer token is missing, malformed, or revoked.
