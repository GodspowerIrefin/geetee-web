/**
 * Minimal mysqldump reader.
 *
 * Reads INSERT statements straight out of a .sql text file so the site can be
 * built from a database export without a running MySQL server. Only the subset
 * of syntax mysqldump actually emits is supported.
 */

export type Row = Record<string, string | null>;
export type Tables = Record<string, Row[]>;

/** Splits a VALUES tuple list into raw value strings, respecting quotes. */
function splitTuples(body: string): string[][] {
  const tuples: string[][] = [];
  let current: string[] = [];
  let value = "";
  let inString = false;
  let depth = 0;
  let started = false;

  for (let i = 0; i < body.length; i++) {
    const ch = body[i];

    if (inString) {
      if (ch === "\\") {
        // Preserve the escape pair; unescaping happens in decode().
        value += ch + (body[i + 1] ?? "");
        i++;
        continue;
      }
      if (ch === "'") {
        // '' is an escaped single quote inside a string.
        if (body[i + 1] === "'") {
          value += "''";
          i++;
          continue;
        }
        inString = false;
        value += ch;
        continue;
      }
      value += ch;
      continue;
    }

    if (ch === "'") {
      inString = true;
      value += ch;
      continue;
    }

    if (ch === "(") {
      depth++;
      if (depth === 1) {
        current = [];
        value = "";
        started = true;
        continue;
      }
    }

    if (ch === ")") {
      depth--;
      if (depth === 0 && started) {
        current.push(value.trim());
        tuples.push(current);
        started = false;
        value = "";
        continue;
      }
    }

    if (ch === "," && depth === 1) {
      current.push(value.trim());
      value = "";
      continue;
    }

    if (started) value += ch;
  }

  return tuples;
}

/** Turns one raw SQL literal into a JS value. */
function decode(raw: string): string | null {
  if (raw === "NULL" || raw === "null" || raw === "") return null;

  if (raw.startsWith("'") && raw.endsWith("'") && raw.length >= 2) {
    const inner = raw.slice(1, -1);
    return inner
      .replace(/''/g, "'")
      .replace(/\\'/g, "'")
      .replace(/\\"/g, '"')
      .replace(/\\n/g, "\n")
      .replace(/\\r/g, "\r")
      .replace(/\\t/g, "\t")
      .replace(/\\0/g, "")
      .replace(/\\Z/g, "")
      .replace(/\\\\/g, "\\");
  }

  return raw;
}

/** Column list for each table, read from its CREATE TABLE block. */
function readColumns(sql: string): Record<string, string[]> {
  const columns: Record<string, string[]> = {};
  const create = /CREATE TABLE `([^`]+)` \(([\s\S]*?)\n\) ENGINE/g;
  let match: RegExpExecArray | null;

  while ((match = create.exec(sql)) !== null) {
    const table = match[1];
    const body = match[2];
    if (!table || !body) continue;

    const names: string[] = [];
    for (const line of body.split("\n")) {
      const col = line.trim().match(/^`([^`]+)`\s/);
      if (col?.[1]) names.push(col[1]);
    }
    columns[table] = names;
  }

  return columns;
}

/**
 * Parses a dump into `{ table: rows[] }`.
 *
 * Column names come from CREATE TABLE when the INSERT omits them, which is what
 * mysqldump does by default.
 */
export function parseDump(sql: string): Tables {
  const columns = readColumns(sql);
  const tables: Tables = {};

  const insert = /INSERT INTO `([^`]+)`\s*(\(([^)]*)\))?\s*VALUES\s*([\s\S]*?);\s*(?=\n|$)/g;
  let match: RegExpExecArray | null;

  while ((match = insert.exec(sql)) !== null) {
    const table = match[1];
    const explicitCols = match[3];
    const body = match[4];
    if (!table || !body) continue;

    const cols = explicitCols
      ? explicitCols.split(",").map((c) => c.trim().replace(/`/g, ""))
      : columns[table];

    if (!cols?.length) continue;

    const rows = (tables[table] ??= []);
    for (const tuple of splitTuples(body)) {
      if (tuple.length !== cols.length) continue;
      const row: Row = {};
      cols.forEach((col, i) => {
        row[col] = decode(tuple[i] ?? "NULL");
      });
      rows.push(row);
    }
  }

  return tables;
}
