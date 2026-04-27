# FlowLedger backend workflows

## Intent
This directory turns the original classroom PHP exercises into a cleaner local demo path that matches the public GitHub Pages narrative.

## Current local endpoints
- `create_customer.php`: form handling and insert workflow.
- `list_customers.php`: listing workflow for stored customer records.
- `index.php`: local entry point for the backend demo.

## Planned hosted API contract
- `POST /customers`
- `GET /customers`

## Notes
- Database configuration is separated into `config.php`.
- Inserts use prepared statements instead of string interpolation.
- Validation currently covers required fields, email format, and phone length.
- Production-hardening steps still outstanding: CSRF protection, auth, duplicate handling, pagination, and JSON responses for API mode.
