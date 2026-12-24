/**
 * Typed view of the site's content, read from the database export.
 *
 * Only public-facing data is exposed. The settings table also holds SMTP
 * credentials and payment details, so settings are filtered against an
 * allowlist of groups before anything reaches a generated page.
 */

import { readFileSync } from "node:fs";
import { parseDump, type Row, type Tables } from "./sql.js";

/** Setting groups safe to publish. Everything else is dropped. */
const PUBLIC_GROUPS = new Set([
  "site",
  "about",
  "contact",
  "social",
  "seo",
  "legal",
  "theme",
  "general",
]);

/** Keys that never ship, regardless of group. */
const SECRET_PATTERN =
  /(password|secret|token|api_?key|smtp|credential|private)/i;

export interface Settings {
  get(key: string, fallback?: string): string;
  /** A setting holding a JSON array of objects, e.g. about_values_json. */
  objectList<T>(key: string): T[];
  /** A setting holding a list of strings, in any of the shapes the export uses. */
  stringList(key: string): string[];
  all(): Record<string, string>;
}

export interface Service {
  id: string;
  title: string;
  slug: string;
  description: string;
  shortDescription: string;
  image: string | null;
  icon: string | null;
  features: string[];
  isFeatured: boolean;
  categoryId: string | null;
}

export interface Project {
  id: string;
  title: string;
  slug: string;
  description: string;
  shortDescription: string;
  image: string | null;
  client: string | null;
  completedAt: string | null;
}

export interface Post {
  title: string;
  slug: string;
  excerpt: string;
  content: string;
  image: string | null;
  publishedAt: string | null;
}

export interface Testimonial {
  name: string;
  role: string | null;
  content: string;
  rating: number;
  image: string | null;
}

export interface EventItem {
  title: string;
  slug: string | null;
  description: string;
  startsAt: string | null;
  location: string | null;
  image: string | null;
}

export interface Faq {
  question: string;
  answer: string;
  category: string | null;
}

export interface TeamMember {
  name: string;
  position: string | null;
  bio: string;
  photo: string | null;
}

export interface Certification {
  title: string;
  description: string;
  image: string | null;
  issuer: string | null;
}

export interface HeroSlide {
  title: string;
  subtitle: string | null;
  description: string;
  buttonText: string | null;
  buttonUrl: string | null;
  backgroundImage: string | null;
  contactText: string | null;
}

/** Content in a form that survives JSON serialisation. */
export interface ContentData extends Omit<Content, "settings"> {
  settings: Record<string, string>;
}

export interface Content {
  settings: Settings;
  heroSlides: HeroSlide[];
  services: Service[];
  serviceCategories: { id: string; name: string; slug: string }[];
  projects: Project[];
  posts: Post[];
  testimonials: Testimonial[];
  events: EventItem[];
  faqs: Faq[];
  team: TeamMember[];
  certifications: Certification[];
  clients: { name: string; logo: string | null }[];
}

const str = (row: Row, key: string, fallback = ""): string =>
  (row[key] ?? fallback) || fallback;

const nullable = (row: Row, key: string): string | null => {
  const v = row[key];
  return v && v.trim() !== "" ? v : null;
};

const isTruthy = (row: Row, key: string, whenMissing = true): boolean => {
  const v = row[key];
  if (v === null || v === undefined) return whenMissing;
  return v === "1" || v.toLowerCase() === "true";
};

/** Parses a JSON column, tolerating the whitespace mysqldump preserves. */
function parseJsonColumn<T>(raw: string | null): T | null {
  if (!raw) return null;
  try {
    return JSON.parse(raw) as T;
  } catch {
    return null;
  }
}

/**
 * Reads a column that is meant to hold a list of strings.
 *
 * These columns are not uniform in the export: some hold a JSON array, some a
 * JSON object keyed by index, and some plain text with one item per line. Only
 * a real list of strings comes back; anything else yields an empty list.
 */
function parseStringList(raw: string | null): string[] {
  if (!raw) return [];

  const parsed = parseJsonColumn<unknown>(raw);

  if (Array.isArray(parsed)) {
    return parsed
      .map((item) => {
        if (typeof item === "string") return item;
        if (item && typeof item === "object") {
          const record = item as Record<string, unknown>;
          const label = record["title"] ?? record["name"] ?? record["label"];
          if (typeof label === "string") return label;
        }
        return "";
      })
      .filter((item): item is string => item.trim() !== "");
  }

  if (parsed && typeof parsed === "object") {
    return Object.values(parsed as Record<string, unknown>)
      .filter((v): v is string => typeof v === "string" && v.trim() !== "");
  }

  // Not JSON — treat as newline- or comma-separated text.
  return raw
    .split(/[\r\n]+|,(?![^(]*\))/)
    .map((item) => item.trim())
    .filter((item) => item !== "");
}

/** Parses a JSON column expected to hold objects, dropping anything else. */
function parseObjectList<T>(raw: string | null): T[] {
  const parsed = parseJsonColumn<unknown>(raw);
  if (!Array.isArray(parsed)) return [];
  return parsed.filter((item): item is T => !!item && typeof item === "object");
}

function buildSettings(rows: Row[]): Settings {
  const map: Record<string, string> = {};

  for (const row of rows) {
    const key = row["key"];
    if (!key) continue;

    const group = row["group"] ?? "";
    if (!PUBLIC_GROUPS.has(group)) continue;
    if (SECRET_PATTERN.test(key)) continue;

    map[key] = row["value"] ?? "";
  }

  return {
    get: (key, fallback = "") => map[key]?.trim() || fallback,
    objectList: <T,>(key: string) => parseObjectList<T>(map[key] ?? null),
    stringList: (key: string) => parseStringList(map[key] ?? null),
    all: () => ({ ...map }),
  };
}

function sortByOrder(rows: Row[]): Row[] {
  return [...rows].sort((a, b) => {
    const ao = Number(a["sort_order"] ?? 0);
    const bo = Number(b["sort_order"] ?? 0);
    if (ao !== bo) return ao - bo;
    return Number(a["id"] ?? 0) - Number(b["id"] ?? 0);
  });
}

/**
 * Keeps only rows that should be published.
 *
 * The export is not consistent about how it records this. Some tables store a
 * boolean-as-string in `status` ("1"/"0"), others an enum ("active",
 * "completed", "pending"), and others use an `is_active` flag. Anything not
 * explicitly hidden is treated as visible, which matches how the Blade
 * templates behaved.
 */
const HIDDEN = new Set([
  "0",
  "false",
  "inactive",
  "pending",
  "draft",
  "archived",
  "rejected",
  "hidden",
  "unpublished",
]);

function active(rows: Row[]): Row[] {
  return rows.filter((row) => {
    for (const key of ["status", "is_active", "is_published", "is_approved"]) {
      const value = row[key];
      if (value === null || value === undefined || value === "") continue;
      if (HIDDEN.has(value.toLowerCase())) return false;
    }
    return true;
  });
}

/** Rebuilds a Content object from previously exported JSON. */
export function hydrate(data: ContentData): Content {
  const map = data.settings;
  return {
    ...data,
    settings: {
      get: (key, fallback = "") => map[key]?.trim() || fallback,
      objectList: <T,>(key: string) => parseObjectList<T>(map[key] ?? null),
      stringList: (key: string) => parseStringList(map[key] ?? null),
      all: () => ({ ...map }),
    },
  };
}

/** Serialises content for committing to the repository. */
export function dehydrate(content: Content): ContentData {
  const { settings, ...rest } = content;
  return { ...rest, settings: settings.all() };
}

export function loadContent(dumpPath: string): Content {
  const tables: Tables = parseDump(readFileSync(dumpPath, "utf8"));
  const table = (name: string): Row[] => tables[name] ?? [];

  const settings = buildSettings(table("settings"));

  const heroSlides: HeroSlide[] = sortByOrder(active(table("hero_slides"))).map(
    (r) => ({
      title: str(r, "title"),
      subtitle: nullable(r, "subtitle"),
      description: str(r, "description"),
      buttonText: nullable(r, "button_text"),
      buttonUrl: nullable(r, "button_url"),
      backgroundImage: nullable(r, "background_image"),
      contactText: nullable(r, "contact_text"),
    }),
  );

  const services: Service[] = sortByOrder(active(table("services"))).map((r) => ({
    id: str(r, "id"),
    title: str(r, "title"),
    slug: str(r, "slug"),
    description: str(r, "description"),
    shortDescription: str(r, "short_description"),
    image: nullable(r, "image"),
    icon: nullable(r, "icon"),
    features: parseStringList(nullable(r, "features")),
    isFeatured: isTruthy(r, "is_featured", false),
    categoryId: nullable(r, "category_id"),
  }));

  const serviceCategories = sortByOrder(active(table("service_categories"))).map(
    (r) => ({ id: str(r, "id"), name: str(r, "name"), slug: str(r, "slug") }),
  );

  const projects: Project[] = sortByOrder(active(table("projects"))).map((r) => ({
    id: str(r, "id"),
    title: str(r, "title"),
    slug: str(r, "slug"),
    description: str(r, "description"),
    shortDescription: str(r, "short_description"),
    image: nullable(r, "image") ?? nullable(r, "featured_image"),
    client: nullable(r, "client_name") ?? nullable(r, "client"),
    completedAt:
      nullable(r, "completed_at") ??
      nullable(r, "completion_date") ??
      nullable(r, "end_date"),
  }));

  const posts: Post[] = table("posts")
    .filter((r) => !HIDDEN.has((r["status"] ?? "1").toLowerCase()))
    .map((r) => ({
      title: str(r, "title"),
      slug: str(r, "slug"),
      excerpt: str(r, "excerpt"),
      content: str(r, "content"),
      image: nullable(r, "featured_image"),
      publishedAt: nullable(r, "published_at"),
    }));

  const testimonials: Testimonial[] = active(table("testimonials")).map((r) => ({
    name: str(r, "name", "Client"),
    role: nullable(r, "position") ?? nullable(r, "company") ?? nullable(r, "role"),
    content: str(r, "testimonial") || str(r, "content") || str(r, "message"),
    rating: Math.min(5, Math.max(1, Number(r["rating"] ?? 5) || 5)),
    image: nullable(r, "image") ?? nullable(r, "photo") ?? nullable(r, "avatar"),
  }));

  const events: EventItem[] = table("events")
    .filter((r) => !HIDDEN.has((r["status"] ?? "1").toLowerCase()))
    .map((r) => ({
      title: str(r, "title"),
      slug: nullable(r, "slug"),
      description: str(r, "description"),
      startsAt: nullable(r, "start_date") ?? nullable(r, "event_date"),
      location: nullable(r, "location") ?? nullable(r, "venue"),
      image: nullable(r, "image") ?? nullable(r, "featured_image"),
    }))
    .sort((a, b) => (b.startsAt ?? "").localeCompare(a.startsAt ?? ""));

  const faqs: Faq[] = sortByOrder(active(table("faqs"))).map((r) => ({
    question: str(r, "question"),
    answer: str(r, "answer"),
    category: nullable(r, "category"),
  }));

  const team: TeamMember[] = sortByOrder(active(table("teams"))).map((r) => ({
    name: str(r, "name"),
    position: nullable(r, "position"),
    bio: str(r, "short_bio") || str(r, "bio"),
    photo: nullable(r, "photo"),
  }));

  const certifications: Certification[] = sortByOrder(
    active(table("certifications")),
  ).map((r) => ({
    title: str(r, "title") || str(r, "name"),
    description: str(r, "description"),
    image: nullable(r, "image_path") ?? nullable(r, "image") ?? nullable(r, "certificate_image"),
    issuer: nullable(r, "issuer") ?? nullable(r, "issued_by"),
  }));

  const clients = sortByOrder(active(table("clients"))).map((r) => ({
    name: str(r, "name"),
    logo: nullable(r, "logo") ?? nullable(r, "image"),
  }));

  return {
    settings,
    heroSlides,
    services,
    serviceCategories,
    projects,
    posts,
    testimonials,
    events,
    faqs,
    team,
    certifications,
    clients,
  };
}
