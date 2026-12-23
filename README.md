# GLPI Dashboard — revived for GLPI 11 / 12.0

A maintained fork of [stdonato/glpi-dashboard](https://github.com/stdonato/glpi-dashboard)
(abandoned in 2022, broken since GLPI 10), brought back to life for **GLPI 11.x**,
trimmed down to its most useful screens and security-hardened.

## Screens

- **Dashboard** (`front/index1.php`) — ticket statistics: daily/monthly/total
  counters, multi-year evolution chart, status breakdown, last-7-days activity,
  server info (OS, uptime, RAM, disk).

  
  <img width="2225" height="1078" alt="image" src="https://github.com/user-attachments/assets/d4776cda-123a-4c46-998c-4fc97081b08e" />

- **Tickets wallboard** (`front/tickets/tickets.php`) — live list of open
  tickets (ID, status, title, technician, requester, location, priority),
  sortable, designed for an always-on display.

  
  <img width="2254" height="680" alt="image" src="https://github.com/user-attachments/assets/d633cf6d-85cf-4500-9726-3e8e2a6e630d" />

- **Metrics** (`front/metrics/index.php`) — dark full-screen KPI view
  (new/assigned/pending/solved, resolution delays, top technicians), overall
  or per entity/group.

  
  <img width="2175" height="1190" alt="image" src="https://github.com/user-attachments/assets/3cc7d7c4-67c6-4284-8ec4-09b1da80a66f" />
  
- **Configuration** — per-user settings: theme, background, chart colors,
  entities, ticket statuses, years, metric period, displayed columns.

Everything else from the original plugin (Parc/assets screens, 52 report
pages, embedded TCPDF 5.0, maps, sidebar layout, notification endpoints) was
**removed on purpose** — less attack surface, less maintenance.

## Requirements

- GLPI **11.0.x or 12.0.x** (tested on 11.0.7; GLPI 12.0 compatibility checked against the 12.0.3 sources)
- PHP >= 8.2 for GLPI 11, >= 8.3 for GLPI 12
- Linux server for the "Server Info" widget (`df`, `free`, `uptime`,
  `lsb_release`) — the rest works anywhere

## Installation

1. Copy this repository to `<GLPI>/plugins/dashboard/`
   (the directory **must** be named `dashboard`).
2. GLPI → Administration → Plugins → **Dashboard** → Install, then Enable.
3. The screens are available from the *Plugins → Dashboard* menu.

When upgrading, replace the whole directory (delete + copy, or `rsync
--delete`): leftover files from previous versions would remain executable.

## Main changes vs. the original 1.0.3

- **GLPI 11 compatibility**: fixed the version check that rejected GLPI >= 10
  (lexicographic string comparison), replaced the 150 removed
  `$DB->query()` calls with `doQuery()`, moved static assets to `public/`
  (new GLPI 11 routing), declared `global $DB`/`$CFG_GLPI` in 173 legacy
  scripts (GLPI 11 runs them inside a controller scope), dropped the
  obsolete `inc/includes.php` includes, utf8mb4 schema.
- **GLPI 12.0 compatibility**: widened the version bound (GLPI treats `max`
  as exclusive, so `12.0` rejected every 12.0.x), and `PluginDashboardConfig`
  now extends `CommonGLPI` instead of `CommonDBTM` (GLPI 12 types
  `CommonDBTM::$notable` as `bool`, so the untyped redeclaration was a PHP
  fatal error).
- **Trim-down**: ~350 PHP files → 32, focused on the screens above.
- **Hardening**: every user input cast/validated (SQL injection and a
  reflected XSS fixed), date ranges strictly validated, removed an orphaned
  upload endpoint and the SourceForge phone-home.

See the git history for the full, step-by-step story.

## Credits & license

- Original plugin by **Stevenes Donato** — thank you for years of service.
- GLPI 11 revival: community fork, not affiliated with the original author
  or Teclib.
- License: **GPL v2 or later**, same as the original (see `COPYING.txt`).
