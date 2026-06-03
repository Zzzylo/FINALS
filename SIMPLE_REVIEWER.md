
Freedom Wall — Reviewer & Presentation Flow (4-role breakdown)

This file is written in simple language for the presentation and also includes a deeper technical section your teacher may ask about. Split the talk into 4 short roles:

Role A — Frontend (HTML/CSS) short explainer (30–60s)
- What to say (very short): "HTML is the pages (like book pages). CSS is the styling (colors, fonts, spacing). We used the same header and styles so the site looks consistent. The Submit page is the form, Results shows saved messages."

Role B — Frontend deep review (design details your teacher may ask)
- Layout approach:
	- Header & navigation: single shared header markup applied across pages (`.topbar`, `.topbar-inner`, `.nav-links`). This keeps navigation identical across pages.
	- Centered content containers: pages use a centered container pattern (`.container` / `.submit-card`) with fixed `max-width` and `margin: auto` so content is readable on large and small screens.
	- Form layout: uses block flow for labels/inputs; the form is constrained with `max-width` and flexible with `width: calc(100% - padding)` so inputs scale on small screens.

- Use of Flexbox / Grid:
	- Navigation uses flexbox: `.topbar-inner` uses `display:flex` to horizontally place brand and nav; `.nav-links` uses inline-flex or flex for spacing items and alignment.
	- Message list uses a vertical flex column (or could use CSS Grid): `.message-list { display:flex; flex-direction:column; gap:18px; }`. This is simple and reliable for stacked cards.
	- When laying out cards side-by-side (if needed) prefer CSS Grid: `grid-template-columns: repeat(auto-fit, minmax(280px,1fr))` for responsive multi-column cards.

- Typography & visual rhythm:
	- Fonts loaded once (Google Fonts) in the head so headings and body text are consistent.
	- Use CSS variables or centralized color tokens (we used shared color values in `common.css`) so themes are consistent.

- Accessibility & performance notes (likely questions):
	- Use semantic elements (`header`, `nav`, `main`, `section`) for screen readers.
	- Ensure form controls have labels and `required` attributes; consider `aria-*` attributes for extra clarity.
	- Keep CSS small and avoid heavy images; the site loads fonts and a few images only — good for speed.

Role C — Backend (PHP) detailed reviewer (explain code groups)
Below are the main PHP files and a step-by-step explanation of what each block does. Read this aloud slowly and point to the code when showing it.

1) `submit/db_connect.php` (database connection) — what it does:
	- Purpose: open a connection to the MySQL database using mysqli or PDO.
	- Key lines:
		- `$conn = new mysqli($host, $user, $pass, $db);` — opens connection.
		- `if ($conn->connect_error) { die('Connection error'); }` — stops if connection fails.
	- Why: centralizing the connection lets multiple pages `require_once` the same file so credentials live in one place.

2) `submit/message_form.php` (the HTML form page) — blocks:
	- Header / Nav markup: static HTML that shows the topbar; no PHP logic here (except relative links).
	- The `<form action="submit_message.php" method="post">` element: explains that when the user presses Submit, the browser sends a POST request with form fields to `submit_message.php`.
	- Input fields: `name="username"`, `name="email"`, `name="message"`. These names map to `$_POST['username']` in PHP.

3) `submit/submit_message.php` (the submit handler) — code groups and explanation:
	- Early reporting / includes:
		- `error_reporting(E_ALL); ini_set('display_errors',1);` — turns on error display (useful for debugging only).
		- `require_once __DIR__ . '/db_connect.php';` — loads DB connection.
	- Request method guard:
		- `if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: message_form.php'); exit(); }` — if someone visits this URL directly (GET), redirect them to the form. This prevents showing the result UI on direct GETs.
	- Input sanitization & assignment:
		- `$user = htmlspecialchars($_POST['username'] ?? '', ENT_QUOTES, 'UTF-8');` — takes the posted value and escapes HTML entities so that later when we display the value it won't execute HTML/JS (protects against XSS in output).
		- The `?? ''` ensures a default empty string if the key is missing.
	- Prepared statement & insertion (prevents SQL injection):
		- `$stmt = $conn->prepare('INSERT INTO messages (username, email, message) VALUES (?, ?, ?)');` — prepares a parameterized query.
		- `$stmt->bind_param('sss', $user, $email, $msg);` — binds the three strings to the query.
		- `$success = $stmt->execute();` — runs the query; returns true on success.
		- `$stmt->close();` — frees statement resources.
	- Close connection: `$conn->close();` — closes DB connection when done.
	- Output/result UI:
		- The script renders a simple HTML page showing either a success card when `$success` is true, or an error card otherwise. Use `echo` or `<?= ?>` to show safe content.

4) `submit/view_message.php` (listing messages) — code groups:
	- DB query:
		- `$sql = "SELECT id, username, email, message, created_at FROM messages ORDER BY created_at DESC"; $result = $conn->query($sql);` — gets rows.
	- Loop & display:
		- `while ($row = $result->fetch_assoc()) { ... }` — for each row, print a message card. Always escape output: `htmlspecialchars($row['username'])` and `nl2br(htmlspecialchars($row['message']))` so newlines are preserved and content is safe.
	- Edit/Delete links:
		- Links pass the `id` parameter: `edit_message.php?id=123` or `delete_message.php?id=123`.
		- The edit/delete code should also validate and prepare statements (not trust raw `$_GET['id']`).

5) `submit/edit_message.php`, `submit/update_message.php`, `submit/delete_message.php` — patterns to explain:
	- Always: read `id` from `$_GET` or `$_POST`, cast or validate (e.g., `(int)$_GET['id']`) to avoid injections.
	- Use prepared statements for SELECT/UPDATE/DELETE.
	- After update or delete, redirect back to `view_message.php` to show the updated list (post-redirect-get pattern).

Security & reliability notes (teacher may ask):
- SQL injection: prevented by prepared statements.
- XSS: prevented by `htmlspecialchars()` when outputting user-provided content.
- CSRF: not currently implemented; explain that adding tokens prevents other sites from forging form submissions.
- Authentication: the site currently does not protect edit/delete actions; recommend admin login or token checks.
- Error handling: currently errors show a friendly message; for production you would log details to server logs and show generic errors to users.

Role D — Presentation flow & who says what (short)
- Speaker 1 (Role A): Quick site intro and demo (homepage and submit form) — 1–2 minutes.
- Speaker 2 (Role B): Frontend deep dive — explain layout, use of flex/grid, responsive rules, fonts/colors — 2–3 minutes.
- Speaker 3 (Role C): Backend deep dive — walk through `db_connect.php`, `submit_message.php`, `view_message.php` and explain prepared statements, escaping, and post-redirect-get — 3–4 minutes.
- Speaker 4 (All): Demo and Q&A — show test submit, view results, edit/delete, answer teacher questions.

Q&A cheat-sheet (short answers to expected deep questions)
- "Why prepared statements?" — They separate code from data so an attacker can't change SQL logic by sending special characters; the DB treats parameters as values only.
- "Why htmlspecialchars()?" — HTML escapes prevent user text from being interpreted as HTML or JavaScript when we show it on the page.
- "Grid vs Flex: when to choose?" — Flexbox is best for 1D layouts (row or column) like the header or stacked cards; CSS Grid is better for 2D layouts with rows and columns (e.g., multi-column card grids or complex dashboards). We used flex for the nav and stacked cards for simplicity; if we needed a responsive multi-column card layout we'd switch to Grid with auto-fit columns.

Next steps (remind me later): create the same reviewer sections for the Login and Feedback PHP pages when your teammates finish them — I will produce similar simple+deep explanations for those modules.

File location reminder
- This file: `SIMPLE_REVIEWER.md` (project root). Use it during the demo as speaker notes.

If you want, I can also split this file into four short print-ready notes (one-per-person) or produce a small slide per role — tell me which and I'll create it.

