/** HTML helpers shared by every page builder. */

/** Escapes text for use in element content or a quoted attribute. */
export function esc(value: string | number | null | undefined): string {
  if (value === null || value === undefined) return "";
  return String(value)
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#39;");
}

/** Laravel route names that appear inside stored content, and their URLs. */
const ROUTE_URLS: Record<string, string> = {
  home: "/",
  about: "/about/",
  "about.certifications": "/about/certifications/",
  contact: "/contact/",
  "services.index": "/services/",
  "portfolio.index": "/portfolio/",
  "blog.index": "/blog/",
  "resources.blog": "/blog/",
  "faqs.index": "/faqs/",
  events: "/events/",
  privacy: "/privacy/",
  terms: "/terms/",
  cookies: "/cookies/",
  disclaimer: "/disclaimer/",
};

/**
 * Repairs content written in the admin panel.
 *
 * Some stored rows contain Blade expressions and Markdown link syntax, which
 * the Blade templates never evaluated either — they rendered literally on the
 * live site. Here they are turned into real links.
 */
function repairStoredHtml(input: string): string {
  let out = input;

  // {{ route('contact') }} and {{ url('/x') }} left in stored text.
  out = out.replace(
    /\{\{\s*route\(\s*['"]([^'"]+)['"]\s*\)\s*\}\}/g,
    (_match, name: string) => ROUTE_URLS[name] ?? "/",
  );
  out = out.replace(
    /\{\{\s*url\(\s*['"]([^'"]*)['"]\s*\)\s*\}\}/g,
    (_match, path: string) => (path.startsWith("/") ? path : `/${path}`),
  );

  // Any other leftover Blade expression: drop it rather than print braces.
  out = out.replace(/\{\{[\s\S]*?\}\}/g, "");

  // Markdown links written into an HTML field.
  out = out.replace(
    /\[([^\]\n]+)\]\(([^)\s]+)\)/g,
    (_match, text: string, href: string) =>
      `<a href="${esc(href)}">${esc(text)}</a>`,
  );

  return out;
}

/**
 * Passes through stored rich text, after repairing admin-panel artifacts.
 *
 * Several settings and content columns hold HTML written in the admin panel.
 * Only use this for content from the database export, never for anything a
 * visitor supplies.
 */
export function raw(value: string | null | undefined): string {
  if (!value) return "";
  return repairStoredHtml(value);
}

/** Strips tags and collapses whitespace — for meta descriptions and excerpts. */
export function plain(value: string | null | undefined, limit?: number): string {
  if (!value) return "";
  const text = value
    .replace(/<[^>]*>/g, " ")
    .replace(/&nbsp;/g, " ")
    .replace(/\s+/g, " ")
    .trim();
  if (limit && text.length > limit) return text.slice(0, limit - 1).trimEnd() + "…";
  return text;
}

/**
 * Normalises a link stored in the database.
 *
 * Pages are written as directory indexes (`/contact/index.html`), so an
 * internal link needs a trailing slash to resolve on a plain static host.
 * Stored values like "/contact" or "services" would otherwise 404.
 */
export function href(value: string | null | undefined, fallback = "/"): string {
  const raw = (value ?? "").trim();
  if (raw === "") return fallback;

  // External, mail, phone and in-page links pass through untouched.
  if (/^(https?:|mailto:|tel:|#)/i.test(raw)) return raw;

  const [pathPart = "", rest = ""] = raw.split(/(?=[?#])/, 2);
  const path = pathPart.startsWith("/") ? pathPart : `/${pathPart}`;

  // A path ending in a file extension is a real file, not a directory.
  if (/\.[a-z0-9]{2,5}$/i.test(path)) return path + rest;

  return (path.endsWith("/") ? path : path + "/") + rest;
}

/** Joins class names, dropping blanks. */
export function cx(...names: (string | false | null | undefined)[]): string {
  return names.filter(Boolean).join(" ");
}

/** Renders a list, or an empty-state block when there is nothing to show. */
export function list<T>(
  items: T[],
  render: (item: T, index: number) => string,
  empty = "",
): string {
  if (items.length === 0) return empty;
  return items.map(render).join("\n");
}

/** Formats a stored datetime as a readable date. */
export function formatDate(value: string | null | undefined): string {
  if (!value) return "";
  const date = new Date(value.replace(" ", "T"));
  if (Number.isNaN(date.getTime())) return "";
  return date.toLocaleDateString("en-US", {
    year: "numeric",
    month: "long",
    day: "numeric",
  });
}

/** Five-star rating markup. */
export function stars(rating: number): string {
  const filled = Math.round(Math.min(5, Math.max(0, rating)));
  return Array.from({ length: 5 }, (_, i) =>
    i < filled
      ? '<i class="fa-solid fa-star"></i>'
      : '<i class="fa-regular fa-star"></i>',
  ).join("");
}
