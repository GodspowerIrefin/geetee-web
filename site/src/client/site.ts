/**
 * Client-side behaviour for the static site.
 *
 * Covers the pieces that used to depend on the Laravel backend:
 *  - the copyright year
 *  - search, served from a prebuilt index instead of an API endpoint
 *  - the contact and newsletter forms, which have no backend yet and say so
 *    rather than silently doing nothing
 */

interface SearchEntry {
  title: string;
  url: string;
  type: string;
  text: string;
}

function setYear(): void {
  const el = document.getElementById("year");
  if (el) el.textContent = String(new Date().getFullYear());
}

function initSearch(): void {
  const input = document.querySelector<HTMLInputElement>("#site-search");
  const box = document.querySelector<HTMLElement>(".tp-search-suggestions");
  if (!input || !box) return;

  let index: SearchEntry[] | null = null;
  let loading = false;

  async function ensureIndex(): Promise<void> {
    if (index || loading) return;
    loading = true;
    try {
      const res = await fetch("/search-index.json");
      index = (await res.json()) as SearchEntry[];
    } catch {
      index = [];
    } finally {
      loading = false;
    }
  }

  function render(results: SearchEntry[]): void {
    if (!box) return;
    if (results.length === 0) {
      box.style.display = "none";
      box.textContent = "";
      return;
    }

    box.textContent = "";
    const list = document.createElement("div");
    list.className = "tp-search-suggestions-list";

    for (const result of results) {
      const link = document.createElement("a");
      link.href = result.url;
      link.className = "tp-search-suggestion-item d-flex align-items-start";

      const badge = document.createElement("span");
      badge.className = "badge bg-light text-dark me-2";
      badge.textContent = result.type;

      const body = document.createElement("span");
      const title = document.createElement("div");
      title.className = "fw-600";
      title.textContent = result.title;
      body.appendChild(title);

      const snippet = result.text.slice(0, 110);
      if (snippet) {
        const small = document.createElement("div");
        small.className = "small text-muted";
        small.textContent = snippet + (result.text.length > 110 ? "…" : "");
        body.appendChild(small);
      }

      link.append(badge, body);
      list.appendChild(link);
    }

    box.appendChild(list);
    box.style.display = "block";
  }

  let timer: number | undefined;
  const search = (): void => {
    window.clearTimeout(timer);
    timer = window.setTimeout(async () => {
      const query = input.value.trim().toLowerCase();
      if (query.length < 2) {
        render([]);
        return;
      }
      await ensureIndex();
      const terms = query.split(/\s+/);
      const results = (index ?? [])
        .map((entry) => {
          const haystack = (entry.title + " " + entry.text).toLowerCase();
          let score = 0;
          for (const term of terms) {
            if (entry.title.toLowerCase().includes(term)) score += 3;
            else if (haystack.includes(term)) score += 1;
          }
          return { entry, score };
        })
        .filter((r) => r.score > 0)
        .sort((a, b) => b.score - a.score)
        .slice(0, 8)
        .map((r) => r.entry);

      render(results);
    }, 150);
  };

  input.addEventListener("input", search);
  input.addEventListener("focus", search);

  document.addEventListener("click", (event) => {
    const target = event.target as Node;
    if (!box.contains(target) && !input.contains(target)) {
      box.style.display = "none";
    }
  });
}

/**
 * The contact and newsletter forms post nowhere until a backend exists.
 * Rather than appear to work, they explain the situation and offer the
 * mailto / tel fallbacks that do work.
 */
function initInertForms(): void {
  const forms = document.querySelectorAll<HTMLFormElement>("[data-inert-form]");

  for (const form of forms) {
    const kind = form.dataset["inertForm"];
    const target =
      kind === "newsletter"
        ? document.getElementById("newsletter-messages")
        : document.getElementById("contact-messages");

    form.addEventListener("submit", (event) => {
      event.preventDefault();
      if (!form.reportValidity()) return;
      if (!target) return;

      const email = form.querySelector<HTMLInputElement>('input[type="email"]');
      const note = document.createElement("div");
      note.className = "alert alert-info mb-0";

      if (kind === "newsletter") {
        note.textContent =
          "Newsletter sign-up isn't connected yet. Email us and we'll add you to the list.";
      } else {
        note.textContent =
          "This form isn't connected yet. Please email or call us directly — details are on the left.";
      }

      target.textContent = "";
      target.appendChild(note);
      target.setAttribute("style", "display:block");

      if (email) email.blur();
    });
  }
}

document.addEventListener("DOMContentLoaded", () => {
  setYear();
  initSearch();
  initInertForms();
  document.body.classList.add("loaded");
});

window.addEventListener("load", () => {
  document.body.classList.add("loaded");
});
