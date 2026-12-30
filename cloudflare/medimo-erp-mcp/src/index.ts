import {
  OAuthResourceServer,
  insufficientScope,
  type AuthorizationServerBinding,
} from "@cloudflare/workers-oauth-provider";
import { McpServer } from "@modelcontextprotocol/server";
import { createMcpHandler, getMcpAuthContext } from "agents/mcp/server";
import { env } from "cloudflare:workers";

interface AuthProps {
  githubLogin: string;
}

interface Env {
  AUTH_SERVER: AuthorizationServerBinding<AuthProps>;
  AUTH_SERVER_URL: string;
  MCP_SERVER_URL: string;
}

function createServer() {
  const server = new McpServer({
    name: "Medimo ERP",
    version: "1.0.0",
  });

  const props = getMcpAuthContext()?.props as AuthProps | undefined;

  server.registerTool(
    "whoami",
    {
      description: "Show which GitHub account is authenticated for this Medimo ERP connection.",
    },
    async () => ({
      content: [
        {
          type: "text",
          text: props?.githubLogin
            ? `Authenticated with GitHub account: ${props.githubLogin}`
            : "Authenticated with Medimo ERP.",
        },
      ],
    }),
  );

  return server;
}

const mcpHandler = createMcpHandler(createServer);

export default new OAuthResourceServer<Env, AuthProps>({
  resourceMetadata: {
    resource: env.MCP_SERVER_URL,
    authorization_servers: [env.AUTH_SERVER_URL],
  },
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
