# Medimo ERP OAuth Authorization Worker

This directory contains the separate OAuth 2.1 authorization server for the Medimo ERP MCP connection. It uses the official Cloudflare `@cloudflare/workers-oauth-provider` package and GitHub OAuth App sign-in.

## Included

- GitHub sign-in with PKCE S256.
- Per-client consent before redirecting to GitHub.
- OAuth authorization-code and refresh-token handling.
- Separate `mcp:read` and `mcp:write` scopes.
- OAuth state, consent handles, grants, and tokens stored by the provider in the `OAUTH_KV` namespace.
- GitHub access and refresh tokens are stored only in the provider's encrypted grant props; no secret values are committed.

## Cloudflare bindings and secrets

The Wrangler configuration already references the existing `MEDIMO_ERP_OAUTH` KV namespace.

Before deployment, add the GitHub OAuth App secret to this Worker as a Cloudflare secret:

```sh
npx wrangler secret put GITHUB_CLIENT_SECRET
```

Paste the GitHub OAuth App Client Secret only into the terminal prompt. Do not commit it or send it in chat.

## GitHub OAuth App

The OAuth App callback URL must be:

```
https://medimo-erp-auth.mediastorertl.workers.dev/callback
```

The configured Client ID is the one already created for Medimo ERP. The Client Secret is intentionally not present in this repository.

## Cloudflare Builds

When connecting this directory to Cloudflare Workers Builds, use:

- Repository: `media-store-rtl/erp`
- Branch: `main`
- Root directory: `cloudflare/medimo-erp-auth`
- Build command: `npm install`
- Deploy command: `npm run deploy`

The Worker uses the existing KV namespace ID in `wrangler.jsonc`.

## Important integration dependency

`MCP_SERVER_URL` currently points to the planned resource endpoint:

```
https://medimo-erp-mcp.mediastorertl.workers.dev/mcp
```

The existing `medimo-erp-api` Worker is a REST proxy, not an MCP resource server. The separate MCP resource Worker and its Service Binding to this authorization Worker must be implemented before ChatGPT can use the connection end to end. This authorization Worker alone does not provide Dolibarr tools.

## Local checks

```sh
npm install
npm run typecheck
```

Deployment is intentionally not performed by this repository change.
