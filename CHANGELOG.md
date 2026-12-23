**#### 2.3.4 2026-12-24**

- [FIXED] One logged request whose URL has an incomplete percent escape no longer takes down the whole Requests screen or its details window. This happens with a stray percent sign, such as `?discount=100%`, and with a long encoded URL that was cut at 255 characters. That URL is now shown as it was logged.
- [FIXED] The debug log viewer now shows an error message from a failed request as plain text.
- [CHANGED] Updated React Router, which runs the plugin's admin screens.

**#### 2.3.3 2026-11-29**

- [FIXED] The debug log viewer now shows every log line as written. A line that contained HTML tags, such as a logged page fragment or an error message with markup, was displayed as formatted content instead of text, which could hide part of the line or break the viewer's layout.

**#### 2.3.2 2026-11-07**

- [FIXED] On themes that do not load jQuery, such as Twenty Twenty-Five, the debug log viewer threw "jQuery is not defined" on every front-end page for administrators, and the admin bar's WP Debug Log item opened the Logs screen instead of the viewer. The viewer now loads jQuery itself.

**#### 2.3.1 2026-10-22**

- [FIXED] Logging a message whose placeholder points at an array, such as `{{response}}` with an array in the context, crashed the page with a fatal error on PHP 8. The entry is now saved with the message as written, and a line in the PHP error log says why the placeholders were not filled.
- [FIXED] A message with a section that is never closed, such as `{{#items}}` without `{{/items}}`, was not saved at all. It is now saved with the message as written.
- [FIXED] On PHP 8.4, the plugin wrote "Implicitly marking parameter as nullable is deprecated" notices to `debug.log` when it filled a log message's placeholders and when WordPress checked for plugin updates. The bundled template and Markdown libraries are updated (Mustache 3.2, Parsedown 1.8) and the notices are gone.
- [CHANGED] With the updated template library, a few unusual messages are stored differently. On PHP 7.4, a message with a placeholder that points at an array or object is now saved as written, instead of with that placeholder left blank. A `[ class, method ]` array in the context is no longer called while the message is filled in. The context itself is still saved with every entry.

**#### 2.3.0 2026-10-16**

- [CHANGED] Requires WordPress 6.2 or later (was 4.4). The admin screens already needed 6.2. PHP 7.4 is unchanged.
- [CHANGED] The debug log exposure notice now needs stronger evidence. The request for a file that does not exist beside the log must get a 403, 404 or 410; before, any answer other than 200 counted. A request that fails, times out, is rate limited or gets any other status is now recorded as "unknown" and shows nothing, and "unknown" is never read as safe.
- [CHANGED] When the debug log's URL answers 200 with a web page (`text/html`), usually a custom access-denied or login page, the check now records "unknown" instead of going on to raise the notice.
- [FIXED] The exposure check raised a PHP "Array to string conversion" warning when the server sent the `Content-Type` header more than once. Every value is now checked.

**#### 2.2.1 2026-10-03**

- [FIXED] The debug log viewer's modal now sets its own font, font size and line height for the log text, so it looks the same in the admin and on the front end instead of picking up each theme's or admin page's `pre` styles.

**#### 2.2.0 2026-09-30**

- [ADDED] The Logs screen warns when the debug log answers HTTP requests. Once a day at most, the site sends a HEAD request (never a GET, so the log body is not downloaded) to the log's URL, plus one to a file that does not exist beside it. Only a 200 for the log and a non-200 for the missing file raises the notice, so hosts that answer 200 for every path do not produce a false alarm. The notice says what was observed, shows Apache and nginx deny rules, and has "Check again" and "Dismiss" links. Dismissal is stored per site and is cleared if the log is later seen refusing requests, so the notice comes back if the fix comes undone. The plugin does not write server configuration. Turn the check off with the `swpl_debug_log_exposure_check` filter; override the requested URL with `swpl_debug_log_exposure_url`.
- [IMPROVEMENT] The retention purge now deletes expired logs and requests in batches of 5,000 rows, oldest first, instead of one `DELETE` over the whole backlog. A site that built up a large table before retention was always on (hundreds of thousands of rows) no longer risks a long table lock or a timed-out cron run on its first purge. Each run stops after about 20 seconds, logs how far it got, and schedules a follow-up run five minutes later until the backlog is gone. When cron runs the logs and requests purges in the same pass, they share those 20 seconds, and each table gets at least half while both have a backlog. Tune it with the `swpl_purge_batch_size` and `swpl_purge_time_budget` filters; the `swpl_purged` action receives each run's totals and the database error, if one stopped the run.
- [CHANGED] The purge cutoff is now computed in GMT, the same clock the plugin writes `date_created` with, instead of the database server's `NOW()`. On a database server set to a non-UTC time zone, rows were kept a few hours too long or too short.
- [FIXED] Deactivating the plugin now removes its scheduled cleanup events. They are added back when the plugin is activated again.
- [FIXED] The debug log viewer looked for the default log at `ABSPATH/wp-content/debug.log` instead of `WP_CONTENT_DIR/debug.log`, which is a different folder on sites that move `wp-content`. It also read `WP_DEBUG_LOG` set to the string `'true'` or `'1'` as a file path; WordPress treats those as the default location, and the viewer now does too.

**#### 2.1.5 2026-09-16**

- [FIXED] The admin bar's "WP Debug Log" item pointed at `wp-content/debug.log` — the raw file, served by the web server with no capability check of any kind. It only worked at all on sites where the log happens to be publicly fetchable, and it taught the administrator that it was. The item now opens the plugin's own viewer, which reads the log through a REST route behind `manage_options`, and falls back to the plugin's Logs screen when its script has not loaded.
- [FIXED] Clicking that item opened the log modal and then navigated away from the page anyway — the click handler never cancelled the link's default action, unlike every other handler in the same file.
- [FIXED] `WpDebugLog::admin_bar_menu()` had no capability check of its own. Nothing was exposed, because the parent menu group it attaches to is created by a gated callback at an earlier priority, but that made a security boundary depend on the relative priority of two callbacks in two files. The check is now explicit.

**#### 2.1.4 2026-09-08**

- [FIXED] Request logging crashed with `ValueError: str_repeat(): Argument #2 ($times) must be greater than or equal to 0` on PHP 8 whenever a logged key matching `password|secret|token|authorization|x-api-key` carried a value shorter than three characters — an empty field included. `sanitize_data()` masks the request payload, request headers, response data and response headers of every logged outgoing request, so a blank or truncated token fataled the logger on exactly the request someone had turned logging on to inspect.
- [FIXED] A value of exactly three characters was written to the log in full, labelled `(masked)`. The mask kept a three-character prefix at every length, so at that length the prefix was the whole secret. Values of three characters or fewer are now masked entirely; longer values keep the prefix as before.

**#### 2.1.3 2026-08-20**

- [UPDATED] Tested up to WordPress 7.1.

**#### 2.1.2 2026-08-19**

- [FIXED] After updating from the plugins screen, the update nag reappeared offering an "update" to the version already installed, until a second (redundant) reinstall. 2.0.10's fix ran too late: its cleanup fired on `upgrader_process_complete` at priority 20, while WordPress rebuilds the update transient on the same action at priority 10 — so the rebuild still compared the release against the pre-update version it had memoised. `shazzad/github-plugin-updater` 0.0.6 resets the memoised header at priority 5, before the rebuild.
- [FIXED] The updater's `after_install` handler ran on every plugin/theme install and update on the site, attempting to move foreign packages into this plugin's directory (harmless only because the filesystem move fails silently). It now acts only on this plugin's own updates.
- [UPDATED] `shazzad/github-plugin-updater` to 0.0.6.

**#### 2.1.1 2026-08-19**

- [FIXED] The Logs and Requests filter toolbars rendered every control at a different height — the plugin's stylesheet was squeezing the search input to 30px and the dropdowns to 32px inside their 40px `@wordpress/components` wrappers while the buttons stretched to 40px. The overrides are gone; all controls now share the standard 40px height.
- [FIXED] The filter dropdowns were forced to share the toolbar width equally, truncating their own labels ("10 per pa…") at narrower windows. Each dropdown now sizes to its content, and the toolbar wraps instead of overflowing.

**#### 2.1.0 2026-08-19**

- [CHANGED] Retention of 0 ("infinite") is no longer valid: logs and requests are now always purged, default 7 days, minimum 1. Sites that want long retention can set a high number of days.
- [FIXED] Sites that installed the plugin before 2.0.8 and updated never received the retention settings, so the hourly cleanup jobs ran but deleted nothing. Upgrades now seed the defaults and migrate stored values below 1 to 7 days; valid values are untouched.
- [FIXED] Settings save now sanitizes the retention fields — non-numeric, zero or negative input is stored as the 7-day default instead of silently disabling cleanup.
- [IMPROVEMENT] The retention fields in the settings screen are now real number inputs with a minimum of 1.

**#### 2.0.10 2026-08-05**

- [FIXED] The update notice kept showing "You have version X installed. Update to X." after a successful update, until the next full update check.
- [UPDATED] `shazzad/github-plugin-updater` to 0.0.5, and pinned it to a tagged release instead of tracking `dev-main`.

**#### 2.0.9 2026-08-05**

- [FIXED] Update notifications never appeared. `shazzad/github-plugin-updater` treated the optional `tested`, `requires` and `requires_php` fields as mandatory, so releases without them were silently discarded and no site was ever offered an update.
- [UPDATED] Bumped `shazzad/github-plugin-updater` to the release carrying that fix.
- [UPDATED] README requirements list uses `*` bullets so older installs running the unpatched updater can also resolve the metadata.

**#### 2.0.1 2025-05-04**

- [IMPROVEMENT] Trim request url before storing in database

**#### 2.0.0 2025-05-04**

- [ADDED] REST API functionality and pagination support for log retrieval
- [ADDED] HTTP request storage capability with dedicated requests table
- [ADDED] Comprehensive log management features including filtering, sorting, and bulk deletion
- [ADDED] ReactJsonView for enhanced data visualization in log and request details
- [ADDED] Per-page filtering options for Logs and Requests components
- [ADDED] Documentation for HTTP request logging in README.md
- [UPDATED] Components and styles for consistency across log and request management
- [UPDATED] Modal system with improved styling and localization
- [UPDATED] Database operations for better performance and raw message storage
- [UPDATED] Version to 2.0.0 with 'timestamp' changed to 'date_created' for clarity

**#### 1.1.0 2022-08-30**

- [REMOVED] Exception raised on failed log creation
- [IMPROVEMENT] Sanitized context data size before insert

**#### 1.1.0 2022-07-27**

- [IMPROVEMENT] Optimized delete all function

**#### 1.0.9 2021-05-25**

- [IMPROVEMENT] Fixed title action link when notice available

**#### 1.0.7 2021-05-20**

- [IMPROVEMENT] Fixed log search query

**#### 1.0.6 2021-04-03**

- [UPDATED] GitHub updater

**#### 1.0.5 2021-04-02**

- [IMPROVEMENT] Fixed min CSS/JS loading issue

**#### 1.0.4 2021-04-02**

- [UPDATED] Date timezone to GMT
- [UPDATED] Preview style

**#### 1.0.3 2021-03-25**

- [ADDED] GitHub updater

**#### 1.0.2 2021-03-25**

- [UPDATED] Modified 3rd party menu integration feature
