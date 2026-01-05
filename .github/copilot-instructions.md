Purpose
This file helps AI coding assistants become productive in this repository quickly.

High-level architecture
- Frontend: AdminLTE source lives in `src/` (SCSS in `src/scss/`, TypeScript in `src/ts/`, Astro docs in `src/html/`). Assets are compiled into `dist/` by the Node toolchain.
- Backend: Procedural PHP files at repository root and `form/` (CRUD and reports). Database access uses `koneksi.php` and `mysqli` to the `db_uas` MySQL database.

Important entry points & examples
- Login page: [index.php](index.php) — session-based auth, form posts to [proses_login.php](proses_login.php).
- DB connection: [koneksi.php](koneksi.php) — host/root/no-password in current config; database name `db_uas`.
- CRUD for items: `form/barang/` (see `simpan_barang.php`, `editbarang.php`, `simpan_editbarang.php`, `hapus.php`, `view.php`).
- Reports: `form/laporan/` and uses `form/laporan/fpdf/` for PDF exports.
- Schema: [db/db_uas.sql](db/db_uas.sql) — restore this to reproduce local data; note `tbl_login` stores passwords in plain text in the dump.

Build / run workflows (explicit commands)
- Install frontend deps: `npm install` (uses `package.json`).
- Start dev server / docs: `npm start` (runs Astro docs/dev server on port 3000 per `package.json`).
- Build assets: `npm run build` (compile CSS & JS); full production build: `npm run production`.
- Quick CSS/JS tasks: `npm run css`, `npm run js`.
- Linting: `npm run lint`.
- Serve PHP backend locally (not included in npm scripts): restore DB from `db/db_uas.sql`, then run a PHP server from project root: `php -S localhost:8000` and browse the PHP pages.

Project-specific conventions & patterns
- Two-layer project: modern AdminLTE frontend toolchain + legacy procedural PHP backend. Modify `src/` and run npm scripts to update frontend assets; modify PHP files directly for backend behavior.
- Single DB connection file: always include `koneksi.php` for DB access; follow its `$koneksi` mysqli usage.
- Filenames correspond to actions: e.g., `simpan_*.php` = create, `edit*.php` = edit form, `hapus.php` = delete.
- Reports use FPDF under `form/laporan/fpdf/` — keep generated PDFs and templates separated from PHP logic.

Integration points / external dependencies
- Node toolchain: `sass`, `rollup`, `terser`, `astro`, `postcss` (declared in `package.json`). Use `npm` for asset tasks.
- PHP + MySQL: code expects a MySQL-compatible server and mysqli extension.
- No PHP frameworks detected — changes should follow procedural patterns used across the repo.

Security & testing notes (discoverable facts)
- `db/db_uas.sql` contains sample users with plaintext passwords — tests or edits that touch auth should account for that.
- `koneksi.php` currently uses `root` with empty password; do not assume production-safe settings.

Where to look when editing
- Frontend behavior & assets: `src/scss/`, `src/ts/`, `src/html/` (docs) and `package.json` scripts.
- Backend logic & pages: root PHP files and `form/` (subfolders for `barang` and `laporan`).
- Database schema/data: `db/db_uas.sql`.

If unsure, example tasks to run locally
1. Restore DB: `mysql -u root < db/db_uas.sql` (or use your preferred GUI).
2. Install frontend deps: `npm install`.
3. Start dev docs/server: `npm start`.
4. Serve PHP: `php -S localhost:8000` (point browser to `http://localhost:8000/index.php`).

If you want me to expand any section (commands, more file examples, security checklist), say which area to focus on.
