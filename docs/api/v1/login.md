# Login

`POST /api/v1/login`

Create an API token from an account email address and password. This is useful for a client that cannot obtain a key from the Security settings screen.

## Request body

| Field | Type | Required | Description |
| --- | --- | --- | --- |
| `email` | email | Yes | Account email address. |
| `password` | string | Yes | Account password. |
| `device_name` | string | Yes | Identifies this integration in Security settings. Maximum 255 characters. |

```json
{
  "email": "developer@example.com",
  "password": "your-password",
  "device_name": "Accounting integration"
}
```

## Response

`201 Created`

```json
{
  "data": {
    "message": "API token created successfully.",
    "token": "1|your-new-api-key"
  }
}
```

## Errors

This endpoint is rate-limited. Invalid credentials return `422 Unprocessable Content` with an error for `email`.
