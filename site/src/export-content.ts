/**
 * Exports publishable content from a database dump to data/content.json.
 *
 * Run this locally whenever the site's content changes. The resulting JSON is
 * committed, so the site builds anywhere — CI included — without needing the
 * dump, which holds password hashes and subscriber email addresses and must
 * never be committed.
 *
 *   DUMP=/path/to/export.sql npm run export-content
 */

import { existsSync, mkdirSync, writeFileSync } from "node:fs";
import { dirname, join, resolve } from "node:path";
import { fileURLToPath } from "node:url";

import { dehydrate, loadContent } from "./lib/content.js";

const siteRoot = resolve(dirname(fileURLToPath(import.meta.url)), "..");
const OUT = join(siteRoot, "data", "content.json");

const dump = process.env["DUMP"];
if (!dump) {
  console.error("Set DUMP to the database export, e.g.");
  console.error("  DUMP=~/backups/geetee.sql npm run export-content");
  process.exit(1);
}
if (!existsSync(dump)) {
  console.error(`Database export not found: ${dump}`);
  process.exit(1);
}

const data = dehydrate(loadContent(dump));

/**
 * Guard against publishing anything sensitive.
 *
 * loadContent already filters settings to an allowlist of public groups, but
 * this file gets committed, so the result is checked again before writing.
 */
const serialised = JSON.stringify(data, null, 2);
const LEAKS: [string, RegExp][] = [
  ["bcrypt password hash", /\$2[aby]\$[0-9]{2}\$/],
  ["SMTP setting", /smtp/i],
  ["password field", /"[^"]*password[^"]*"\s*:/i],
  ["secret or token", /"[^"]*(secret|api_?key|token)[^"]*"\s*:/i],
];

const found = LEAKS.filter(([, pattern]) => pattern.test(serialised));
if (found.length > 0) {
  console.error("Refusing to write content.json — it would contain:");
  for (const [label] of found) console.error(`  - ${label}`);
  process.exit(1);
}

mkdirSync(dirname(OUT), { recursive: true });
writeFileSync(OUT, serialised + "\n", "utf8");

const counts = {
  settings: Object.keys(data.settings).length,
  heroSlides: data.heroSlides.length,
  services: data.services.length,
  projects: data.projects.length,
  posts: data.posts.length,
  testimonials: data.testimonials.length,
  events: data.events.length,
  faqs: data.faqs.length,
  team: data.team.length,
  certifications: data.certifications.length,
};

console.log(`Wrote ${OUT}`);
console.log(
  Object.entries(counts)
    .map(([k, v]) => `  ${k}: ${v}`)
    .join("\n"),
);
