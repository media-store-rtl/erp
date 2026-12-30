# Medimo ERP API Worker

This Worker is the private, allowlisted bridge between the MCP Worker and the Dolibarr REST API.

## Required Cloudflare secrets

Configure these secrets on the `medimo-erp-api` Worker:
- `DOLIBARR_TOKEN`: existing Dolibarr API key.
- `PROXY_KEY`: existing legacy read-only proxy key; retained for backward compatibility.
- `INTERNAL_API_KEY`: a new high-entropy secret shared only with the MCP Worker.

Configure `API_INTERNAL_KEY` on the `medimo-erp-mcp` Worker with the exact same value as `INTERNAL_API_KEY`.

Do not commit secret values to Git.

## Allowed operations

- GET `users/info`
- GET `users`
- GET `thirdparties`
- Internal GET `thirdparties/{id}`
- Internal POST `thirdparties`
- Internal PUT `thirdparties/{id}`

The legacy `X-Proxy-Key` remains GET-only. Create/update requests require the internal key and are only intended to be called over the MCP Worker service binding. Delete, merge, financial, invoice, payment, and user-administration operations are not exposed.

## Deployment

Deploy the API Worker from this directory only after reviewing the branch and setting the secrets above. Deploy the MCP Worker after its service binding and `API_INTERNAL_KEY` secret are configured. Neither Worker is deployed by this source change.
