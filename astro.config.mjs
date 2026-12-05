import cloudflare from "@astrojs/cloudflare";
import react from "@astrojs/react";
import { d1, r2 } from "@emdash-cms/cloudflare";
import { formsPlugin } from "@emdash-cms/plugin-forms";
import { emvb } from "@perkyzz/emvb";
import emdash from "emdash/astro";
import { defineConfig } from "astro/config";

export default defineConfig({
  site: "https://store.uniquegiftnest.workers.dev",
  output: "server",
  adapter: cloudflare(),
  integrations: [
    react(),
    emdash({
      database: d1({ binding: "DB", session: "auto" }),
      storage: r2({ binding: "MEDIA" }),
      coEditing: true,
      mcp: true,
      plugins: [
        formsPlugin(),
        emvb({
          canvasStyles: ["/styles/site.css"],
          canvasCollections: ["pages"]
        })
      ]
    })
  ]
});
