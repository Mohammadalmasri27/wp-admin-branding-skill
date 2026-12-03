---
name: wp-admin-branding
description: Turn a WordPress dashboard (wp-admin) into a clean, branded client panel that follows the site theme — sidebar limited to the client's own sections with SVG icons and logo, no admin bar/footer/nags, restyled list tables, edit screens, forms, notices and login page, plus an admin-only switch back to the default dashboard. Plain PHP + CSS, no React or build step. Use when the user asks to customize, brand, simplify, clean up or "make professional" the WordPress admin/dashboard/لوحة التحكم/لوحة الأدمن, hide WordPress menus for a client, show only certain admin sections, restyle wp-admin to match the theme, or brand the wp-login page. Also use when such a customized admin has problems: blue hover in the menu, sidebar folding to icons, horizontal scroll, missing mobile menu, sidebar scrolling with the page.
---

# WP Admin Branding

Give a client a dashboard that looks like their website and shows only what they manage.
Everything ships as two files — `templates/admin-ui.php` and `templates/admin-ui.css` —
dropped into the project's own plugin (or `wp-content/mu-plugins/`). No React, no build.

## Workflow

### 1. Understand the site before writing anything
- Read the active theme's main stylesheet `:root` tokens: font family + web-font URL,
  ink/text/muted colours, brand colour, soft backgrounds, line colours, radii, shadows.
  The admin must reuse these — never invent a new palette.
- Find the logo file in the theme (prefer a horizontal logo, webp/png, ~480px wide).
- List what the client actually manages: custom post types, plugin pages, Users.
  Use `wp post-type list`, `wp eval 'global $menu; print_r( wp_list_pluck( $menu, 2 ) );' --user=<admin>`
  (menu is built only in admin context — if empty, read register_post_type / add_menu_page calls).
- Ask the user which sections stay in the sidebar if it is not already clear. Do not add extra
  sections, dashboards or widgets they did not ask for.

### 2. Install the templates
1. Copy `templates/admin-ui.php` and `templates/admin-ui.css` next to each other inside the
   project plugin (e.g. `includes/admin-ui.php` + `includes/admin-ui.css`, or both in
   `mu-plugins/`). If the CSS lives elsewhere, change `wab_css_url()` / `wab_css_ver()`.
   Inside a theme use `get_theme_file_uri()` / `get_theme_file_path()` instead of `plugins_url()`.
2. `require_once` the PHP file from the plugin bootstrap.
3. If the project already uses a `wab` prefix, rename it (PHP functions, `wab_classic_admin`
   meta key, `wab_toggle` action, `.wab-` classes, `--wab-` variables).

### 3. Configure `wab_config()`
- `menu`: `slug => [ icon, label ]` in sidebar order. Slugs are the menu file:
  `edit.php?post_type=property`, `edit.php?post_type=page`, `upload.php`, `users.php`,
  `profile.php` (keep it so non-admin users still reach their profile). Plugin pages use the
  bare page slug (`my-plugin`, not `admin.php?page=my-plugin`). Label `''` keeps WordPress's label;
  set it when the translation is wrong for the client (e.g. Arabic "أعضاء" → "المستخدمين").
- `start`: screen that replaces the WordPress dashboard and opens after login.
- `logo`, `font_url`, `tokens`: copied from the theme (step 1).
- `footer`: extra sidebar-footer links, e.g. the plugin settings page that is no longer in the
  menu — `[ 'إعدادات الموقع', admin_url( 'admin.php?page=x-settings' ), 'settings', 'manage_options' ]`.
- Texts (`site_link`, `logout`, `toggle_text`) in the client's language.
- See `references/example-config.md` for a full real-estate example.

### 4. Deploy and verify
- Lint every PHP file on the server (`php -l`).
- Run `references/checklist.md` screen by screen. The checklist lists the states that break most
  often (hover, current submenu, narrow widths, mobile, login, switch).
- Never type the client's password. To see logged-in screens: ask the user to sign in inside the
  browser pane, or render pieces server-side with `wp eval ... --user=<admin id>`, or load the CSS
  into a static mock page of the sidebar/table markup served on localhost.
- Ask the user to hard-refresh (Ctrl+F5) after CSS changes; the stylesheet version is its mtime.

## Rules that keep it working
- Hiding menus is cosmetic: hidden screens still open by URL. Real restrictions need capabilities.
- Always keep a way out: the admin-only switch (`toggle`) returns that administrator to the default
  dashboard; the admin bar then shows a button to come back. It is per user.
- Override the WordPress admin colour schemes explicitly (users may run "Modern", "Blue"…): the
  neutralising block in the CSS uses `!important` on purpose.
- Keep WordPress's `auto-fold` class at ≤782px (its mobile CSS depends on it) and remove it above.
- Read `references/pitfalls.md` before changing layout CSS — every rule there came from a real bug.

## Files
- `templates/admin-ui.php` — config, menu whitelist + icons, redirects, admin bar/nags removal,
  sidebar footer, admin-only switch, login branding.
- `templates/admin-ui.css` — tokens, sidebar, colour-scheme neutraliser, layout fixes, buttons,
  forms, notices, list tables, edit screens, taxonomy/settings pages, login screen.
- `references/pitfalls.md` — symptoms, causes and fixes found in production.
- `references/checklist.md` — what to check before handing over.
- `references/example-config.md` — a complete configuration for a real-estate site.
