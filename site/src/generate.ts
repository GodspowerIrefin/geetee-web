/**
 * Builds the static site into ./dist.
 *
 * Reads content from the database export, renders every public page, and
 * copies the theme assets and uploaded media alongside them.
 */

import {
  cpSync,
  existsSync,
  mkdirSync,
  readFileSync,
  rmSync,
  writeFileSync,
} from "node:fs";
import { dirname, join, resolve } from "node:path";
import { fileURLToPath } from "node:url";

import { hydrate, loadContent, type ContentData } from "./lib/content.js";
import { plain } from "./lib/html.js";
import * as pages from "./pages.js";
import type { Output } from "./pages.js";

const here = dirname(fileURLToPath(import.meta.url));
const siteRoot = resolve(here, "..");
const repoRoot = resolve(siteRoot, "..");

const DIST = join(siteRoot, "dist");
const ASSETS = join(repoRoot, "public", "assets");
const MEDIA = join(repoRoot, "storage", "app", "public");

const CONTENT_JSON = join(siteRoot, "data", "content.json");
const DUMP = process.env["DUMP"];

/**
 * Content comes from the committed JSON export so the site builds anywhere.
 * Passing DUMP regenerates straight from a database export instead.
 */
function resolveContent() {
  if (DUMP) {
    if (!existsSync(DUMP)) {
      console.error(`Database export not found: ${DUMP}`);
      process.exit(1);
    }
    return loadContent(DUMP);
  }

  if (!existsSync(CONTENT_JSON)) {
    console.error(`No content found at ${CONTENT_JSON}`);
    console.error("Generate it with: DUMP=/path/to/export.sql npm run export-content");
    process.exit(1);
  }

  return hydrate(JSON.parse(readFileSync(CONTENT_JSON, "utf8")) as ContentData);
}

function write(output: Output): void {
  const target = join(DIST, output.path);
  mkdirSync(dirname(target), { recursive: true });
  writeFileSync(target, output.html, "utf8");
}

function main(): void {
  const content = resolveContent();

  rmSync(DIST, { recursive: true, force: true });
  mkdirSync(DIST, { recursive: true });

  const outputs: Output[] = [
    pages.home(content),
    pages.about(content),
    pages.certifications(content),
    pages.servicesIndex(content),
    pages.portfolioIndex(content),
    pages.blogIndex(content),
    pages.events(content),
    pages.faqs(content),
    pages.contact(content),
    pages.legal(content, "privacy", "Privacy policy", "privacy_content"),
    pages.legal(content, "terms", "Terms and conditions", "terms_content"),
    pages.legal(content, "cookies", "Cookie policy", "cookies_content"),
    pages.legal(content, "disclaimer", "Disclaimer", "disclaimer_content"),
    pages.notFound(content),
    ...content.services.map((s) => pages.serviceShow(content, s)),
    ...content.projects.map((p) => pages.portfolioShow(content, p)),
    ...content.posts.map((p) => pages.blogShow(content, p)),
  ];

  for (const output of outputs) write(output);

  // Theme assets and uploaded media, served at the paths the pages reference.
  if (existsSync(ASSETS)) {
    cpSync(ASSETS, join(DIST, "assets"), { recursive: true });
  } else {
    console.warn(`Theme assets missing: ${ASSETS}`);
  }

  if (existsSync(MEDIA)) {
    cpSync(MEDIA, join(DIST, "storage"), {
      recursive: true,
      filter: (src) => !src.endsWith(".gitignore"),
    });
  }

  // Client runtime, compiled from src/client/site.ts.
  const clientScript = join(siteRoot, "build", "client", "site.js");
  if (existsSync(clientScript)) {
    mkdirSync(join(DIST, "assets", "js"), { recursive: true });
    cpSync(clientScript, join(DIST, "assets", "js", "site.js"));
  } else {
    console.warn("Client script not built; search and form notices will be inert.");
  }

  // Search index for the header search box.
  const index = [
    ...content.services.map((s) => ({
      title: s.title,
      url: `/services/${s.slug}/`,
      type: "Service",
      text: plain(s.shortDescription || s.description, 300),
    })),
    ...content.projects.map((p) => ({
      title: p.title,
      url: `/portfolio/${p.slug}/`,
      type: "Project",
      text: plain(p.description, 300),
    })),
    ...content.posts.map((p) => ({
      title: p.title,
      url: `/blog/${p.slug}/`,
      type: "Article",
      text: plain(p.excerpt || p.content, 300),
    })),
    ...content.faqs.map((f) => ({
      title: f.question,
      url: "/faqs/",
      type: "FAQ",
      text: plain(f.answer, 300),
    })),
    ...content.events.map((e) => ({
      title: e.title,
      url: "/events/",
      type: "Event",
      text: plain(e.description, 300),
    })),
    { title: "About us", url: "/about/", type: "Page", text: plain(content.settings.get("about_description_content"), 300) },
    { title: "Contact", url: "/contact/", type: "Page", text: content.settings.get("contact_address") },
    { title: "Certifications", url: "/about/certifications/", type: "Page", text: "Professional certifications and qualifications." },
  ];
  writeFileSync(join(DIST, "search-index.json"), JSON.stringify(index), "utf8");

  // sitemap.xml and robots.txt
  const urls = outputs
    .filter((o) => o.path.endsWith("index.html"))
    .map((o) => "/" + o.path.replace(/index\.html$/, ""));
  const sitemap = `<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
${urls.map((u) => `  <url><loc>${u}</loc></url>`).join("\n")}
</urlset>`;
  writeFileSync(join(DIST, "sitemap.xml"), sitemap, "utf8");
  writeFileSync(
    join(DIST, "robots.txt"),
    "User-agent: *\nAllow: /\n\nSitemap: /sitemap.xml\n",
    "utf8",
  );

  console.log(`Built ${outputs.length} pages into ${DIST}`);
  console.log(
    `  services ${content.services.length} · projects ${content.projects.length} · posts ${content.posts.length} · faqs ${content.faqs.length} · events ${content.events.length} · testimonials ${content.testimonials.length}`,
  );
}

main();
