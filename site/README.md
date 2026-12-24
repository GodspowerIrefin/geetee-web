# Static site

A TypeScript static-site generator that renders the public pages of
eminentgeetee.com to plain HTML. No PHP, no database and no server at request
time — the output is files, deployable to any static host.

It exists because the Laravel application needs PHP and MySQL to serve a page,
which does not fit a static or edge platform. This build keeps the same markup,
class names and stylesheets, so the site looks the same.

## How it works

```
database export (.sql)  ──▶  data/content.json  ──▶  dist/
      one-off, local            committed              build output
```

1. **`npm run export-content`** parses a mysqldump export and writes
   `data/content.json`. Run it locally when content changes. It needs the dump:

   ```bash
   DUMP=/path/to/export.sql npm run export-content
   ```

   The dump itself is **never committed** — it contains password hashes and
   subscriber email addresses. `export-content` filters settings to an allowlist
   of public groups and refuses to write the file if anything secret survives.

2. **`npm run build`** reads `data/content.json` and writes `dist/`. This needs
   no database, so it runs in CI. Pass `DUMP=…` to build straight from a dump
   and skip the JSON.

## Layout

| Path | Purpose |
| --- | --- |
| `src/lib/sql.ts` | Minimal mysqldump reader — no MySQL server needed |
| `src/lib/content.ts` | Typed content model, settings filtering, JSON (de)hydration |
| `src/lib/layout.ts` | Document shell, header, footer, CTA, page banner |
| `src/lib/html.ts` | Escaping, stored-HTML repair, formatting helpers |
| `src/pages.ts` | One builder per page type |
| `src/client/site.ts` | Browser code: search, copyright year, form notices |
| `src/generate.ts` | Writes `dist/`, copies assets, builds search index |
| `data/content.json` | Exported content (committed) |

Styling comes from `../public/assets`, which the build copies into `dist/assets`.
Uploaded media comes from `../storage/app/public` into `dist/storage`.

## Pages

Home, About, Certifications, Services (index + one per service), Portfolio
(index + one per project), Blog (index + one per post), Events, FAQs, Contact,
Privacy, Terms, Cookies, Disclaimer, and a 404.

Pages are written as `about/index.html` rather than `about.html`, so any static
host serves them at `/about/` without rewrite rules.

## What is not wired up

The contact and newsletter forms have **no backend**. They render as before, but
submitting shows a notice pointing at the phone and email address instead of
failing silently. Connecting them means either a form service or restoring the
Laravel backend.

Header search works: `generate.ts` builds `search-index.json` from the content
and `src/client/site.ts` queries it in the browser.

## Deploying

`vercel.json` in the repository root sets the install command, build command and
`site/dist` as the output directory, so a push deploys. For any other static
host, run `npm run build` and upload `dist/`.
