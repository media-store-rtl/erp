const BASE_URL = "https://erp.mymedimo.ir/api/index.php";

const LEGACY_READ_ENDPOINTS = new Set([
  "users/info",
  "users",
  "thirdparties",
]);

function resolveRoute(pathname) {
  const path = pathname.replace(/^\\/+|\\/+$/g, "");
  if (LEGACY_READ_ENDPOINTS.has(path)) return { endpoint: path, id: null };
  const match = path.match(/^(thirdparties)\\/(\\d+)$/);
  if (match) return { endpoint: match[1], id: match[2] };
  return null;
}

function jsonError(message, status) {
  return Response.json({ error: message }, { status });
}

export default {
  async fetch(request, env) {
    const url = new URL(request.url);
    const route = resolveRoute(url.pathname);
    if (!route) return jsonError("Endpoint not allowed", 403);

    const internalKey = request.headers.get("X-Internal-Api-Key");
    const isInternal = Boolean(env.INTERNAL_API_KEY && internalKey === env.INTERNAL_API_KEY);
    const legacyKey = request.headers.get("X-Proxy-Key");
    const isLegacyRead = request.method === "GET" && Boolean(env.PROXY_KEY && legacyKey === env.PROXY_KEY);

    if (!isInternal && !isLegacyRead) return jsonError("Unauthorized", 401);
    if (!env.DOLIBARR_TOKEN) return jsonError("Dolibarr token is not configured", 500);

    const method = request.method;
    const isReadRoute = route.endpoint === "users/info" || route.endpoint === "users" || route.endpoint === "thirdparties";
    const isThirdpartyItem = route.endpoint === "thirdparties" && route.id !== null;

    const allowed =
      (method === "GET" && isReadRoute) ||
      (isInternal && method === "GET" && isThirdpartyItem) ||
      (isInternal && method === "POST" && route.endpoint === "thirdparties" && route.id === null) ||
      (isInternal && method === "PUT" && isThirdpartyItem);

    if (!allowed) return jsonError("Method or endpoint not allowed", 405);
    if (method !== "GET" && !isInternal) return jsonError("Internal authorization required", 403);

    const endpoint = route.id ? `${route.endpoint}/${route.id}` : route.endpoint;
    const target = new URL(`${BASE_URL}/${endpoint}`);
    if (method === "GET") target.search = url.search;

    let body;
    if (method === "POST" || method === "PUT") {
      const contentType = request.headers.get("Content-Type") || "";
      if (!contentType.toLowerCase().includes("application/json")) {
        return jsonError("Content-Type must be application/json", 415);
      }
      try {
        body = await request.json();
      } catch {
        return jsonError("Invalid JSON body", 400);
      }
      if (!body || typeof body !== "object" || Array.isArray(body)) {
        return jsonError("Request body must be a JSON object", 400);
      }
      if (JSON.stringify(body).length > 32768) {
        return jsonError("Request body is too large", 413);
      }
    }

    try {
      const response = await fetch(target.toString(), {
        method,
        headers: {
          "DOLAPIKEY": env.DOLIBARR_TOKEN,
          "Accept": "application/json",
          ...(body ? { "Content-Type": "application/json" } : {}),
        },
        body: body ? JSON.stringify(body) : undefined,
      });
      return new Response(await response.text(), {
        status: response.status,
        headers: {
          "Content-Type": response.headers.get("Content-Type") || "application/json",
          "Cache-Control": "no-store",
        },
      });
    } catch {
      return jsonError("Could not connect to Dolibarr API", 502);
    }
  },
};
