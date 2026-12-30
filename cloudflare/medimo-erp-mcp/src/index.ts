import {
  OAuthResourceServer,
  insufficientScope,
  type AuthorizationServerBinding,
} from "@cloudflare/workers-oauth-provider";
import { McpServer } from "@modelcontextprotocol/server";
import { createMcpHandler, getMcpAuthContext } from "agents/mcp/server";
import { env } from "cloudflare:workers";
import { z } from "zod";

interface AuthProps {
  githubLogin: string;
}

interface Env {
  AUTH_SERVER: AuthorizationServerBinding<AuthProps>;
  API_SERVER: Fetcher;
  API_INTERNAL_KEY: string;
  AUTH_SERVER_URL: string;
  MCP_SERVER_URL: string;
}

async function callErp(
  endpoint: string,
  method: "GET" | "POST" | "PUT",
  body?: Record<string, unknown>,
) {
  const headers = new Headers({
    "X-Internal-Api-Key": env.API_INTERNAL_KEY,
    "Accept": "application/json",
  });
  if (body) headers.set("Content-Type", "application/json");

  const response = await env.API_SERVER.fetch(
    new Request(`https://medimo-erp-api.internal/${endpoint}`, {
      method,
      headers,
      body: body ? JSON.stringify(body) : undefined,
    }),
  );
  const text = await response.text();
  let data: unknown;
  try {
    data = text ? JSON.parse(text) : null;
  } catch {
    data = text;
  }

  if (!response.ok) {
    return {
      isError: true as const,
      content: [{ type: "text" as const, text: JSON.stringify({ status: response.status, error: data }) }],
    };
  }
  return {
    content: [{ type: "text" as const, text: JSON.stringify(data) }],
  };
}

function createServer() {
  const server = new McpServer({
    name: "Medimo ERP",
    version: "1.1.0",
  });
  const props = getMcpAuthContext()?.props as AuthProps | undefined;

  server.registerTool(
    "whoami",
    { description: "Show which GitHub account is authenticated for this Medimo ERP connection." },
    async () => ({
      content: [{
        type: "text",
        text: props?.githubLogin
          ? `Authenticated with GitHub account: ${props.githubLogin}`
          : "Authenticated with Medimo ERP.",
      }],
    }),
  );

  server.registerTool(
    "list_thirdparties",
    {
      description: "List Dolibarr customers, suppliers and prospects. Supports pagination.",
      inputSchema: z.object({
        limit: z.number().int().min(1).max(100).optional(),
        page: z.number().int().min(0).optional(),
        mode: z.number().int().min(0).max(4).optional(),
      }),
    },
    async ({ limit, page, mode }) => {
      const query = new URLSearchParams();
      if (limit !== undefined) query.set("limit", String(limit));
      if (page !== undefined) query.set("page", String(page));
      if (mode !== undefined) query.set("mode", String(mode));
      return callErp(`thirdparties${query.size ? `?${query}` : ""}`, "GET");
    },
  );

  server.registerTool(
    "get_thirdparty",
    {
      description: "Get one Dolibarr third party by its numeric ID.",
      inputSchema: z.object({ id: z.number().int().positive() }),
    },
    async ({ id }) => callErp(`thirdparties/${id}`, "GET"),
  );

  server.registerTool(
    "list_erp_users",
    {
      description: "List Dolibarr users. Only fields permitted by the Dolibarr API key are returned.",
      inputSchema: z.object({
        limit: z.number().int().min(1).max(100).optional(),
        page: z.number().int().min(0).optional(),
      }),
    },
    async ({ limit, page }) => {
      const query = new URLSearchParams();
      if (limit !== undefined) query.set("limit", String(limit));
      if (page !== undefined) query.set("page", String(page));
      return callErp(`users${query.size ? `?${query}` : ""}`, "GET");
    },
  );

  server.registerTool(
    "get_current_erp_user",
    { description: "Get information about the Dolibarr user associated with the configured API key." },
    async () => callErp("users/info", "GET"),
  );

  // Register write tools for discovery, but enforce OAuth scope at invocation time.
  server.registerTool(
    "create_thirdparty",
    {
      description: "Create a customer, supplier or prospect in Dolibarr. Requires the mcp:write OAuth scope and creates a real ERP record.",
      _meta: {
        securitySchemes: [{ type: "oauth2", scopes: ["mcp:write"] }],
      },
      inputSchema: z.object({
        name: z.string().min(1).max(255),
        email: z.string().email().optional(),
        phone: z.string().max(80).optional(),
        address: z.string().max(255).optional(),
        zip: z.string().max(25).optional(),
        town: z.string().max(100).optional(),
        client: z.number().int().min(0).max(3).optional(),
        fournisseur: z.number().int().min(0).max(1).optional(),
      }),
    },
    async (input, context) => {
      if (!context.http?.authInfo?.scopes?.includes("mcp:write")) {
        return {
          isError: true,
          content: [{ type: "text", text: "Authorization required: grant the mcp:write permission to create ERP records." }],
          _meta: {
            "mcp/www_authenticate": [
              'Bearer resource_metadata="https://medimo-erp-mcp.mediastorertl.workers.dev/.well-known/oauth-protected-resource/mcp", error="insufficient_scope", scope="mcp:read mcp:write", error_description="The mcp:write scope is required to create ERP records."',
            ],
          },
        };
      }
      return callErp("thirdparties", "POST", input);
    },
  );

  server.registerTool(
    "update_thirdparty",
    {
      description: "Update selected fields of an existing Dolibarr third party. Requires the mcp:write OAuth scope and changes a real ERP record.",
      _meta: {
        securitySchemes: [{ type: "oauth2", scopes: ["mcp:write"] }],
      },
      inputSchema: z.object({
        id: z.number().int().positive(),
        name: z.string().min(1).max(255).optional(),
        email: z.string().email().optional(),
        phone: z.string().max(80).optional(),
        address: z.string().max(255).optional(),
        zip: z.string().max(25).optional(),
        town: z.string().max(100).optional(),
        client: z.number().int().min(0).max(3).optional(),
        fournisseur: z.number().int().min(0).max(1).optional(),
      }).refine((value) => Object.keys(value).some((key) => key !== "id"), {
        message: "At least one field to update must be provided.",
      }),
    },
    async ({ id, ...changes }, context) => {
      if (!context.http?.authInfo?.scopes?.includes("mcp:write")) {
        return {
          isError: true,
          content: [{ type: "text", text: "Authorization required: grant the mcp:write permission to update ERP records." }],
          _meta: {
            "mcp/www_authenticate": [
              'Bearer resource_metadata="https://medimo-erp-mcp.mediastorertl.workers.dev/.well-known/oauth-protected-resource/mcp", error="insufficient_scope", scope="mcp:read mcp:write", error_description="The mcp:write scope is required to update ERP records."',
            ],
          },
        };
      }
      return callErp(`thirdparties/${id}`, "PUT", changes);
    },
  );

  return server;
}

const mcpHandler = createMcpHandler(createServer);

export default new OAuthResourceServer<Env, AuthProps>({
  resourceMetadata: {
    resource: env.MCP_SERVER_URL,
    authorization_servers: [env.AUTH_SERVER_URL],
  },
  // Only the read scope is needed to discover and use the basic MCP server.
  // Write operations request the additional scope through an OAuth step-up challenge.
  requiredScopes: ["mcp:read"],
  validateToken: (workerEnv) => workerEnv.AUTH_SERVER.validateToken,
  handler: {
    fetch(request, workerEnv, ctx) {
      if (!ctx.auth.scope.includes("mcp:read")) {
        return insufficientScope(ctx.auth, ["mcp:read"]);
      }
      return mcpHandler(request, workerEnv, ctx);
    },
  },
});
