import { spawn } from "node:child_process";

const site = process.env.EMVB_SITE_URL || "https://uniquegiftnest-cms-preview.uniquegiftnest.workers.dev";
if (!process.env.EMVB_TOKEN) throw new Error("EMVB_TOKEN secret is missing.");

const child = spawn("npx", ["--yes", "@perkyzz/emvb-mcp", "--site", site], {
  env: process.env,
  stdio: ["pipe", "pipe", "inherit"]
});
let buffer = "";
let nextId = 1;
const pending = new Map();

child.stdout.setEncoding("utf8");
child.stdout.on("data", chunk => {
  buffer += chunk;
  while (buffer.includes("\n")) {
    const i = buffer.indexOf("\n");
    const line = buffer.slice(0, i).trim();
    buffer = buffer.slice(i + 1);
    if (!line) continue;
    let msg;
    try { msg = JSON.parse(line); } catch { continue; }
    if (msg.id && pending.has(msg.id)) {
      const { resolve, reject } = pending.get(msg.id);
      pending.delete(msg.id);
      msg.error ? reject(new Error(JSON.stringify(msg.error))) : resolve(msg.result);
    }
  }
});

function request(method, params = {}) {
  const id = nextId++;
  child.stdin.write(JSON.stringify({ jsonrpc: "2.0", id, method, params }) + "\n");
  return new Promise((resolve, reject) => {
    const timer = setTimeout(() => {
      pending.delete(id);
      reject(new Error("MCP timeout: " + method));
    }, 30000);
    pending.set(id, {
      resolve: value => { clearTimeout(timer); resolve(value); },
      reject: error => { clearTimeout(timer); reject(error); }
    });
  });
}
function notify(method, params = {}) {
  child.stdin.write(JSON.stringify({ jsonrpc: "2.0", method, params }) + "\n");
}
async function callTool(name, args = {}) {
  return request("tools/call", { name, arguments: args });
}
try {
  const init = await request("initialize", {
    protocolVersion: "2025-03-26",
    capabilities: {},
    clientInfo: { name: "uniquegiftnest-homepage-automation", version: "1.0.0" }
  });
  notify("notifications/initialized");
  const listed = await request("tools/list");
  const tools = listed.tools || [];
  console.log("MCP_TOOLS=" + JSON.stringify(tools.map(t => ({name:t.name,description:t.description,inputSchema:t.inputSchema}))));
  const wanted = ["list_pages", "list_templates", "get_site_styles", "list_element_types"];
  for (const name of wanted) {
    if (tools.some(t => t.name === name)) {
      const result = await callTool(name, {});
      console.log("MCP_RESULT_" + name.toUpperCase() + "=" + JSON.stringify(result));
    }
  }
} finally {
  child.stdin.end();
  setTimeout(() => child.kill("SIGTERM"), 1000).unref();
}
