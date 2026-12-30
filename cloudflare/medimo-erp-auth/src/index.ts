import {
  AuthorizationError,
  OAuthAuthorizationServer,
  OAuthError,
  authorizationErrorRedirect,
  type AuthRequest,
  type ConsentDescription,
} from "@cloudflare/workers-oauth-provider";
import { WorkerEntrypoint } from "cloudflare:workers";

interface Env {
  ISSUER: string;
  MCP_SERVER_URL: string;
  GITHUB_CLIENT_ID: string;
  GITHUB_CLIENT_SECRET: string;
  OAUTH_KV: KVNamespace;
}

interface GitHubTokenResponse {
  access_token?: string;
  refresh_token?: string;
  expires_in?: number;
  refresh_token_expires_in?: number;
  error?: string;
  error_description?: string;
}

interface GitHubUser {
  id: number;
  login: string;
}

const SCOPES = ["mcp:read", "mcp:write", "offline_access"];

function createAuthorizationServer(env: Env): OAuthAuthorizationServer<Env> {
  return new OAuthAuthorizationServer<Env>({
    issuer: env.ISSUER,
    resources: [env.MCP_SERVER_URL],
    scopesSupported: SCOPES,
    clientIdMetadataDocumentEnabled: true,
    tokenExchangeCallback: async ({ grantType, props, env }) => {
    if (grantType !== "refresh_token") return;

    const refreshToken = props.githubRefreshToken;
    if (typeof refreshToken !== "string" || !refreshToken) {
      throw new OAuthError("invalid_grant", {
        description: "The GitHub refresh token is unavailable. Sign in again.",
      });
    }

    const response = await fetch("https://github.com/login/oauth/access_token", {
      method: "POST",
      headers: {
        Accept: "application/json",
        "Content-Type": "application/json",
      },
      body: JSON.stringify({
        client_id: env.GITHUB_CLIENT_ID,
        client_secret: env.GITHUB_CLIENT_SECRET,
        grant_type: "refresh_token",
        refresh_token: refreshToken,
      }),
    });

    if (response.status === 429 || response.status >= 500) {
      throw new OAuthError("temporarily_unavailable", {
        description: "GitHub is temporarily unavailable. Try again shortly.",
        statusCode: response.status,
      });
    }

    const result = (await response.json()) as GitHubTokenResponse;
    if (
      !response.ok ||
      !result.access_token ||
      !result.refresh_token ||
      !result.expires_in ||
      !result.refresh_token_expires_in
    ) {
      throw new OAuthError("invalid_grant", {
        description: "GitHub authorization has expired. Sign in again.",
      });
    }

    const newProps = {
      ...props,
      githubToken: result.access_token,
      githubRefreshToken: result.refresh_token,
    };

    return {
      accessTokenProps: newProps,
      newProps,
      accessTokenTTL: result.expires_in,
      refreshTokenIdleTTL: result.refresh_token_expires_in,
    };
    },
  });
}

function escapeHtml(value: string): string {
  return value.replace(/[&<>"']/g, (char) => "&#" + char.charCodeAt(0) + ";");
}

function consentPage(details: ConsentDescription, handle: string): string {
  const clientName = escapeHtml(details.clientName);
  const publisher = details.clientDomain
    ? `Published by <strong>${escapeHtml(details.clientDomain)}</strong>.`
    : "This app registered itself; its name is not verified.";
  const scopes = details.scope
    .map(
      (scope) =>
        `<label><input type="checkbox" name="scope" value="${escapeHtml(scope)}" checked> ${escapeHtml(scope)}</label>`,
    )
    .join("<br>");

  return `<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Authorize ${clientName} · Medimo ERP</title>
  <style>
    body{font:16px/1.6 system-ui,sans-serif;background:#f4f7fb;color:#172033;margin:0;padding:32px}
    main{max-width:560px;margin:8vh auto;background:#fff;border:1px solid #e4e9f1;border-radius:16px;padding:28px;box-shadow:0 12px 40px #17203312}
    h1{font-size:22px;margin-top:0}p{color:#4b5565}
    label{display:block;margin:12px 0}
    button{border:0;border-radius:9px;padding:11px 18px;font:inherit;cursor:pointer}
    button[name=decision][value=approve]{background:#1769aa;color:#fff}
    button[name=decision][value=deny]{background:#eef1f5;color:#263247;margin-left:8px}
  </style>
</head>
<body>
  <main>
    <h1>Allow ${clientName} to access Medimo ERP?</h1>
    <p>${publisher} Access will be sent to <strong>${escapeHtml(details.redirectHost)}</strong>.</p>
    ${details.redirectIsLoopback ? "<p><strong>This sends access to an app on your computer.</strong> Continue only if you just started signing in from it.</p>" : ""}
    <form method="post" action="/authorize">
      <input type="hidden" name="handle" value="${escapeHtml(handle)}">
      <h2>Requested permissions</h2>
      ${scopes}
      <p><button name="decision" value="approve">Allow access</button><button name="decision" value="deny">Deny</button></p>
    </form>
  </main>
</body>
</html>`;
}

function base64Url(bytes: Uint8Array): string {
  let binary = "";
  for (const byte of bytes) binary += String.fromCharCode(byte);
  return btoa(binary).replace(/\+/g, "-").replace(/\//g, "_").replace(/=+$/g, "");
}

async function createPkceVerifier(): Promise<string> {
  return base64Url(crypto.getRandomValues(new Uint8Array(32)));
}

async function createCodeChallenge(verifier: string): Promise<string> {
  const digest = await crypto.subtle.digest(
    "SHA-256",
    new TextEncoder().encode(verifier),
  );
  return base64Url(new Uint8Array(digest));
}

async function authorize(request: Request, env: Env): Promise<Response> {
  const oauth = createAuthorizationServer(env).getOAuthApi(env);

  if (request.method === "GET") {
    const authRequest: AuthRequest = await oauth.parseAuthRequest(request);
    const details = await oauth.describeConsent(authRequest);
    const consent = await oauth.beginConsent(authRequest);
    consent.headers.set("Content-Type", "text/html; charset=utf-8");
    consent.headers.set("Cache-Control", "no-store");
    return new Response(consentPage(details, consent.handle), {
      headers: consent.headers,
    });
  }

  if (request.method === "POST") {
    const form = await request.formData();
    const handle = String(form.get("handle") ?? "");
    if (!handle) return new Response("Missing consent handle.", { status: 400 });

    if (form.get("decision") !== "approve") {
      const denied = await oauth.denyConsent(request, handle);
      return new Response(null, { status: 302, headers: denied.headers });
    }

    const approved = await oauth.approveConsent(request, handle, {
      scope: form.getAll("scope").map(String),
    });

    const verifier = await createPkceVerifier();
    const { state, headers } = await oauth.beginUpstream(approved.request, {
      data: { verifier },
      headers: approved.headers,
    });

    const github = new URL("https://github.com/login/oauth/authorize");
    github.searchParams.set("client_id", env.GITHUB_CLIENT_ID);
    github.searchParams.set(
      "redirect_uri",
      new URL("/callback", request.url).toString(),
    );
    github.searchParams.set("scope", "read:user");
    github.searchParams.set("state", state);
    github.searchParams.set("code_challenge", await createCodeChallenge(verifier));
    github.searchParams.set("code_challenge_method", "S256");

    headers.set("Location", github.toString());
    return new Response(null, { status: 302, headers });
  }

  return new Response("Method not allowed.", {
    status: 405,
    headers: { Allow: "GET, POST" },
  });
}

async function callback(request: Request, env: Env): Promise<Response> {
  const oauth = createAuthorizationServer(env).getOAuthApi(env);
  const { request: original, data, headers } =
    await oauth.finishUpstream<{ verifier: string }>(request);

  const callbackUrl = new URL(request.url);
  if (callbackUrl.searchParams.has("error")) {
    headers.set(
      "Location",
      authorizationErrorRedirect(original, "access_denied"),
    );
    return new Response(null, { status: 302, headers });
  }

  const code = callbackUrl.searchParams.get("code");
  if (!code) {
    return new Response("GitHub did not return an authorization code.", {
      status: 400,
      headers,
    });
  }

  const tokenResponse = await fetch(
    "https://github.com/login/oauth/access_token",
    {
      method: "POST",
      headers: {
        Accept: "application/json",
        "Content-Type": "application/json",
      },
      body: JSON.stringify({
        client_id: env.GITHUB_CLIENT_ID,
        client_secret: env.GITHUB_CLIENT_SECRET,
        code,
        code_verifier: data.verifier,
      }),
    },
  );

  const tokenData = (await tokenResponse.json()) as GitHubTokenResponse;
  if (
    !tokenResponse.ok ||
    !tokenData.access_token ||
    !tokenData.refresh_token ||
    !tokenData.expires_in ||
    !tokenData.refresh_token_expires_in
  ) {
    return new Response("GitHub token exchange failed. Please sign in again.", {
      status: 502,
      headers,
    });
  }

  const userResponse = await fetch("https://api.github.com/user", {
    headers: {
      Authorization: `Bearer ${tokenData.access_token}`,
      "User-Agent": "Medimo-ERP-OAuth",
      Accept: "application/vnd.github+json",
    },
  });

  if (!userResponse.ok) {
    return new Response("Could not verify the GitHub account.", {
      status: 502,
      headers,
    });
  }

  const user = (await userResponse.json()) as GitHubUser;
  const { redirectTo } = await oauth.completeAuthorization({
    request: original,
    userId: String(user.id),
    metadata: {},
    scope: original.scope,
    props: {
      githubLogin: user.login,
      githubToken: tokenData.access_token,
      githubRefreshToken: tokenData.refresh_token,
    },
  });

  headers.set("Location", redirectTo);
  return new Response(null, { status: 302, headers });
}

export default class AuthServer extends WorkerEntrypoint<Env> {
  async fetch(request: Request): Promise<Response> {
    const { pathname } = new URL(request.url);

    if (pathname === "/health") {
      return Response.json({ status: "ok", service: "medimo-erp-auth" });
    }

    try {
      if (pathname === "/authorize") return await authorize(request, this.env);
      if (pathname === "/callback") return await callback(request, this.env);
      return createAuthorizationServer(this.env).fetch(request, this.env, this.ctx);
    } catch (error) {
      if (error instanceof AuthorizationError) {
        if (error.redirectTo) return Response.redirect(error.redirectTo, 302);
        return new Response(error.description, {
          status: 400,
          headers: { "Content-Type": "text/plain; charset=utf-8" },
        });
      }
      throw error;
    }
  }

  validateToken(resource: string, token: string) {
    return createAuthorizationServer(this.env).validateToken(resource, token, this.env);
  }
}
