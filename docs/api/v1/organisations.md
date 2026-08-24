# List organisations

`GET /api/v1/organisations`

Returns every organisation the authenticated account belongs to. Use the `slug` when configuring organisation-specific integrations.

## Headers

```bash
Authorization: Bearer YOUR_API_KEY
Accept: application/json
```

## Response

`200 OK`

```json
{
  "data": [
    {
      "id": 1,
      "name": "Acme Ltd",
      "slug": "acme-ltd",
      "is_owner": true,
      "created_at": "2026-08-24T09:00:00.000000Z"
    }
  ]
}
```

## Errors

`401 Unauthorized` means the bearer token is missing, malformed, or revoked.
